# Sistem Informasi Profil dan Reservasi Restoran Cipta Nuansa

Aplikasi web untuk proyek UAS Mata Kuliah Manajemen Proyek Perangkat Lunak. Desain antarmuka mengikuti 8 screenshot Figma yang diberikan (Beranda, Menu, Reservasi, Status Reservasi, Login Admin, Dashboard Admin, Kelola Menu, dan Kelola Reservasi): latar cream, cokelat tua, aksen hijau/peach/gold, kartu rounded besar, dan font stack lokal mirip Poppins.

Dibangun dengan **Laravel 13**, **PHP 8.3**, **MySQL**, **Bootstrap 5** (lokal di `public/vendor/bootstrap`, bukan CDN), **Blade Template**, dan **Eloquent ORM** dengan arsitektur MVC. Tidak memakai payment gateway, WhatsApp API, Google API, Google Fonts, atau API pihak ketiga lain. QR Code dibuat lokal di server dengan library `endroid/qr-code`.

## Aktor dan Fitur

### Pengunjung (tanpa login)
- **Beranda** — profil singkat restoran, menu favorit, keunggulan, galeri, informasi kontak, dan peta ilustrasi lokal.
- **Menu** — daftar menu dengan filter kategori (Semua, Makanan, Minuman, Paket Keluarga, Dessert) dan pencarian, rekomendasi menu, serta CTA reservasi.

### Pelanggan (role `customer`)
- **Registrasi Pelanggan** (`/register`) — nama lengkap, email, nomor telepon, password, dan konfirmasi password. Akun baru otomatis berperan sebagai `customer`.
- **Login gabungan** (`/login`) — satu halaman untuk admin dan pelanggan, tanpa pilihan role. Role akun menentukan tujuan: pelanggan diarahkan kembali ke form reservasi, sedangkan admin diarahkan ke dashboard.
- **Reservasi** — form nama lengkap, email, nomor handphone, tanggal, jam, jumlah pengunjung, area (Indoor, Outdoor, Lesehan), kapasitas meja (2, 4, 6, 8, 10, 14 orang), catatan, informasi pembayaran DP (QRIS + Bank Mandiri + Bank BCA dengan tombol Salin), upload bukti pembayaran DP (JPG/PNG, maks. 2MB), nama pengirim, dan nominal transfer.
- **Status Reservasi** — hanya dapat dibuka setelah login sebagai pelanggan. Jika pelanggan hanya memiliki satu reservasi, detailnya langsung ditampilkan tanpa perlu mencari kode; jika memiliki beberapa reservasi, pelanggan memilih salah satu dari daftar miliknya atau mencari kodenya. Daftar dan pencarian dibatasi pada reservasi milik akun tersebut (`reservations.user_id`), sehingga pelanggan tidak dapat melihat status, detail, atau QR Code reservasi pelanggan lain. QR Code check-in tampil setelah reservasi dikonfirmasi.

### Admin
- **Login admin** — admin memakai akun yang sudah terdaftar melalui halaman login gabungan (`/login`) dan tidak melakukan registrasi. URL lama `/admin/login` diarahkan ke `/login`.
- **Dashboard** — total reservasi, reservasi hari ini (+ total tamu), menunggu verifikasi DP, total menu, grafik reservasi bulanan dari database, notifikasi, dan reservasi terbaru.
- **Kelola Menu** — CRUD menu (tambah, detail, edit, hapus), upload gambar, kategori, harga Rupiah, deskripsi, status Tersedia/Habis, label Best Seller/Menu Favorit, dan penanda menu favorit beranda.
- **Kelola Reservasi** — daftar reservasi dengan pencarian, filter tanggal dan status; detail reservasi dan bukti DP; setujui DP (status menjadi Dikonfirmasi); tolak DP (status menjadi Dibatalkan); ubah status menjadi Selesai/Dibatalkan; QR Code tampil setelah konfirmasi.

## Aturan Sistem

- **Akses reservasi:** pengunjung dapat membuka Beranda dan Menu tanpa login, tetapi membuka/mengirim form reservasi dan membuka Status Reservasi wajib login sebagai pelanggan. Middleware `customer` membatasi kedua halaman tersebut untuk role `customer`; middleware `admin` membatasi dashboard dan CRUD untuk role `admin` (penanda lama `is_admin` tetap diakui).
- **Keterkaitan dan privasi reservasi:** reservasi baru menyimpan `user_id` pelanggan yang sedang login. Halaman Status Reservasi hanya menampilkan dan mencari reservasi dengan `user_id` akun tersebut; kode milik pelanggan lain diperlakukan sebagai tidak ditemukan pada akun itu. Reservasi lama tetap tersimpan dengan `user_id` kosong karena kolomnya nullable, tetapi tidak ditampilkan pada halaman status pelanggan.
- **Kode reservasi** dibuat otomatis dengan format `CN-TAHUN-NOMOR`, contoh `CN-2026-0414`.
- **Anti bentrok:** reservasi aktif (status *Menunggu Verifikasi* atau *Dikonfirmasi*) pada **area + tanggal + jam yang sama** akan ditolak dengan pesan agar memilih jam atau area lain. Pengecekan ulang dilakukan di dalam transaksi database.
- **Status reservasi:** Menunggu Verifikasi → Dikonfirmasi (setelah admin menyetujui DP) → Selesai, atau Dibatalkan. Reservasi yang masih menunggu hanya bisa dibatalkan admin (atau ditolak pembayarannya); reservasi Selesai/Dibatalkan tidak bisa diubah lagi.
- **Status pembayaran DP:** Menunggu Verifikasi, Lunas DP, Pembayaran Ditolak.
- **DP minimal Rp150.000**, diatur lewat `RESERVATION_DP_AMOUNT` di `.env` dan ditampilkan pada form reservasi. Nominal transfer di bawah DP akan ditolak validasi.
- **Jam reservasi** pukul 10:00–21:00 WIB, tanggal tidak boleh lampau, dan jumlah pengunjung tidak boleh melebihi kapasitas meja.
- **QR Code** hanya tampil saat status Dikonfirmasi (dan tetap tampil saat Selesai), dibuat lokal dari kode dan detail reservasi.

## Syarat Menjalankan (Laragon)

- Laragon dengan **PHP 8.3** dan **MySQL** aktif.
- Composer.
- Ekstensi PHP bawaan Laravel (mbstring, xml, curl, zip, pdo_mysql, gd, intl, bcmath) — umumnya sudah aktif di Laragon.

## Langkah Instalasi

1. Ekstrak ZIP proyek ke folder Laragon, misalnya `C:\laragon\www\cipta-nuansa-reservasi`, lalu buka terminal di folder tersebut.
2. Install dependency:
   ```bash
   composer install
   ```
3. Salin file environment:
   ```bash
   copy .env.example .env
   ```
   (Di macOS/Linux: `cp .env.example .env`.)
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Buat database MySQL bernama **`cipta_nuansa`** (lewat HeidiSQL/phpMyAdmin Laragon, atau `CREATE DATABASE cipta_nuansa;`). Pengaturan bawaan `.env.example` sudah sesuai Laragon: `DB_DATABASE=cipta_nuansa`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong). Sesuaikan bila password MySQL Anda berbeda.
6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
   Atau terpisah seperti urutan standar:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
7. Buat symlink storage agar gambar upload (menu dan bukti DP) bisa diakses:
   ```bash
   php artisan storage:link
   ```
8. Jalankan server:
   ```bash
   php artisan serve
   ```
   Lalu buka <http://localhost:8000>.

## Akun Admin (Seeder)

| Nama | Email | Password |
|---|---|---|
| Raka Pratama | `admin@ciptanuansa.id` | `password` |

> ⚠️ **Segera ganti password admin** setelah pertama kali login/demonstrasi. Akun ini hanya untuk keperluan pengembangan dan presentasi UAS.

Password pengguna di-hash satu kali oleh cast `hashed` pada model `User`; controller registrasi, seeder, factory, dan fitur ganti password mengirim nilai mentah ke model. Seeder memakai `firstOrCreate`, sehingga menjalankan seeder ulang **tidak** menimpa akun admin/pelanggan yang sudah ada dan tidak memulihkan password akun lama yang sudah tidak cocok. Akun lama seperti itu perlu reset password terpisah oleh pemilik sistem melalui panel admin bila masih bisa masuk, atau melalui akses database/server yang sah.

## Data Contoh (Seeder)

Seeder aman dijalankan berulang (`migrate:fresh --seed` maupun `db:seed` ulang tidak menggandakan data contoh):

- 4 kategori: Makanan, Minuman, Paket Keluarga, Dessert.
- 10 menu persis desain Figma (Gurame Bakar Madu, Paket Nasi Liwet Keluarga, Sate Maranggi, Sop Buntut, Ayam Bakar Bambu, Es Cendol, Es Kelapa Muda, Wedang Jahe, Es Jeruk Nipis, Pisang Goreng Keju & Klepon berstatus Habis) dengan foto makanan/minuman asli di `public/images/menus`.
- 6 reservasi contoh dengan tanggal relatif terhadap hari seeder dijalankan, sehingga dashboard admin selalu hidup. Reservasi contoh ini tidak terhubung ke akun pelanggan, sehingga tidak ditampilkan pada halaman Status Reservasi pelanggan:
  - `CN-2026-0411` — Bapak Hendra Wijaya, hari ini 12:30, Outdoor, Dikonfirmasi/Lunas DP.
  - `CN-2026-0412` — Ibu Ratna Sari, hari ini 18:30, Lesehan, Menunggu Verifikasi.
  - `CN-2026-0413` — Budi Santoso, besok 12:00, Outdoor, Menunggu Verifikasi.
  - `CN-2026-0408` — Keluarga Besar Santoso, hari ini 19:30, Lesehan 14 orang, Dikonfirmasi.
  - `CN-2026-0410` — Nadia Kusuma, kemarin 19:00, Indoor, Selesai.
  - `CN-2026-0409` — Dimas Prasetyo, kemarin 13:00, Indoor, Dibatalkan/Pembayaran Ditolak.

## Struktur Folder MVC

```
app/
  Http/
    Controllers/            # Home, Menu, Reservation (publik)
    Controllers/Auth/       # Login, registrasi, dan logout pelanggan
    Controllers/Admin/      # Auth, Dashboard, Menu, Reservation (admin)
    Requests/               # StoreReservationRequest, Admin/MenuRequest (validasi)
    Middleware/             # AdminMiddleware, CustomerMiddleware
  Models/                   # User, Category, Menu, Reservation, Payment
  Services/QrCodeService.php
config/reservation.php      # DP, area, kapasitas meja, jam operasional
database/
  migrations/               # users (+is_admin, role, phone), categories, menus, reservations (+user_id), payments
  factories/                # Category, Menu, Reservation, Payment
  seeders/DatabaseSeeder.php
public/
  css/app.css               # tema Figma (variabel warna terpusat di :root)
  js/app.js                 # salin rekening, dropzone, toggle password, sidebar mobile
  vendor/bootstrap/         # Bootstrap 5 lokal (CSS + JS)
  images/                   # foto lokal (menu, galeri) dan ilustrasi pendukung (peta, QRIS, bukti DP contoh)
resources/views/
  layouts/app.blade.php     # layout publik (navbar + footer)
  layouts/admin.blade.php   # layout admin (sidebar + topbar)
  home.blade.php, menus/, reservations/, auth/ (login & registrasi pelanggan)
  admin/auth/, admin/dashboard.blade.php, admin/menus/, admin/reservations/
routes/web.php              # route bernama: home, menus.index, login, register, logout, reservations.*, admin.*
tests/Feature/CiptaNuansaTest.php
```

Relasi database: `users` 1—n `reservations` (reservasi lama boleh tanpa user); `categories` 1—n `menus`; `reservations` 1—1 `payments`; `payments.verified_by` → `users`. Kode reservasi unik (unique index), dan ada index gabungan area+tanggal+jam+status untuk pengecekan bentrok.

## Menyesuaikan Tampilan dengan Figma

- **Warna:** ubah variabel CSS di bagian `:root` pada `public/css/app.css` (`--cream`, `--brown`, `--green`, `--peach`, `--gold`, dst.) — seluruh halaman mengikuti.
- **Logo:** ganti SVG pada `resources/views/partials/logo.blade.php`, atau arahkan ke file gambar Anda di `public/images`.
- **Gambar:** foto hero, galeri, suasana, dan menu ada di `public/images`; sumber serta lisensinya dicatat di `public/images/SUMBER-FOTO.md`. Ganti file JPG tersebut dengan foto Anda dengan nama file yang sama, atau upload gambar menu lewat Kelola Menu.
- **Info restoran** (alamat, telepon, email, rekening, NMID QRIS) tertulis di Blade terkait: `partials/footer.blade.php`, `partials/info-restoran.blade.php`, dan `reservations/create.blade.php`.

## Pengujian

Test Feature memakai SQLite in-memory (sudah diatur di `phpunit.xml`), jadi tidak mengganggu database MySQL:

```bash
php artisan test
```

Cakupan: Beranda/Menu tanpa login, gambar mini-card Sekilas Pengalaman pada login/register, reservasi dan Status Reservasi wajib login pelanggan, privasi status agar pelanggan hanya melihat reservasi miliknya, detail langsung tampil bila hanya ada satu reservasi, pilihan tampil bila ada beberapa reservasi, dan kode pelanggan lain tidak dapat dibuka, registrasi role `customer` lalu logout dan login lagi dengan akun yang sama, login admin hasil seeder, ganti password lalu login ulang dengan password baru, batas akses pelanggan/admin, beranda/menu tampil dengan data seed, reservasi berhasil terhubung ke akun pelanggan dan kode terbentuk, konflik area/tanggal/jam ditolak, validasi DP dan kapasitas, QR sebelum/sesudah konfirmasi, login admin, dashboard, verifikasi/tolak DP, transisi status, CRUD menu, dan tamu tidak bisa mengakses halaman admin.
