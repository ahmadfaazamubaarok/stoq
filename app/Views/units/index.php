<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Catalog.unitsTitle')) ?></h1>
</div>

<div class="detail-grid" style="grid-template-columns: 320px 1fr;">
    <div class="card" style="align-self:start;">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Tambah Satuan</h2>
        <form method="post" action="/units">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="name">Nama Satuan</label>
                <input class="form-input" type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" placeholder="mis. dus, meter" required>
                <?php if (! empty($errors['name'])): ?>
                    <div class="field-error"><?= esc($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;">
                    <input type="checkbox" name="allow_decimal" value="1" <?= old('allow_decimal') ? 'checked' : '' ?>>
                    Izinkan angka desimal (mis. kg, liter)
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= esc(lang('App.save')) ?></button>
        </form>
    </div>

    <div>
        <form method="get" action="/units" class="filter-bar">
            <select name="archive" class="form-input" aria-label="Filter arsip">
                <option value="active" <?= $archive === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="archived" <?= $archive === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                <option value="all" <?= $archive === 'all' ? 'selected' : '' ?>>Semua</option>
            </select>
            <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
        </form>

        <div class="table-wrap">
            <?php if ($units === []): ?>
                <div class="empty-state">Belum ada satuan pada filter ini.</div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Satuan</th>
                            <th>Desimal</th>
                            <th>Status</th>
                            <th class="num"><?= esc(lang('App.actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($units as $u): ?>
                            <tr>
                                <td><strong><?= esc($u['name']) ?></strong></td>
                                <td><?= (int) $u['allow_decimal'] === 1 ? 'Ya' : 'Tidak' ?></td>
                                <td>
                                    <?php if ($u['archived_at'] !== null): ?>
                                        <span class="badge badge-inactive">○ Diarsipkan</span>
                                    <?php else: ?>
                                        <span class="badge badge-active">● Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="num" style="display:flex;justify-content:flex-end;gap:var(--space-xs);">
                                    <a href="/units/<?= (int) $u['id'] ?>/edit" class="btn btn-outline" style="min-height:34px;padding:4px 10px;"><?= esc(lang('App.edit')) ?></a>
                                    <?php if ($u['archived_at'] === null): ?>
                                        <form method="post" action="/units/<?= (int) $u['id'] ?>/archive" onsubmit="return confirm('Arsipkan satuan ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger" style="min-height:34px;padding:4px 10px;">Arsip</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" action="/units/<?= (int) $u['id'] ?>/restore">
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
