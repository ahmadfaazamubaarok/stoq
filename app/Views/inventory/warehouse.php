<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h1 class="page-title">Stok Gudang: <?= esc($warehouse['name']) ?></h1>
        <div class="mono" style="color:var(--color-ink-muted);margin-top:4px;"><?= esc($warehouse['code']) ?></div>
    </div>
    <a href="/inventory" class="btn btn-outline">Matriks Semua Gudang</a>
</div>

<form method="get" action="/inventory/warehouse/<?= (int) $warehouse['id'] ?>" class="filter-bar">
    <input type="search" name="q" value="<?= esc($search) ?>" class="form-input" placeholder="Cari nama, SKU, atau barcode..." aria-label="Cari produk">
    <select name="status" class="form-input" aria-label="Status stok">
        <option value="">Semua Status</option>
        <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Tersedia</option>
        <option value="low" <?= $status === 'low' ? 'selected' : '' ?>>Menipis</option>
        <option value="out" <?= $status === 'out' ? 'selected' : '' ?>>Habis</option>
    </select>
    <button type="submit" class="btn btn-outline"><?= esc(lang('App.filter')) ?></button>
    <?php if ($search !== '' || $status !== ''): ?>
        <a href="/inventory/warehouse/<?= (int) $warehouse['id'] ?>" class="btn btn-outline"><?= esc(lang('App.reset')) ?></a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <?php if ($items === []): ?>
        <div class="empty-state">Tidak ada produk yang sesuai filter.</div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th class="num">Stok</th>
                    <th class="num">Min. Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <?php if ($isOwner): ?>
                        <th class="num">Atur Min. Stok</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row): ?>
                    <?php
                    $dec = (int) $row['allow_decimal'] === 1 ? 3 : 0;
                    $st  = $row['stock_status'];
                    $badge = match ($st) {
                        'available' => ['badge-active', '● Tersedia'],
                        'low'       => ['badge-inactive', '▲ Menipis'],
                        default     => ['badge-suspended', '× Habis'],
                    };
                    ?>
                    <tr>
                        <td class="mono"><?= esc($row['sku']) ?></td>
                        <td><strong><?= esc($row['product_name']) ?></strong></td>
                        <td class="num"><strong><?= esc(format_id_number($row['quantity'], $dec)) ?></strong></td>
                        <td class="num"><?= esc(format_id_number($row['min_stock'], $dec)) ?></td>
                        <td><?= esc($row['unit_name']) ?></td>
                        <td><span class="badge <?= $badge[0] ?>"><?= esc($badge[1]) ?></span></td>
                        <?php if ($isOwner): ?>
                            <td class="num">
                                <form method="post" action="/inventory/min-stock" style="display:inline-flex;gap:6px;align-items:center;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="warehouse_id" value="<?= (int) $warehouse['id'] ?>">
                                    <input type="hidden" name="product_id" value="<?= (int) $row['product_id'] ?>">
                                    <input type="number" step="<?= $dec > 0 ? '0.001' : '1' ?>" min="0" name="min_stock" value="<?= esc((string) ($dec > 0 ? $row['min_stock'] : (int) $row['min_stock'])) ?>" class="form-input" style="width:92px;min-height:34px;padding:4px 8px;text-align:right;">
                                    <button type="submit" class="btn btn-outline" style="min-height:34px;padding:4px 10px;">Simpan</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
