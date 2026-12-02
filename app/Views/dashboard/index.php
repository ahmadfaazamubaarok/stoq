<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('App.dashboard')) ?></h1>
</div>

<?php if (! empty($quest)): ?>
    <?php
    $questStorageKey = 'stoq_quest_dismissed_' . \App\Libraries\TenantContext::subdomain();
    $foundNext       = false;
    ?>
    <section class="quest-card" id="onboarding-quest-card" aria-label="Panduan Memulai STOQ">
        <div class="quest-header">
            <div>
                <div style="display:flex;align-items:center;gap:var(--space-sm);margin-bottom:4px;">
                    <span class="stoq-brand-chip">Panduan Mulai</span>
                    <span style="font-size:13px;font-weight:600;color:var(--color-ink-muted);">
                        <?= esc((string) $quest['completed_count']) ?> / <?= esc((string) $quest['total_count']) ?> langkah selesai (<?= esc((string) $quest['percent']) ?>%)
                    </span>
                </div>
                <h2 style="margin:0;font-size:20px;font-weight:600;color:var(--color-ink-deep);">
                    <?= $quest['all_done'] ? 'Setup dasar gudang Anda sudah lengkap' : 'Lengkapi data awal agar gudang siap digunakan' ?>
                </h2>
            </div>

            <?php if ($quest['all_done']): ?>
                <button type="button" id="dismiss-quest-btn" class="btn btn-outline" style="min-height:36px;padding:6px 12px;">
                    Sembunyikan
                </button>
            <?php endif; ?>
        </div>

        <div class="quest-progress-track" role="progressbar" aria-valuenow="<?= esc((string) $quest['percent']) ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="quest-progress-fill" style="width: <?= esc((string) $quest['percent']) ?>%;"></div>
        </div>

        <div class="quest-list">
            <?php foreach ($quest['steps'] as $idx => $step): ?>
                <?php
                $isDone = (bool) $step['done'];
                $isNext = ! $isDone && ! $foundNext;
                if ($isNext) {
                    $foundNext = true;
                }
                ?>
                <div class="quest-item <?= $isDone ? 'is-done' : ($isNext ? 'is-next' : '') ?>">
                    <div class="quest-item-body">
                        <span class="quest-step-num"><?= $isDone ? '✓' : (string) ($idx + 1) ?></span>
                        <div>
                            <div class="quest-item-title"><?= esc($step['title']) ?></div>
                            <div class="quest-item-desc"><?= esc($step['description']) ?></div>
                        </div>
                    </div>
                    <div>
                        <?php if ($isDone): ?>
                            <span class="badge badge-active">✓ Selesai</span>
                        <?php else: ?>
                            <a href="<?= esc($step['url']) ?>" class="btn <?= $isNext ? 'btn-primary' : 'btn-outline' ?>" style="min-height:38px;padding:6px 14px;white-space:nowrap;">
                                <?= esc($step['cta']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($quest['all_done']): ?>
        <script>
        (function () {
            const key = <?= json_encode($questStorageKey) ?>;
            const card = document.getElementById('onboarding-quest-card');
            const btn = document.getElementById('dismiss-quest-btn');
            if (localStorage.getItem(key) === '1' && card) {
                card.style.display = 'none';
            }
            if (btn && card) {
                btn.addEventListener('click', function () {
                    localStorage.setItem(key, '1');
                    card.style.display = 'none';
                });
            }
        })();
        </script>
    <?php endif; ?>
<?php endif; ?>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Gudang Aktif</div>
        <div class="kpi-value"><?= esc((string) $dash['warehouse_count']) ?></div>
        <div class="kpi-meta">Sesuai hak akses</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Produk Aktif</div>
        <div class="kpi-value"><?= esc((string) $dash['active_product_count']) ?></div>
        <div class="kpi-meta">Katalog tenant</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Total Kuantitas Stok</div>
        <div class="kpi-value"><?= esc(format_id_number($dash['total_quantity'], 0)) ?></div>
        <div class="kpi-meta">Akumulasi semua satuan</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-label">Stok Perlu Perhatian</div>
        <div class="kpi-value"><?= esc((string) ($dash['low_stock_count'] + $dash['out_of_stock_count'])) ?></div>
        <div class="kpi-meta">
            Menipis: <?= esc((string) $dash['low_stock_count']) ?> ·
            Habis: <?= esc((string) $dash['out_of_stock_count']) ?>
        </div>
    </div>
</div>

<div class="detail-grid">
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-md);">
            <h2 style="margin:0;font-size:18px;">Produk Menipis / Habis</h2>
            <?php if ($canViewReports): ?>
                <a href="/reports/low-stock" style="font-size:14px;">Lihat Semua</a>
            <?php endif; ?>
        </div>
        <?php if ($dash['low_stock_items'] === []): ?>
            <p style="margin:0;color:var(--color-ink-muted);font-size:14px;">Tidak ada produk menipis atau habis.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th class="num">Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dash['low_stock_items'] as $item): ?>
                        <?php $dec = (int) $item['allow_decimal'] === 1 ? 3 : 0; ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td><?= esc($item['warehouse_name']) ?></td>
                            <td class="num"><?= esc(format_id_number($item['quantity'], $dec)) ?> <?= esc($item['unit_name']) ?></td>
                            <td>
                                <?php if ($item['stock_status'] === 'out'): ?>
                                    <span class="badge badge-suspended">× Habis</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">▲ Menipis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-md);">
            <h2 style="margin:0;font-size:18px;">Ringkasan per Gudang</h2>
            <?php if ($canViewStock): ?>
                <a href="/inventory" style="font-size:14px;">Matriks Stok</a>
            <?php endif; ?>
        </div>
        <?php if ($dash['warehouse_summaries'] === []): ?>
            <p style="margin:0;color:var(--color-ink-muted);font-size:14px;">Belum ada gudang aktif.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Gudang</th>
                        <th class="num">Item</th>
                        <th class="num">Total Qty</th>
                        <th class="num">Alert</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dash['warehouse_summaries'] as $ws): ?>
                        <tr>
                            <td>
                                <?php if ($canViewStock): ?>
                                    <a href="/inventory/warehouse/<?= (int) $ws['id'] ?>"><strong><?= esc($ws['name']) ?></strong></a>
                                <?php else: ?>
                                    <strong><?= esc($ws['name']) ?></strong>
                                <?php endif; ?>
                            </td>
                            <td class="num"><?= esc((string) $ws['item_count']) ?></td>
                            <td class="num"><?= esc(format_id_number($ws['total_quantity'], 0)) ?></td>
                            <td class="num"><?= esc((string) $ws['alert_count']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-md);">
        <h2 style="margin:0;font-size:18px;">10 Transaksi Terbaru</h2>
        <?php if ($canViewTransactions): ?>
            <a href="/transactions" style="font-size:14px;">Semua Transaksi</a>
        <?php endif; ?>
    </div>
    <?php if ($dash['recent_transactions'] === []): ?>
        <p style="margin:0;color:var(--color-ink-muted);font-size:14px;">Belum ada transaksi tercatat.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Gudang</th>
                    <th>Pembuat</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dash['recent_transactions'] as $tx): ?>
                    <tr>
                        <td class="mono">
                            <?php if ($canViewTransactions): ?>
                                <a href="/transactions/<?= (int) $tx['id'] ?>"><?= esc($tx['transaction_no']) ?></a>
                            <?php else: ?>
                                <?= esc($tx['transaction_no']) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($tx['transaction_date']) ?></td>
                        <td><?= esc(strtoupper((string) $tx['type'])) ?></td>
                        <td><?= esc($tx['warehouse_name']) ?></td>
                        <td><?= esc($tx['creator_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
