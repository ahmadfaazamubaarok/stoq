<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc(lang('Catalog.productCreateTitle')) ?></h1>
    <a href="/products" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
</div>

<div class="card" style="max-width: 720px;">
    <form method="post" action="/products">
        <?= csrf_field() ?>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label" for="sku">SKU</label>
                <input class="form-input mono" type="text" id="sku" name="sku" value="<?= esc((string) old('sku')) ?>" required>
                <?php if (! empty($errors['sku'])): ?>
                    <div class="field-error"><?= esc($errors['sku']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="barcode">Barcode (opsional)</label>
                <input class="form-input mono" type="text" id="barcode" name="barcode" value="<?= esc((string) old('barcode')) ?>">
                <?php if (! empty($errors['barcode'])): ?>
                    <div class="field-error"><?= esc($errors['barcode']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Nama Produk</label>
            <input class="form-input" type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" required>
            <?php if (! empty($errors['name'])): ?>
                <div class="field-error"><?= esc($errors['name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-grid-2" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <div class="form-group">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-input" id="category_id" name="category_id">
                    <option value="">Tanpa Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) old('category_id') === (string) $cat['id'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (! empty($errors['category_id'])): ?>
                    <div class="field-error"><?= esc($errors['category_id']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="unit_id">Satuan</label>
                <select class="form-input" id="unit_id" name="unit_id" required>
                    <option value="">Pilih Satuan</option>
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= (int) $unit['id'] ?>" <?= (string) old('unit_id') === (string) $unit['id'] ? 'selected' : '' ?>>
                            <?= esc($unit['name']) ?><?= (int) $unit['allow_decimal'] === 1 ? ' (desimal)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (! empty($errors['unit_id'])): ?>
                    <div class="field-error"><?= esc($errors['unit_id']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="default_min_stock">Min. Stok Default</label>
                <input class="form-input" type="text" id="default_min_stock" name="default_min_stock" value="<?= esc((string) old('default_min_stock', '0')) ?>">
                <?php if (! empty($errors['default_min_stock'])): ?>
                    <div class="field-error"><?= esc($errors['default_min_stock']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Deskripsi (opsional)</label>
            <textarea class="form-input" id="description" name="description" rows="3"><?= esc((string) old('description')) ?></textarea>
        </div>

        <div style="display:flex;gap:var(--space-sm);">
            <button type="submit" class="btn btn-primary"><?= esc(lang('App.save')) ?></button>
            <a href="/products" class="btn btn-outline"><?= esc(lang('App.cancel')) ?></a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
