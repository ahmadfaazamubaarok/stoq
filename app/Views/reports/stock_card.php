<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc($title) ?></h1>
    <?php if ($card['product'] !== null): ?>
        <a href="/reports/stock-card?<?= esc(http_build_query(['warehouse_id' => $warehouseId, 'product_id' => $productId, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'export' => 'csv'])) ?>" class="btn btn-outline">Ekspor CSV</a>
    <?php endif; ?>
</div>

<?= $this->include('reports/_nav') ?>

<form method="get" action="/reports/stock-card" class="filter-bar">
    <select name="warehouse_id" class="form-input" required aria-label="Gudang">
        <option value="">Pilih Gudang...</option>
        <?php foreach ($warehouses as $w): ?>
            <option value="<?= (int) $w['id'] ?>" <?= (int) $warehouseId === (int) $w['id'] ? 'selected' : '' ?>><?= esc($w['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="product_id" class="form-input" required aria-label="Produk">
        <option value="">Pilih Produk...</option>
        <?php foreach ($products as $p): ?>
            <option value="<?= (int) $p['id'] ?>" <?= (int) $productId === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['sku'] . ' — ' . $p['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <input type="date" name="date_from" value="<?= esc($dateFrom) ?>" class="form-input" style="min-width:150px;" aria-label="Dari tanggal">
    <input type="date" name="date_to" value="<?= esc($dateTo) ?>" class="form-input" style="min-width:150px;" aria-label="Sampai tanggal">

    <button type="submit" class="btn btn-primary">Tampilkan</button>
</form>

<?php if ($card['product'] === null): ?>
    <div class="card"><p style="margin:0;color:var(--color-ink-muted);">Pilih gudang dan produk untuk melihat kartu stok.</p></div>
<?php else: ?>
    <?php $dec = (int) $card['product']['allow_decimal'] === 1 ? 3 : 0; ?>
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-label">Saldo Awal</div>
            <div class="kpi-value"><?= esc(format_id_number($card['opening_balance'], $dec)) ?></div>
            <div class="kpi-meta"><?= esc($card['product']['unit_name']) ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Total Masuk</div>
            <div class="kpi-value"><?= esc(format_id_number($card['total_in'], $dec)) ?></div>
            <div class="kpi-meta"><?= esc($card['product']['unit_name']) ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Total Keluar</div>
            <div class="kpi-value"><?= esc(format_id_number($card['total_out'], $dec)) ?></div>
            <div class="kpi-meta"><?= esc($card['product']['unit_name']) ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Saldo Akhir</div>
            <div class="kpi-value"><?= esc(format_id_number($card['closing_balance'], $dec)) ?></div>
            <div class="kpi-meta"><?= esc($card['product']['unit_name']) ?></div>
        </div>
    </div>

    <div class="table-wrap">
        <?php if ($card['movements'] === []): ?>
            <div class="empty-state">Tidak ada pergerakan stok pada rentang tanggal ini.</div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Tipe</th>
                        <th class="num">Sebelum</th>
                        <th class="num">Perubahan</th>
                        <th class="num">Sesudah</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($card['movements'] as $m): ?>
                        <?php $chg = (float) $m['qty_change']; ?>
                        <tr>
                            <td><?= esc($m['transaction_date']) ?></td>
                            <td class="mono"><a href="/transactions/<?= (int) $m['transaction_id'] ?>"><?= esc($m['transaction_no']) ?></a></td>
                            <td><?= esc(strtoupper((string) $m['type'])) ?></td>
                            <td class="num"><?= esc(format_id_number($m['qty_before'], $dec)) ?></td>
                            <td class="num"><?= esc(($chg > 0 ? '+' : '') . format_id_number($chg, $dec)) ?></td>
                            <td class="num"><strong><?= esc(format_id_number($m['qty_after'], $dec)) ?></strong></td>
                            <td><?= esc($m['notes'] ?? $m['line_notes'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
