<?php

namespace App\Libraries;

use Config\Database;

class TenantDashboardService
{
    private PermissionService $permissions;

    public function __construct(?PermissionService $permissions = null)
    {
        $this->permissions = $permissions ?? new PermissionService();
    }

    /**
     * @return array{
     *     warehouse_count: int,
     *     active_product_count: int,
     *     total_quantity: string,
     *     low_stock_count: int,
     *     out_of_stock_count: int,
     *     low_stock_items: list<array<string, mixed>>,
     *     recent_transactions: list<array<string, mixed>>,
     *     warehouse_summaries: list<array<string, mixed>>
     * }
     */
    public function getDashboard(int $userId, ?int $tenantId = null): array
    {
        $tid          = $tenantId ?? (int) TenantContext::id();
        $db           = Database::connect();
        $warehouses   = $this->permissions->getAccessibleWarehouses($userId, $tid);
        $warehouseIds = array_map(static fn (array $w): int => (int) $w['id'], $warehouses);

        $activeProductCount = (int) $db->table('products')
            ->where('tenant_id', $tid)
            ->where('archived_at IS NULL', null, false)
            ->countAllResults();

        if ($warehouseIds === []) {
            return [
                'warehouse_count'      => 0,
                'active_product_count' => $activeProductCount,
                'total_quantity'       => '0.000',
                'low_stock_count'      => 0,
                'out_of_stock_count'   => 0,
                'low_stock_items'      => [],
                'recent_transactions'  => [],
                'warehouse_summaries'  => [],
            ];
        }

        $stockRows = $db->table('warehouse_stocks ws')
            ->select('ws.warehouse_id, ws.product_id, ws.quantity, ws.min_stock, w.name AS warehouse_name, w.code AS warehouse_code, p.sku, p.name AS product_name, u.name AS unit_name, u.allow_decimal')
            ->join('warehouses w', 'w.tenant_id = ws.tenant_id AND w.id = ws.warehouse_id')
            ->join('products p', 'p.tenant_id = ws.tenant_id AND p.id = ws.product_id')
            ->join('units u', 'u.tenant_id = p.tenant_id AND u.id = p.unit_id')
            ->where('ws.tenant_id', $tid)
            ->whereIn('ws.warehouse_id', $warehouseIds)
            ->where('p.archived_at IS NULL', null, false)
            ->orderBy('ws.quantity', 'ASC')
            ->get()
            ->getResultArray();

        $totalMilli    = 0;
        $lowCount      = 0;
        $outCount      = 0;
        $lowItems      = [];
        $whAgg         = [];

        foreach ($warehouses as $w) {
            $whAgg[(int) $w['id']] = [
                'id'            => (int) $w['id'],
                'code'          => $w['code'],
                'name'          => $w['name'],
                'item_count'    => 0,
                'total_milli'   => 0,
                'alert_count'   => 0,
            ];
        }

        foreach ($stockRows as $row) {
            $wid    = (int) $row['warehouse_id'];
            $milli  = (int) round((float) $row['quantity'] * 1000);
            $status = InventoryService::stockStatus((float) $row['quantity'], (float) $row['min_stock']);

            $totalMilli += $milli;
            if ($status === 'out') {
                $outCount++;
            } elseif ($status === 'low') {
                $lowCount++;
            }

            if (in_array($status, ['low', 'out'], true) && count($lowItems) < 10) {
                $row['stock_status'] = $status;
                $lowItems[]          = $row;
            }

            if (isset($whAgg[$wid])) {
                $whAgg[$wid]['item_count']++;
                $whAgg[$wid]['total_milli'] += $milli;
                if ($status !== 'available') {
                    $whAgg[$wid]['alert_count']++;
                }
            }
        }

        $warehouseSummaries = array_values(array_map(static function (array $agg): array {
            $agg['total_quantity'] = number_format($agg['total_milli'] / 1000, 3, '.', '');
            unset($agg['total_milli']);
            return $agg;
        }, $whAgg));

        $recentTransactions = $db->table('stock_transactions st')
            ->select('st.*, w.name AS warehouse_name, u.name AS creator_name')
            ->join('warehouses w', 'w.tenant_id = st.tenant_id AND w.id = st.warehouse_id')
            ->join('users u', 'u.tenant_id = st.tenant_id AND u.id = st.created_by')
            ->where('st.tenant_id', $tid)
            ->whereIn('st.warehouse_id', $warehouseIds)
            ->orderBy('st.id', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return [
            'warehouse_count'      => count($warehouses),
            'active_product_count' => $activeProductCount,
            'total_quantity'       => number_format($totalMilli / 1000, 3, '.', ''),
            'low_stock_count'      => $lowCount,
            'out_of_stock_count'   => $outCount,
            'low_stock_items'      => $lowItems,
            'recent_transactions'  => $recentTransactions,
            'warehouse_summaries'  => $warehouseSummaries,
        ];
    }

    /**
     * Computes live onboarding quest progress for tenant Owner from database state.
     *
     * @return array{
     *     completed_count: int,
     *     total_count: int,
     *     percent: int,
     *     all_done: bool,
     *     steps: list<array{key: string, title: string, description: string, url: string, cta: string, done: bool}>
     * }
     */
    public function getOnboardingQuest(?int $tenantId = null): array
    {
        $tid = $tenantId ?? (int) TenantContext::id();
        $db  = Database::connect();

        $hasWarehouse = $db->table('warehouses')
            ->where('tenant_id', $tid)
            ->where('archived_at IS NULL', null, false)
            ->countAllResults() > 0;

        $hasProduct = $db->table('products')
            ->where('tenant_id', $tid)
            ->where('archived_at IS NULL', null, false)
            ->countAllResults() > 0;

        $hasStockIn = $db->table('stock_transactions')
            ->where('tenant_id', $tid)
            ->where('type', 'in')
            ->countAllResults() > 0;

        $hasStockOutOrAdj = $db->table('stock_transactions')
            ->where('tenant_id', $tid)
            ->whereIn('type', ['out', 'adjustment'])
            ->countAllResults() > 0;

        $hasTeam = $db->table('users')
            ->where('tenant_id', $tid)
            ->where('role', 'warehouse_admin')
            ->countAllResults() > 0;

        $steps = [
            [
                'key'         => 'warehouse',
                'title'       => 'Buat Gudang Pertama',
                'description' => 'Tambahkan minimal 1 lokasi gudang atau toko tempat barang disimpan.',
                'url'         => '/warehouses/new',
                'cta'         => 'Buat Gudang',
                'done'        => $hasWarehouse,
            ],
            [
                'key'         => 'product',
                'title'       => 'Daftarkan Produk Pertama',
                'description' => 'Buat minimal 1 produk lengkap dengan SKU, satuan, dan minimum stok.',
                'url'         => '/products/new',
                'cta'         => 'Tambah Produk',
                'done'        => $hasProduct,
            ],
            [
                'key'         => 'stock_in',
                'title'       => 'Catat Stok Masuk Awal',
                'description' => 'Masukkan saldo awal barang ke gudang lewat transaksi Stok Masuk.',
                'url'         => '/transactions/in/new',
                'cta'         => 'Stok Masuk',
                'done'        => $hasStockIn,
            ],
            [
                'key'         => 'stock_out',
                'title'       => 'Catat Stok Keluar atau Opname',
                'description' => 'Uji pencatatan barang keluar atau stok opname untuk melihat riwayat ledger.',
                'url'         => '/transactions/out/new',
                'cta'         => 'Stok Keluar',
                'done'        => $hasStockOutOrAdj,
            ],
            [
                'key'         => 'team',
                'title'       => 'Undang Admin Gudang',
                'description' => 'Buat akun Admin Gudang dan atur gudang serta permission yang diizinkan.',
                'url'         => '/users/new',
                'cta'         => 'Tambah Admin',
                'done'        => $hasTeam,
            ],
        ];

        $completed = count(array_filter($steps, static fn (array $s): bool => $s['done']));
        $total     = count($steps);

        return [
            'completed_count' => $completed,
            'total_count'     => $total,
            'percent'         => (int) round(($completed / $total) * 100),
            'all_done'        => $completed === $total,
            'steps'           => $steps,
        ];
    }
}
