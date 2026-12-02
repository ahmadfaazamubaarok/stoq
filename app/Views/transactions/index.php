<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Transactions.title')) ?></h1>
    <div style="display:flex;gap:var(--space-xs);flex-wrap:wrap;">
        <?php
        $permSvc = new \App\Libraries\PermissionService();
        $uid     = (int) session()->get('auth_user_id');
        ?>
        <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_IN)): ?>
            <a href="/transactions/in/new" class="btn btn-primary">+ Stok Masuk</a>
        <?php endif; ?>
        <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_OUT)): ?>
            <a href="/transactions/out/new" class="btn btn-outline">+ Stok Keluar</a>
        <?php endif; ?>
        <?php if ($permSvc->hasPermission($uid, \App\Enums\PermissionKey::STOCK_ADJUST)): ?>
            <a href="/transactions/adjustment/new" class="btn btn-outline">Stok Opname</a>
        <?php endif; ?>
    </div>
</div>

<form method="get" action="/transactions" class="filter-bar">
    <input type="date" name="date_from" value="<?= esc($filters['date_from']) ?>" class="form-input" style="min-width:150px;" aria-label="Dari tanggal">
    <input type="date" name="date_to" value="<?= esc($filters['date_to']) ?>" class="form-input" style="min-width:150px;" aria-label="Sampai tanggal">

    <select name="type" class="form-input" style="min-width:150px;" aria-label="Tipe transaksi">
        <option value="">Semua Tipe</option>
        <option value="in" <?= $filters['type'] === 'in' ? 'selected' : '' ?>>Stok Masuk</option>
        <option value="out" <?= $filters['type'] === 'out' ? 'selected' : '' ?>>Stok Keluar</option>
        <option value="adjustment" <?= $filters['type'] === 'adjustment' ? 'selected' : '' ?>>Penyesuaian</option>
        <option value="reversal" <?= $filters['type'] === 'reversal' ? 'selected' : '' ?>>Reversal</option>
    </select>

    <select name="warehouse_id" class="form-input" style="min-width:170px;" aria-label="Gudang">
        <option value="">Semua Gudang</option>
        <?php foreach ($warehouses as $w): ?>
            <option value="<?= (int) $w['id'] ?>" <?= (string) $filters['warehouse_id'] === (string) $w['id'] ? 'selected' : '' ?>>
                <?= esc($w['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="product_id" class="form-input" style="min-width:170px;" aria-label="Produk">
        <option value="">Semua Produk</option>
        <?php foreach ($products as $p): ?>
            <option value="<?= (int) $p['id'] ?>" <?= (string) $filters['product_id'] === (string) $p['id'] ? 'selected' : '' ?>>
                <?= esc($p['sku'] . ' — ' . $p['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="created_by" class="form-input" style="min-width:150px;" aria-label="Pembuat">
        <option value="">Semua Pembuat</option>
        <?php foreach ($users as $u): ?>
            <option value="<?= (int) $u['id'] ?>" <?= (string) $filters['created_by'] === (string) $u['id'] ? 'selected' : '' ?>>
                <?= esc($u['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if (array_filter($filters) !== []): ?>
        <a href="/transactions" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($transactions === []): ?>
        <div class="empty-state"><?= esc(lang('Transactions.emptyList')) ?></div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Gudang</th>
                    <th>Pembuat</th>
                    <th>Status</th>
                    <th class="num"><?= esc(lang('App.actions')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $tx): ?>
                    <?php
                    $typeLabel = match ($tx['type']) {
                        'in'         => 'Stok Masuk',
                        'out'        => 'Stok Keluar',
                        'adjustment' => 'Penyesuaian',
                        'reversal'   => 'Reversal',
                        default      => $tx['type'],
                    };
                    ?>
                    <tr>
                        <td class="mono"><strong><?= esc($tx['transaction_no']) ?></strong></td>
                        <td><?= esc($tx['transaction_date']) ?></td>
                        <td><?= esc($typeLabel) ?></td>
                        <td><?= esc($tx['warehouse_name']) ?></td>
                        <td><?= esc($tx['creator_name']) ?></td>
                        <td>
                            <?php if ($tx['status'] === 'posted'): ?>
                                <span class="badge badge-active">● Posted</span>
                            <?php else: ?>
                                <span class="badge badge-suspended">↺ Reversed</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">
                            <a href="/transactions/<?= (int) $tx['id'] ?>" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">
                                <?= esc(lang('App.detail')) ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
$totalPages = (int) ceil($total / max(1, $perPage));
if ($totalPages > 1):
?>
    <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php $qs = http_build_query(array_merge($filters, ['page' => $i])); ?>
            <li class="<?= $i === $page ? 'active' : '' ?>">
                <a href="/transactions?<?= esc($qs) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
<?php endif; ?>
<?= $this->endSection() ?>
