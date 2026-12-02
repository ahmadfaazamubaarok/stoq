<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title">Activity Log</h1>
</div>

<form method="get" action="/activity-logs" class="filter-bar">
    <input type="date" name="date_from" value="<?= esc($filters['date_from']) ?>" class="form-input" style="min-width:150px;" aria-label="Dari tanggal">
    <input type="date" name="date_to" value="<?= esc($filters['date_to']) ?>" class="form-input" style="min-width:150px;" aria-label="Sampai tanggal">

    <select name="user_id" class="form-input" style="min-width:160px;" aria-label="User">
        <option value="">Semua User</option>
        <?php foreach ($users as $u): ?>
            <option value="<?= (int) $u['id'] ?>" <?= (string) $filters['user_id'] === (string) $u['id'] ? 'selected' : '' ?>>
                <?= esc($u['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="search" name="action" value="<?= esc($filters['action']) ?>" class="form-input" placeholder="Filter aksi (mis. stock.posted)" aria-label="Aksi">
    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if (array_filter($filters) !== []): ?>
        <a href="/activity-logs" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($logs === []): ?>
        <div class="empty-state">Belum ada catatan aktivitas yang sesuai filter.</div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu (WIB)</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>IP</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= esc(format_wib($log['created_at'])) ?></td>
                        <td><?= esc($log['user_name'] ?? 'Sistem') ?></td>
                        <td class="mono"><?= esc($log['action']) ?></td>
                        <td class="mono"><?= esc($log['entity_type'] . ($log['entity_id'] ? ' #' . $log['entity_id'] : '')) ?></td>
                        <td class="mono"><?= esc($log['ip_address'] ?? '—') ?></td>
                        <td class="mono" style="font-size:12px;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= esc($log['metadata'] ?? '—') ?>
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
                <a href="/activity-logs?<?= esc($qs) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
<?php endif; ?>
<?= $this->endSection() ?>
