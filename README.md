# EcoBank — Sistem Manajemen Bank Sampah Digital

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Testing](https://img.shields.io/badge/Tests-PHPUnit%20%26%20Laravel%20Dusk-16A34A?style=flat-square)
![Security](https://img.shields.io/badge/Trivy%20%26%20Audit-0%20Vulnerabilities-059669?style=flat-square)
![Live](https://img.shields.io/badge/Live-ecobank.loc.cc-2F7A6E?style=flat-square)

**EcoBank** adalah aplikasi web terpusat untuk digitalisasi pengelolaan bank sampah — mencakup manajemen nasabah, katalog jenis & harga sampah, setoran sampah, saldo & penarikan, katalog reward, pencatatan residu, inventaris stok gudang, penjualan ke pengepul, pengangkutan, hingga laporan keuangan operasional.

- **Live Production:** [https://ecobank.loc.cc](https://ecobank.loc.cc)

Proyek ini dikembangkan oleh **Kelompok A — SI4805** sebagai Tugas Besar **Praktikum Pengembangan Perangkat Lunak (PPL) 2026** dengan metode **Agile Scrum** serta mendukung **SDG 12 (Konsumsi dan Produksi yang Bertanggung Jawab)**.

---

## Daftar Isi

1. [Fitur Utama & Pembagian PBI](#1-fitur-utama--pembagian-pbi)
2. [Aktor & Hak Akses (RBAC)](#2-aktor--hak-akses-rbac)
3. [Arsitektur & Tech Stack](#3-arsitektur--tech-stack)
4. [Panduan Instalasi Lokal](#4-panduan-instalasi-lokal)
5. [Akun Demo (Seeder)](#5-akun-demo-seeder)
6. [Pengujian Otomatis (PHPUnit & Laravel Dusk)](#6-pengujian-otomatis-phpunit--laravel-dusk)
7. [Kualitas Kode & Keamanan](#7-kualitas-kode--keamanan)
8. [Tim Pengembang](#8-tim-pengembang)

---

## 1. Fitur Utama & Pembagian PBI

Pengembangan EcoBank terbagi menjadi **2 Sprint** (Master Data dan Transaksi Operasional) yang mencakup **21 Product Backlog Item (PBI)**:

### Sprint 1 — Master Data
| PBI | Modul | Penanggung Jawab | Ringkasan Fitur |
|---|---|---|---|
| **P-01** | Data Nasabah | Muhammad Dhafin Razaqa | CRUD nasabah, pencarian, detail profil & saldo |
| **P-02** | Lokasi Drop Point | Muhammad Dhafin Razaqa | CRUD titik setor, jam operasional & status aktif |
| **P-03** | Jenis Sampah & Harga/kg | Aisyah Khairunnisa | CRUD katalog jenis sampah, riwayat perubahan harga |
| **P-04** | Promo / Bonus Harga | Aisyah Khairunnisa | CRUD promo bonus harga & periode aktif |
| **P-05** | Jenis Residu | Naila Zahra | CRUD master jenis residu & biaya penanganan/kg |
| **P-06** | Pencatatan Sampah Residu | Naila Zahra | Pencatatan residu masuk, kalkulasi biaya & status |
| **P-07** | Data Pengepul | Hasbi Muhammad Fawaz | CRUD data mitra pengepul sampah |
| **P-08** | Kendaraan Pengangkut | Hasbi Muhammad Fawaz | CRUD armada kendaraan & status operasional |
| **P-09** | Jadwal Pengumpulan | Muhamad Malik Zhafran Badarudin | CRUD jadwal pengumpulan per wilayah & petugas |
| **P-10** | Wilayah / RW | Muhamad Malik Zhafran Badarudin | CRUD wilayah RW & jumlah nasabah |
| **P-11** | Katalog Reward | Gracia Gebriella Sianturi | CRUD reward, tambah stok cepat, toggle status & portal nasabah |
| **P-12** | Metode Penarikan | Gracia Gebriella Sianturi | CRUD jalur penarikan (Tunai, Transfer, E-Wallet) & minimal tarik |
| **P-13** | Pengeluaran Operasional | Renaldi | CRUD kas keluar, statistik filter aktif, Export CSV & Cetak Laporan |
| **P-14** | Pengumuman & Informasi | Renaldi | CRUD pengumuman, kategori, Pin, proteksi terjadwal & portal publik |

### Sprint 2 — Transaksi Operasional
| PBI | Modul | Penanggung Jawab | Ringkasan Fitur |
|---|---|---|---|
| **P-15** | Setoran Sampah | Muhamad Malik Zhafran Badarudin | Pencatatan multi-item setoran & penambahan saldo otomatis |
| **P-16** | Penarikan Saldo | Gracia Gebriella Sianturi | Pengajuan nasabah, validasi saldo/minimal, proses status, Export CSV & cetak struk |
| **P-17** | Penjualan ke Pengepul | Renaldi | CRUD penjualan, kalkulasi pendapatan, penyesuaian stok gudang atomik, Export CSV & cetak |
| **P-18** | Penukaran Reward | Hasbi Muhammad Fawaz | Penukaran poin reward, pengurangan stok & status pengambilan |
| **P-19** | Inventaris Stok Gudang | Muhammad Dhafin Razaqa | Mutasi stok masuk/keluar, stok opname & riwayat per jenis |
| **P-20** | Pengangkutan ke Pengepul | Aisyah Khairunnisa | Penjadwalan & pelacakan status pengangkutan armada |
| **P-21** | Kegiatan Penyuluhan & Peserta | Naila Zahra | CRUD kegiatan penyuluhan, kuota peserta & absensi kehadiran |

---

## 2. Aktor & Hak Akses (RBAC)

| Aktor | Hak Akses Utama |
|---|---|
| **Admin** | Akses penuh seluruh master data, transaksi, katalog jenis & harga sampah, promo, laporan keuangan, ekspor CSV/cetak, dan manajemen operasional. |
| **Petugas** | Mengelola data nasabah, mencatat setoran, memproses penarikan saldo, penjualan ke pengepul, residu, pengeluaran, dan pengumuman. |
| **Nasabah** | Melihat portal pengumuman publik, daftar harga sampah, katalog reward, metode penarikan, serta mengajukan/memantau/mencetak struk penarikan saldo miliknya. |

---

## 3. Arsitektur & Tech Stack

EcoBank menerapkan arsitektur **3-Tier** dengan pola **MVC (Model–View–Controller)** dan **Eloquent ORM**:

- **Backend:** PHP 8.2+, Laravel 12.x
- **Database:** MySQL (InnoDB dengan transaksi atomik `DB::transaction` untuk saldo & stok)
- **Frontend & UI/UX:** Blade Template Engine, HTML5, CSS3, JavaScript (`defer`), self-hosted variable fonts (**DM Sans** & **Manrope** `.woff2` dengan `font-display: swap`), Chart.js v4.4.7 (hanya dimuat di Dashboard), responsif penuh dari `320px` hingga `1440px+` (mobile drawer, tabel responsif `.table-responsive-cards`, sticky action column, target sentuh ≥44px)
- **Aksesibilitas & Performa:** Kontras warna WCAG AA (≥4.5:1), `:focus-visible`, `aria-describedby` & `aria-invalid` pada validasi form, serta `Cache-Control: public, max-age=31536000, immutable` untuk aset `/css`, `/js`, dan `/fonts`
- **Deployment:** Nginx Reverse Proxy + PM2 (`PM2_HOME=/datas/.pm2`) + Cloudflare HTTPS
- **Testing:** PHPUnit 11 (Feature Tests) & Laravel Dusk (Browser E2E Tests)
- **Code Quality & Security:** Code Smell Explorer, SonarQube, Trivy, & Composer Audit

---

## 4. Panduan Instalasi Lokal

### Prasyarat
- PHP `>= 8.2`
- Composer
- MySQL (XAMPP / Laragon)
- Git

### Langkah Setup
```bash
# 1. Clone repository
git clone https://github.com/EcoBank-KelasAA-SI4805/EcoBank-KelasAA-SI4805.git
cd EcoBank-KelasAA-SI4805

# 2. Install dependensi PHP
composer install

# 3. Salin konfigurasi environment & generate APP_KEY
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env` (buat database bernama `ecobank` di MySQL):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecobank
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi, seeder, dan server lokal:
```bash
# 4. Jalankan migrasi & isi data awal (seeder)
php artisan migrate:fresh --seed

# 5. Jalankan server pengembangan
php artisan serve
```

Buka aplikasi di browser: **http://127.0.0.1:8000**

---

## 5. Akun Demo (Seeder)

Semua akun default dari seeder menggunakan password: **`password`** (tombol *Akses Cepat Uji Coba Akun* di halaman login hanya tampil pada environment `local` dan `staging`).

| Peran | Email | Halaman Utama Setelah Login |
|---|---|---|
| **Admin** | `admin@ecobank.test` | `/admin/dashboard` |
| **Petugas** | `petugas@ecobank.test` | `/admin/dashboard` |
| **Nasabah** | `nasabah@ecobank.test` | `/pengumuman` (Portal Nasabah) |

### Rotasi Password Akun Demo (Production)
Untuk mengganti seluruh password akun demo/seeder yang masih memakai `"password"` di server production:
```bash
# Cek akun yang masih memakai password default (tanpa mengubah DB)
php artisan ecobank:rotate-demo-passwords --dry-run

# Rotasi otomatis ke password acak kuat 16 karakter per akun
php artisan ecobank:rotate-demo-passwords
```

---

## 6. Pengujian Otomatis (PHPUnit & Laravel Dusk)

### Menjalankan Feature Test (PHPUnit)
```bash
# Jalankan seluruh test suite
php artisan test

# Atau jalankan test per modul
php artisan test tests/Feature/RenaldiFeatureTest.php tests/Feature/PenjualanPengepulTest.php
php artisan test tests/Feature/GraceSprint1Test.php tests/Feature/GraceSprint2Test.php
```

### Menjalankan Browser Test (Laravel Dusk)
Pastikan server berjalan (`php artisan serve`) di terminal terpisah, lalu jalankan:
```bash
php artisan dusk tests/Browser/RenaldiPbiTest.php
```

---

## 7. Kualitas Kode & Keamanan

- **Security Audit (`composer audit` & `trivy fs .`):** `0` kerentanan (*vulnerabilities*) dan `0` kebocoran *secrets*.
- **Hardening Autentikasi & Sesi:** Endpoint `/logout` hanya menerima `POST` dengan token `@csrf`, kotak akses cepat demo hanya aktif di `local`/`staging`, tautan lupa kata sandi tidak mengekspos kredensial default, dan tersedia command `ecobank:rotate-demo-passwords` untuk production.
- **Code Smell Refactoring:** Ekstraksi `BaseFormRequest`, trait `ExportsCsv` & `TogglesActiveStatus`, pemindahan logika filter ke Eloquent Scopes, serta pemecahan method panjang (`P1: 0`, `P2: 0` pada Code Smell Explorer).

---

## 8. Tim Pengembang

**Kelompok A — SI4805 (Praktikum PPL 2026)**

| No | NIM | Nama Lengkap | Peran |
|---:|---|---|---|
| 1 | `102022400354` | Muhamad Malik Zhafran Badarudin |  Feature & QA Developer |
| 2 | `102022400331` | Gracia Gebriella Sianturi | Feature & QA Developer |
| 3 | `102022400168` | Hasbi Muhammad Fawaz | Feature Developer |
| 4 | `102022400174` | Muhammad Dhafin Razaqa | Feature Developer|
| 5 | `102022400307` | Aisyah Khairunnisa | Feature Developer |
| 6 | `102022430057` | Naila Zahra | Feature & QA Developer|
| 7 | `102022400120` | Renaldi | Feature & QA Developer & Repo Coordinator  |

---

*Lisensi: MIT — Dikembangkan untuk Praktikum Pengembangan Perangkat Lunak (PPL) 2026.*
