<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1 class="page-title"><?= esc($title) ?></h1>
    <a href="/transactions" class="btn btn-outline"><?= esc(lang('App.back')) ?></a>
</div>

<?php if ($warehouses === []): ?>
    <div class="card">
        <p style="margin:0;color:var(--color-ink-muted);">Tidak ada gudang aktif yang dapat Anda akses untuk transaksi ini.</p>
    </div>
<?php else: ?>
<form method="post" action="/transactions/<?= esc($type) ?>/new" id="stock-tx-form">
    <?= csrf_field() ?>
    <input type="hidden" name="form_submission_token" value="<?= esc($formToken) ?>">

    <div class="card" style="margin-bottom:var(--space-lg);">
        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label" for="warehouse_id">Gudang</label>
                <select class="form-input" id="warehouse_id" name="warehouse_id" required>
                    <?php foreach ($warehouses as $w): ?>
                        <option value="<?= (int) $w['id'] ?>" <?= (string) old('warehouse_id') === (string) $w['id'] ? 'selected' : '' ?>>
                            <?= esc($w['name'] . ' (' . $w['code'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="transaction_date">Tanggal Transaksi</label>
                <input class="form-input" type="date" id="transaction_date" name="transaction_date" max="<?= esc($todayWib) ?>" value="<?= esc((string) old('transaction_date', $todayWib)) ?>" required>
            </div>
        </div>

        <div class="form-grid-2">
            <?php if ($type === \App\Enums\TransactionType::ADJUSTMENT): ?>
                <div class="form-group">
                    <label class="form-label" for="reason">Alasan Penyesuaian</label>
                    <select class="form-input" id="reason" name="reason" required>
                        <?php foreach ($reasons as $key => $label): ?>
                            <option value="<?= esc($key) ?>" <?= old('reason', 'stock_opname') === $key ? 'selected' : '' ?>>
                                <?= esc($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label class="form-label" for="reference_no">No. Referensi (opsional)</label>
                    <input class="form-input mono" type="text" id="reference_no" name="reference_no" value="<?= esc((string) old('reference_no')) ?>" placeholder="mis. SJ-2026-001">
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label class="form-label" for="notes">Catatan (opsional)</label>
                <input class="form-input" type="text" id="notes" name="notes" value="<?= esc((string) old('notes')) ?>">
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:var(--space-lg);">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:var(--space-sm);flex-wrap:wrap;margin-bottom:var(--space-md);">
            <h2 style="margin:0;font-size:18px;">Daftar Produk</h2>
            <input type="search" id="product-filter-input" class="form-input" style="max-width:260px;" placeholder="Filter nama / SKU / barcode..." aria-label="Cari produk">
        </div>

        <div class="table-wrap" style="margin-bottom:var(--space-md);">
            <table class="data-table" id="items-table">
                <thead>
                    <tr>
                        <th style="min-width:240px;">Produk</th>
                        <th class="num">Stok Saat Ini</th>
                        <th class="num" style="min-width:140px;">
                            <?= $type === \App\Enums\TransactionType::ADJUSTMENT ? 'Hasil Hitung Fisik' : 'Kuantitas' ?>
                        </th>
                        <th>Catatan Baris</th>
                        <th class="num">Hapus</th>
                    </tr>
                </thead>
                <tbody id="items-tbody"></tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--space-md);">
            <button type="button" id="add-row-btn" class="btn btn-outline">+ Tambah Baris</button>
            <div style="font-size:14px;color:var(--color-ink-muted);">
                Total baris: <strong id="summary-rows">0</strong> · Total qty: <strong id="summary-qty">0</strong>
            </div>
        </div>
    </div>

    <button type="submit" id="submit-tx-btn" class="btn btn-primary">
        Simpan Transaksi
    </button>
</form>

<script>
(function () {
    const warehouseSelect = document.getElementById('warehouse_id');
    const tbody = document.getElementById('items-tbody');
    const addBtn = document.getElementById('add-row-btn');
    const searchInput = document.getElementById('product-filter-input');
    const summaryRows = document.getElementById('summary-rows');
    const summaryQty = document.getElementById('summary-qty');
    const form = document.getElementById('stock-tx-form');
    const submitBtn = document.getElementById('submit-tx-btn');

    let products = [];
    let rowIndex = 0;

    async function loadProducts() {
        const wid = warehouseSelect.value;
        const q = searchInput.value.trim();
        const res = await fetch('/api/warehouse-products?warehouse_id=' + encodeURIComponent(wid) + '&q=' + encodeURIComponent(q));
        const data = await res.json();
        products = data.products || [];
        refreshAllSelects();
    }

    function buildProductOptions(selectedId) {
        let html = '<option value="">Pilih produk...</option>';
        for (const p of products) {
            const sel = String(p.id) === String(selectedId) ? ' selected' : '';
            const label = p.sku + ' — ' + p.name + (p.barcode ? ' [' + p.barcode + ']' : '');
            html += '<option value="' + p.id + '" data-stock="' + p.current_stock + '" data-unit="' + p.unit_name + '" data-decimal="' + p.allow_decimal + '"' + sel + '>' + escapeHtml(label) + '</option>';
        }
        return html;
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function (m) {
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
        });
    }

    function addRow() {
        const idx = rowIndex++;
        const tr = document.createElement('tr');
        tr.innerHTML =
            '<td><select name="items[' + idx + '][product_id]" class="form-input item-product" required>' + buildProductOptions('') + '</select></td>' +
            '<td class="num item-stock">—</td>' +
            '<td class="num"><input type="number" step="any" min="0" name="items[' + idx + '][quantity]" class="form-input item-qty" style="text-align:right;" required></td>' +
            '<td><input type="text" name="items[' + idx + '][line_notes]" class="form-input" placeholder="Opsional"></td>' +
            '<td class="num"><button type="button" class="btn btn-danger remove-row-btn" style="min-height:36px;padding:4px 10px;">×</button></td>';
        tbody.appendChild(tr);
        updateSummary();
    }

    function refreshAllSelects() {
        tbody.querySelectorAll('tr').forEach(function (tr) {
            const sel = tr.querySelector('.item-product');
            const currentVal = sel.value;
            sel.innerHTML = buildProductOptions(currentVal);
            updateRowStock(tr);
        });
    }

    function updateRowStock(tr) {
        const sel = tr.querySelector('.item-product');
        const stockCell = tr.querySelector('.item-stock');
        const qtyInput = tr.querySelector('.item-qty');
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) {
            stockCell.textContent = '—';
            return;
        }
        const allowDec = opt.getAttribute('data-decimal') === '1';
        const stockNum = parseFloat(opt.getAttribute('data-stock') || '0');
        const unit = opt.getAttribute('data-unit') || '';
        stockCell.textContent = stockNum.toLocaleString('id-ID', {
            minimumFractionDigits: allowDec ? 3 : 0,
            maximumFractionDigits: allowDec ? 3 : 0
        }) + ' ' + unit;
        qtyInput.step = allowDec ? '0.001' : '1';
    }

    function updateSummary() {
        const rows = tbody.querySelectorAll('tr');
        let totalQty = 0;
        rows.forEach(function (tr) {
            const val = parseFloat(tr.querySelector('.item-qty').value || '0');
            if (!isNaN(val)) totalQty += val;
        });
        summaryRows.textContent = String(rows.length);
        summaryQty.textContent = totalQty.toLocaleString('id-ID', { maximumFractionDigits: 3 });
    }

    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('item-product')) {
            updateRowStock(e.target.closest('tr'));
        }
        updateSummary();
    });

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('item-qty')) {
            updateSummary();
        }
    });

    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row-btn')) {
            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
                updateSummary();
            }
        }
    });

    addBtn.addEventListener('click', addRow);
    warehouseSelect.addEventListener('change', loadProducts);
    searchInput.addEventListener('input', loadProducts);

    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    });

    addRow();
    loadProducts();
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
