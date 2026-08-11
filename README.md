# Sinalsal

Sinalsal adalah aplikasi web untuk katalog, penjualan, dan konsultasi produk
Pembangkit Listrik Tenaga Surya (PLTS). Sistem membantu pelanggan berbelanja
produk PLTS sekaligus memperoleh rekomendasi paket **on-grid** atau **off-grid**
berdasarkan kebutuhan energi. Aplikasi juga menyediakan dashboard admin untuk
mengelola operasional toko.

## Fitur Utama

### Customer

- Registrasi, login, dan pengelolaan profil pengguna.
- Melihat, mencari, dan membuka detail produk PLTS.
- Mengelola keranjang belanja dan alamat pengiriman.
- Melakukan checkout dan pembayaran melalui Midtrans Snap.
- Melihat status, detail, serta riwayat pesanan.
- Mengisi konsultasi kebutuhan PLTS on-grid atau off-grid.
- Mendapatkan rekomendasi paket dan melanjutkan konsultasi melalui WhatsApp.

### Admin

- Dashboard ringkasan operasional toko.
- Pengelolaan kategori, produk, varian, dan gambar produk.
- Konfigurasi data teknis varian untuk sistem rekomendasi PLTS.
- Pengelolaan pesanan dan status pemrosesannya.
- Pengelolaan pengguna dan hak akses.
- Pengaturan informasi toko dan biaya pengiriman.

## Teknologi

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Blade dan Alpine.js
- Tailwind CSS
- Vite
- SQLite atau MySQL
- Midtrans Snap

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.2 atau versi yang lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang diperlukan Laravel
- SQLite atau MySQL

## Instalasi

1. Clone repository dan masuk ke direktori project.

   ```bash
   git clone https://github.com/atannn/Sinalsal.git
   cd Sinalsal
   ```

2. Instal dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi environment.

   Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   Linux/macOS:

   ```bash
   cp .env.example .env
   ```

4. Buat application key.

   ```bash
   php artisan key:generate
   ```

5. Siapkan database.

   Untuk SQLite, buat file `database/database.sqlite`, lalu atur `.env`:

   ```env
   DB_CONNECTION=sqlite
   ```

   Untuk MySQL, gunakan konfigurasi berikut dan sesuaikan nilainya:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sinalsal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migration dan seeder.

   ```bash
   php artisan migrate --seed
   ```

7. Jalankan aplikasi dalam mode pengembangan.

   ```bash
   composer run dev
   ```

   Aplikasi dapat dibuka melalui alamat yang ditampilkan di terminal, biasanya
   `http://127.0.0.1:8000`.

## Konfigurasi Midtrans

Tambahkan konfigurasi berikut ke file `.env` untuk menggunakan pembayaran
Midtrans Snap:

```env
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=your-server-key
MIDTRANS_CLIENT_KEY=your-client-key
MIDTRANS_MERCHANT_ID=your-merchant-id
MIDTRANS_TEST_MODE=false
```

Gunakan kredensial sandbox ketika `MIDTRANS_IS_PRODUCTION=false`. Jangan pernah
menyimpan atau mengunggah kredensial asli ke repository.

## Membuat Akun Admin

Setelah database siap, buat akun admin secara interaktif dengan perintah:

```bash
php artisan admin:create
```

Perintah tersebut akan meminta nama, email, password, dan nomor telepon admin.

## Build untuk Production

```bash
npm run build
php artisan optimize
```

Pastikan web server mengarah ke direktori `public` dan konfigurasi production
seperti database, `APP_URL`, `APP_ENV`, `APP_DEBUG`, serta kredensial Midtrans
sudah diatur dengan aman.

## Pengujian

Jalankan seluruh automated test dengan:

```bash
composer test
```

## Dokumentasi

- [User manual](docs/user_manual.md)
- [Narasi flowchart PLTS](docs/Narasi_Flowchart_PLTS_Rinci.md)
- [Dokumentasi ERD](docs/erd_consultant_remake.md)
- [SQL ERD PLTS Expert](database/sql/plts_expert_erd.sql)
- [SQL ERD Consultant](database/sql/consultant_m2m_erd.sql)

## Struktur Direktori Utama

```text
app/                Logika aplikasi, model, service, dan controller
database/           Migration, seeder, factory, serta dokumentasi SQL
docs/               Dokumentasi sistem dan user manual
resources/views/    Antarmuka Blade untuk customer dan admin
routes/              Definisi route aplikasi
tests/               Automated test
```

## Keamanan

File `.env`, dependency lokal, log, dan data sensitif tidak boleh diunggah ke
repository. Periksa kembali perubahan dengan `git status` sebelum melakukan
commit.
