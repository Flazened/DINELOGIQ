<div align="center">

  <h1>🍽️ DINELOGIQ</h1>
  <p><b>A Modern, Intelligent Restaurant Management & Smart POS Platform</b></p>

  <p>
    <a href="https://php.net"><img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"></a>
    <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"></a>
    <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS"></a>
    <a href="https://vitejs.dev"><img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite"></a>
    <a href="https://mariadb.org"><img src="https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white" alt="MariaDB"></a>
    <a href="https://docker.com"><img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker"></a>
  </p>

  <p>
    <img src="https://img.shields.io/badge/Tests-31%20Passed-emerald?style=flat-square&logo=githubactions" alt="Test Status">
    <img src="https://img.shields.io/badge/Security-Multi--Layered-blue?style=flat-square" alt="Security">
    <img src="https://img.shields.io/badge/License-MIT-orange?style=flat-square" alt="License">
  </p>

  <sub>Mengintegrasikan pengalaman pemesanan mandiri tamu (Guest Ordering), akses administrator tersembunyi berkeamanan tinggi, manajemen menu & topping dinamis, serta pelacakan pesanan secara real-time.</sub>

</div>

---

## 📋 Daftar Isi

1. [Tentang DINELOGIQ](#-tentang-dinelogiq)
2. [Fitur Unggulan](#-fitur-unggulan)
3. [Prasyarat Sistem](#-prasyarat-sistem)
4. [Panduan Instalasi & Setup Lengkap](#-panduan-instalasi--setup-lengkap)
   - [Metode 1: Instalasi Lokal (Rekomendasi Praktis)](#metode-1-instalasi-lokal-rekomendasi-praktis)
   - [Metode 2: Menggunakan Docker / Podman](#metode-2-menggunakan-docker--podman)
5. [Panduan Login Administrator (Secret Admin Access)](#-panduan-login-administrator-secret-admin-access)
6. [Manajemen Produk & Kustomisasi (CRUD & Toppings)](#-manajemen-produk--kustomisasi-crud--toppings)
7. [Pengujian Otomatis (Automated Testing)](#-pengujian-otomatis-automated-testing)
8. [Struktur Proyek](#-struktur-proyek)
9. [Troubleshooting & Solusi](#-troubleshooting--solusi)
10. [Lisensi & Kontribusi](#-lisensi--kontribusi)

---

## 📖 Tentang DINELOGIQ

**DINELOGIQ** adalah solusi sistem manajemen restoran dan *Point-of-Sale* (POS) modern berbasis web. Sistem ini memisahkan dua pengalaman secara presisi:
- **Pelanggan (Guest)**: Bebas memesan makanan/minuman secara instan tanpa hambatan pendaftaran akun (Zero Login Friction), memilih porsi, tingkat kepedasan, es, kemanisan, serta add-on topping otentik.
- **Administrator (Secret Admin)**: Memiliki akses kontrol penuh atas produk, kategori, topping, dan status pesanan melalui rute tersembunyi yang terlindungi autentikasi ketat, rate limiting, anti-caching, dan enkripsi password mutakhir.

---

## ⭐ Fitur Unggulan

### 🛒 1. Seamless Guest Ordering (Pemesanan Tamu)
- **Tanpa Login Wajib**: Pengunjung dapat langsung memilih menu, mengatur meja, dan checkout tanpa registrasi.
- **Interactive Product Customization**:
  - *Portion Size*: Pilihan ukuran porsi (Small, Regular, Large) dengan penyesuaian harga real-time.
  - *Taste Profiling*: Pilihan tingkat kepedasan ramen (Level 0–3), tingkat es, dan tingkat kemanisan minuman.
  - *Add-ons & Toppings*: Penambahan telur ramen, nori, jamur, boba, keju, dan topping lainnya.
- **Keranjang Cerdas & Pelacakan Meja**: Keranjang belanja tersinkronisasi via session dan pelacakan status pesanan secara langsung (`pending` → `processing` → `completed`).

### 🔐 2. Secret Admin Authentication (Autentikasi Tersembunyi)
- **Zero Public Footprint**: Tidak ada tombol "Admin Login" pada navbar, footer, maupun halaman publik.
- **Configurable Secret Slug**: URL login dikonfigurasi melalui file `.env` (`ADMIN_LOGIN_PATH`), bukan hardcoded.
- **Brute-Force Rate Limiting**: Batas 5 percobaan per menit per IP untuk mencegah serangan brute force.
- **Anti User Enumeration**: Pesan kesalahan generik untuk mencegah penyerang menebak validitas email.
- **Session Protection**: Session ID diregenerasi secara otomatis saat login dan seluruh token diinvalidasi saat logout.
- **Anti-Caching (Back Button Protection)**: Header HTTP `no-store, no-cache, must-revalidate` memastikan tombol *Back* browser tidak menampilkan halaman admin yang telah logout.

### 🍱 3. Admin Product Management (CRUD Lengkap)
- **Create**: Tambah menu baru dengan kategori, deskripsi, harga valid, dan upload gambar ber-MIME aman.
- **Read**: Tabel menu interaktif dengan eager loading kategori dan status visual.
- **Update**: Edit informasi menu, harga, dan ganti gambar produk (membersihkan file lama secara otomatis).
- **Soft Delete**: Penghapusan menu menggunakan *soft delete* agar riwayat transaksi dan foreign key pesanan pelanggan tidak rusak.
- **Availability Toggle**: Aktifkan/nonaktifkan ketersediaan menu secara instan (menu nonaktif otomatis disembunyikan dari pengunjung).

### 🍡 4. Toppings & Add-ons Management
- **Database-Driven Add-ons**: 21+ topping bawaan (Cold Drinks, Hot Drinks, Dessert, Appetizer, Side Dish, Ramen) tersimpan di database `product_addons`.
- **Integrasi Admin Tab**: Beralih antara tab *"Menu Items"* dan *"Toppings & Add-ons"* di halaman admin menu.
- **Server-Side Price Integrity**: Seluruh harga dasar produk, porsi, dan add-ons diverifikasi serta dihitung ulang oleh server untuk mencegah manipulasi harga dari browser.

---

## 🧰 Prasyarat Sistem

Sebelum memulai instalasi, pastikan sistem Anda telah terpasang:

| Perangkat Lunak | Versi Minimal | Fungsi |
|---|---|---|
| **PHP** | `^8.3` | Eksekusi runtime Laravel |
| **Composer** | `^2.6` | Manajemen dependensi PHP |
| **Node.js & NPM** | `^18.x` / `^20.x` | Manajemen paket JavaScript & build Vite |
| **MariaDB / MySQL** | `10.11+` / `8.0+` | Database utama (atau SQLite untuk dev ringan) |
| **Docker / Podman** | *(Opsional)* | Deployment berbasis container |

**Ekstensi PHP yang Wajib Aktif:**
`BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `pdo_mysql` (atau `pdo_sqlite`), `Tokenizer`, `XML`.

---

## 🚀 Panduan Instalasi & Setup Lengkap

### Metode 1: Instalasi Lokal (Rekomendasi Praktis)

#### 1. Clone Repositori
```bash
git clone https://github.com/Flazened/DINELOGIQ.git
cd DINELOGIQ
```

#### 2. Install Dependensi PHP & JavaScript
```bash
# Install paket Composer
composer install

# Install paket NPM
npm install
```

#### 3. Siapkan Environment Configuration (`.env`)
Salin file konfigurasi contoh:
```bash
cp .env.example .env
```
Generate encryption key aplikasi:
```bash
php artisan key:generate
```

#### 4. Konfigurasi Database & Admin di `.env`
Buka file `.env` Anda menggunakan editor teks (misal: `nano .env` atau VS Code) dan sesuaikan:

```ini
APP_NAME=DINELOGIQ
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# KONEKSI DATABASE (Contoh: MySQL / MariaDB)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dinelogiq
DB_USERNAME=root
DB_PASSWORD=password_database_anda

# KONFIGURASI AKSES RAHASIA ADMINISTRATOR
ADMIN_LOGIN_PATH=akses-internal-d1n3l0g1q-x9z2
ADMIN_DEFAULT_NAME="Admin Dinelogiq"
ADMIN_DEFAULT_EMAIL="flazened@gmail.com"
ADMIN_DEFAULT_PASSWORD="vQ8!rN4#zL2@pX7$kM9^dT6&"
```

> [!TIP]
> Jika Anda ingin mencoba cepat menggunakan SQLite tanpa MySQL server, set:
> ```ini
> DB_CONNECTION=sqlite
> ```
> lalu buat database kosong: `touch database/database.sqlite`.

#### 5. Jalankan Migrasi & Seeder Database
Perintah berikut akan membuat seluruh tabel, men-seed 21+ topping, katalog menu awal, serta mem-provision akun administrator utama:
```bash
php artisan migrate --seed
```

#### 6. Hubungkan Storage Publik (Untuk Gambar Produk)
```bash
php artisan storage:link
```

#### 7. Jalankan Server Aplikasi
Buka dua terminal terpisah:

**Terminal 1 (Vite Asset Bundler):**
```bash
npm run dev
```

**Terminal 2 (Laravel Web Server):**
```bash
php artisan serve
```

Aplikasi sekarang aktif dan siap diakses di: **[http://localhost:8000](http://localhost:8000)** 🎉

---

### Metode 2: Menggunakan Docker / Podman

DINELOGIQ telah dilengkapi konfigurasi container `docker-compose.yml` untuk lingkungan terisolasi:

```bash
# 1. Clone repo dan siapkan .env
git clone https://github.com/Flazened/DINELOGIQ.git
cd DINELOGIQ
cp .env.example .env

# 2. Jalankan container di background
# Jika menggunakan Docker:
docker-compose up -d

# Jika menggunakan Podman:
podman-compose up -d
```

Service yang otomatis berjalan:
- **Web App**: [http://localhost:8000](http://localhost:8000)
- **Vite Hot-Reload**: [http://localhost:5173](http://localhost:5173)
- **phpMyAdmin**: [http://localhost:8080](http://localhost:8080) (User: `root`, Password: `123`)

---

## 🔑 Panduan Login Administrator (Secret Admin Access)

Demi menjaga keamanan sistem, jalur masuk administrator tidak pernah ditampilkan kepada pengunjung umum.

### 1. Alamat Akses Halaman Login
Buka browser dan ketikkan URL rahasia berikut:
```text
http://localhost:8000/akses-internal-d1n3l0g1q-x9z2
```
*(Path slug ini dapat Anda modifikasi di `.env` pada variabel `ADMIN_LOGIN_PATH`)*.

### 2. Kredensial Administrator Awal
- **Identity Email**: `flazened@gmail.com`
- **Password**: `vQ8!rN4#zL2@pX7$kM9^dT6&`

### 3. Alur Akses Dashboard
1. Masukkan email dan password di formulir bertema Dinelogiq Dark Interface.
2. Centang *"Remember session"* jika diperlukan.
3. Klik tombol **AUTHENTICATE**. Sistem memvalidasi hash Bcrypt, mereset counter rate limiter, meregenerasi session ID, dan mengarahkan Anda ke **Admin Dashboard**:
   - Dashboard: `http://localhost:8000/admin/dashboard`
   - Manajemen Menu & Topping: `http://localhost:8000/admin/menu`
   - Manajemen Pesanan: `http://localhost:8000/admin/order`

### 4. Cara Logout
Klik tombol **Logout** (ikon pintu keluar berwarna merah) pada bagian bawah sidebar di halaman admin manapun. Session Anda akan dihapus total dan browser dibersihkan dari cache.

---

## 🍽️ Manajemen Produk & Kustomisasi (CRUD & Toppings)

Admin dapat mengelola seluruh menu restoran dan opsi topping melalui:  
👉 **[http://localhost:8000/admin/menu](http://localhost:8000/admin/menu)**

### Tab 1: Menu Items
- **Tambah Menu**: Klik tombol **+ ADD MENU**. Masukkan nama, harga (angka positif), kategori (Appetizer, Main Course, Side Dish, Dessert, Hot/Cold Drinks), deskripsi, dan upload foto makanan.
- **Ubah Menu**: Klik ikon pensil biru pada baris tabel menu. Anda dapat memperbarui data atau mengunggah gambar pengganti.
- **Hapus Menu**: Klik ikon tempat sampah merah. Sistem menjalankan *Soft Delete*, sehingga data pesanan pelanggan yang pernah membeli menu ini tetap tersimpan aman.
- **Toggle Status**: Klik tombol status pill (hijau untuk `Available`, merah untuk `Unavailable`).

### Tab 2: Toppings & Add-ons
- Klik tab **Toppings & Add-ons (21)** di bagian atas tabel.
- **Tambah Topping**: Klik tombol **+ ADD TOPPING**. Isi nama, harga tambahan, kategori terkait (atau pilih *All Categories*), dan emoji/ikon.
- **Status Topping**: Nonaktifkan topping kapan saja jika stok dapur habis. Topping nonaktif otomatis hilang dari halaman detail pesanan pelanggan.

---

## 🧪 Pengujian Otomatis (Automated Testing)

Aplikasi memiliki test suite komprehensif (31 unit & feature tests) yang memverifikasi seluruh alur keamanan, logika keranjang, integritas harga server-side, serta operasional CRUD:

Jalankan test suite dengan perintah:
```bash
php artisan test
```

**Ringkasan Test Coverage:**
```text
PASS  Tests\Unit\ExampleTest
✓ that true is true

PASS  Tests\Feature\ExampleTest
✓ the application returns a successful response

PASS  Tests\Feature\GuestOrderFlowTest (9 tests)
✓ guest can view menu page with seeded items
✓ guest can view menu detail
✓ guest can add item to cart
✓ guest can update cart quantity and remove item
✓ guest can checkout and order is saved in database
✓ guest can track order status
✓ admin dashboard displays correct stats
✓ admin can crud menu item
✓ admin can update order status

PASS  Tests\Feature\AdminAuthenticationTest (10 tests)
✓ guest cannot access admin dashboard and is redirected to secret login
✓ guest cannot access crud endpoints
✓ regular user cannot access admin dashboard (403 Forbidden)
✓ admin can view secret login page
✓ admin can login with valid credentials
✓ login fails with invalid password without leaking info
✓ login fails with unregistered email
✓ brute force rate limiting activates after five attempts
✓ admin can logout and session is terminated
✓ admin responses include cache control headers to prevent history caching

PASS  Tests\Feature\AdminProductManagementTest (10 tests)
✓ admin can view menu list
✓ admin can create menu with image upload
✓ menu validation rejects negative price
✓ admin can update menu and replace image
✓ admin can toggle menu availability
✓ soft delete preserves order transaction history
✓ unavailable product cannot be ordered by guest
✓ guest menu only displays available products
✓ admin can manage product addons
✓ server calculates item price with size and addons authentically

Tests:    31 passed (121 assertions)
Duration: 2.22s
```

---

## 📁 Struktur Proyek

```text
DINELOGIQ/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php              # Secret Admin Auth & Rate Limiting
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php     # Ringkasan analitik & stat
│   │   │   │   ├── MenuManagementController.php# CRUD Menu & upload file
│   │   │   │   ├── AddonManagementController.php# CRUD Toppings & Add-ons
│   │   │   │   └── OrderManagementController.php# Pengelolaan status pesanan
│   │   │   └── Guest/
│   │   │       ├── HomeController.php          # Landing page
│   │   │       ├── MenuController.php          # Katalog menu publik
│   │   │       ├── DetailController.php        # Opsi porsi & kustomisasi
│   │   │       ├── CartController.php          # Keranjang & proteksi harga
│   │   │       └── OrderController.php         # Checkout atomik transaksi
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php             # Validasi hak akses administrator
│   │       └── PreventBackHistory.php          # Header anti-cache HTTP
│   └── Models/
│       ├── User.php                            # User model & helper isAdmin()
│       ├── Category.php                        # Kategori masakan & relasi
│       ├── MenuItem.php                        # Menu dengan SoftDeletes
│       ├── ProductAddon.php                    # Topping dinamis
│       ├── Order.php                           # Order transaksi
│       └── OrderItem.php                       # Order item snapshot dengan withTrashed()
├── config/
│   └── filesystems.php                         # Disk 'food' storage untuk gambar
├── database/
│   ├── migrations/                             # Skema migrasi database
│   └── seeders/
│       ├── AdminUserSeeder.php                 # Provisioning admin aman dari .env
│       ├── MenuSeeder.php                      # Menu otentik bawaan
│       └── ProductAddonSeeder.php              # 21 Add-ons bawaan
├── resources/
│   └── views/
│       ├── admin/                              # Template Dashboard, Menu, Order
│       ├── auth/                               # Login rahasia administrator
│       ├── landing/                            # Home, Menu, Cart, Detail, Track
│       └── partials/                           # Header & Footer
├── routes/
│   └── web.php                                 # Definisi rute guest & admin terlindungi
├── tests/
│   └── Feature/                                # Test suite integrasi & keamanan
├── CATATAN_PENTING_ADMIN_DAN_LOGIN.md          # Catatan kredensial teknis
└── README.md                                   # Dokumentasi utama proyek
```

---

## 🔍 Troubleshooting & Solusi

### 1. Halaman Admin dialihkan ke login rahasia saat dibuka
- **Penyebab**: Seluruh halaman `/admin/*` diwajibkan login administrator.
- **Solusi**: Akses URL login rahasia di `http://localhost:8000/akses-internal-d1n3l0g1q-x9z2` dan lakukan login terlebih dahulu.

### 2. Akun terkunci karena percobaan login gagal ("Terlalu banyak percobaan")
- **Penyebab**: Fitur proteksi brute-force mengunci IP selama 60 detik setelah 5 kali gagal.
- **Solusi**: Tunggu 60 detik atau jalankan perintah pembersihan cache:
  ```bash
  php artisan cache:clear
  ```

### 3. Gambar menu baru yang diupload tidak tampil
- **Solusi**: Pastikan symbolic link storage telah dibuat dan folder `public/img/Food/` memiliki izin tulis:
  ```bash
  php artisan storage:link
  chmod -R 775 public/img/Food
  ```

### 4. Error database *"Table doesn't exist"*
- **Solusi**: Jalankan migrasi dan seeder ulang:
  ```bash
  php artisan migrate:fresh --seed
  ```

---

## 🤝 Lisensi & Kontribusi

Proyek ini dirancang untuk keperluan akademik dan sistem restoran modern di bawah lisensi **MIT**.

1. Fork repositori ini
2. Buat branch fitur baru (`git checkout -b fitur-keren-anda`)
3. Lakukan commit perubahan (`git commit -m 'feat: menambahkan fitur X'`)
4. Pastikan test suite lulus (`php artisan test`)
5. Push ke branch Anda (`git push origin fitur-keren-anda`)
6. Buka **Pull Request**

---

<div align="center">
  <sub>Dibangun dengan dedikasi tinggi dan perhatian penuh pada <b>Keamanan Backend</b>, <b>Integritas Data</b>, serta <b>Zero UI Regression</b>.</sub><br>
  <sub>Copyright © 2026 DINELOGIQ. All rights reserved.</sub>
</div>
