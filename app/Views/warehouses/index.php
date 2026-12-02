<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Catalog.warehousesTitle')) ?></h1>
    <a href="/warehouses/new" class="btn btn-primary">+ Tambah Gudang</a>
</div>

<form method="get" action="/warehouses" class="filter-bar">
    <input type="search" name="q" value="<?= esc($search) ?>" class="form-input" placeholder="Cari nama atau kode gudang..." aria-label="Cari gudang">

    <select name="archive" class="form-input" aria-label="Filter arsip">
        <option value="active" <?= $archive === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="archived" <?= $archive === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
        <option value="all" <?= $archive === 'all' ? 'selected' : '' ?>>Semua</option>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if ($search !== '' || $archive !== 'active'): ?>
        <a href="/warehouses" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($warehouses === []): ?>
        <div class="empty-state">
            <p style="margin:0 0 var(--space-md);">Belum ada gudang pada filter ini.</p>
            <a href="/warehouses/new" class="btn btn-primary">+ Tambah Gudang</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Gudang</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th class="num"><?= esc(lang('App.actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($warehouses as $w): ?>
                    <tr>
                        <td class="mono"><?= esc($w['code']) ?></td>
                        <td><strong><?= esc($w['name']) ?></strong></td>
                        <td><?= esc($w['phone'] ?? '—') ?></td>
                        <td>
                            <?php if ($w['archived_at'] !== null): ?>
                                <span class="badge badge-inactive">○ Diarsipkan</span>
                            <?php elseif ((int) $w['is_active'] === 1): ?>
                                <span class="badge badge-active">● Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-suspended">▲ Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">
                            <a href="/warehouses/<?= (int) $w['id'] ?>" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">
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
