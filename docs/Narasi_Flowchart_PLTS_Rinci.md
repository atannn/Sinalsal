# Narasi Flowchart Sistem Pakar PLTS (Rinci)

## 1. Pemilihan Tipe Instalasi
Proses dimulai saat pengguna memilih tipe instalasi, yaitu **on-grid** atau **off-grid**. Pilihan ini akan menentukan formulir input yang ditampilkan pada langkah berikutnya.

## 2. Input Data untuk Skenario On-Grid
Jika pengguna memilih **on-grid**, maka pengguna mengisi data dasar kelistrikan, yaitu:
- `pln_power_va`: daya PLN terpasang (VA).
- `monthly_bill_rp`: estimasi tagihan listrik bulanan (Rupiah).
- `daily_energy_kwh` (opsional): estimasi konsumsi energi harian.

Data ini digunakan sistem untuk memperkirakan kebutuhan kapasitas PLTS on-grid.

## 3. Input Data untuk Skenario Off-Grid
Jika pengguna memilih **off-grid**, pengguna mengisi daftar alat listrik yang digunakan setiap hari. Untuk setiap alat, pengguna memasukkan:
- `device_name`: nama perangkat.
- `power_watt`: daya perangkat (Watt).
- `usage_hour_per_day`: lama pemakaian per hari (jam).

Sistem menghitung energi harian tiap alat (`energy_wh_day`) dan mengakumulasikan total kebutuhan energi harian pengguna.

## 4. Validasi Input
Sistem melakukan validasi terhadap semua input, meliputi:
- kelengkapan data,
- format numerik,
- rentang nilai yang logis.

Jika data tidak valid, sistem menampilkan pesan kesalahan dan pengguna diminta memperbaiki data sebelum lanjut.

## 5. Pengambilan Parameter Engine
Jika validasi berhasil, sistem mengambil parameter aktif dari tabel `plts_engine_params`, seperti:
- `PSH`,
- `PLN_TARIFF`,
- `ROOF_AREA_PER_KWP`,
- `SYSTEM_EFFICIENCY`,
- `DOD`,
- `AUTONOMY_DAYS`,
- `SYSTEM_VOLTAGE`.

Parameter ini digunakan sebagai basis perhitungan teknis.

## 6. Perhitungan Kebutuhan Teknis
Sistem menghitung kebutuhan teknis pengguna secara otomatis, antara lain:
- `required_kwp`,
- `required_inverter_kw`,
- `required_battery_ah`,
- `required_roof_area_m2`.

Hasil perhitungan disimpan pada data konsultasi.

## 7. Pengambilan Kandidat Paket
Sistem mengambil kandidat paket dari tabel `plts_package_profiles` berdasarkan:
- kesesuaian `installation_type`,
- status paket aktif (`is_active = 1`).

Paket yang tidak sesuai tidak diikutsertakan pada proses rekomendasi.

## 8. Skoring dan Ranking
Setiap kandidat dinilai tingkat kecocokannya dengan kebutuhan pengguna menggunakan skor (`score`). Sistem juga menghitung selisih kebutuhan seperti:
- `kwp_gap`,
- `battery_gap`.

Setelah semua kandidat dinilai, sistem mengurutkan hasil dari skor tertinggi ke terendah (`rank_order`).

## 9. Penyimpanan Hasil Konsultasi
Sistem menyimpan data ke tabel:
- `plts_consultations` untuk ringkasan konsultasi,
- `plts_consultation_items` untuk rincian alat,
- `plts_recommendation_logs` untuk log hasil skoring dan ranking.

## 10. Menampilkan Rekomendasi Produk
Sistem menampilkan hasil rekomendasi kepada pengguna dalam urutan ranking, beserta paket utama dan alternatif.

## 11. Keputusan Lanjutan Pengguna
Setelah hasil tampil, pengguna dapat:
- melanjutkan ke halaman produk rekomendasi, atau
- memilih **Hubungi Konsultan** untuk diarahkan ke WhatsApp.

## 12. Akhir Proses
Proses berakhir saat pengguna diarahkan ke tujuan akhir sesuai pilihannya, dan seluruh jejak konsultasi telah tersimpan untuk evaluasi dan pengembangan sistem berikutnya.
