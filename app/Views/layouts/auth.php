<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? lang('App.appName')) ?> — <?= esc(lang('App.appName')) ?></title>
    <link rel="stylesheet" href="/assets/css/stoq.css">
</head>
<body>
<div class="auth-shell">
    <div class="auth-header">
        <span class="stoq-brand">
            STOQ
            <span class="stoq-brand-chip"><?= esc(\App\Libraries\TenantContext::isPlatform() ? 'Platform' : 'Gudang') ?></span>
        </span>
    </div>

    <main class="auth-card">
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

    <p class="auth-footer-note">
        <?= esc(\App\Libraries\TenantContext::name()) ?>
    </p>
</div>
</body>
</html>
