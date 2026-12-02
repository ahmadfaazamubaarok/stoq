<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title">Inventori Stok</h1>
</div>

<form method="get" action="/inventory" class="filter-bar">
    <input type="search" name="q" value="<?= esc($search) ?>" class="form-input" placeholder="Cari nama, SKU, atau barcode..." aria-label="Cari produk">
    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if ($search !== ''): ?>
        <a href="/inventory" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<?php if ($warehouses === []): ?>
    <div class="card"><p style="margin:0;color:var(--color-ink-muted);">Belum ada gudang aktif yang dapat Anda akses.</p></div>
<?php elseif ($products === []): ?>
    <div class="card"><p style="margin:0;color:var(--color-ink-muted);">Belum ada produk aktif pada filter ini.</p></div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produk</th>
                    <?php foreach ($warehouses as $w): ?>
                        <th class="num">
                            <a href="/inventory/warehouse/<?= (int) $w['id'] ?>"><?= esc($w['name']) ?></a>
                        </th>
                    <?php endforeach; ?>
                    <th class="num">Total</th>
                    <th>Satuan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <?php
                    $pid = (int) $p['id'];
                    $dec = (int) $p['allow_decimal'] === 1 ? 3 : 0;
                    ?>
                    <tr>
                        <td class="mono"><?= esc($p['sku']) ?></td>
                        <td><a href="/products/<?= $pid ?>"><strong><?= esc($p['name']) ?></strong></a></td>
                        <?php foreach ($warehouses as $w): ?>
                            <?php
                            $wid  = (int) $w['id'];
                            $cell = $matrix[$pid][$wid] ?? ['quantity' => '0.000', 'status' => 'out'];
                            ?>
                            <td class="num"><?= esc(format_id_number($cell['quantity'], $dec)) ?></td>
                        <?php endforeach; ?>
                        <td class="num"><strong><?= esc(format_id_number($totals[$pid] ?? '0', $dec)) ?></strong></td>
                        <td><?= esc($p['unit_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
