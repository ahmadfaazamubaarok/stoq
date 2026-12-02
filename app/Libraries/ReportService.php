<?php

namespace App\Libraries;

use Config\Database;

class ReportService
{
    private PermissionService $permissions;

    public function __construct(?PermissionService $permissions = null)
    {
        $this->permissions = $permissions ?? new PermissionService();
    }

    /**
     * 1. Current stock report (per warehouse or all accessible warehouses).
     *
     * @return list<array<string, mixed>>
     */
    public function currentStock(int $userId, ?int $warehouseId = null, string $statusFilter = '', ?int $tenantId = null): array
    {
        $tid          = $tenantId ?? (int) TenantContext::id();
        $warehouseIds = $this->resolveFilteredWarehouseIds($userId, $warehouseId, $tid);
        if ($warehouseIds === []) {
            return [];
        }

        $rows = Database::connect()->table('warehouse_stocks ws')
            ->select('ws.warehouse_id, w.code AS warehouse_code, w.name AS warehouse_name, ws.product_id, p.sku, p.name AS product_name, u.name AS unit_name, u.allow_decimal, ws.quantity, ws.min_stock')
            ->join('warehouses w', 'w.tenant_id = ws.tenant_id AND w.id = ws.warehouse_id')
            ->join('products p', 'p.tenant_id = ws.tenant_id AND p.id = ws.product_id')
            ->join('units u', 'u.tenant_id = p.tenant_id AND u.id = p.unit_id')
            ->where('ws.tenant_id', $tid)
            ->whereIn('ws.warehouse_id', $warehouseIds)
            ->where('w.archived_at IS NULL', null, false)
            ->where('p.archived_at IS NULL', null, false)
            ->orderBy('w.name', 'ASC')
            ->orderBy('p.name', 'ASC')
            ->get()
            ->getResultArray();

        $out = [];
        foreach ($rows as $row) {
            $st = InventoryService::stockStatus((float) $row['quantity'], (float) $row['min_stock']);
            if ($statusFilter !== '' && $st !== $statusFilter) {
                continue;
            }
            $row['stock_status'] = $st;
            $out[]               = $row;
        }

        return $out;
    }

    /**
     * 2. Stock card (kartu stok) for one product in one warehouse over a date range.
     *
     * @return array{
     *     opening_balance: string,
     *     total_in: string,
     *     total_out: string,
     *     closing_balance: string,
     *     movements: list<array<string, mixed>>,
     *     product: array<string, mixed>|null,
     *     warehouse: array<string, mixed>|null
     * }
     */
    public function stockCard(
        int $userId,
        int $warehouseId,
        int $productId,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?int $tenantId = null
    ): array {
        $tid = $tenantId ?? (int) TenantContext::id();
        $empty = [
            'opening_balance' => '0.000',
            'total_in'        => '0.000',
            'total_out'       => '0.000',
            'closing_balance' => '0.000',
            'movements'       => [],
            'product'         => null,
            'warehouse'       => null,
        ];

        if ($warehouseId <= 0 || $productId <= 0 || ! $this->permissions->hasWarehouseAccess($userId, $warehouseId, $tid)) {
            return $empty;
        }

        $db        = Database::connect();
        $warehouse = $db->table('warehouses')->where('tenant_id', $tid)->where('id', $warehouseId)->get()->getRowArray();
        $product   = $db->table('products p')
            ->select('p.*, u.name AS unit_name, u.allow_decimal')
            ->join('units u', 'u.tenant_id = p.tenant_id AND u.id = p.unit_id')
            ->where('p.tenant_id', $tid)
            ->where('p.id', $productId)
            ->get()
            ->getRowArray();

        if (! is_array($warehouse) || ! is_array($product)) {
            return $empty;
        }

        $openingMilli = 0;
        if ($dateFrom !== null && $dateFrom !== '') {
            $openRow = $db->table('stock_transaction_items sti')
                ->select('COALESCE(SUM(sti.qty_change), 0) AS net_qty')
                ->join('stock_transactions st', 'st.tenant_id = sti.tenant_id AND st.id = sti.transaction_id')
                ->where('sti.tenant_id', $tid)
                ->where('st.warehouse_id', $warehouseId)
                ->where('sti.product_id', $productId)
                ->where('st.transaction_date <', $dateFrom)
                ->get()
                ->getRowArray();
            $openingMilli = (int) round((float) ($openRow['net_qty'] ?? 0) * 1000);
        }

        $builder = $db->table('stock_transaction_items sti')
            ->select('sti.*, st.transaction_no, st.type, st.transaction_date, st.reference_no, st.notes, u.name AS creator_name')
            ->join('stock_transactions st', 'st.tenant_id = sti.tenant_id AND st.id = sti.transaction_id')
            ->join('users u', 'u.tenant_id = st.tenant_id AND u.id = st.created_by')
            ->where('sti.tenant_id', $tid)
            ->where('st.warehouse_id', $warehouseId)
            ->where('sti.product_id', $productId);

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('st.transaction_date >=', $dateFrom);
        }
        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('st.transaction_date <=', $dateTo);
        }

        $movements = $builder->orderBy('st.id', 'ASC')->get()->getResultArray();

        $inMilli  = 0;
        $outMilli = 0;
        foreach ($movements as $m) {
            $chg = (int) round((float) $m['qty_change'] * 1000);
            if ($chg >= 0) {
                $inMilli += $chg;
            } else {
                $outMilli += abs($chg);
            }
        }

        $closingMilli = $openingMilli + $inMilli - $outMilli;

        return [
            'opening_balance' => number_format($openingMilli / 1000, 3, '.', ''),
            'total_in'        => number_format($inMilli / 1000, 3, '.', ''),
            'total_out'       => number_format($outMilli / 1000, 3, '.', ''),
            'closing_balance' => number_format($closingMilli / 1000, 3, '.', ''),
            'movements'       => $movements,
            'product'         => $product,
            'warehouse'       => $warehouse,
        ];
    }

    /**
     * 3. Movement summary per product over date range.
     *
     * @return list<array<string, mixed>>
     */
    public function movementSummary(
        int $userId,
        ?int $warehouseId = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        ?int $tenantId = null
    ): array {
        $tid          = $tenantId ?? (int) TenantContext::id();
        $warehouseIds = $this->resolveFilteredWarehouseIds($userId, $warehouseId, $tid);
        if ($warehouseIds === []) {
            return [];
        }

        $builder = Database::connect()->table('stock_transaction_items sti')
            ->select('p.id AS product_id, p.sku, p.name AS product_name, u.name AS unit_name, u.allow_decimal, COALESCE(SUM(CASE WHEN sti.qty_change > 0 THEN sti.qty_change ELSE 0 END), 0) AS total_in, COALESCE(SUM(CASE WHEN sti.qty_change < 0 THEN ABS(sti.qty_change) ELSE 0 END), 0) AS total_out')
            ->join('stock_transactions st', 'st.tenant_id = sti.tenant_id AND st.id = sti.transaction_id')
            ->join('products p', 'p.tenant_id = sti.tenant_id AND p.id = sti.product_id')
            ->join('units u', 'u.tenant_id = p.tenant_id AND u.id = p.unit_id')
            ->where('sti.tenant_id', $tid)
            ->whereIn('st.warehouse_id', $warehouseIds);

        if ($dateFrom !== null && $dateFrom !== '') {
            $builder->where('st.transaction_date >=', $dateFrom);
        }
        if ($dateTo !== null && $dateTo !== '') {
            $builder->where('st.transaction_date <=', $dateTo);
        }

        return $builder->groupBy('p.id, p.sku, p.name, u.name, u.allow_decimal')
            ->orderBy('p.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * 4. Low stock & out-of-stock report.
     *
     * @return list<array<string, mixed>>
     */
    public function lowStock(int $userId, ?int $warehouseId = null, ?int $tenantId = null): array
    {
        $all = $this->currentStock($userId, $warehouseId, '', $tenantId);

        return array_values(array_filter(
            $all,
            static fn (array $r): bool => in_array($r['stock_status'], ['low', 'out'], true)
        ));
    }

    /**
     * @param list<string>       $headers
     * @param list<list<string>> $rows
     */
    public function toCsv(array $headers, array $rows): string
    {
        $fp = fopen('php://temp', 'r+');
        fputcsv($fp, $headers);
        foreach ($rows as $row) {
            $safeRow = array_map([$this, 'escapeCsvCell'], $row);
            fputcsv($fp, $safeRow);
        }
        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        return $csv;
    }

    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '@'], true)) {
            return "'" . $value;
        }
        if ($value !== '' && $value[0] === '-' && ! is_numeric($value)) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * @return list<int>
     */
    private function resolveFilteredWarehouseIds(int $userId, ?int $warehouseId, int $tenantId): array
    {
        $accessible = $this->permissions->getAccessibleWarehouseIds($userId, $tenantId);
        if ($warehouseId !== null && $warehouseId > 0) {
            return in_array($warehouseId, $accessible, true) ? [$warehouseId] : [];
        }

        return $accessible;
    }
}
