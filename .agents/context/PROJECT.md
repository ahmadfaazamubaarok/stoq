# PROJECT CONTEXT

> Last updated: 2026-12-02 | Commit: (belum ada git repo)

## Ringkasan
STOQ adalah SaaS manajemen gudang dan inventori multi-tenant berbasis CodeIgniter 4 dan MySQL (InnoDB). Setiap pemilik usaha adalah satu tenant yang terisolasi pada tingkat baris (`tenant_id`) dan diakses lewat subdomain masing-masing.

## Tech stack
- Bahasa/Framework: PHP 8.3.37 (Apache), CodeIgniter v4.7.6 (`codeigniter4/appstarter`)
- Database: MySQL 8.4 (InnoDB, `utf8mb4` / `utf8mb4_unicode_ci`)
- Frontend: HTML/CSS/JS standar CI4 views (stack CSS/JS belum diputuskan, mengacu ke `DESIGN.md`)
- Environment/Container: Docker Desktop (`compose.yaml` + `Dockerfile`, nama stack `stoq`)
- Testing: PHPUnit 10.5.67 (`vendor/bin/phpunit`)

## Cara menjalankan
```bash
# jalankan container (app di port 5000, db MySQL di port 3306)
docker compose up -d --build

# cek status container
docker compose ps

# jalankan spark command di dalam container
docker compose exec app php spark migrate
docker compose exec app php spark routes

# jalankan test
docker compose exec app php vendor/bin/phpunit
```
- Akses lokal:
  - Platform / Super Admin (nantinya): `http://app.localhost:5000`
  - Tenant (nantinya): `http://<subdomain>.localhost:5000` (mis. `http://budi.localhost:5000`)
  - Default CI4 saat ini: `http://localhost:5000`

## Struktur folder
- `app/` - Kode aplikasi CodeIgniter 4 (Controllers, Models, Filters, Libraries/Services, Views, Config, Language, Database/Migrations)
- `public/` - Document root web server (`index.php`, `.htaccess`)
- `writable/` - Cache, logs, session, uploads (permissions writable dari container & host)
- `tests/` - PHPUnit tests
- `compose.yaml` & `Dockerfile` - Definisi Docker stack `stoq` (`stoq-app` + `stoq-db`)
- `PRD.md` - Spesifikasi produk & arsitektur (sumber kebenaran tunggal fungsional)
- `DESIGN.md` - Patokan visual UI/UX (token warna, tipografi, spacing, komponen)
- `.agents/` - Aturan, skill, dan konteks proyek (`PROJECT.md`)

## Arsitektur & alur utama
- Single database multi-tenant dengan `tenant_id` dan FK komposit `(tenant_id, id)` + `TenantModel`.
- Resolusi tenant dari hostname server melalui `TenantFilter` -> `TenantContext`.
- Mesin stok terpusat di `StockService` (append-only ledger `stock_transactions` & `stock_transaction_items`, row locking `FOR UPDATE`, anti stok negatif).
- Strategi backup DB (rencana): `mysqldump` harian terkompresi dengan retensi rotasi harian/mingguan di luar container (akan didetailkan di Fase 7).

## Konvensi
- Ikuti `PRD.md` bagian 0, 2, 9, 10, dan `DESIGN.md` bagian 12.
- Semua perubahan skema wajib via CI4 migration.
- Semua teks UI Bahasa Indonesia lewat `app/Language/id`.

## Env & konfigurasi
- `CI_ENVIRONMENT` - Mode environment (`development` / `production`)
- `app.baseURL` - Base URL fallback aplikasi (`http://localhost:5000/`, dioverride dinamis untuk host valid di `App::__construct`)
- `tenant.baseDomain` - Base domain tenant (`localhost` di dev)
- `tenant.appHost` - Host platform Super Admin (`app.localhost` di dev)
- `SUPERADMIN_NAME`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD` - Kredensial awal seeder Super Admin (hanya di `.env`, jangan dicatat nilainya)
- `database.default.hostname` - Host MySQL (`db` di Docker network)
- `database.default.database` - Nama database (`stoq`)
- `database.default.username` - User database
- `database.default.password` - Password database (hanya di `.env`, jangan dicatat)
- `database.default.DBDriver` - Driver DB (`MySQLi`)
- `database.default.port` - Port MySQL (`3306`)

## Keputusan penting
- [2026-12-02] Environment menggunakan Docker Desktop (`compose.yaml` + `Dockerfile`: PHP 8.3-apache di port `5000:80` & MySQL 8.4 di port `3306:3306`) karena PHP host adalah 7.4.33 sedangkan CI4 v4.7.6 membutuhkan PHP >= 8.1.
- [2026-12-02] Domain development lokal memakai `*.localhost:5000` (`app.localhost:5000`, `<tenant>.localhost:5000`).
- [2026-12-02] Project CodeIgniter 4 (`codeigniter4/appstarter` v4.7.6) diinisialisasi baru karena repo awal belum memiliki codebase CI4 (berbeda dari asumsi header `PRD.md`).

## Sedang dikerjakan
- [x] Seluruh fase MVP (Fase 0 – Fase 7) selesai. Siap digunakan / dikembangkan lebih lanjut.

## Masalah diketahui / TODO
- Git repository belum diinisialisasi (`git init`).
- `app/Config/App.php` (`$allowedHostnames`) perlu dikonfigurasi di Fase 1 agar mendukung multi-host (`app.localhost`, `*.localhost`).
- Bagian 19 `PRD.md` masih menyisakan konfirmasi: domain produksi, stack frontend (CSS/JS), dan nama plan/batas default (`trial`, `standard`).

## Changelog
- 2026-12-02 - **Fase 7 selesai (MVP Selesai)**: Audit keamanan & query `tenant_id`, verifikasi 404 pada seluruh file sensitif, auto-aktif `forceGlobalSecureRequests` & `Cookie::$secure` di produksi, polish `:focus-visible`, `DemoSeeder` (dev-only), `README.md` + checklist deploy produksi, dan seluruh test PHPUnit lulus.
- 2026-12-02 - Tambah **Landing Page Pemasaran** pada domain utama (`localhost:5000` / `www.localhost:5000`) menggunakan sistem dua-polaritas `DESIGN.md` (`TenantContext::isLanding()`, `Home::index()`, `landing/index.php`, `landing.css`); 25 PHPUnit tests (176 assertions) lulus.
- 2026-12-02 - Tambah **Onboarding Quest** (5 langkah otomatis dari kondisi DB + progress bar + tombol Sembunyikan setelah 100%) pada dashboard Owner (`TenantDashboardService::getOnboardingQuest()`, `dashboard/index.php`, `stoq.css`); 24 PHPUnit tests (171 assertions) lulus.
- 2026-12-02 - **Fase 6 selesai**: `InventoryService` (matriks semua gudang, stok per gudang, status Tersedia/Menipis/Habis, atur `min_stock`), `ReportService` (4 laporan: stok saat ini, kartu stok dari ledger, rekap pergerakan, menipis/habis + ekspor CSV anti-formula-injection), `TenantDashboardService`, `ActivityLogService`, controller & views (`inventory/`, `reports/`, `activity_logs/`, `dashboard/`), dan 24 PHPUnit tests (168 assertions) lulus.
- 2026-12-02 - **Fase 5 selesai**: Migrasi `stock_transactions` & `stock_transaction_items`, `StockService` (in/out/adjustment/reversal, row lock `FOR UPDATE`, counter `tenant_counters`, deadlock retry, anti stok negatif), `TransactionQueryService`, `TransactionController` (form multi-item + one-time submission token + endpoint `/api/warehouse-products`), 23 PHPUnit tests (150 assertions) lulus, dan uji concurrency paralel 2 proses pada stok 10 unit (masing-masing out 8) terbukti hanya 1 berhasil dan saldo akhir 2.000.
- 2026-12-02 - **Fase 4 selesai**: Migrasi `warehouse_user_access` (FK komposit), `PermissionService` (cek langsung ke DB tanpa cache sesi), `PermissionFilter`, `TenantUserService` (CRUD Warehouse Admin, penugasan gudang, checklist permission, batas user, reset password), `UserController` + views, dashboard tenant dinamis, dan 20 PHPUnit tests (125 assertions) lulus.
- 2026-12-02 - **Fase 3 selesai**: Migrasi `warehouses`, `categories`, `products`, `warehouse_stocks` (FK komposit + `CHECK (quantity >= 0)`), `TenantModel` subclasses, `PlanLimitService`, `WarehouseService`, `CategoryService`, `UnitService`, `ProductService`, controller & views Owner (`DESIGN.md`), dan 19 PHPUnit tests (104 assertions) lulus termasuk uji isolasi tenant & arsip.
- 2026-12-02 - **Fase 2 selesai**: Migrasi `units`, `TenantProvisioningService` (buat tenant + Owner + 5 satuan default + log), `TenantService` (daftar/cari/filter/paginasi, detail, ubah, aktif/tangguhkan, reset password Owner), `PlatformDashboardService`, `Admin\TenantController`, UI Super Admin sesuai `DESIGN.md`, `format_helper` (WIB), dan 17 PHPUnit tests (80 assertions) lulus.
- 2026-12-02 - **Fase 1 selesai**: Migrasi inti (`tenants`, `users`, `user_permissions`, `tenant_counters`, `activity_logs`), `SuperAdminSeeder`, `TenantContext`, `TenantFilter`, `AuthFilter`, `RoleFilter`, `TenantModel`, `AuthService`, `ActivityLogger`, auth/password/error views (`DESIGN.md`), i18n `id`, dan 14 PHPUnit tests (52 assertions) lulus + login HTTP end-to-end di `http://app.localhost:5000` lulus.
- 2026-12-02 - Setup Docker Compose (`stoq-app` PHP 8.3-apache port 5000 + `stoq-db` MySQL 8.4), inisialisasi CodeIgniter v4.7.6, verifikasi HTTP 200, koneksi DB, `spark`, dan PHPUnit (5/5 pass). Isi `PROJECT.md` (Fase 0).
