# Skema Basis Data (Database Schema) — Donaci
**Arsitektur Data & Model Relasional Laravel**

---

## 1. Diagram Relasi Entitas (Entity Relationship Diagram - ERD)

```mermaid
erDiagram
    USERS ||--o{ CAMPAIGNS : creates
    USERS ||--o{ CAMPAIGN_UPDATES : posts
    CAMPAIGN_CATEGORIES ||--o{ CAMPAIGNS : categorizes
    CAMPAIGNS ||--o{ DONATIONS : receives
    CAMPAIGNS ||--o{ CAMPAIGN_UPDATES : has
    DONORS ||--o{ DONATIONS : makes
    DONATIONS ||--o{ PAYMENT_LOGS : generates
    DONATIONS ||--o{ EMAIL_LOGS : triggers

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string phone
        timestamp created_at
    }

    DONORS {
        bigint id PK
        string name
        string email UK
        string phone
        decimal total_donated
        integer donation_count
        timestamp created_at
    }

    CAMPAIGN_CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string icon
        text description
        boolean is_active
    }

    CAMPAIGNS {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        string title
        string slug UK
        string banner_image
        text short_description
        longtext story_content
        decimal target_amount
        decimal collected_amount
        integer donor_count
        date start_date
        date end_date
        boolean is_urgent
        boolean is_featured
        enum status
        timestamp created_at
    }

    DONATIONS {
        bigint id PK
        string invoice_number UK
        bigint campaign_id FK
        bigint donor_id FK "nullable"
        string donor_name
        string donor_email
        string donor_phone
        boolean is_anonymous
        text prayer_note
        decimal donation_amount
        decimal fee_amount
        decimal total_amount
        string payment_method
        string payment_channel
        enum payment_status
        string tripay_reference
        text tripay_pay_url
        text tripay_qr_url
        string tripay_pay_code
        timestamp expired_at
        timestamp paid_at
        timestamp created_at
    }

    CAMPAIGN_UPDATES {
        bigint id PK
        bigint campaign_id FK
        bigint user_id FK
        string title
        string slug
        longtext content
        decimal disbursed_amount
        json photo_gallery
        boolean is_email_notified
        timestamp created_at
    }

    PAYMENT_LOGS {
        bigint id PK
        bigint donation_id FK
        string event_type
        json payload
        string ip_address
        integer status_code
        timestamp created_at
    }

    EMAIL_LOGS {
        bigint id PK
        bigint donation_id FK "nullable"
        bigint campaign_update_id FK "nullable"
        string recipient_email
        string email_type
        string subject
        string mailketing_message_id
        enum delivery_status
        text error_message
        timestamp created_at
    }

    SETTINGS {
        bigint id PK
        string key UK
        text value
        string group
        timestamp updated_at
    }
```

---

## 2. Rincian Kamus Data (Data Dictionary)

### 2.1 Tabel `users` (Pengurus Lembaga / Admin)
Menyimpan kredensial staf dan pengurus internal yayasan.

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key, Auto Increment |
| `name` | `VARCHAR(100)` | Tidak | Nama lengkap pengurus |
| `email` | `VARCHAR(150)` | Tidak | Unique index, email login |
| `password` | `VARCHAR(255)` | Tidak | Hash Bcrypt / Argon2id |
| `role` | `ENUM('superadmin', 'admin', 'finance')` | Tidak | Hak akses: Superadmin (semua), Admin (kampanye & konten), Finance (laporan donasi) |
| `phone` | `VARCHAR(20)` | Ya | Nomor WhatsApp staf |
| `remember_token` | `VARCHAR(100)` | Ya | Token sesi remember me Laravel |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Laravel Timestamps |

---

### 2.2 Tabel `donors` (Data Profil Donatur Terakumulasi)
Dibuat otomatis oleh sistem berdasarkan kombinasi `email` donatur saat bertransaksi tanpa memaksa login akun (*Guest Checkout*).

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key, Auto Increment |
| `name` | `VARCHAR(120)` | Tidak | Nama terakhir yang digunakan |
| `email` | `VARCHAR(150)` | Tidak | Unique index, kunci pencocokan donatur |
| `phone` | `VARCHAR(25)` | Ya | Index, nomor handphone/WA donatur |
| `total_donated` | `DECIMAL(15,2)` | Tidak | Akumulasi total donasi yang sukses (Default: 0.00) |
| `donation_count` | `INT UNSIGNED` | Tidak | Total frekuensi donasi sukses (Default: 0) |
| `is_subscribed` | `BOOLEAN` | Tidak | Status langganan buletin email Mailketing (Default: true) |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Timestamps |

---

### 2.3 Tabel `campaign_categories` (Kategori Program)

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `name` | `VARCHAR(100)` | Tidak | Contoh: "Zakat", "Pendidikan Lansia", "Bencana Alam", "Kesehatan" |
| `slug` | `VARCHAR(120)` | Tidak | Unique index URL-friendly |
| `icon` | `VARCHAR(100)` | Ya | Nama icon SVG / heroicon |
| `description` | `TEXT` | Ya | Deskripsi singkat kategori |
| `is_active` | `BOOLEAN` | Tidak | Default: true |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Timestamps |

---

### 2.4 Tabel `campaigns` (Program / Kampanye Donasi)

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `category_id` | `BIGINT UNSIGNED` | Tidak | Foreign key ke `campaign_categories.id` |
| `user_id` | `BIGINT UNSIGNED` | Tidak | Foreign key ke `users.id` (pembuat kampanye) |
| `title` | `VARCHAR(255)` | Tidak | Judul program |
| `slug` | `VARCHAR(280)` | Tidak | Unique index untuk URL program |
| `banner_image` | `VARCHAR(255)` | Tidak | Path file gambar sampul program |
| `short_description` | `VARCHAR(500)` | Tidak | Cuplikan teks untuk kartu di beranda |
| `story_content` | `LONGTEXT` | Tidak | Konten cerita lengkap (HTML format) |
| `target_amount` | `DECIMAL(15,2)` | Tidak | Target dana yang dibutuhkan |
| `collected_amount` | `DECIMAL(15,2)` | Tidak | Akumulasi dana yang sudah terbayar murni donasi (Default: 0.00) |
| `donor_count` | `INT UNSIGNED` | Tidak | Total donatur yang telah membayar (Default: 0) |
| `start_date` | `DATE` | Tidak | Tanggal mulai kampanye |
| `end_date` | `DATE` | Ya | Tanggal berakhir (bisa null jika program abadi/open-ended) |
| `is_urgent` | `BOOLEAN` | Tidak | Tanda darurat / mendesak (Default: false) |
| `is_featured` | `BOOLEAN` | Tidak | Ditampilkan di carousel utama (Default: false) |
| `status` | `ENUM` | Tidak | Nilai: `draft`, `active`, `completed`, `closed` (Default: `active`) |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Timestamps |

---

### 2.5 Tabel `donations` (Transaksi Donasi)
Tabel inti yang merekam seluruh donasi dari para donatur beserta rincian biaya Tripay yang ditanggung donatur.

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `invoice_number` | `VARCHAR(50)` | Tidak | Unique index. Format: `DNC-YYYYMMDD-XXXXX` |
| `campaign_id` | `BIGINT UNSIGNED` | Tidak | Foreign key ke `campaigns.id` |
| `donor_id` | `BIGINT UNSIGNED` | Ya | Foreign key ke `donors.id` (diisi jika cocok via email) |
| `donor_name` | `VARCHAR(120)` | Tidak | Nama donatur yang dimasukkan saat checkout |
| `donor_email` | `VARCHAR(150)` | Tidak | Email donatur (wajib untuk pengiriman bukti Mailketing) |
| `donor_phone` | `VARCHAR(25)` | Ya | Nomor telepon/WhatsApp donatur |
| `is_anonymous` | `BOOLEAN` | Tidak | Jika `true`, nama disamarkan jadi "Hamba Allah" di publik |
| `prayer_note` | `TEXT` | Ya | Doa / ucapan donatur |
| `donation_amount` | `DECIMAL(15,2)` | Tidak | Nominal donasi murni untuk program |
| `fee_amount` | `DECIMAL(10,2)` | Tidak | Biaya admin Tripay yang ditanggung donatur |
| `total_amount` | `DECIMAL(15,2)` | Tidak | Total tagihan akhir (`donation_amount` + `fee_amount`) |
| `payment_method` | `VARCHAR(50)` | Tidak | `TRIPAY` |
| `payment_channel` | `VARCHAR(50)` | Tidak | Kode saluran: `QRIS`, `BCAVA`, `MANDIRIVA`, `BRIVA`, `BNIVA`, `BSIVA`, `OVO`, `DANA`, `ALFAMART`, dll |
| `payment_status` | `ENUM` | Tidak | `pending`, `paid`, `expired`, `failed`, `refunded` |
| `tripay_reference` | `VARCHAR(100)` | Ya | Reference ID transaksi dari Tripay |
| `tripay_pay_url` | `TEXT` | Ya | URL halaman checkout Tripay (jika redirect) |
| `tripay_qr_url` | `TEXT` | Ya | URL payload QRIS string untuk di-render langsung di website |
| `tripay_pay_code` | `VARCHAR(100)` | Ya | Nomor VA atau kode pembayaran Indomaret/Alfamart |
| `expired_at` | `TIMESTAMP` | Ya | Waktu jatuh tempo pembayaran (misal: +24 jam) |
| `paid_at` | `TIMESTAMP` | Ya | Waktu transaksi dinyatakan sukses oleh webhook Tripay |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Timestamps |

---

### 2.6 Tabel `campaign_updates` (Laporan Transparansi / Penyaluran)

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `campaign_id` | `BIGINT UNSIGNED` | Tidak | Foreign key ke `campaigns.id` |
| `user_id` | `BIGINT UNSIGNED` | Tidak | Foreign key ke `users.id` (pengunggah laporan) |
| `title` | `VARCHAR(255)` | Tidak | Judul penyaluran (contoh: "Penyaluran Paket Sembako Tahap 1") |
| `slug` | `VARCHAR(280)` | Tidak | URL slug |
| `content` | `LONGTEXT` | Tidak | Deskripsi dan berita penyaluran |
| `disbursed_amount` | `DECIMAL(15,2)` | Tidak | Nominal dana yang dicairkan & disalurkan |
| `photo_gallery` | `JSON` | Ya | Array path foto kegiatan & nota/kuitansi pengeluaran |
| `is_email_notified` | `BOOLEAN` | Tidak | Menandakan apakah sudah dibroadcast via Mailketing |
| `created_at` / `updated_at` | `TIMESTAMP` | Ya | Standar Timestamps |

---

### 2.7 Tabel `payment_logs` (Audit Webhook Tripay)

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `donation_id` | `BIGINT UNSIGNED` | Ya | Relasi ke `donations.id` (jika ditemukan) |
| `event_type` | `VARCHAR(50)` | Tidak | Misal: `tripay.callback` |
| `payload` | `JSON` | Tidak | Raw JSON request body dari Tripay |
| `ip_address` | `VARCHAR(45)` | Ya | IP Pengirim request (untuk validasi whitelist) |
| `status_code` | `SMALLINT` | Tidak | Status respon HTTP yang diberikan sistem (misal: 200) |
| `created_at` | `TIMESTAMP` | Ya | Waktu webhook diterima |

---

### 2.8 Tabel `email_logs` (Audit Pengiriman Mailketing)

| Kolom | Tipe Data | Nullable | Keterangan & Aturan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `donation_id` | `BIGINT UNSIGNED` | Ya | FK ke donasi terkait |
| `campaign_update_id` | `BIGINT UNSIGNED` | Ya | FK ke laporan penyaluran terkait (bila ada) |
| `recipient_email` | `VARCHAR(150)` | Tidak | Alamat email tujuan |
| `email_type` | `VARCHAR(50)` | Tidak | `payment_instruction`, `donation_receipt`, `campaign_update` |
| `subject` | `VARCHAR(255)` | Tidak | Judul email |
| `mailketing_message_id` | `VARCHAR(150)` | Ya | Response ID dari server Mailketing |
| `delivery_status` | `ENUM('queued', 'sent', 'failed')` | Tidak | Status kirim |
| `error_message` | `TEXT` | Ya | Pesan kegagalan API jika ada |
| `created_at` | `TIMESTAMP` | Ya | Waktu pencatatan log |

---

### 2.9 Tabel `settings` (Konfigurasi Fleksibel Lembaga)

| Kolom | Tipe Data | Nullable | Keterangan |
| :--- | :--- | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Primary Key |
| `key` | `VARCHAR(80)` | Tidak | Unique index (contoh: `tripay_merchant_code`, `mailketing_api_token`) |
| `value` | `LONGTEXT` | Ya | Nilai konfigurasi (string atau serialized json) |
| `group` | `VARCHAR(50)` | Tidak | Pengelompokan: `general`, `tripay`, `mailketing` |
| `updated_at` | `TIMESTAMP` | Ya | Waktu update terakhir |

---

## 3. Strategi Indexing & Optimasi Kueri

1. **`donations`**:
   - `INDEX (payment_status, created_at)`: Sangat penting untuk query dashboard admin harian/bulanan.
   - `INDEX (campaign_id, payment_status)`: Kueri agregasi penghitungan total donasi terkumpul pada halaman kampanye (`WHERE payment_status = 'paid'`).
   - `INDEX (donor_email)`: Mempercepat lookup riwayat donasi donatur.
2. **`campaigns`**:
   - `INDEX (status, is_featured, is_urgent)`: Filter cepat kampanye aktif di halaman beranda mobile.
3. **Integritas Transaksi Finansial**:
   - Penghitungan `collected_amount` pada `campaigns` hanya menambah `donation_amount` (nominal donasi murni, tanpa `fee_amount` Tripay), diperbarui menggunakan **Database Transaction** (`DB::transaction`) dengan kueri increment atomic (`increment()`) saat callback Tripay diterima guna mencegah *race conditions*.
