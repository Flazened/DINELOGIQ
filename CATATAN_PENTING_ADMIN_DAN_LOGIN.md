# CATATAN PENTING — AKSES ADMIN RAHASIA & PENGELOLAAN PRODUK DINELOGIQ

Dokumen ini berisi panduan resmi, kredensial administrator, arsitektur keamanan, dan cara mengoperasikan fitur **Secret Admin Authentication**, **Product Management (CRUD)**, serta **Topping & Customization** pada DINELOGIQ.

---

## 1. PANDUAN LOGIN ADMINISTRATOR

### A. URL Login Rahasia
Halaman login administrator disembunyikan dari seluruh navigasi publik (tidak ada tautan di navbar, footer, maupun halaman guest) untuk mencegah scanning otomatis dan percobaan akses tidak sah.

- **URL Default Akses**:
  ```text
  http://localhost:8000/akses-internal-d1n3l0g1q-x9z2
  ```
- **Konfigurasi Environment (`.env`)**:
  Slug URL login disimpan dalam variabel `ADMIN_LOGIN_PATH`. Anda dapat mengubahnya kapan saja tanpa perlu menyentuh source code:
  ```ini
  ADMIN_LOGIN_PATH=akses-internal-d1n3l0g1q-x9z2
  ```

### B. Kredensial Administrator Resmi
Gunakan kredensial berikut untuk masuk ke sistem:
- **Email**: `flazened@gmail.com`
- **Password**: `vQ8!rN4#zL2@pX7$kM9^dT6&`

> [!IMPORTANT]
> - Password disimpan menggunakan algoritma **Laravel Bcrypt (cost 12)** dan tidak pernah disimpan dalam plaintext.
> - Kredensial default tidak aman sebelumnya (`admin@dinelogiq.com` / `password`) sudah **dihapus secara permanen** dari sistem melalui seeder.
> - Seeder bersifat **idempotent** (tidak akan menimpa password yang sudah diubah jika seeder dijalankan ulang).

### C. Langkah-langkah Login & Logout
1. **Login**:
   - Buka browser dan kunjungi `http://localhost:8000/akses-internal-d1n3l0g1q-x9z2`
   - Masukkan Email dan Password di atas.
   - (Opsional) Centang *"Remember session"* jika ingin mempertahankan session login.
   - Klik tombol **AUTHENTICATE**. Anda akan diarahkan ke Dashboard Admin: `http://localhost:8000/admin/dashboard`.
2. **Logout**:
   - Di halaman admin manapun (Dashboard, Manage Menu, Manage Order), klik tombol **Logout** berwarna merah di bagian bawah sidebar.
   - Session akan segera diinvalidasi, token CSRF di-regenerate, dan Anda akan diarahkan kembali ke halaman publik.
   - Tombol *Back* pada browser tidak akan menampilkan kembali data sensitif berkat header anti-caching HTTP.

---

## 2. ARSITEKTUR KEAMANAN SISTEM (SECURITY AUDIT)

1. **Proteksi Middleware Berlapis**:
   Seluruh endpoint administratif dilindungi oleh grup middleware:
   ```php
   Route::middleware(['auth', 'admin', 'prevent-back-history'])
   ```
   - **Tamu (Guest)**: Otomatis dialihkan ke halaman login rahasia dengan status 302.
   - **Pengguna Non-Admin**: Ditolak dengan pesan HTTP 403 Forbidden.
2. **Brute-Force Rate Limiting**:
   Membatasi maksimal **5 percobaan login per menit** berdasarkan kombinasi IP dan email. Percobaan ke-6 akan diblokir dengan pesan waktu tunggu (detik).
3. **Pencegahan User Enumeration**:
   Pesan error login dibuat seragam: *"Kredensial yang Anda masukkan tidak valid."*, sehingga penyerang tidak dapat menebak apakah email terdaftar atau tidak.
4. **Session Fixation Prevention**:
   Session ID selalu diregenerasi tepat setelah kredensial berhasil diverifikasi (`$request->session()->regenerate()`).
5. **Anti-Browser Caching (PreventBackHistory Middleware)**:
   Menyuntikkan header protektif ke setiap halaman admin:
   ```http
   Cache-Control: no-cache, no-store, max-age=0, must-revalidate
   Pragma: no-cache
   Expires: Sun, 02 Jan 1990 00:00:00 GMT
   ```

---

## 3. HASIL PEKERJAAN & FITUR MANAJEMEN PRODUK (CRUD)

Pengelolaan menu dan topping beroperasi penuh di `resources/views/admin/menu.blade.php`:

### A. CRUD Menu Restoran
1. **Tambah Menu (CREATE)**:
   - Mendukung nama menu, harga, kategori, deskripsi, upload file gambar produk, dan status ketersediaan.
   - File gambar divalidasi MIME type (`jpeg,png,jpg,webp,gif`) dengan ukuran maksimal 2MB.
   - File disimpan menggunakan disk `food` Laravel Storage dengan penamaan unik berbasis UUID (`menu_{uuid}.ext`).
2. **Lihat Menu (READ)**:
   - Data diambil secara dinamis dari database menggunakan Eloquent `MenuItem::with('category')->latest()->get()`.
3. **Ubah Menu (UPDATE)**:
   - Dapat mengubah detail produk, harga, deskripsi, dan mengganti gambar.
   - File lama yang merupakan hasil upload kustom akan dibersihkan secara otomatis, sementara gambar bawaan proyek tetap dilindungi.
4. **Hapus Menu (DELETE - Soft Delete)**:
   - Menerapkan **Soft Delete** (`deleted_at`).
   - Mencegah error foreign key `restrictOnDelete` pada tabel `order_items` sehingga riwayat transaksi pelanggan masa lalu tidak rusak.
5. **Toggle Ketersediaan**:
   - Status menu dapat dialihkan antara `available` dan `unavailable` secara langsung dari tabel kontrol.

### B. Pengelolaan Topping & Add-ons (Customization)
- **Tab Khusus Topping**: Tersedia tombol tab switcher antara *"Menu Items"* dan *"Toppings & Add-ons"* di halaman admin menu.
- **21 Topping Bawaan Database**: Seluruh topping asli (Cold Drinks, Hot Drinks, Dessert, Appetizer, Side Dish, Ramen) telah dipindahkan ke database tabel `product_addons`.
- **Admin Control**: Admin dapat menambah topping baru, mengubah harga tambahan (extra price), ikon/gambar, kategori yang cocok, dan status aktif/nonaktif tanpa mengubah source code.
- **Kalkulasi Harga Otoritatif (Server-Side)**: Harga dasar + harga porsi/ukuran (size) + harga add-on dihitung secara ketat di server backend (`CartController` & `OrderController`). Pengunjung tidak dapat memanipulasi total belanja dari inspect element/browser payload.

### C. Kompatibilitas Fitur Guest
- Tamu dapat mengakses menu, melihat detail, menambahkan kustomisasi ke keranjang, dan checkout tanpa login.
- Produk yang berstatus `unavailable` otomatis disembunyikan dari katalog menu guest dan ditolak jika dicoba dipesan.

---

## 4. PERINTAH ARTISAN PENTING

Jika melakukan deploy atau reset database di lingkungan baru:

```bash
# 1. Menjalankan migrasi database
php artisan migrate

# 2. Menjalankan seeder (membuat admin & 21 topping bawaan)
php artisan db:seed

# 3. Menjalankan pengujian otomatis (31 unit/feature tests)
php artisan test
```

---

## 5. REKAPITULASI FILE PENTING

| Kategori | File Path |
|---|---|
| **Rute & Middleware** | `routes/web.php`<br>`app/Http/Middleware/AdminMiddleware.php`<br>`app/Http/Middleware/PreventBackHistory.php` |
| **Controller** | `app/Http/Controllers/AuthController.php`<br>`app/Http/Controllers/Admin/MenuManagementController.php`<br>`app/Http/Controllers/Admin/AddonManagementController.php`<br>`app/Http/Controllers/Guest/DetailController.php`<br>`app/Http/Controllers/Guest/CartController.php` |
| **Model** | `app/Models/User.php`<br>`app/Models/MenuItem.php`<br>`app/Models/ProductAddon.php`<br>`app/Models/OrderItem.php` |
| **Migrasi** | `database/migrations/2026_11_17_000001_add_is_admin_to_users_table.php`<br>`database/migrations/2026_11_17_000002_add_soft_deletes_to_menu_items_table.php`<br>`database/migrations/2026_11_17_000003_create_product_addons_table.php` |
| **Seeder** | `database/seeders/AdminUserSeeder.php`<br>`database/seeders/ProductAddonSeeder.php`<br>`database/seeders/DatabaseSeeder.php` |
| **Tampilan (Blade)** | `resources/views/auth/login.blade.php`<br>`resources/views/admin/menu.blade.php`<br>`resources/views/admin/dashboard.blade.php`<br>`resources/views/landing/detail.blade.php` |
| **Automated Tests** | `tests/Feature/AdminAuthenticationTest.php`<br>`tests/Feature/AdminProductManagementTest.php`<br>`tests/Feature/GuestOrderFlowTest.php` |
