<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc($title) ?></h1>
    <a href="/reports/movements?<?= esc(http_build_query(['warehouse_id' => $warehouseId, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'export' => 'csv'])) ?>" class="btn btn-outline">Ekspor CSV</a>
</div>

<?= $this->include('reports/_nav') ?>

<form method="get" action="/reports/movements" class="filter-bar">
    <select name="warehouse_id" class="form-input" aria-label="Gudang">
        <option value="">Semua Gudang</option>
        <?php foreach ($warehouses as $w): ?>
            <option value="<?= (int) $w['id'] ?>" <?= (int) $warehouseId === (int) $w['id'] ? 'selected' : '' ?>><?= esc($w['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <input type="date" name="date_from" value="<?= esc($dateFrom) ?>" class="form-input" style="min-width:150px;" aria-label="Dari tanggal">
    <input type="date" name="date_to" value="<?= esc($dateTo) ?>" class="form-input" style="min-width:150px;" aria-label="Sampai tanggal">
    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
</form>

<div class="table-wrap">
    <?php if ($rows === []): ?>
        <div class="empty-state">Tidak ada pergerakan stok pada rentang filter ini.</div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th class="num">Total Masuk</th>
                    <th class="num">Total Keluar</th>
                    <th>Satuan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php $dec = (int) $r['allow_decimal'] === 1 ? 3 : 0; ?>
                    <tr>
                        <td class="mono"><?= esc($r['sku']) ?></td>
                        <td><strong><?= esc($r['product_name']) ?></strong></td>
                        <td class="num" style="color:var(--color-success-text);">+<?= esc(format_id_number($r['total_in'], $dec)) ?></td>
                        <td class="num" style="color:var(--color-danger-text);">-<?= esc(format_id_number($r['total_out'], $dec)) ?></td>
                        <td><?= esc($r['unit_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
