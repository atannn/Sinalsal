# ERD Rombakan Sistem Consultant

## Tujuan

ERD ini merombak fitur consultant agar tidak lagi berhenti pada halaman WhatsApp, tetapi menjadi sistem konsultasi teknis yang:

1. mewajibkan user login,
2. menyimpan histori konsultasi,
3. menghitung kebutuhan PLTS berdasarkan tipe instalasi,
4. mencocokkan hasil perhitungan ke produk paket yang sudah ada,
5. mempertimbangkan target penghematan tagihan, inverter, baterai, dan luas atap atau lahan.

Desain ini memakai **database utama aplikasi**, bukan schema terpisah. Tabel katalog yang sudah ada tetap dipakai, lalu ditambah tabel khusus konsultasi.

---

## Tabel Existing yang Dipakai Ulang

### 1. `users`
Dipakai sebagai pemilik histori konsultasi. Karena sistem consultant wajib login, setiap konsultasi harus terhubung ke satu user.

### 2. `products`
Tetap menjadi master produk. Kolom `product_type` dipakai untuk membedakan produk `paket` dan `non_paket`.

### 3. `product_variants`
Tetap menjadi master varian paket yang akan dibandingkan oleh engine consultant. Kolom teknis yang sudah ditambahkan:

1. `installation_type`
2. `nominal_kwp`
3. `inverter_kw`
4. `battery_ah`
5. `roof_area_m2`
6. `is_consultant_ready`

Aturan bisnis:

1. hanya varian dari `products.product_type = paket` yang dipakai oleh consultant,
2. hanya varian dengan `is_consultant_ready = 1` yang boleh masuk proses rekomendasi.

---

## Tabel Baru yang Dibutuhkan

### 1. `consultations`
Tabel header untuk menyimpan satu sesi konsultasi user, baik on-grid maupun off-grid.

Kolom inti yang disarankan:

1. `id`
2. `user_id`
3. `consultation_code`
4. `installation_type`
5. `status`
6. `placement_type`
7. `available_area_m2`
8. `pln_power_va`
9. `monthly_bill_rp`
10. `target_savings_percent`
11. `total_daily_energy_wh`
12. `required_kwp`
13. `required_inverter_kw`
14. `required_battery_ah`
15. `required_area_m2`
16. `created_at`
17. `updated_at`

Keterangan:

1. `installation_type` berisi `on_grid` atau `off_grid`.
2. `placement_type` berisi `atap` atau `lahan`.
3. `pln_power_va`, `monthly_bill_rp`, dan `target_savings_percent` terutama dipakai pada jalur on-grid.
4. `total_daily_energy_wh` terutama dipakai pada jalur off-grid.
5. `required_*` adalah hasil kalkulasi final yang disimpan untuk histori.

### 2. `consultation_items`
Tabel detail alat listrik untuk konsultasi off-grid.

Kolom inti yang disarankan:

1. `id`
2. `consultation_id`
3. `device_name`
4. `quantity`
5. `power_watt`
6. `usage_hour_per_day`
7. `daily_energy_wh`
8. `created_at`
9. `updated_at`

Keterangan:

1. satu konsultasi off-grid dapat memiliki banyak item alat,
2. `daily_energy_wh` menyimpan hasil perhitungan per baris agar histori perhitungan tetap terbaca,
3. `quantity` penting agar user tidak perlu membuat baris berulang untuk alat yang sama.

### 3. `consultation_recommendations`
Tabel hasil skoring dan ranking paket yang direkomendasikan ke user.

Kolom inti yang disarankan:

1. `id`
2. `consultation_id`
3. `product_id`
4. `product_variant_id`
5. `product_name_snapshot`
6. `variant_info_snapshot`
7. `price_snapshot`
8. `installation_type_snapshot`
9. `nominal_kwp_snapshot`
10. `inverter_kw_snapshot`
11. `battery_ah_snapshot`
12. `roof_area_m2_snapshot`
13. `estimated_savings_percent`
14. `score_total`
15. `score_kwp`
16. `score_inverter`
17. `score_battery`
18. `score_area`
19. `score_savings`
20. `rank_order`
21. `is_selected`
22. `created_at`
23. `updated_at`

Keterangan:

1. `product_id` dan `product_variant_id` tetap disimpan sebagai relasi live,
2. kolom `*_snapshot` disimpan agar histori tetap utuh walaupun produk atau varian nanti diubah atau dihapus,
3. `score_total` menjadi dasar ranking,
4. `is_selected` menandai rekomendasi final yang dipilih user atau sistem.

### 4. `consultant_engine_params`
Tabel master parameter perhitungan untuk consultant.

Kolom inti yang disarankan:

1. `id`
2. `code`
3. `name`
4. `value_decimal`
5. `unit`
6. `applies_to`
7. `is_active`
8. `created_at`
9. `updated_at`

Contoh parameter:

1. `PSH`
2. `PLN_TARIFF`
3. `REGULATION_FACTOR`
4. `SYSTEM_EFFICIENCY`
5. `DOD`
6. `AUTONOMY_DAYS`
7. `SYSTEM_VOLTAGE`
8. `ROOF_AREA_PER_KWP`

---

## Relasi Antar Tabel

### Relasi Existing

1. `products (1) -> (N) product_variants`
2. `users (1) -> (N) orders`
3. `orders (1) -> (N) order_items`

### Relasi Baru Consultant

1. `users (1) -> (N) consultations`
2. `consultations (1) -> (N) consultation_items`
3. `consultations (1) -> (N) consultation_recommendations`
4. `products (1) -> (N) consultation_recommendations`
5. `product_variants (1) -> (N) consultation_recommendations`

### Relasi Logis

1. `consultant_engine_params` tidak harus berelasi FK langsung ke `consultations`, tetapi nilainya dibaca oleh engine perhitungan saat konsultasi dijalankan.

---

## ERD Konseptual

```mermaid
erDiagram
    USERS ||--o{ CONSULTATIONS : memiliki
    CONSULTATIONS ||--o{ CONSULTATION_ITEMS : memiliki
    CONSULTATIONS ||--o{ CONSULTATION_RECOMMENDATIONS : menghasilkan
    PRODUCTS ||--o{ PRODUCT_VARIANTS : memiliki
    PRODUCTS ||--o{ CONSULTATION_RECOMMENDATIONS : disnapshot_ke
    PRODUCT_VARIANTS ||--o{ CONSULTATION_RECOMMENDATIONS : direkomendasikan

    USERS {
        bigint id PK
        string name
        string email
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        enum product_type
        enum status
    }

    PRODUCT_VARIANTS {
        bigint id PK
        bigint product_id FK
        string sku
        string voltage
        string wattage
        enum installation_type
        decimal nominal_kwp
        decimal inverter_kw
        decimal battery_ah
        decimal roof_area_m2
        boolean is_consultant_ready
        decimal price
        int stock
    }

    CONSULTATIONS {
        bigint id PK
        bigint user_id FK
        string consultation_code
        enum installation_type
        enum status
        enum placement_type
        decimal available_area_m2
        int pln_power_va
        decimal monthly_bill_rp
        decimal target_savings_percent
        decimal total_daily_energy_wh
        decimal required_kwp
        decimal required_inverter_kw
        decimal required_battery_ah
        decimal required_area_m2
    }

    CONSULTATION_ITEMS {
        bigint id PK
        bigint consultation_id FK
        string device_name
        int quantity
        int power_watt
        decimal usage_hour_per_day
        decimal daily_energy_wh
    }

    CONSULTATION_RECOMMENDATIONS {
        bigint id PK
        bigint consultation_id FK
        bigint product_id FK
        bigint product_variant_id FK
        string product_name_snapshot
        string variant_info_snapshot
        decimal price_snapshot
        decimal nominal_kwp_snapshot
        decimal inverter_kw_snapshot
        decimal battery_ah_snapshot
        decimal roof_area_m2_snapshot
        decimal estimated_savings_percent
        decimal score_total
        decimal score_kwp
        decimal score_inverter
        decimal score_battery
        decimal score_area
        decimal score_savings
        int rank_order
        boolean is_selected
    }

    CONSULTANT_ENGINE_PARAMS {
        bigint id PK
        string code
        string name
        decimal value_decimal
        string unit
        enum applies_to
        boolean is_active
    }
```

---

## Narasi Alur Data

1. User login lalu membuka fitur consultant.
2. User membuat satu data `consultations`.
3. Jika tipe `off_grid`, user menambah banyak data `consultation_items`.
4. Engine membaca `consultant_engine_params`.
5. Sistem menghitung hasil kebutuhan teknis lalu menyimpan hasilnya ke tabel `consultations`.
6. Sistem mengambil `product_variants` yang berasal dari `products.product_type = paket` dan `is_consultant_ready = 1`.
7. Setiap kandidat paket diberi skor dan disimpan ke `consultation_recommendations`.
8. Sistem menampilkan ranking rekomendasi.
9. Jika user memilih paket tertentu atau menghubungi konsultan, histori konsultasi tetap tersimpan.

---

## Aturan Bisnis Penting

1. User wajib login sebelum membuat konsultasi.
2. Histori konsultasi tidak boleh hilang ketika produk atau varian berubah.
3. Karena itu, tabel `consultation_recommendations` wajib menyimpan snapshot produk.
4. `consultation_items` hanya wajib diisi untuk jalur `off_grid`.
5. `target_savings_percent` terutama dipakai untuk jalur `on_grid`.
6. Paket yang dipakai consultant harus berasal dari produk bertipe `paket`.
7. Varian paket hanya boleh dipakai engine jika `is_consultant_ready = 1`.

---

## Kesimpulan Desain

Rombakan ERD yang paling konsisten dengan sistem saat ini adalah:

1. **memakai `products` dan `product_variants` yang sudah ada sebagai master paket**,
2. **menambah tabel konsultasi sebagai domain baru**, bukan schema terpisah,
3. **menyimpan hasil kalkulasi langsung di `consultations`** agar histori sederhana dan mudah dibaca,
4. **menyimpan ranking paket di `consultation_recommendations`** agar proses rekomendasi bisa diaudit,
5. **menyimpan parameter perhitungan di `consultant_engine_params`** agar rumus tidak hardcode di controller.

Desain ini cukup ramping untuk segera diimplementasikan, tetapi sudah cukup kuat untuk mendukung histori, audit, dan pengembangan engine consultant di tahap berikutnya.
