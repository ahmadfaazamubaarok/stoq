<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Tenant.editTitle')) ?></h1>
    <a href="/admin/tenants/<?= (int) $tenant['id'] ?>" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
</div>

<div class="card" style="max-width: 720px;">
    <form method="post" action="/admin/tenants/<?= (int) $tenant['id'] ?>">
        <?= csrf_field() ?>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label" for="name"><?= esc(lang('Tenant.name')) ?></label>
                <input class="form-input" type="text" id="name" name="name" value="<?= esc((string) old('name', $tenant['name'])) ?>" required>
                <?php if (! empty($errors['name'])): ?>
                    <div class="field-error"><?= esc($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label"><?= esc(lang('Tenant.subdomain')) ?></label>
                <input class="form-input mono" type="text" value="<?= esc($tenant['subdomain'] . '.' . $baseDomain) ?>" disabled>
                <div class="form-hint">Subdomain tidak dapat diubah setelah dibuat.</div>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label" for="plan"><?= esc(lang('Tenant.plan')) ?></label>
                <select class="form-input" id="plan" name="plan">
                    <option value="trial" <?= old('plan', $tenant['plan']) === 'trial' ? 'selected' : '' ?>><?= esc(lang('Tenant.planTrial')) ?></option>
                    <option value="standard" <?= old('plan', $tenant['plan']) === 'standard' ? 'selected' : '' ?>><?= esc(lang('Tenant.planStandard')) ?></option>
                </select>
                <?php if (! empty($errors['plan'])): ?>
                    <div class="field-error"><?= esc($errors['plan']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="trial_ends_at"><?= esc(lang('Tenant.trialEndsAt')) ?></label>
                <?php
                $trialDate = '';
                if (! empty($tenant['trial_ends_at'])) {
                    $trialDate = substr((string) $tenant['trial_ends_at'], 0, 10);
                }
                ?>
                <input class="form-input" type="date" id="trial_ends_at" name="trial_ends_at" value="<?= esc((string) old('trial_ends_at', $trialDate)) ?>">
            </div>
        </div>

        <div class="form-grid-2" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <div class="form-group">
                <label class="form-label" for="max_warehouses"><?= esc(lang('Tenant.maxWarehouses')) ?></label>
                <input class="form-input" type="number" min="1" id="max_warehouses" name="max_warehouses" value="<?= esc((string) old('max_warehouses', (string) ($tenant['max_warehouses'] ?? ''))) ?>" placeholder="Tanpa batas">
                <?php if (! empty($errors['max_warehouses'])): ?>
                    <div class="field-error"><?= esc($errors['max_warehouses']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="max_users"><?= esc(lang('Tenant.maxUsers')) ?></label>
                <input class="form-input" type="number" min="1" id="max_users" name="max_users" value="<?= esc((string) old('max_users', (string) ($tenant['max_users'] ?? ''))) ?>" placeholder="Tanpa batas">
                <?php if (! empty($errors['max_users'])): ?>
                    <div class="field-error"><?= esc($errors['max_users']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="max_products"><?= esc(lang('Tenant.maxProducts')) ?></label>
                <input class="form-input" type="number" min="1" id="max_products" name="max_products" value="<?= esc((string) old('max_products', (string) ($tenant['max_products'] ?? ''))) ?>" placeholder="Tanpa batas">
                <?php if (! empty($errors['max_products'])): ?>
                    <div class="field-error"><?= esc($errors['max_products']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div style="display:flex;gap:var(--space-sm);margin-top:var(--space-xl);">
            <button type="submit" class="btn btn-primary"><?= esc(lang('App.save')) ?></button>
            <a href="/admin/tenants/<?= (int) $tenant['id'] ?>" class="btn btn-outline"><?= esc(lang('App.cancel')) ?></a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
