<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Tenant.title')) ?></h1>
    <a href="/admin/tenants/new" class="btn btn-primary">+ Buat Tenant</a>
</div>

<form method="get" action="/admin/tenants" class="filter-bar">
    <input
        type="search"
        name="q"
        value="<?= esc($search) ?>"
        class="form-input"
        placeholder="Cari nama bisnis atau subdomain..."
        aria-label="Cari tenant"
    >

    <select name="status" class="form-input" aria-label="Filter status">
        <option value=""><?= esc(lang('App.all')) ?> Status</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>><?= esc(lang('Tenant.statusActive')) ?></option>
        <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>><?= esc(lang('Tenant.statusSuspended')) ?></option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>><?= esc(lang('Tenant.statusInactive')) ?></option>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>

    <?php if ($search !== '' || $status !== ''): ?>
        <a href="/admin/tenants" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($tenants === []): ?>
        <div class="empty-state">
            <p style="margin:0 0 var(--space-md);"><?= esc(lang('Tenant.emptyList')) ?></p>
            <a href="/admin/tenants/new" class="btn btn-primary">+ Buat Tenant</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th><?= esc(lang('Tenant.name')) ?></th>
                    <th><?= esc(lang('Tenant.subdomain')) ?></th>
                    <th><?= esc(lang('Tenant.plan')) ?></th>
                    <th><?= esc(lang('Tenant.status')) ?></th>
                    <th><?= esc(lang('App.createdAt')) ?></th>
                    <th class="num"><?= esc(lang('App.actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tenants as $row): ?>
                    <?php
                    $st = (string) $row['status'];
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
                    ?>
                    <tr>
                        <td><strong><?= esc($row['name']) ?></strong></td>
                        <td class="mono"><?= esc($row['subdomain'] . '.' . $baseDomain) ?></td>
                        <td><?= esc(ucfirst((string) $row['plan'])) ?></td>
                        <td><span class="badge <?= $badgeClass ?>"><?= esc($badgeLabel) ?></span></td>
                        <td><?= esc(format_wib($row['created_at'] ?? null)) ?></td>
                        <td class="num">
                            <a href="/admin/tenants/<?= (int) $row['id'] ?>" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">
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
