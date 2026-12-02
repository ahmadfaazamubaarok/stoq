<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Catalog.productsTitle')) ?></h1>
    <a href="/products/new" class="btn btn-primary">+ Tambah Produk</a>
</div>

<form method="get" action="/products" class="filter-bar">
    <input type="search" name="q" value="<?= esc($search) ?>" class="form-input" placeholder="Cari nama, SKU, atau barcode..." aria-label="Cari produk">

    <select name="category_id" class="form-input" aria-label="Filter kategori">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= esc($cat['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="archive" class="form-input" aria-label="Filter arsip">
        <option value="active" <?= $archive === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="archived" <?= $archive === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
        <option value="all" <?= $archive === 'all' ? 'selected' : '' ?>>Semua</option>
    </select>

    <select name="sort" class="form-input" aria-label="Urutkan">
        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama A-Z</option>
        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Nama Z-A</option>
        <option value="sku_asc" <?= $sort === 'sku_asc' ? 'selected' : '' ?>>SKU A-Z</option>
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if ($search !== '' || $categoryId > 0 || $archive !== 'active'): ?>
        <a href="/products" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($products === []): ?>
        <div class="empty-state">
            <p style="margin:0 0 var(--space-md);">Belum ada produk pada filter ini.</p>
            <a href="/products/new" class="btn btn-primary">+ Tambah Produk</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="num">Min. Stok Default</th>
                    <th>Status</th>
                    <th class="num"><?= esc(lang('App.actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <?php $dec = (int) $p['allow_decimal'] === 1 ? 3 : 0; ?>
                    <tr>
                        <td class="mono"><?= esc($p['sku']) ?></td>
                        <td><strong><?= esc($p['name']) ?></strong></td>
                        <td><?= esc($p['category_name'] ?? '—') ?></td>
                        <td><?= esc($p['unit_name']) ?></td>
                        <td class="num"><?= esc(format_id_number($p['default_min_stock'], $dec)) ?></td>
                        <td>
                            <?php if ($p['archived_at'] !== null): ?>
                                <span class="badge badge-inactive">○ Diarsipkan</span>
                            <?php else: ?>
                                <span class="badge badge-active">● Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">
                            <a href="/products/<?= (int) $p['id'] ?>" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">
                                <?= esc(lang('App.detail')) ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php if ($pager !== null): ?>
    <?= $pager->links() ?>
<?php endif; ?>
<?= $this->endSection() ?>
