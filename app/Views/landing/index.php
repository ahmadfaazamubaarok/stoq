<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STOQ — Manajemen Gudang &amp; Inventori Multi-Owner</title>
    <?= $this->include('partials/_pwa_head') ?>
    <link rel="stylesheet" href="/assets/css/stoq.css">
    <link rel="stylesheet" href="/assets/css/landing.css">
</head>
<body class="landing-light">

<div class="landing-light">
    <div class="landing-container">
        <header class="landing-nav">
            <a href="/" class="stoq-brand">
                <img src="/assets/icons/logo-stoq.svg" alt="STOQ" width="28" height="28">
                STOQ
                <span class="stoq-brand-chip">SaaS</span>
            </a>

            <nav class="landing-nav-links" aria-label="Navigasi landing">
                <a href="#usaha">Usaha</a>
                <a href="#fitur">Fitur</a>
                <a href="#paket">Paket</a>
                <a href="#blog">Blog</a>
                <a href="#keamanan">Keamanan</a>
            </nav>

            <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary" style="min-height:40px;padding:8px 16px;">
                Masuk Platform
            </a>
        </header>

        <!-- Hero Section -->
        <section class="landing-hero">
            <div>
                <p class="landing-eyebrow">SaaS Inventori Multi-Gudang Indonesia</p>
                <h1 class="landing-hero-title">
                    Banyak gudang.<br><span class="chip-lime">Satu</span> kendali.
                </h1>
                <p class="landing-hero-body">
                    Satu katalog terpusat, saldo stok terpisah per gudang, dan ledger mutasi permanen yang tidak bisa dihapus diam-diam — dirancang khusus untuk UMKM, toko, dan distributor di Indonesia.
                </p>
                <div class="landing-hero-actions">
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary">Masuk Platform</a>
                    <a href="#fitur" class="btn btn-outline">Pelajari Fitur</a>
                </div>
            </div>

            <!-- Hero Multi-Warehouse Architecture Illustration -->
            <div class="hero-visual" aria-label="Ilustrasi arsitektur multi-gudang STOQ">
                <svg viewBox="0 0 460 300" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram satu katalog ke banyak gudang">
                    <!-- Subdomain Pill -->
                    <rect x="20" y="16" width="190" height="32" rx="6" fill="#ffffff" stroke="#cfcfdb"/>
                    <circle cx="36" cy="32" r="4" fill="#c2ef4e" stroke="#1f1633" stroke-width="1"/>
                    <text x="48" y="36" fill="#1f1633" font-family="Monaco, monospace" font-size="11">budi.<?= esc($baseDomain) ?></text>

                    <!-- Catalog Hub -->
                    <rect x="20" y="72" width="150" height="156" rx="12" fill="#ffffff" stroke="#6a5fc1" stroke-width="1.5"/>
                    <rect x="34" y="88" width="66" height="20" rx="4" fill="#c2ef4e"/>
                    <text x="42" y="102" fill="#150f23" font-family="Rubik, sans-serif" font-size="10" font-weight="700">KATALOG</text>
                    <text x="34" y="132" fill="#1f1633" font-family="Rubik, sans-serif" font-size="13" font-weight="600">SKU-001</text>
                    <text x="34" y="150" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Kopi Arabika · kg</text>
                    <line x1="34" y1="168" x2="156" y2="168" stroke="#e5e7eb"/>
                    <text x="34" y="190" fill="#1f1633" font-family="Rubik, sans-serif" font-size="13" font-weight="600">SKU-002</text>
                    <text x="34" y="208" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Kemasan Box · pcs</text>

                    <!-- Connector Lines -->
                    <path d="M170 120 C 215 120, 215 76, 260 76" stroke="#166534" stroke-width="2" stroke-dasharray="4 4"/>
                    <path d="M170 150 L 260 150" stroke="#fa7faa" stroke-width="2"/>
                    <path d="M170 180 C 215 180, 215 224, 260 224" stroke="#6a5fc1" stroke-width="2"/>

                    <!-- Warehouse 1 -->
                    <rect x="260" y="48" width="180" height="56" rx="10" fill="#ffffff" stroke="#cfcfdb"/>
                    <text x="276" y="70" fill="#1f1633" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Pusat</text>
                    <text x="276" y="88" fill="#166534" font-family="Monaco, monospace" font-size="11">● 50,000 kg (Tersedia)</text>

                    <!-- Warehouse 2 -->
                    <rect x="260" y="122" width="180" height="56" rx="10" fill="#ffffff" stroke="#cfcfdb"/>
                    <text x="276" y="144" fill="#1f1633" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Cabang</text>
                    <text x="276" y="162" fill="#92400e" font-family="Monaco, monospace" font-size="11">▲ 4,500 kg (Menipis)</text>

                    <!-- Warehouse 3 -->
                    <rect x="260" y="196" width="180" height="56" rx="10" fill="#ffffff" stroke="#cfcfdb"/>
                    <text x="276" y="218" fill="#1f1633" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Toko</text>
                    <text x="276" y="236" fill="#5a546b" font-family="Monaco, monospace" font-size="11">+12,000 kg (IN-004)</text>

                    <!-- Footer badge -->
                    <text x="20" y="276" fill="#5a546b" font-family="Monaco, monospace" font-size="10">LOCK: FOR UPDATE · ANTI STOK NEGATIF</text>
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
    </div>

    <!-- Jenis Usaha Section (Olsera "Usaha" pattern) -->
    <div class="landing-section-tinted" style="margin-top:72px;">
        <div class="landing-container">
            <section id="usaha" class="landing-section">
                <p class="landing-eyebrow">Cocok Untuk Berbagai Skala Usaha</p>
                <h2 class="landing-section-title">Satu sistem untuk berbagai model gudang.</h2>
                <p class="landing-section-sub">
                    Dari toko ritel dengan cabang hingga distributor yang mengelola satuan curah dan kemasan, semua tercatat rapi dalam satu katalog.
                </p>

                <div class="usecase-grid">
                    <div class="usecase-card">
                        <span class="usecase-tag">Ritel &amp; Toko</span>
                        <h3>Toko Multi-Cabang</h3>
                        <p>Pantau saldo barang di Gudang Pusat dan etalase cabang secara terpisah lewat matriks stok tanpa perlu duplikasi SKU.</p>
                    </div>

                    <div class="usecase-card">
                        <span class="usecase-tag">Distributor</span>
                        <h3>Grosir &amp; Logistik</h3>
                        <p>Catat barang masuk dan keluar banyak item sekaligus. Satuan mendukung desimal (kg, liter) maupun bulat (pcs, dus).</p>
                    </div>

                    <div class="usecase-card">
                        <span class="usecase-tag">UMKM &amp; Produksi</span>
                        <h3>Stok Bahan Baku</h3>
                        <p>Atur batas minimum stok per produk per gudang agar status Tersedia, Menipis, dan Habis langsung terlihat di dashboard.</p>
                    </div>

                    <div class="usecase-card">
                        <span class="usecase-tag">Tim Lapangan</span>
                        <h3>Operasional Terdelegasi</h3>
                        <p>Tugaskan Admin Gudang khusus untuk lokasi tertentu dengan kontrol 6 izin aksi agar data gudang lain tetap terjaga.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="landing-container">
        <!-- Fitur Utama -->
        <section id="fitur" class="landing-section">
            <p class="landing-eyebrow">Modul Inti STOQ</p>
            <h2 class="landing-section-title">Semua yang dibutuhkan tim gudang.</h2>
            <p class="landing-section-sub">
                Dirancang ringkas agar pemilik usaha dan admin gudang langsung paham tanpa pelatihan rumit.
            </p>

            <div class="feature-grid">
                <div class="feature-card-light">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi katalog dan matriks gudang">
                            <rect x="12" y="16" width="110" height="88" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                            <rect x="24" y="28" width="52" height="10" rx="3" fill="#c2ef4e"/>
                            <rect x="24" y="48" width="82" height="8" rx="2" fill="#cfcfdb"/>
                            <rect x="24" y="64" width="68" height="8" rx="2" fill="#e5e7eb"/>
                            <rect x="24" y="80" width="76" height="8" rx="2" fill="#e5e7eb"/>
                            <path d="M126 60 H164" stroke="#6a5fc1" stroke-width="2" stroke-dasharray="4 3"/>
                            <rect x="170" y="16" width="218" height="24" rx="6" fill="#ffffff" stroke="#cfcfdb"/>
                            <text x="182" y="32" fill="#166534" font-family="Monaco, monospace" font-size="11">GDG-A   240 pcs   [Tersedia]</text>
                            <rect x="170" y="48" width="218" height="24" rx="6" fill="#ffffff" stroke="#cfcfdb"/>
                            <text x="182" y="64" fill="#92400e" font-family="Monaco, monospace" font-size="11">GDG-B     8 pcs   [Menipis]</text>
                            <rect x="170" y="80" width="218" height="24" rx="6" fill="#ffffff" stroke="#cfcfdb"/>
                            <text x="182" y="96" fill="#5a546b" font-family="Monaco, monospace" font-size="11">GDG-C     0 pcs   [Habis]</text>
                        </svg>
                    </div>
                    <h3>Multi-Gudang &amp; Status Stok</h3>
                    <p>Satu produk dibagi ke banyak gudang. Status Tersedia, Menipis, dan Habis dihitung otomatis berdasarkan batas minimum.</p>
                </div>

                <div class="feature-card-light">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi ledger transaksi dan reversal">
                            <rect x="12" y="16" width="176" height="88" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                            <text x="26" y="40" fill="#6a5fc1" font-family="Monaco, monospace" font-size="12" font-weight="700">IN-202612-0001</text>
                            <text x="26" y="60" fill="#1f1633" font-family="Monaco, monospace" font-size="11">Sebelum : 10</text>
                            <text x="26" y="76" fill="#166534" font-family="Monaco, monospace" font-size="11">Masuk   : +25</text>
                            <text x="26" y="92" fill="#1f1633" font-family="Monaco, monospace" font-size="11">Sesudah : 35</text>
                            <path d="M192 60 H216" stroke="#fa7faa" stroke-width="2"/>
                            <rect x="220" y="16" width="168" height="88" rx="8" fill="#ffffff" stroke="#fa7faa" stroke-width="1.5"/>
                            <text x="234" y="40" fill="#991b1b" font-family="Monaco, monospace" font-size="12" font-weight="700">REV-202612-0001</text>
                            <text x="234" y="62" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Koreksi tanpa hapus</text>
                            <text x="234" y="80" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">riwayat lama</text>
                        </svg>
                    </div>
                    <h3>Ledger Permanen &amp; Reversal</h3>
                    <p>Transaksi masuk, keluar, dan opname terkunci atomik saat diposting. Salah input dikoreksi lewat Reversal khusus Owner.</p>
                </div>

                <div class="feature-card-light">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi hak akses admin gudang">
                            <circle cx="54" cy="48" r="18" fill="#ffffff" stroke="#6a5fc1" stroke-width="1.5"/>
                            <circle cx="54" cy="43" r="6" fill="#1f1633"/>
                            <path d="M40 60 C42 52, 66 52, 68 60" stroke="#1f1633" stroke-width="2" stroke-linecap="round"/>
                            <text x="26" y="88" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Admin Gudang</text>
                            <rect x="120" y="18" width="124" height="24" rx="5" fill="#f0fdf4" stroke="#bbf7d0"/>
                            <text x="130" y="34" fill="#166534" font-family="Monaco, monospace" font-size="11">✓ stock.in</text>
                            <rect x="120" y="48" width="124" height="24" rx="5" fill="#f0fdf4" stroke="#bbf7d0"/>
                            <text x="130" y="64" fill="#166534" font-family="Monaco, monospace" font-size="11">✓ stock.view</text>
                            <rect x="120" y="78" width="124" height="24" rx="5" fill="#ffffff" stroke="#e5e7eb"/>
                            <text x="130" y="94" fill="#5a546b" font-family="Monaco, monospace" font-size="11">× stock.reverse</text>
                            <rect x="260" y="18" width="128" height="84" rx="8" fill="#ffffff" stroke="#6a5fc1" stroke-width="1.5"/>
                            <text x="274" y="44" fill="#1f1633" font-family="Rubik, sans-serif" font-size="12" font-weight="600">Gudang Cabang</text>
                            <text x="274" y="64" fill="#166534" font-family="Rubik, sans-serif" font-size="11">● Diizinkan</text>
                            <text x="274" y="84" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Gudang Pusat: ×</text>
                        </svg>
                    </div>
                    <h3>Hak Akses per Gudang</h3>
                    <p>Batasi Admin Gudang hanya pada lokasi tugas dan izin aksi yang diperlukan. Perubahan izin berlaku langsung dari database.</p>
                </div>

                <div class="feature-card-light">
                    <div class="feature-illust">
                        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi grafik pergerakan dan ekspor CSV">
                            <rect x="12" y="16" width="248" height="88" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                            <rect x="34" y="54" width="22" height="36" rx="3" fill="#6a5fc1"/>
                            <rect x="68" y="34" width="22" height="56" rx="3" fill="#c2ef4e"/>
                            <rect x="102" y="46" width="22" height="44" rx="3" fill="#fa7faa"/>
                            <rect x="136" y="28" width="22" height="62" rx="3" fill="#c2ef4e"/>
                            <rect x="170" y="40" width="22" height="50" rx="3" fill="#6a5fc1"/>
                            <rect x="204" y="58" width="22" height="32" rx="3" fill="#fa7faa"/>
                            <rect x="274" y="24" width="114" height="72" rx="8" fill="#ffffff" stroke="#150f23" stroke-width="1.5"/>
                            <text x="294" y="56" fill="#1f1633" font-family="Monaco, monospace" font-size="15" font-weight="700">.CSV</text>
                            <text x="294" y="76" fill="#5a546b" font-family="Rubik, sans-serif" font-size="11">Kartu Stok &amp; Rekap</text>
                        </svg>
                    </div>
                    <h3>4 Laporan &amp; Ekspor CSV</h3>
                    <p>Laporan stok saat ini, kartu stok dari ledger, rekap pergerakan, dan produk menipis/habis siap diunduh dalam format CSV.</p>
                </div>
            </div>
        </section>

        <!-- Cara Kerja -->
        <section id="cara-kerja" class="landing-section" style="padding-top:0;">
            <p class="landing-eyebrow">Alur Mulai Cepat</p>
            <h2 class="landing-section-title">Mulai dalam 3 langkah.</h2>
            <p class="landing-section-sub">
                Dilengkapi Onboarding Quest 5 langkah di dashboard Owner untuk memandu pengisian data pertama secara otomatis.
            </p>

            <div class="steps-grid">
                <div class="step-card-light">
                    <span class="step-num">01</span>
                    <h3>Aktivasi Subdomain</h3>
                    <p>Platform menyiapkan subdomain khusus bisnis, akun Owner, dan 5 satuan standar (pcs, kg, liter, dus, box).</p>
                </div>
                <div class="step-card-light">
                    <span class="step-num">02</span>
                    <h3>Ikuti Quest Awal</h3>
                    <p>Buat gudang pertama, daftarkan produk, dan undang Admin Gudang lewat checklist interaktif.</p>
                </div>
                <div class="step-card-light">
                    <span class="step-num">03</span>
                    <h3>Pantau Ledger</h3>
                    <p>Catat stok masuk, keluar, dan opname multi-item dari browser desktop maupun ponsel di area gudang.</p>
                </div>
            </div>
        </section>

        <!-- Paket & Harga (Olsera "Harga" pattern) -->
        <section id="paket" class="landing-section" style="padding-top:0;">
            <p class="landing-eyebrow">Paket Layanan</p>
            <h2 class="landing-section-title">Dua paket yang jelas.</h2>
            <p class="landing-section-sub">
                Kapasitas gudang, jumlah user, dan jumlah produk diatur transparan oleh pengelola platform sesuai kebutuhan owner.
            </p>

            <div class="pricing-grid">
                <div class="card-pricing">
                    <div>
                        <p class="pricing-tier-name">Trial</p>
                        <div class="pricing-headline">Uji Coba</div>
                        <ul class="pricing-list">
                            <li>✓ Subdomain owner terisolasi</li>
                            <li>✓ Katalog terpusat &amp; ledger stok</li>
                            <li>✓ Batas kuota gudang, user &amp; produk terukur</li>
                            <li>✓ 4 laporan &amp; ekspor CSV (WIB)</li>
                        </ul>
                    </div>
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-outline btn-block">Kelola di Platform</a>
                </div>

                <div class="card-pricing-featured">
                    <div>
                        <p class="pricing-tier-name">Standard</p>
                        <div class="pricing-headline">Produksi</div>
                        <ul class="pricing-list">
                            <li>✓ Semua fitur paket Trial</li>
                            <li>✓ Kapasitas gudang &amp; tim fleksibel</li>
                            <li>✓ Reversal transaksi &amp; Activity Log penuh</li>
                            <li>✓ Pengelolaan status owner (Aktif / Tangguhkan)</li>
                        </ul>
                    </div>
                    <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary btn-block">Masuk Platform</a>
                </div>
            </div>
        </section>
    </div>

    <!-- Blog & Panduan Informasi Layanan (Olsera "Blog" pattern) -->
    <div class="landing-section-tinted">
        <div class="landing-container">
            <section id="blog" class="landing-section">
                <p class="landing-eyebrow">Blog &amp; Panduan Layanan</p>
                <h2 class="landing-section-title">Pelajari cara kerja sistem STOQ.</h2>
                <p class="landing-section-sub">
                    Artikel ringkas seputar manajemen inventori multi-gudang, audit ledger, dan kontrol akses tim operasional.
                </p>

                <div class="blog-grid">
                    <article class="blog-card">
                        <div>
                            <div class="blog-meta">
                                <span class="blog-cat">Ledger &amp; Audit</span>
                                <span>Panduan Inti</span>
                            </div>
                            <h3 style="margin-top:var(--space-sm);margin-bottom:var(--space-sm);">Mengapa Transaksi Stok di STOQ Tidak Bisa Dihapus?</h3>
                            <p>Mengenal prinsip append-only ledger, penguncian baris FOR UPDATE untuk mencegah stok minus, serta cara mengoreksi salah input lewat Reversal.</p>
                        </div>
                        <button type="button" class="blog-read-btn" data-article="ledger">Baca Panduan</button>
                    </article>

                    <article class="blog-card">
                        <div>
                            <div class="blog-meta">
                                <span class="blog-cat">Hak Akses</span>
                                <span>Operasional</span>
                            </div>
                            <h3 style="margin-top:var(--space-sm);margin-bottom:var(--space-sm);">Membagi Tugas Admin Gudang dengan 6 Izin Granular</h3>
                            <p>Cara membatasi staf gudang agar hanya melihat lokasi tugasnya dan menjalankan aksi spesifik seperti stok masuk, keluar, atau opname.</p>
                        </div>
                        <button type="button" class="blog-read-btn" data-article="akses">Baca Panduan</button>
                    </article>

                    <article class="blog-card">
                        <div>
                            <div class="blog-meta">
                                <span class="blog-cat">Laporan</span>
                                <span>Analitik CSV</span>
                            </div>
                            <h3 style="margin-top:var(--space-sm);margin-bottom:var(--space-sm);">4 Laporan Wajib &amp; Membaca Kartu Stok dari Ledger</h3>
                            <p>Panduan memantau saldo awal, mutasi masuk-keluar, produk menipis, hingga mengunduh rekap CSV yang aman dibuka di spreadsheet.</p>
                        </div>
                        <button type="button" class="blog-read-btn" data-article="laporan">Baca Panduan</button>
                    </article>
                </div>
            </section>
        </div>
    </div>

    <div class="landing-container">
        <!-- Keamanan -->
        <section id="keamanan" class="landing-section">
            <div class="card arch-card">
                <div>
                    <p class="landing-eyebrow" style="margin-bottom:var(--space-xs);">Arsitektur Multi-Owner</p>
                    <h2 style="margin:0 0 var(--space-sm);font-family:var(--font-display);font-size:28px;font-weight:600;">Isolasi Owner Berlapis</h2>
                    <p style="margin:0 0 var(--space-lg);color:var(--color-ink-muted);font-size:15px;line-height:1.7;">
                        Identitas owner ditentukan dari hostname di server melalui TenantFilter, dikunci dengan foreign key komposit <code>(tenant_id, id)</code> di InnoDB, dan dilindungi cookie sesi host-only.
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
                        <rect x="134" y="38" width="114" height="54" rx="8" fill="#ffffff" stroke="#6a5fc1" stroke-width="1.5"/>
                        <text x="148" y="62" fill="#6a5fc1" font-family="Monaco, monospace" font-size="11" font-weight="700">TenantFilter</text>
                        <text x="148" y="78" fill="#5a546b" font-family="Monaco, monospace" font-size="10">Session Check</text>

                        <path d="M250 65 H276" stroke="#150f23" stroke-width="2"/>
                        <rect x="278" y="38" width="134" height="54" rx="8" fill="#ffffff" stroke="#cfcfdb"/>
                        <text x="290" y="62" fill="#1f1633" font-family="Monaco, monospace" font-size="11" font-weight="700">InnoDB FK</text>
                        <text x="290" y="78" fill="#5a546b" font-family="Monaco, monospace" font-size="10">(tenant_id, id)</text>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Closing CTA Banner -->
        <section class="landing-section" style="padding-top:0;">
            <div class="cta-banner">
                <div>
                    <h2 style="margin:0 0 var(--space-xs);font-family:var(--font-display);font-size:28px;font-weight:600;color:var(--color-ink-deep);">
                        Siap merapikan stok multi-gudang bisnis Anda?
                    </h2>
                    <p style="margin:0;color:var(--color-ink-muted);font-size:15px;">
                        Kelola owner, aktifkan subdomain baru, dan pantau ringkasan platform dari satu panel.
                    </p>
                </div>
                <a href="<?= esc($platformLoginUrl) ?>" class="btn btn-primary">Masuk Platform</a>
            </div>
        </section>
    </div>

    <div class="lime-divider" aria-hidden="true">
        <svg viewBox="0 0 1200 16" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 8 Q 30 2, 60 8 T 120 8 T 180 8 T 240 8 T 300 8 T 360 8 T 420 8 T 480 8 T 540 8 T 600 8 T 660 8 T 720 8 T 780 8 T 840 8 T 900 8 T 960 8 T 1020 8 T 1080 8 T 1140 8 T 1200 8" stroke="#c2ef4e" stroke-width="3" fill="none"/>
        </svg>
    </div>

    <footer class="landing-footer">
        <div class="landing-container">
            <div class="landing-footer-grid">
                <div>
                    <a href="/" class="stoq-brand" style="margin-bottom:var(--space-sm);">
                        <img src="/assets/icons/logo-stoq.svg" alt="STOQ" width="28" height="28">
                        STOQ
                        <span class="stoq-brand-chip">SaaS</span>
                    </a>
                    <p style="margin:0;color:var(--color-ink-muted);line-height:1.65;max-width:280px;">
                        Platform SaaS manajemen gudang dan inventori multi-owner dengan katalog terpusat dan ledger stok permanen.
                    </p>
                </div>

                <div>
                    <h3 class="landing-footer-heading">Produk</h3>
                    <ul class="landing-footer-links">
                        <li><a href="#usaha">Jenis Usaha</a></li>
                        <li><a href="#fitur">Fitur Utama</a></li>
                        <li><a href="#cara-kerja">Cara Kerja</a></li>
                        <li><a href="#paket">Paket Layanan</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="landing-footer-heading">Informasi</h3>
                    <ul class="landing-footer-links">
                        <li><a href="#blog">Blog &amp; Panduan</a></li>
                        <li><a href="#keamanan">Isolasi Owner</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="landing-footer-heading">Akses Platform</h3>
                    <ul class="landing-footer-links">
                        <li><a href="<?= esc($platformLoginUrl) ?>">Login Super Admin</a></li>
                        <li><span class="mono" style="font-size:13px;color:var(--color-ink-muted);"><?= esc('app.' . $baseDomain . $portPart) ?></span></li>
                    </ul>
                </div>
            </div>

            <div class="landing-footer-bottom">
                <div>&copy; <?= date('Y') ?> STOQ — SaaS Manajemen Gudang Multi-Owner</div>
                <div>Waktu sistem: UTC · Tampilan: Asia/Jakarta (WIB)</div>
            </div>
        </div>
    </footer>
</div>

<!-- Blog Article Reader Modal -->
<div class="blog-modal-backdrop" id="blogModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="blogModalTitle">
    <div class="blog-modal">
        <div class="blog-modal-header">
            <div>
                <p class="landing-eyebrow" id="blogModalCat" style="margin-bottom:var(--space-xs);"></p>
                <h2 id="blogModalTitle" style="margin:0;font-family:var(--font-display);font-size:24px;font-weight:600;color:var(--color-ink-deep);"></h2>
            </div>
            <button type="button" class="blog-modal-close" id="blogModalClose" aria-label="Tutup panduan">&times;</button>
        </div>
        <div class="blog-modal-body" id="blogModalBody"></div>
    </div>
</div>

<script>
(function () {
    var articles = {
        ledger: {
            cat: 'Ledger & Audit',
            title: 'Mengapa Transaksi Stok di STOQ Tidak Bisa Dihapus?',
            html: '<p>Di STOQ, setiap perubahan stok dicatat sebagai baris permanen (<em>append-only</em>) pada tabel transaksi dan item ledger. Setiap baris menyimpan nilai <strong>qty_before</strong>, <strong>qty_change</strong>, dan <strong>qty_after</strong>.</p>' +
                  '<ul><li><strong>Anti Stok Negatif:</strong> Saldo gudang dikunci dengan <code>SELECT ... FOR UPDATE</code> saat transaksi diposting sehingga permintaan paralel tidak pernah membuat stok menjadi minus.</li>' +
                  '<li><strong>Koreksi via Reversal:</strong> Jika Admin Gudang salah mencatat jumlah, Owner dapat membuat transaksi <code>Reversal</code> yang membalik mutasi lama sambil tetap menjaga jejak audit.</li>' +
                  '<li><strong>Penyesuaian Opname:</strong> Selisih stok fisik dicatat melalui tipe transaksi <code>Adjustment</code> dengan alasan yang terekam di Activity Log.</li></ul>'
        },
        akses: {
            cat: 'Hak Akses',
            title: 'Membagi Tugas Admin Gudang dengan 6 Izin Granular',
            html: '<p>Pemilik usaha (Owner) memiliki akses penuh ke seluruh gudang dan fitur usahanya. Untuk tim lapangan, Owner dapat membuat akun <strong>Admin Gudang</strong> dan menentukan gudang mana saja yang boleh diakses.</p>' +
                  '<ul><li><code>stock.view</code> — Melihat daftar saldo stok di gudang yang ditugaskan.</li>' +
                  '<li><code>stock.in</code> &amp; <code>stock.out</code> — Mencatat barang masuk dan keluar (mendukung banyak item sekaligus).</li>' +
                  '<li><code>stock.adjust</code> — Melakukan stok opname / penyesuaian saldo.</li>' +
                  '<li><code>transaction.view</code> &amp; <code>report.view</code> — Melihat riwayat transaksi dan laporan khusus gudang tugasnya.</li></ul>' +
                  '<p>Setiap perubahan izin langsung dicek ke database pada request berikutnya, tanpa menunggu pengguna logout.</p>'
        },
        laporan: {
            cat: 'Laporan & Analitik CSV',
            title: '4 Laporan Wajib & Membaca Kartu Stok dari Ledger',
            html: '<p>STOQ menyediakan empat laporan inti yang dapat difilter berdasarkan gudang, produk, dan rentang tanggal (waktu Indonesia Barat / WIB):</p>' +
                  '<ul><li><strong>Stok Saat Ini:</strong> Ringkasan saldo aktif per gudang atau matriks seluruh gudang.</li>' +
                  '<li><strong>Kartu Stok:</strong> Riwayat kronologis saldo awal, masuk, keluar, dan saldo akhir per produk di satu gudang langsung dari ledger.</li>' +
                  '<li><strong>Rekap Pergerakan:</strong> Total kuantitas masuk dan keluar per produk pada periode tertentu.</li>' +
                  '<li><strong>Produk Menipis / Habis:</strong> Daftar SKU yang menyentuh batas minimum stok agar segera dilakukan pengadaan.</li></ul>' +
                  '<p>Seluruh laporan dapat diekspor ke format <strong>CSV</strong> dengan sanitasi formula untuk keamanan saat dibuka di Excel atau Google Sheets.</p>'
        }
    };

    var backdrop = document.getElementById('blogModalBackdrop');
    var titleEl  = document.getElementById('blogModalTitle');
    var catEl    = document.getElementById('blogModalCat');
    var bodyEl   = document.getElementById('blogModalBody');
    var closeBtn = document.getElementById('blogModalClose');

    function closeModal() {
        backdrop.classList.remove('is-open');
    }

    document.querySelectorAll('.blog-read-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var data = articles[btn.getAttribute('data-article')];
            if (!data) return;
            catEl.textContent   = data.cat;
            titleEl.textContent = data.title;
            bodyEl.innerHTML    = data.html;
            backdrop.classList.add('is-open');
            closeBtn.focus();
        });
    });

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
            closeModal();
        }
    });
})();
</script>

</body>
</html>
