<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title">Dashboard Platform</h1>
    <a href="/admin/tenants/new" class="btn btn-primary">+ Buat Tenant</a>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total Tenant</div>
        <div class="kpi-value"><?= esc((string) $stats['total_tenants']) ?></div>
        <div class="kpi-meta">
            Aktif: <?= esc((string) $stats['active_tenants']) ?> ·
            Ditangguhkan: <?= esc((string) $stats['suspended_tenants']) ?>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Total User Tenant</div>
        <div class="kpi-value"><?= esc((string) $stats['total_users']) ?></div>
        <div class="kpi-meta">Owner &amp; Admin Gudang</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Total Gudang</div>
        <div class="kpi-value"><?= esc((string) $stats['total_warehouses']) ?></div>
        <div class="kpi-meta">Agregat seluruh tenant</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Total Produk</div>
        <div class="kpi-value"><?= esc((string) $stats['total_products']) ?></div>
        <div class="kpi-meta">Agregat katalog aktif</div>
    </div>
</div>

<div class="card">
    <p style="margin:0 0 var(--space-md);font-weight:600;">Ringkasan Akses Platform</p>
    <p style="margin:0 0 var(--space-lg);color:var(--color-ink-muted);font-size:14px;">
        Super Admin mengelola tenant, paket, batas penggunaan, dan status akun tanpa mengakses data inventori tenant.
    </p>
    <a href="/admin/tenants" class="btn btn-outline">Kelola Daftar Tenant</a>
</div>
<?= $this->endSection() ?>
