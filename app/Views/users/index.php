<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Users.title')) ?></h1>
    <a href="/users/new" class="btn btn-primary">+ Tambah Admin Gudang</a>
</div>

<form method="get" action="/users" class="filter-bar">
    <input type="search" name="q" value="<?= esc($search) ?>" class="form-input" placeholder="Cari nama atau email..." aria-label="Cari admin gudang">

    <select name="status" class="form-input" aria-label="Filter status">
        <option value=""><?= esc(lang('App.all')) ?> Status</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if ($search !== '' || $status !== ''): ?>
        <a href="/users" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($users === []): ?>
        <div class="empty-state">
            <p style="margin:0 0 var(--space-md);"><?= esc(lang('Users.emptyList')) ?></p>
            <a href="/users/new" class="btn btn-primary">+ Tambah Admin Gudang</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Gudang Ditugaskan</th>
                    <th class="num">Permission</th>
                    <th>Status</th>
                    <th class="num"><?= esc(lang('App.actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <?php
                    $uid        = (int) $u['id'];
                    $whNames    = $warehousesByUser[$uid] ?? [];
                    $permCount  = count($permsByUser[$uid] ?? []);
                    ?>
                    <tr>
                        <td><strong><?= esc($u['name']) ?></strong></td>
                        <td class="mono"><?= esc($u['email']) ?></td>
                        <td><?= $whNames !== [] ? esc(implode(', ', $whNames)) : '—' ?></td>
                        <td class="num"><?= esc((string) $permCount) ?></td>
                        <td>
                            <?php if ((int) $u['is_active'] === 1): ?>
                                <span class="badge badge-active">● Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-inactive">○ Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">
                            <a href="/users/<?= $uid ?>" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">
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
