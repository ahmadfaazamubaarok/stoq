<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? lang('App.appName')) ?> — <?= esc(\App\Libraries\TenantContext::name()) ?></title>
    <link rel="stylesheet" href="/assets/css/stoq.css">
</head>
<body>
<?php
$role       = (string) session()->get('auth_role');
$userName   = (string) session()->get('auth_user_name');
$isPlatform = \App\Libraries\TenantContext::isPlatform();
$path       = trim(service('uri')->getPath(), '/');
?>
<div class="app-shell">
    <aside class="app-sidebar">
        <a href="<?= $isPlatform ? '/admin/dashboard' : '/dashboard' ?>" class="stoq-brand">
            STOQ
            <span class="stoq-brand-chip"><?= $isPlatform ? 'Platform' : 'Tenant' ?></span>
        </a>

        <nav class="app-nav" aria-label="Navigasi utama">
            <?php if ($isPlatform && $role === \App\Enums\UserRole::SUPER_ADMIN): ?>
                <a href="/admin/dashboard" class="app-nav-link <?= $path === 'admin/dashboard' ? 'is-active' : '' ?>"><?= esc(lang('App.dashboard')) ?></a>
                <a href="/admin/tenants" class="app-nav-link <?= str_starts_with($path, 'admin/tenants') ? 'is-active' : '' ?>"><?= esc(lang('App.tenants')) ?></a>
            <?php else: ?>
                <?php
                $permSvc = new \App\Libraries\PermissionService();
                $uid     = (int) session()->get('auth_user_id');
                ?>
                <a href="/dashboard" class="app-nav-link <?= $path === 'dashboard' ? 'is-active' : '' ?>"><?= esc(lang('App.dashboard')) ?></a>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_VIEW)): ?>
                    <a href="/inventory" class="app-nav-link <?= str_starts_with($path, 'inventory') ? 'is-active' : '' ?>">Inventori</a>
                <?php endif; ?>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::TRANSACTION_VIEW)): ?>
                    <a href="/transactions" class="app-nav-link <?= $path === 'transactions' || preg_match('#^transactions/\d+$#', $path) ? 'is-active' : '' ?>">Transaksi</a>
                <?php endif; ?>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_IN)): ?>
                    <a href="/transactions/in/new" class="app-nav-link <?= $path === 'transactions/in/new' ? 'is-active' : '' ?>">Stok Masuk</a>
                <?php endif; ?>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_OUT)): ?>
                    <a href="/transactions/out/new" class="app-nav-link <?= $path === 'transactions/out/new' ? 'is-active' : '' ?>">Stok Keluar</a>
                <?php endif; ?>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_ADJUST)): ?>
                    <a href="/transactions/adjustment/new" class="app-nav-link <?= $path === 'transactions/adjustment/new' ? 'is-active' : '' ?>">Stok Opname</a>
                <?php endif; ?>
                <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::REPORT_VIEW)): ?>
                    <a href="/reports/stock" class="app-nav-link <?= str_starts_with($path, 'reports') ? 'is-active' : '' ?>">Laporan</a>
                <?php endif; ?>
                <?php if ($role === \App\Enums\UserRole::OWNER): ?>
                    <a href="/warehouses" class="app-nav-link <?= str_starts_with($path, 'warehouses') ? 'is-active' : '' ?>">Gudang</a>
                    <a href="/products" class="app-nav-link <?= str_starts_with($path, 'products') ? 'is-active' : '' ?>">Produk</a>
                    <a href="/categories" class="app-nav-link <?= str_starts_with($path, 'categories') ? 'is-active' : '' ?>">Kategori</a>
                    <a href="/units" class="app-nav-link <?= str_starts_with($path, 'units') ? 'is-active' : '' ?>">Satuan</a>
                    <a href="/users" class="app-nav-link <?= str_starts_with($path, 'users') ? 'is-active' : '' ?>">Admin Gudang</a>
                    <a href="/activity-logs" class="app-nav-link <?= str_starts_with($path, 'activity-logs') ? 'is-active' : '' ?>">Activity Log</a>
                <?php endif; ?>
            <?php endif; ?>
            <a href="/account/password" class="app-nav-link <?= $path === 'account/password' ? 'is-active' : '' ?>"><?= esc(lang('App.changePassword')) ?></a>
        </nav>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="app-topbar-context">
                <?= esc(\App\Libraries\TenantContext::name()) ?>
            </div>
            <div class="app-topbar-user">
                <span><?= esc($userName) ?></span>
                <form method="post" action="/logout" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline" style="min-height:36px;padding:6px 12px;">
                        <?= esc(lang('App.logout')) ?>
                    </button>
                </form>
            </div>
        </header>

        <main class="app-content">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error" role="alert"><?= esc((string) session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('warning')): ?>
                <div class="alert alert-warning" role="status"><?= esc((string) session()->getFlashdata('warning')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success" role="status"><?= esc((string) session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
