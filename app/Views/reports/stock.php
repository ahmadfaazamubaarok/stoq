<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc($title) ?></h1>
    <a href="/reports/stock?<?= esc(http_build_query(['warehouse_id' => $warehouseId, 'status' => $status, 'export' => 'csv'])) ?>" class="btn btn-outline">Ekspor CSV</a>
</div>

<?= $this->include('reports/_nav') ?>

<form method="get" action="/reports/stock" class="filter-bar">
    <select name="warehouse_id" class="form-input" aria-label="Gudang">
        <option value="">Semua Gudang</option>
        <?php foreach ($warehouses as $w): ?>
            <option value="<?= (int) $w['id'] ?>" <?= (int) $warehouseId === (int) $w['id'] ? 'selected' : '' ?>><?= esc($w['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="status" class="form-input" aria-label="Status">
        <option value="">Semua Status</option>
        <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Tersedia</option>
        <option value="low" <?= $status === 'low' ? 'selected' : '' ?>>Menipis</option>
        <option value="out" <?= $status === 'out' ? 'selected' : '' ?>>Habis</option>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
</form>

<div class="table-wrap">
    <?php if ($rows === []): ?>
        <div class="empty-state">Tidak ada data stok yang sesuai filter.</div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Gudang</th>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th class="num">Stok</th>
                    <th class="num">Min. Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php
                    $dec = (int) $r['allow_decimal'] === 1 ? 3 : 0;
                    $badge = match ($r['stock_status']) {
                        'available' => ['badge-active', '● Tersedia'],
                        'low'       => ['badge-inactive', '▲ Menipis'],
                        default     => ['badge-suspended', '× Habis'],
                    };
                    ?>
                    <tr>
                        <td><?= esc($r['warehouse_name']) ?></td>
                        <td class="mono"><?= esc($r['sku']) ?></td>
                        <td><strong><?= esc($r['product_name']) ?></strong></td>
                        <td class="num"><?= esc(format_id_number($r['quantity'], $dec)) ?></td>
                        <td class="num"><?= esc(format_id_number($r['min_stock'], $dec)) ?></td>
                        <td><?= esc($r['unit_name']) ?></td>
                        <td><span class="badge <?= $badge[0] ?>"><?= esc($badge[1]) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
