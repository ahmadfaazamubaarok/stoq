<?php $path = trim(service('uri')->getPath(), '/'); ?>
<div style="display:flex;gap:var(--space-xs);flex-wrap:wrap;margin-bottom:var(--space-lg);">
    <a href="/reports/stock" class="btn <?= $path === 'reports/stock' ? 'btn-primary' : 'btn-outline' ?>" style="min-height:38px;padding:6px 14px;">Stok Saat Ini</a>
    <a href="/reports/stock-card" class="btn <?= $path === 'reports/stock-card' ? 'btn-primary' : 'btn-outline' ?>" style="min-height:38px;padding:6px 14px;">Kartu Stok</a>
    <a href="/reports/movements" class="btn <?= $path === 'reports/movements' ? 'btn-primary' : 'btn-outline' ?>" style="min-height:38px;padding:6px 14px;">Rekap Pergerakan</a>
    <a href="/reports/low-stock" class="btn <?= $path === 'reports/low-stock' ? 'btn-primary' : 'btn-outline' ?>" style="min-height:38px;padding:6px 14px;">Menipis / Habis</a>
</div>
