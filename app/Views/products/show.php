<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php $dec = (int) $product['allow_decimal'] === 1 ? 3 : 0; ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($product['name']) ?></h1>
        <div class="mono" style="color:var(--color-ink-muted);margin-top:4px;">SKU: <?= esc($product['sku']) ?></div>
    </div>
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <a href="/products/<?= (int) $product['id'] ?>/edit" class="btn btn-outline"><?= esc(lang('App.edit')) ?></a>
        <?php if ($product['archived_at'] === null): ?>
            <form method="post" action="/products/<?= (int) $product['id'] ?>/archive" onsubmit="return confirm('Arsipkan produk ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger">Arsipkan</button>
            </form>
        <?php else: ?>
            <form method="post" action="/products/<?= (int) $product['id'] ?>/restore">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-primary">Aktifkan Kembali</button>
            </form>
        <?php endif; ?>
        <a href="/products" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
    </div>
</div>

<div class="detail-grid">
    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Informasi Produk</h2>
        <div class="dl-row">
            <span class="dl-label">Status</span>
            <span class="dl-value">
                <?php if ($product['archived_at'] !== null): ?>
                    <span class="badge badge-inactive">○ Diarsipkan</span>
                <?php else: ?>
                    <span class="badge badge-active">● Aktif</span>
                <?php endif; ?>
            </span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Barcode</span>
            <span class="dl-value mono"><?= esc($product['barcode'] ?? '—') ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Kategori</span>
            <span class="dl-value"><?= esc($product['category_name'] ?? '—') ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Satuan</span>
            <span class="dl-value"><?= esc($product['unit_name']) ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Min. Stok Default</span>
            <span class="dl-value"><?= esc(format_id_number($product['default_min_stock'], $dec)) ?> <?= esc($product['unit_name']) ?></span>
        </div>
    </div>

    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Total Stok Semua Gudang</h2>
        <div class="kpi-value" style="margin-bottom:var(--space-sm);">
            <?= esc(format_id_number($totalStock, $dec)) ?> <span style="font-size:16px;font-weight:500;"><?= esc($product['unit_name']) ?></span>
        </div>
        <?php if (! empty($product['description'])): ?>
            <p style="margin:0;color:var(--color-ink-muted);font-size:14px;"><?= esc($product['description']) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="table-wrap">
    <?php if ($stocks === []): ?>
        <div class="empty-state">Belum ada stok tercatat di gudang mana pun.</div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Gudang</th>
                    <th class="num">Stok</th>
                    <th class="num">Min. Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stocks as $st): ?>
                    <tr>
                        <td class="mono"><?= esc($st['warehouse_code']) ?></td>
                        <td><a href="/warehouses/<?= (int) $st['warehouse_id'] ?>"><?= esc($st['warehouse_name']) ?></a></td>
                        <td class="num"><?= esc(format_id_number($st['quantity'], $dec)) ?> <?= esc($product['unit_name']) ?></td>
                        <td class="num"><?= esc(format_id_number($st['min_stock'], $dec)) ?> <?= esc($product['unit_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
