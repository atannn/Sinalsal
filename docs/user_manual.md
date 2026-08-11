# User Manual Sistem Sinalsal

## 1. Pendahuluan

Sistem Sinalsal adalah aplikasi berbasis web untuk katalog dan penjualan produk PLTS. Aplikasi ini memiliki dua jenis pengguna utama:

1. Customer, yaitu pengguna yang melihat produk, melakukan konsultasi paket PLTS, menambahkan produk ke keranjang, checkout, dan melihat riwayat pesanan.
2. Admin, yaitu pengguna yang mengelola kategori, produk, varian produk, gambar produk, pesanan, pengguna, dan pengaturan toko.

Manual ini menjelaskan cara menggunakan fitur-fitur utama yang tersedia pada sistem.

## 2. Hak Akses Pengguna

### 2.1 Customer

Customer dapat mengakses fitur berikut:

1. Melihat halaman utama.
2. Melihat dan mencari produk.
3. Melihat detail produk.
4. Menggunakan fitur consultant PLTS.
5. Mengelola keranjang.
6. Melakukan checkout.
7. Melihat riwayat dan detail pesanan.
8. Mengelola profil dan alamat pengiriman.

### 2.2 Admin

Admin dapat mengakses fitur berikut:

1. Dashboard admin.
2. Manajemen kategori.
3. Manajemen produk.
4. Manajemen varian produk.
5. Manajemen gambar produk.
6. Manajemen pesanan.
7. Manajemen pengguna.
8. Pengaturan informasi toko.

## 3. Login dan Registrasi

### 3.1 Registrasi Akun

1. Buka halaman registrasi melalui menu `Register`.
2. Isi nama, email, password, dan konfirmasi password.
3. Klik tombol daftar.
4. Setelah berhasil, pengguna dapat login dan menggunakan fitur customer.

### 3.2 Login

1. Buka halaman `Login`.
2. Masukkan email dan password.
3. Klik tombol login.
4. Jika akun memiliki role `admin`, pengguna dapat masuk ke dashboard admin.
5. Jika akun memiliki role `customer`, pengguna diarahkan untuk menggunakan fitur customer.

### 3.3 Logout

1. Klik menu `Logout` pada navbar.
2. Sistem akan mengakhiri sesi pengguna.

## 4. Manual Customer

## 4.1 Melihat Halaman Utama

1. Buka halaman `/`.
2. Sistem menampilkan halaman utama toko Sinalsal.
3. Customer dapat melihat kategori dan beberapa produk terbaru.
4. Customer dapat menuju halaman produk atau fitur consultant dari halaman ini.

## 4.2 Melihat Daftar Produk

1. Buka menu produk atau akses `/products`.
2. Sistem menampilkan daftar produk.
3. Customer dapat menggunakan filter pencarian, kategori, harga minimum, dan harga maksimum.
4. Klik salah satu produk untuk melihat detail produk.

## 4.3 Melihat Detail Produk

1. Klik produk dari halaman daftar produk.
2. Sistem menampilkan nama produk, gambar produk, deskripsi, varian, harga, dan stok.
3. Pilih varian produk jika tersedia.
4. Atur jumlah produk yang ingin dibeli.
5. Klik tombol tambah ke keranjang.

## 4.4 Menggunakan Keranjang Belanja

1. Buka halaman `/cart`.
2. Sistem menampilkan daftar item yang telah ditambahkan ke keranjang.
3. Customer dapat mengubah jumlah item.
4. Customer dapat menghapus item tertentu.
5. Customer dapat mengosongkan seluruh keranjang.
6. Jika sudah sesuai, lanjutkan ke proses checkout.

## 4.5 Mengelola Alamat Pengiriman

1. Login sebagai customer.
2. Buka halaman profil.
3. Tambahkan alamat pengiriman dengan mengisi penerima, alamat lengkap, kota, provinsi, kode pos, dan nomor telepon.
4. Tentukan alamat utama jika memiliki lebih dari satu alamat.
5. Alamat utama wajib tersedia sebelum customer membuat transaksi checkout.

## 4.6 Checkout dan Pembayaran

1. Pastikan sudah login sebagai customer.
2. Pastikan keranjang tidak kosong.
3. Pastikan alamat utama sudah diatur pada halaman profil.
4. Buka halaman keranjang.
5. Klik checkout.
6. Sistem membuat transaksi pembayaran menggunakan Midtrans Snap.
7. Ikuti instruksi pembayaran yang muncul.
8. Setelah pembayaran selesai, sistem menyimpan pesanan dan mengosongkan keranjang.

Catatan:

1. Jika keranjang kosong, checkout tidak dapat diproses.
2. Jika alamat utama belum tersedia, sistem akan meminta customer menambahkan alamat terlebih dahulu.
3. Biaya pengiriman diambil dari pengaturan toko.

## 4.7 Melihat Pesanan

1. Buka menu `Pesanan Saya`.
2. Sistem menampilkan daftar pesanan customer.
3. Customer dapat memfilter pesanan berdasarkan status.
4. Klik pesanan untuk melihat detail.

Status pesanan yang digunakan:

1. `pending`: pesanan dibuat, pembayaran atau proses belum selesai.
2. `paid`: pesanan telah dibayar.
3. `processed`: pesanan sedang diproses admin.
4. `shipped`: pesanan telah dikirim.
5. `completed`: pesanan selesai.
6. `cancelled`: pesanan dibatalkan.

## 4.8 Menggunakan Fitur Consultant PLTS

Fitur consultant digunakan untuk menghitung kebutuhan PLTS dan menampilkan rekomendasi paket berdasarkan data customer.

### 4.8.1 Membuka Halaman Consultant

1. Buka halaman `/hubungi-konsultan`.
2. Jika belum login, sistem meminta customer login terlebih dahulu.
3. Jika sudah login, sistem menampilkan form consultant, ringkasan hasil, rekomendasi paket, dan histori consultant.

### 4.8.2 Konsultasi On-Grid

Gunakan opsi `On-Grid` jika customer ingin menghitung kebutuhan PLTS yang terhubung dengan jaringan PLN.

Langkah penggunaan:

1. Pilih tipe instalasi `On-Grid`.
2. Pilih penempatan, misalnya `Atap` atau `Lahan`.
3. Isi luas tersedia jika diketahui.
4. Isi daya PLN dalam VA.
5. Isi tagihan bulanan dalam rupiah.
6. Isi target penghematan dalam persen.
7. Klik `Hitung Rekomendasi`.

Hasil yang ditampilkan:

1. Kode konsultasi.
2. Tipe instalasi.
3. Kebutuhan PLTS dalam kWp.
4. Kebutuhan inverter dalam kW.
5. Kebutuhan baterai, yang akan bernilai kosong untuk on-grid.
6. Kebutuhan area dalam m2.
7. Data input on-grid.
8. Rekomendasi paket on-grid.

### 4.8.3 Konsultasi Off-Grid

Gunakan opsi `Off-Grid` jika customer ingin menghitung kebutuhan PLTS mandiri berdasarkan beban alat listrik.

Langkah penggunaan:

1. Pilih tipe instalasi `Off-Grid`.
2. Pilih penempatan, misalnya `Atap` atau `Lahan`.
3. Isi luas tersedia jika diketahui.
4. Tambahkan daftar alat listrik.
5. Untuk setiap alat, isi nama alat, jumlah, daya watt, dan durasi pemakaian per hari.
6. Klik `Tambah Alat` jika ingin menambah alat lain.
7. Klik tombol hapus jika ingin menghapus alat.
8. Klik `Hitung Rekomendasi`.

Hasil yang ditampilkan:

1. Kode konsultasi.
2. Tipe instalasi.
3. Kebutuhan PLTS dalam kWp.
4. Kebutuhan inverter dalam kW.
5. Kebutuhan baterai dalam Ah.
6. Kebutuhan area dalam m2.
7. Daftar alat yang digunakan dalam perhitungan.
8. Rekomendasi paket off-grid.

### 4.8.4 Membaca Rekomendasi Paket

Setiap rekomendasi paket menampilkan:

1. Nomor ranking.
2. Nama paket.
3. Informasi varian.
4. Kapasitas nominal kWp.
5. Kapasitas inverter.
6. Kapasitas baterai jika tersedia.
7. Kebutuhan luas atap atau area.
8. Harga paket.
9. Estimasi penghematan untuk on-grid.
10. Tombol `Lihat Produk`.
11. Tombol `Konsultasikan`.

Paket ranking 1 ditandai sebagai rekomendasi terbaik.

### 4.8.5 Konsultasi Paket melalui WhatsApp

1. Pada card rekomendasi, klik tombol `Konsultasikan`.
2. Sistem membuka WhatsApp admin.
3. Pesan pembuka akan otomatis terisi dengan nama paket yang dipilih.
4. Customer dapat mengirim pesan untuk melanjutkan konsultasi pemasangan dan estimasi biaya.

### 4.8.6 Melihat Histori Consultant

1. Pada halaman consultant, lihat bagian `Histori Consultant`.
2. Sistem menampilkan histori konsultasi terbaru.
3. Klik `Lihat` untuk membuka hasil konsultasi tertentu.
4. Klik `Hapus` untuk menghapus histori konsultasi.

## 5. Manual Admin

## 5.1 Masuk ke Dashboard Admin

1. Login menggunakan akun dengan role `admin`.
2. Akses halaman `/admin`.
3. Sistem menampilkan dashboard admin.

Jika pengguna bukan admin, akses ke halaman admin akan ditolak oleh middleware.

## 5.2 Mengelola Kategori

### 5.2.1 Melihat Kategori

1. Buka menu `Kategori`.
2. Sistem menampilkan daftar kategori.
3. Gunakan kolom pencarian untuk mencari kategori tertentu.

### 5.2.2 Menambah Kategori

1. Klik tombol tambah kategori.
2. Isi nama kategori.
3. Isi deskripsi jika diperlukan.
4. Simpan data.
5. Sistem membuat slug kategori secara otomatis dari nama kategori.

### 5.2.3 Mengubah Kategori

1. Pilih kategori yang ingin diubah.
2. Klik edit.
3. Perbarui nama atau deskripsi.
4. Simpan perubahan.

### 5.2.4 Menghapus Kategori

1. Pilih kategori.
2. Klik hapus.
3. Konfirmasi penghapusan.

## 5.3 Mengelola Produk

### 5.3.1 Melihat Produk

1. Buka menu `Produk`.
2. Sistem menampilkan daftar produk.
3. Gunakan pencarian untuk mencari produk berdasarkan nama.

### 5.3.2 Menambah Produk

1. Klik tambah produk.
2. Pilih kategori.
3. Isi nama produk.
4. Isi deskripsi.
5. Pilih status produk:
   - `draft`
   - `active`
   - `inactive`
6. Pilih jenis produk:
   - `paket`
   - `non_paket`
7. Simpan produk.
8. Setelah produk dibuat, sistem mengarahkan admin ke halaman edit produk untuk menambahkan varian dan gambar.

### 5.3.3 Mengubah Produk

1. Pilih produk dari daftar produk.
2. Klik edit.
3. Ubah kategori, nama, deskripsi, status, atau jenis produk.
4. Simpan perubahan.

### 5.3.4 Menghapus Produk

1. Buka halaman edit produk.
2. Klik hapus.
3. Konfirmasi penghapusan.

Catatan:

Produk tidak dapat dihapus jika masih terhubung dengan data lain seperti pesanan.

## 5.4 Mengelola Varian Produk

Varian produk digunakan untuk membedakan spesifikasi produk seperti SKU, voltase, wattage, harga, stok, dan data teknis consultant.

### 5.4.1 Menambah Varian Produk

1. Buka halaman edit produk.
2. Isi data varian dasar:
   - SKU
   - Voltase
   - Wattage
   - Harga
   - Stok
3. Jika produk bertipe `paket`, isi juga data teknis:
   - Tipe instalasi: `on_grid` atau `off_grid`
   - Nominal kWp
   - Inverter kW
   - Baterai Ah
   - Luas atap m2
   - Status siap consultant
4. Klik tambah.

### 5.4.2 Mengubah Varian Produk

1. Pada halaman edit produk, pilih varian yang ingin diubah.
2. Klik `Edit Varian`.
3. Perbarui data varian.
4. Klik `Simpan Varian`.

### 5.4.3 Menghapus Varian Produk

1. Pilih varian yang ingin dihapus.
2. Klik hapus.
3. Konfirmasi penghapusan.

Catatan:

Varian tidak dapat dihapus jika masih terhubung dengan data lain.

### 5.4.4 Menyiapkan Varian untuk Consultant

Agar varian dapat masuk ke rekomendasi consultant:

1. Produk harus bertipe `paket`.
2. Produk harus berstatus `active`.
3. Varian harus memiliki tipe instalasi yang sesuai.
4. Data teknis seperti kWp, inverter, baterai, dan luas atap harus diisi.
5. Checkbox `Varian siap dipakai consultant` harus aktif.

## 5.5 Mengelola Gambar Produk

### 5.5.1 Menambah Gambar

1. Buka halaman edit produk.
2. Pilih file gambar.
3. Centang `Jadikan Utama` jika gambar akan menjadi gambar utama produk.
4. Klik tambah.

### 5.5.2 Menjadikan Gambar Utama

1. Pada daftar gambar produk, pilih gambar.
2. Klik `Jadikan Utama`.
3. Sistem mengubah gambar tersebut sebagai gambar utama produk.

### 5.5.3 Menghapus Gambar

1. Pilih gambar yang ingin dihapus.
2. Klik hapus.
3. Sistem menghapus gambar dari database dan storage jika gambar berasal dari upload lokal.

## 5.6 Mengelola Pesanan

### 5.6.1 Melihat Pesanan

1. Buka menu `Pesanan`.
2. Sistem menampilkan daftar pesanan.
3. Admin dapat mencari pesanan berdasarkan nomor pesanan atau nama customer.
4. Admin dapat memfilter berdasarkan status pesanan.

### 5.6.2 Melihat Detail Pesanan

1. Klik salah satu pesanan.
2. Sistem menampilkan detail customer, item pesanan, pembayaran, alamat pengiriman, dan total pembayaran.

### 5.6.3 Mengubah Status Pesanan

1. Buka detail pesanan.
2. Pilih status baru:
   - `pending`
   - `paid`
   - `processed`
   - `shipped`
   - `completed`
   - `cancelled`
3. Isi nomor resi jika pesanan dikirim.
4. Simpan perubahan.

## 5.7 Mengelola Pengguna

### 5.7.1 Melihat Pengguna

1. Buka menu `Pengguna`.
2. Sistem menampilkan daftar pengguna.
3. Admin dapat mencari berdasarkan nama atau email.
4. Admin dapat memfilter berdasarkan role.

### 5.7.2 Melihat Detail Pengguna

1. Pilih salah satu pengguna.
2. Sistem menampilkan detail pengguna dan riwayat pesanan terbaru.

### 5.7.3 Mengubah Role Pengguna

1. Buka detail pengguna.
2. Pilih role:
   - `admin`
   - `customer`
3. Simpan perubahan.

## 5.8 Mengelola Pengaturan Toko

1. Buka menu `Settings`.
2. Admin dapat mengubah:
   - Nama toko
   - Tagline toko
   - Alamat toko
   - Email support
   - Nomor telepon support
   - Jam operasional
   - Biaya pengiriman
3. Simpan perubahan.

Catatan:

Nomor telepon support digunakan oleh tombol WhatsApp pada halaman consultant.

## 6. Troubleshooting

### 6.1 Customer tidak bisa checkout

Kemungkinan penyebab:

1. Customer belum login.
2. Keranjang kosong.
3. Alamat utama belum ditambahkan.
4. Konfigurasi Midtrans belum benar.

Solusi:

1. Pastikan customer sudah login.
2. Tambahkan produk ke keranjang.
3. Tambahkan alamat utama pada halaman profil.
4. Periksa konfigurasi Midtrans pada file environment.

### 6.2 Paket tidak muncul pada hasil consultant

Kemungkinan penyebab:

1. Produk belum bertipe `paket`.
2. Produk belum berstatus `active`.
3. Varian belum dicentang sebagai siap consultant.
4. Data teknis varian belum lengkap.
5. Tipe instalasi varian tidak sesuai dengan input customer.

Solusi:

1. Buka halaman edit produk.
2. Pastikan produk bertipe `paket`.
3. Pastikan status produk `active`.
4. Lengkapi data teknis varian.
5. Centang `Varian siap dipakai consultant`.

### 6.3 Gambar produk tidak tampil

Kemungkinan penyebab:

1. File gambar tidak tersedia di storage.
2. Symbolic link storage belum dibuat.
3. Gambar belum dijadikan gambar utama.

Solusi:

1. Jalankan perintah `php artisan storage:link` jika link storage belum tersedia.
2. Upload ulang gambar produk.
3. Jadikan salah satu gambar sebagai gambar utama.

### 6.4 Admin tidak dapat menghapus produk atau varian

Produk atau varian tidak dapat dihapus jika sudah terhubung dengan data lain seperti pesanan atau rekomendasi konsultasi. Gunakan status `inactive` jika produk tidak ingin ditampilkan lagi.

## 7. Penutup

Manual ini menjelaskan penggunaan sistem Sinalsal dari sisi customer dan admin. Customer dapat menggunakan sistem untuk melihat produk, konsultasi PLTS, checkout, dan memantau pesanan. Admin dapat mengelola katalog produk, pesanan, pengguna, dan informasi toko.
