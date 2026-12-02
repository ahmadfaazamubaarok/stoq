<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Catalog.categoriesTitle')) ?></h1>
</div>

<div class="detail-grid" style="grid-template-columns: 320px 1fr;">
    <div class="card" style="align-self:start;">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Tambah Kategori</h2>
        <form method="post" action="/categories">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="name">Nama Kategori</label>
                <input class="form-input" type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" required>
                <?php if (! empty($errors['name'])): ?>
                    <div class="field-error"><?= esc($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= esc(lang('App.save')) ?></button>
        </form>
    </div>

    <div>
        <form method="get" action="/categories" class="filter-bar">
            <select name="archive" class="form-input" aria-label="Filter arsip">
                <option value="active" <?= $archive === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="archived" <?= $archive === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                <option value="all" <?= $archive === 'all' ? 'selected' : '' ?>>Semua</option>
            </select>
            <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
        </form>

        <div class="table-wrap">
            <?php if ($categories === []): ?>
                <div class="empty-state">Belum ada kategori pada filter ini.</div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Status</th>
                            <th class="num"><?= esc(lang('App.actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><strong><?= esc($cat['name']) ?></strong></td>
                                <td>
                                    <?php if ($cat['archived_at'] !== null): ?>
                                        <span class="badge badge-inactive">○ Diarsipkan</span>
                                    <?php else: ?>
                                        <span class="badge badge-active">● Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="num" style="display:flex;justify-content:flex-end;gap:var(--space-xs);">
                                    <a href="/categories/<?= (int) $cat['id'] ?>/edit" class="btn btn-outline" style="min-height:34px;padding:4px 10px;"><?= esc(lang('App.edit')) ?></a>
                                    <?php if ($cat['archived_at'] === null): ?>
                                        <form method="post" action="/categories/<?= (int) $cat['id'] ?>/archive" onsubmit="return confirm('Arsipkan kategori ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger" style="min-height:34px;padding:4px 10px;">Arsip</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" action="/categories/<?= (int) $cat['id'] ?>/restore">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">Aktifkan</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
