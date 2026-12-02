<?php

namespace App\Controllers;

use App\Libraries\PermissionService;
use App\Libraries\ReportService;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class ReportController extends BaseController
{
    public function stock(): string|ResponseInterface
    {
        helper('format');

        $userId      = (int) session()->get('auth_user_id');
        $warehouseId = (int) ($this->request->getGet('warehouse_id') ?? 0);
        $status      = (string) ($this->request->getGet('status') ?? '');
        $reportSvc   = new ReportService();
        $rows        = $reportSvc->currentStock($userId, $warehouseId > 0 ? $warehouseId : null, $status);

        if ($this->request->getGet('export') === 'csv') {
            $csvRows = array_map(static fn (array $r): array => [
                (string) $r['warehouse_code'],
                (string) $r['warehouse_name'],
                (string) $r['sku'],
                (string) $r['product_name'],
                (string) $r['quantity'],
                (string) $r['min_stock'],
                (string) $r['unit_name'],
                (string) $r['stock_status'],
            ], $rows);

            return $this->csvResponse('laporan-stok.csv', ['Kode Gudang', 'Gudang', 'SKU', 'Produk', 'Stok', 'Min Stok', 'Satuan', 'Status'], $csvRows);
        }

        return view('reports/stock', [
            'title'       => 'Laporan Stok Saat Ini',
            'rows'        => $rows,
            'warehouses'  => (new PermissionService())->getAccessibleWarehouses($userId),
            'warehouseId' => $warehouseId,
            'status'      => $status,
        ]);
    }

    public function stockCard(): string|ResponseInterface
    {
        helper('format');

        $userId      = (int) session()->get('auth_user_id');
        $warehouseId = (int) ($this->request->getGet('warehouse_id') ?? 0);
        $productId   = (int) ($this->request->getGet('product_id') ?? 0);
        $dateFrom    = (string) ($this->request->getGet('date_from') ?? '');
        $dateTo      = (string) ($this->request->getGet('date_to') ?? '');

        $reportSvc = new ReportService();
        $card      = $reportSvc->stockCard($userId, $warehouseId, $productId, $dateFrom, $dateTo);

        if ($this->request->getGet('export') === 'csv' && $card['product'] !== null) {
            $csvRows = array_map(static fn (array $m): array => [
                (string) $m['transaction_date'],
                (string) $m['transaction_no'],
                (string) $m['type'],
                (string) $m['qty_before'],
                (string) $m['qty_change'],
                (string) $m['qty_after'],
                (string) ($m['reference_no'] ?? ''),
                (string) ($m['notes'] ?? ''),
            ], $card['movements']);

            return $this->csvResponse('kartu-stok-' . $card['product']['sku'] . '.csv', ['Tanggal', 'No Transaksi', 'Tipe', 'Sebelum', 'Perubahan', 'Sesudah', 'Referensi', 'Catatan'], $csvRows);
        }

        return view('reports/stock_card', [
            'title'       => 'Laporan Kartu Stok',
            'card'        => $card,
            'warehouses'  => (new PermissionService())->getAccessibleWarehouses($userId),
            'products'    => (new ProductModel())->where('archived_at IS NULL', null, false)->orderBy('name', 'ASC')->findAll(),
            'warehouseId' => $warehouseId,
            'productId'   => $productId,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    public function movements(): string|ResponseInterface
    {
        helper('format');

        $userId      = (int) session()->get('auth_user_id');
        $warehouseId = (int) ($this->request->getGet('warehouse_id') ?? 0);
        $dateFrom    = (string) ($this->request->getGet('date_from') ?? '');
        $dateTo      = (string) ($this->request->getGet('date_to') ?? '');

        $reportSvc = new ReportService();
        $rows      = $reportSvc->movementSummary($userId, $warehouseId > 0 ? $warehouseId : null, $dateFrom, $dateTo);

        if ($this->request->getGet('export') === 'csv') {
            $csvRows = array_map(static fn (array $r): array => [
                (string) $r['sku'],
                (string) $r['product_name'],
                (string) $r['total_in'],
                (string) $r['total_out'],
                (string) $r['unit_name'],
            ], $rows);

            return $this->csvResponse('rekap-pergerakan-stok.csv', ['SKU', 'Produk', 'Total Masuk', 'Total Keluar', 'Satuan'], $csvRows);
        }

        return view('reports/movements', [
            'title'       => 'Rekap Pergerakan Stok',
            'rows'        => $rows,
            'warehouses'  => (new PermissionService())->getAccessibleWarehouses($userId),
            'warehouseId' => $warehouseId,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    public function lowStock(): string|ResponseInterface
    {
        helper('format');

        $userId      = (int) session()->get('auth_user_id');
        $warehouseId = (int) ($this->request->getGet('warehouse_id') ?? 0);
        $reportSvc   = new ReportService();
        $rows        = $reportSvc->lowStock($userId, $warehouseId > 0 ? $warehouseId : null);

        if ($this->request->getGet('export') === 'csv') {
            $csvRows = array_map(static fn (array $r): array => [
                (string) $r['warehouse_code'],
                (string) $r['warehouse_name'],
                (string) $r['sku'],
                (string) $r['product_name'],
                (string) $r['quantity'],
                (string) $r['min_stock'],
                (string) $r['unit_name'],
                (string) $r['stock_status'],
            ], $rows);

            return $this->csvResponse('laporan-stok-menipis.csv', ['Kode Gudang', 'Gudang', 'SKU', 'Produk', 'Stok', 'Min Stok', 'Satuan', 'Status'], $csvRows);
        }

        return view('reports/low_stock', [
            'title'       => 'Laporan Produk Menipis & Habis',
            'rows'        => $rows,
            'warehouses'  => (new PermissionService())->getAccessibleWarehouses($userId),
            'warehouseId' => $warehouseId,
        ]);
    }

    /**
     * @param list<string>       $headers
     * @param list<list<string>> $rows
     */
    private function csvResponse(string $filename, array $headers, array $rows): ResponseInterface
    {
        $csv = (new ReportService())->toCsv($headers, $rows);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }
}
