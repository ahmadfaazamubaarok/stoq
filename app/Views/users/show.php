<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php $tempPassword = session()->getFlashdata('temp_password'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($user['name']) ?></h1>
        <div class="mono" style="color:var(--color-ink-muted);margin-top:4px;"><?= esc($user['email']) ?></div>
    </div>
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <a href="/users/<?= (int) $user['id'] ?>/edit" class="btn btn-outline"><?= esc(lang('App.edit')) ?></a>
        <a href="/users" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
    </div>
</div>

<?php if (! empty($tempPassword)): ?>
    <div class="alert alert-warning" role="status">
        <div style="font-weight:600;margin-bottom:4px;">Password Sementara Admin Gudang:</div>
        <code class="mono" style="font-size:16px;font-weight:700;background:#fff;padding:4px 8px;border-radius:4px;border:1px solid var(--color-warning-border);"><?= esc((string) $tempPassword) ?></code>
    </div>
<?php endif; ?>

<div class="detail-grid">
    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Informasi Akun</h2>
        <div class="dl-row">
            <span class="dl-label">Status</span>
            <span class="dl-value">
                <?php if ((int) $user['is_active'] === 1): ?>
                    <span class="badge badge-active">● Aktif</span>
                <?php else: ?>
                    <span class="badge badge-inactive">○ Nonaktif</span>
                <?php endif; ?>
            </span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Wajib Ganti Password</span>
            <span class="dl-value"><?= (int) $user['must_change_password'] === 1 ? 'Ya' : 'Tidak' ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label">Login Terakhir</span>
            <span class="dl-value"><?= esc(format_wib($user['last_login_at'] ?? null)) ?></span>
        </div>
    </div>

    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Gudang &amp; Hak Akses</h2>
        <p style="margin:0 0 var(--space-xs);font-size:13px;color:var(--color-ink-muted);">Gudang Ditugaskan:</p>
        <?php if ($warehouses === []): ?>
            <p style="margin:0 0 var(--space-md);font-size:14px;">Belum ada gudang ditugaskan.</p>
        <?php else: ?>
            <p style="margin:0 0 var(--space-md);font-size:14px;font-weight:500;">
                <?= esc(implode(', ', array_map(static fn (array $w): string => $w['name'], $warehouses))) ?>
            </p>
        <?php endif; ?>

        <p style="margin:0 0 var(--space-xs);font-size:13px;color:var(--color-ink-muted);">Permission:</p>
        <?php if ($permissions === []): ?>
            <p style="margin:0;font-size:14px;">Tidak ada permission.</p>
        <?php else: ?>
            <div style="display:flex;flex-wrap:wrap;gap:var(--space-xs);">
                <?php foreach ($permissions as $perm): ?>
                    <span class="badge badge-active">✓ <?= esc($permissionLabels[$perm] ?? $perm) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h2 style="margin:0 0 var(--space-md);font-size:18px;">Kontrol Akun</h2>
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <?php if ((int) $user['is_active'] === 1): ?>
            <form method="post" action="/users/<?= (int) $user['id'] ?>/status" onsubmit="return confirm('Nonaktifkan akun admin gudang ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="is_active" value="0">
                <button type="submit" class="btn btn-danger">Nonaktifkan Akun</button>
            </form>
        <?php else: ?>
            <form method="post" action="/users/<?= (int) $user['id'] ?>/status">
                <?= csrf_field() ?>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="btn btn-primary">Aktifkan Akun</button>
            </form>
        <?php endif; ?>

        <form method="post" action="/users/<?= (int) $user['id'] ?>/reset-password" onsubmit="return confirm('Reset password akun ini?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline">Reset Password</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
