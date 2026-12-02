<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h1 class="auth-title"><?= esc(lang('Auth.loginTitle')) ?></h1>
<p class="auth-subtitle">
    <?= esc($isPlatform ? lang('Auth.loginSubtitlePlatform') : lang('Auth.loginSubtitleTenant')) ?>
</p>

<form method="post" action="/login" novalidate>
    <?= csrf_field() ?>

    <div class="form-group">
        <label class="form-label" for="email"><?= esc(lang('Auth.emailLabel')) ?></label>
        <input
            class="form-input"
            type="email"
            id="email"
            name="email"
            value="<?= esc((string) old('email')) ?>"
            autocomplete="email"
            required
            autofocus
        >
    </div>

    <div class="form-group">
        <label class="form-label" for="password"><?= esc(lang('Auth.passwordLabel')) ?></label>
        <input
            class="form-input"
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required
        >
    </div>

    <button type="submit" class="btn btn-primary btn-block">
        <?= esc(lang('Auth.loginButton')) ?>
    </button>
</form>
<?= $this->endSection() ?>
