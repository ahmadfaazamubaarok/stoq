<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<?php
$st = (string) $tenant['status'];
$badgeClass = match ($st) {
    'active'    => 'badge-active',
    'suspended' => 'badge-suspended',
    default     => 'badge-inactive',
};
$badgeLabel = match ($st) {
    'active'    => '● ' . lang('Tenant.statusActive'),
    'suspended' => '▲ ' . lang('Tenant.statusSuspended'),
    default     => '○ ' . lang('Tenant.statusInactive'),
};
$tempPassword = session()->getFlashdata('temp_password');
?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($tenant['name']) ?></h1>
        <div class="mono" style="color:var(--color-ink-muted);margin-top:4px;">
            <?= esc($tenant['subdomain'] . '.' . $baseDomain) ?>
        </div>
    </div>
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <a href="/admin/tenants/<?= (int) $tenant['id'] ?>/edit" class="btn btn-outline"><?= esc(lang('App.edit')) ?></a>
        <a href="/admin/tenants" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
    </div>
</div>

<?php if (! empty($tempPassword)): ?>
    <div class="alert alert-warning" role="status">
        <div style="font-weight:600;margin-bottom:4px;">Password Sementara Owner:</div>
        <code class="mono" style="font-size:16px;font-weight:700;background:#fff;padding:4px 8px;border-radius:4px;border:1px solid var(--color-warning-border);"><?= esc((string) $tempPassword) ?></code>
    </div>
<?php endif; ?>

<div class="kpi-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
    <div class="kpi-card">
        <div class="kpi-label">Jumlah User</div>
        <div class="kpi-value"><?= esc((string) $stats['users']) ?></div>
        <div class="kpi-meta">Maks: <?= $tenant['max_users'] !== null ? esc((string) $tenant['max_users']) : 'Tanpa batas' ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Jumlah Gudang</div>
        <div class="kpi-value"><?= esc((string) $stats['warehouses']) ?></div>
        <div class="kpi-meta">Maks: <?= $tenant['max_warehouses'] !== null ? esc((string) $tenant['max_warehouses']) : 'Tanpa batas' ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Jumlah Produk</div>
        <div class="kpi-value"><?= esc((string) $stats['products']) ?></div>
        <div class="kpi-meta">Maks: <?= $tenant['max_products'] !== null ? esc((string) $tenant['max_products']) : 'Tanpa batas' ?></div>
    </div>
</div>

<div class="detail-grid">
    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;">Informasi Tenant</h2>
        <div class="dl-row">
            <span class="dl-label"><?= esc(lang('Tenant.status')) ?></span>
            <span class="dl-value"><span class="badge <?= $badgeClass ?>"><?= esc($badgeLabel) ?></span></span>
        </div>
        <div class="dl-row">
            <span class="dl-label"><?= esc(lang('Tenant.plan')) ?></span>
            <span class="dl-value"><?= esc(ucfirst((string) $tenant['plan'])) ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label"><?= esc(lang('Tenant.trialEndsAt')) ?></span>
            <span class="dl-value"><?= esc(format_wib($tenant['trial_ends_at'] ?? null)) ?></span>
        </div>
        <div class="dl-row">
            <span class="dl-label"><?= esc(lang('App.createdAt')) ?></span>
            <span class="dl-value"><?= esc(format_wib($tenant['created_at'] ?? null)) ?></span>
        </div>
    </div>

    <div class="card">
        <h2 style="margin:0 0 var(--space-md);font-size:18px;"><?= esc(lang('Tenant.ownerSection')) ?></h2>
        <?php if ($owner !== null): ?>
            <div class="dl-row">
                <span class="dl-label"><?= esc(lang('Tenant.ownerName')) ?></span>
                <span class="dl-value"><?= esc($owner['name']) ?></span>
            </div>
            <div class="dl-row">
                <span class="dl-label"><?= esc(lang('Tenant.ownerEmail')) ?></span>
                <span class="dl-value mono"><?= esc($owner['email']) ?></span>
            </div>
            <div class="dl-row">
                <span class="dl-label">Wajib Ganti Password</span>
                <span class="dl-value"><?= (int) $owner['must_change_password'] === 1 ? 'Ya' : 'Tidak' ?></span>
            </div>
            <div class="dl-row">
                <span class="dl-label">Login Terakhir</span>
                <span class="dl-value"><?= esc(format_wib($owner['last_login_at'] ?? null)) ?></span>
            </div>
        <?php else: ?>
            <p style="margin:0;color:var(--color-ink-muted);">Data Owner tidak tersedia.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h2 style="margin:0 0 var(--space-md);font-size:18px;">Kontrol Status &amp; Keamanan</h2>
    <div style="display:flex;gap:var(--space-sm);flex-wrap:wrap;">
        <?php if ($st !== 'active'): ?>
            <form method="post" action="/admin/tenants/<?= (int) $tenant['id'] ?>/status" onsubmit="return confirm('Aktifkan kembali tenant ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="active">
                <button type="submit" class="btn btn-primary">Aktifkan Tenant</button>
            </form>
        <?php endif; ?>

        <?php if ($st !== 'suspended'): ?>
            <form method="post" action="/admin/tenants/<?= (int) $tenant['id'] ?>/status" onsubmit="return confirm('Tangguhkan tenant ini? Semua user tenant tidak akan bisa login.');">
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="suspended">
                <button type="submit" class="btn btn-danger">Tangguhkan Tenant</button>
            </form>
        <?php endif; ?>

        <?php if ($st !== 'inactive'): ?>
            <form method="post" action="/admin/tenants/<?= (int) $tenant['id'] ?>/status" onsubmit="return confirm('Nonaktifkan tenant ini?');">
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="inactive">
                <button type="submit" class="btn btn-outline">Nonaktifkan</button>
            </form>
        <?php endif; ?>

        <form method="post" action="/admin/tenants/<?= (int) $tenant['id'] ?>/reset-owner-password" onsubmit="return confirm('Reset password Owner dan buat password sementara baru?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline">Reset Password Owner</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
