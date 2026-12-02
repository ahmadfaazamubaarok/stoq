<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STOQ — Manajemen Gudang &amp; Inventori Multi-Tenant</title>
    <link rel="stylesheet" href="/assets/css/stoq.css">
    <link rel="stylesheet" href="/assets/css/landing.css">
</head>
<body>

<div class="landing-dark">
    <div class="landing-container">
        <header class="landing-nav">
            <a href="/" class="stoq-brand">
                STOQ
                <span class="stoq-brand-chip">SaaS</span>
            </a>

            <nav class="landing-nav-links" aria-label="Navigasi landing">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Alur</a>
                <a href="#paket">Paket</a>
                <a href="#keamanan">Keamanan</a>
            </nav>

            <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-inverted" style="min-height:40px;padding:8px 16px;">
                Masuk Platform
            </a>
        </header>

        <section class="landing-hero">
            <div>
                <p class="landing-eyebrow">SaaS Inventori Multi-Gudang</p>
                <h1 class="landing-hero-title">
                    Banyak gudang.<br><span class="chip-lime">Satu</span> kendali.
                </h1>
                <p class="landing-hero-body">
                    Satu katalog terpusat, saldo stok terpisah per gudang, dan ledger mutasi yang tidak bisa dihapus diam-diam.
                </p>
                <div class="landing-hero-actions">
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-inverted">Masuk Platform</a>
                    <a href="#fitur" class="btn btn-ghost-dark">Lihat Fitur</a>
                </div>
            </div>

            <!-- Hero Multi-Warehouse Architecture Illustration -->
            <div class="hero-visual" aria-label="Ilustrasi arsitektur multi-gudang STOQ">
                <svg viewBox="0 0 460 300" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram satu katalog ke banyak gudang">
                    <!-- Subdomain Pill -->
                    <rect x="20" y="16" width="190" height="32" rx="6" fill="#1f1633" stroke="#362d59"/>
                    <circle cx="36" cy="32" r="4" fill="#c2ef4e"/>
                    <text x="48" y="36" fill="#ffffff" font-family="Monaco, monospace" font-size="11">budi.<?= esc($baseDomain) ?></text>

                    <!-- Catalog Hub -->
                    <rect x="20" y="72" width="150" height="156" rx="12" fill="#1f1633" stroke="#6a5fc1" stroke-width="1.5"/>
                    <rect x="34" y="88" width="66" height="20" rx="4" fill="#c2ef4e"/>
                    <text x="42" y="102" fill="#150f23" font-family="Rubik, sans-serif" font-size="10" font-weight="700">KATALOG</text>
                    <text x="34" y="132" fill="#ffffff" font-family="Rubik, sans-serif" font-size="13" font-weight="600">SKU-001</text>
                    <text x="34" y="150" fill="rgba(255,255,255,0.72)" font-family="Rubik, sans-serif" font-size="11">Kopi Arabika · kg</text>
                    <line x1="34" y1="168" x2="156" y2="168" stroke="#362d59"/>
                    <text x="34" y="190" fill="#ffffff" font-family="Rubik, sans-serif" font-size="13" font-weight="600">SKU-002</text>
                    <text x="34" y="208" fill="rgba(255,255,255,0.72)" font-family="Rubik, sans-serif" font-size="11">Kemasan Box · pcs</text>

                    <!-- Connector Lines -->
                    <path d="M170 120 C 215 120, 215 76, 260 76" stroke="#c2ef4e" stroke-width="2" stroke-dasharray="4 4"/>
                    <path d="M170 150 L 260 150" stroke="#fa7faa" stroke-width="2"/>
                    <path d="M170 180 C 215 180, 215 224, 260 224" stroke="#6a5fc1" stroke-width="2"/>

                    <!-- Warehouse 1 -->
                    <rect x="260" y="48" width="180" height="56" rx="10" fill="#1f1633" stroke="#362d59"/>
                    <text x="276" y="70" fill="#ffffff" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Pusat</text>
                    <text x="276" y="88" fill="#c2ef4e" font-family="Monaco, monospace" font-size="11">● 50,000 kg (Tersedia)</text>

                    <!-- Warehouse 2 -->
                    <rect x="260" y="122" width="180" height="56" rx="10" fill="#1f1633" stroke="#362d59"/>
                    <text x="276" y="144" fill="#ffffff" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Cabang</text>
                    <text x="276" y="162" fill="#fa7faa" font-family="Monaco, monospace" font-size="11">▲ 4,500 kg (Menipis)</text>

                    <!-- Warehouse 3 -->
                    <rect x="260" y="196" width="180" height="56" rx="10" fill="#1f1633" stroke="#362d59"/>
                    <text x="276" y="218" fill="#ffffff" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Toko</text>
                    <text x="276" y="236" fill="rgba(255,255,255,0.72)" font-family="Monaco, monospace" font-size="11">+12,000 kg (IN-004)</text>

                    <!-- Footer badge -->
                    <text x="20" y="276" fill="rgba(255,255,255,0.55)" font-family="Monaco, monospace" font-size="10">LOCK: FOR UPDATE · ANTI STOK NEGATIF</text>
                </svg>
            </div>
        </section>

        <!-- Big Typographic Stat Strip -->
        <div class="stat-strip">
            <div>
                <div class="stat-item-num"><span>1</span> Subdomain</div>
                <div class="stat-item-label">Terisolasi per Bisnis</div>
            </div>
            <div>
                <div class="stat-item-num"><span>0</span> Minus</div>
                <div class="stat-item-label">Stok Selalu Terkunci</div>
            </div>
            <div>
                <div class="stat-item-num"><span>6</span> Izin</div>
                <div class="stat-item-label">Kontrol Admin Gudang</div>
            </div>
            <div>
                <div class="stat-item-num"><span>4</span> CSV</div>
                <div class="stat-item-label">Laporan Siap Unduh</div>
            </div>
        </div>

        <section id="fitur" class="landing-section">
            <h2 class="landing-section-title">Semua yang dibutuhkan tim gudang.</h2>
            <p class="landing-section-sub">
                Dirancang ringkas agar pemilik usaha dan admin gudang langsung paham tanpa pelatihan rumit.
            </p>

            <div class="feature-grid">
                <div class="feature-card-dark">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi katalog dan matriks gudang">
                            <rect x="12" y="16" width="110" height="88" rx="8" fill="#150f23" stroke="#362d59"/>
                            <rect x="24" y="28" width="52" height="10" rx="3" fill="#c2ef4e"/>
                            <rect x="24" y="48" width="82" height="8" rx="2" fill="rgba(255,255,255,0.28)"/>
                            <rect x="24" y="64" width="68" height="8" rx="2" fill="rgba(255,255,255,0.18)"/>
                            <rect x="24" y="80" width="76" height="8" rx="2" fill="rgba(255,255,255,0.18)"/>
                            <path d="M126 60 H164" stroke="#c2ef4e" stroke-width="2" stroke-dasharray="4 3"/>
                            <rect x="170" y="16" width="218" height="24" rx="6" fill="#150f23" stroke="#362d59"/>
                            <text x="182" y="32" fill="#ffffff" font-family="Monaco, monospace" font-size="11">GDG-A   240 pcs   [Tersedia]</text>
                            <rect x="170" y="48" width="218" height="24" rx="6" fill="#150f23" stroke="#362d59"/>
                            <text x="182" y="64" fill="#fa7faa" font-family="Monaco, monospace" font-size="11">GDG-B     8 pcs   [Menipis]</text>
                            <rect x="170" y="80" width="218" height="24" rx="6" fill="#150f23" stroke="#362d59"/>
                            <text x="182" y="96" fill="rgba(255,255,255,0.65)" font-family="Monaco, monospace" font-size="11">GDG-C     0 pcs   [Habis]</text>
                        </svg>
                    </div>
                    <h3>Multi-Gudang &amp; Status Stok</h3>
                    <p>Satu produk dibagi ke banyak gudang. Status Tersedia, Menipis, dan Habis dihitung otomatis.</p>
                </div>

                <div class="feature-card-dark">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi ledger transaksi dan reversal">
                            <rect x="12" y="16" width="176" height="88" rx="8" fill="#150f23" stroke="#362d59"/>
                            <text x="26" y="40" fill="#c2ef4e" font-family="Monaco, monospace" font-size="12" font-weight="700">IN-202612-0001</text>
                            <text x="26" y="60" fill="#ffffff" font-family="Monaco, monospace" font-size="11">Sebelum : 10</text>
                            <text x="26" y="76" fill="#c2ef4e" font-family="Monaco, monospace" font-size="11">Masuk   : +25</text>
                            <text x="26" y="92" fill="#ffffff" font-family="Monaco, monospace" font-size="11">Sesudah : 35</text>
                            <path d="M192 60 H216" stroke="#fa7faa" stroke-width="2"/>
                            <rect x="220" y="16" width="168" height="88" rx="8" fill="#150f23" stroke="#fa7faa"/>
                            <text x="234" y="40" fill="#fa7faa" font-family="Monaco, monospace" font-size="12" font-weight="700">REV-202612-0001</text>
                            <text x="234" y="62" fill="rgba(255,255,255,0.75)" font-family="Rubik, sans-serif" font-size="11">Koreksi tanpa hapus</text>
                            <text x="234" y="80" fill="rgba(255,255,255,0.75)" font-family="Rubik, sans-serif" font-size="11">riwayat lama</text>
                        </svg>
                    </div>
                    <h3>Ledger Permanen &amp; Reversal</h3>
                    <p>Transaksi terkunci atomik saat diposting. Salah input dikoreksi lewat Reversal khusus Owner.</p>
                </div>

                <div class="feature-card-dark">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi hak akses admin gudang">
                            <circle cx="54" cy="48" r="18" fill="#422082" stroke="#6a5fc1" stroke-width="1.5"/>
                            <circle cx="54" cy="43" r="6" fill="#ffffff"/>
                            <path d="M40 60 C42 52, 66 52, 68 60" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
                            <text x="26" y="88" fill="rgba(255,255,255,0.75)" font-family="Rubik, sans-serif" font-size="11">Admin Gudang</text>
                            <rect x="120" y="18" width="124" height="24" rx="5" fill="#150f23" stroke="#c2ef4e"/>
                            <text x="130" y="34" fill="#c2ef4e" font-family="Monaco, monospace" font-size="11">✓ stock.in</text>
                            <rect x="120" y="48" width="124" height="24" rx="5" fill="#150f23" stroke="#c2ef4e"/>
                            <text x="130" y="64" fill="#c2ef4e" font-family="Monaco, monospace" font-size="11">✓ stock.view</text>
                            <rect x="120" y="78" width="124" height="24" rx="5" fill="#150f23" stroke="#362d59"/>
                            <text x="130" y="94" fill="rgba(255,255,255,0.45)" font-family="Monaco, monospace" font-size="11">× stock.reverse</text>
                            <rect x="260" y="18" width="128" height="84" rx="8" fill="#150f23" stroke="#6a5fc1"/>
                            <text x="274" y="44" fill="#ffffff" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Cabang</text>
                            <text x="274" y="64" fill="#c2ef4e" font-family="Rubik, sans-serif" font-size="11">● Diizinkan</text>
                            <text x="274" y="84" fill="rgba(255,255,255,0.45)" font-family="Rubik, sans-serif" font-size="11">Gudang Pusat: ×</text>
                        </svg>
                    </div>
                    <h3>Hak Akses per Gudang</h3>
                    <p>Batasi Admin Gudang hanya pada lokasi tugas dan izin aksi yang diperlukan.</p>
                </div>

                <div class="feature-card-dark">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi grafik pergerakan dan ekspor CSV">
                            <rect x="12" y="16" width="248" height="88" rx="8" fill="#150f23" stroke="#362d59"/>
                            <rect x="34" y="54" width="22" height="36" rx="3" fill="#6a5fc1"/>
                            <rect x="68" y="34" width="22" height="56" rx="3" fill="#c2ef4e"/>
                            <rect x="102" y="46" width="22" height="44" rx="3" fill="#fa7faa"/>
                            <rect x="136" y="28" width="22" height="62" rx="3" fill="#c2ef4e"/>
                            <rect x="170" y="40" width="22" height="50" rx="3" fill="#6a5fc1"/>
                            <rect x="204" y="58" width="22" height="32" rx="3" fill="#fa7faa"/>
                            <rect x="274" y="24" width="114" height="72" rx="8" fill="#150f23" stroke="#c2ef4e"/>
                            <text x="294" y="56" fill="#c2ef4e" font-family="Monaco, monospace" font-size="15" font-weight="700">.CSV</text>
                            <text x="294" y="76" fill="rgba(255,255,255,0.72)" font-family="Rubik, sans-serif" font-size="11">Kartu Stok &amp; Rekap</text>
                        </svg>
                    </div>
                    <h3>Kartu Stok &amp; Ekspor CSV</h3>
                    <p>Saldo awal, masuk, keluar, hingga saldo akhir siap diunduh dalam format CSV.</p>
                </div>
            </div>
        </section>

        <section id="cara-kerja" class="landing-section" style="padding-top:0;">
            <h2 class="landing-section-title">Mulai dalam 3 langkah.</h2>
            <p class="landing-section-sub">
                Dilengkapi Quest interaktif di dashboard Owner untuk memandu pengisian data pertama.
            </p>

            <div class="steps-grid">
                <div class="step-card-dark">
                    <span class="step-num">01</span>
                    <h3>Aktivasi Subdomain</h3>
                    <p>Platform menyiapkan subdomain khusus bisnis, akun Owner, dan 5 satuan standar.</p>
                </div>
                <div class="step-card-dark">
                    <span class="step-num">02</span>
                    <h3>Ikuti Quest Awal</h3>
                    <p>Buat gudang pertama, daftarkan produk, dan undang Admin Gudang lewat checklist.</p>
                </div>
                <div class="step-card-dark">
                    <span class="step-num">03</span>
                    <h3>Pantau Ledger</h3>
                    <p>Catat stok masuk, keluar, dan opname dari desktop atau ponsel di area gudang.</p>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="landing-light">
    <div class="landing-container">
        <section id="paket" class="landing-section">
            <h2 class="landing-section-title">Dua paket yang jelas.</h2>
            <p class="landing-section-sub">
                Kapasitas gudang, user, dan produk diatur transparan di panel platform.
            </p>

            <div class="pricing-grid">
                <div class="card-pricing">
                    <div>
                        <p class="pricing-tier-name">Trial</p>
                        <div class="pricing-headline">Uji Coba</div>
                        <ul class="pricing-list">
                            <li>✓ Subdomain tenant terisolasi</li>
                            <li>✓ Katalog terpusat &amp; ledger</li>
                            <li>✓ Batas kuota terukur</li>
                            <li>✓ 4 laporan &amp; ekspor CSV</li>
                        </ul>
                    </div>
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary btn-block">Kelola di Platform</a>
                </div>

                <div class="card-pricing-featured">
                    <div>
                        <p class="pricing-tier-name">Standard</p>
                        <div class="pricing-headline">Produksi</div>
                        <ul class="pricing-list">
                            <li>✓ Semua fitur Trial</li>
                            <li>✓ Kapasitas gudang &amp; tim fleksibel</li>
                            <li>✓ Reversal &amp; Activity Log penuh</li>
                            <li>✓ Pengelolaan status tenant</li>
                        </ul>
                    </div>
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-inverted btn-block">Masuk Platform</a>
                </div>
            </div>
        </section>

        <section id="keamanan" class="landing-section" style="padding-top:0;">
            <div class="card arch-card">
                <div>
                    <h2 style="margin:0 0 var(--space-sm);font-family:var(--font-display);font-size:28px;font-weight:600;">Isolasi Tenant Berlapis</h2>
                    <p style="margin:0 0 var(--space-lg);color:var(--color-ink-muted);font-size:15px;line-height:1.7;">
                        Identitas tenant ditentukan dari hostname di server, dikunci dengan foreign key komposit, dan dilindungi cookie host-only.
                    </p>
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary">Buka Panel Platform</a>
                </div>

                <!-- Security Flow Illustration -->
                <div style="background:var(--color-surface-subtle);border:1px solid var(--color-hairline-cloud);border-radius:var(--radius-xl);padding:var(--space-lg);">
                    <svg viewBox="0 0 420 130" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram alur isolasi tenant">
                        <rect x="8" y="38" width="96" height="54" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                        <text x="20" y="62" fill="#1f1633" font-family="Monaco, monospace" font-size="11" font-weight="700">Host</text>
                        <text x="20" y="78" fill="#5a546b" font-family="Monaco, monospace" font-size="10">Subdomain</text>

                        <path d="M106 65 H132" stroke="#150f23" stroke-width="2"/>
                        <rect x="134" y="38" width="114" height="54" rx="8" fill="#150f23"/>
                        <text x="148" y="62" fill="#c2ef4e" font-family="Monaco, monospace" font-size="11" font-weight="700">TenantFilter</text>
                        <text x="148" y="78" fill="rgba(255,255,255,0.72)" font-family="Monaco, monospace" font-size="10">Session Check</text>

                        <path d="M250 65 H276" stroke="#150f23" stroke-width="2"/>
                        <rect x="278" y="38" width="134" height="54" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                        <text x="290" y="62" fill="#1f1633" font-family="Monaco, monospace" font-size="11" font-weight="700">InnoDB FK</text>
                        <text x="290" y="78" fill="#5a546b" font-family="Monaco, monospace" font-size="10">(tenant_id, id)</text>
                    </svg>
                </div>
            </div>
        </section>
    </div>

    <div class="lime-divider" aria-hidden="true">
        <svg viewBox="0 0 1200 16" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 8 Q 30 2, 60 8 T 120 8 T 180 8 T 240 8 T 300 8 T 360 8 T 420 8 T 480 8 T 540 8 T 600 8 T 660 8 T 720 8 T 780 8 T 840 8 T 900 8 T 960 8 T 1020 8 T 1080 8 T 1140 8 T 1200 8" stroke="#c2ef4e" stroke-width="3" fill="none"/>
        </svg>
    </div>

    <footer class="landing-footer">
        <div class="landing-container landing-footer-inner">
            <div>
                <strong style="font-family:var(--font-display);">STOQ</strong> — SaaS Manajemen Gudang Multi-Tenant
            </div>
            <div style="color:var(--color-ink-muted);">
                Platform: <a href="<?= esc($platformLoginUrl) ?>" class="mono"><?= esc('app.' . $baseDomain . $portPart) ?></a>
            </div>
        </div>
    </footer>
</div>

</body>
</html>
