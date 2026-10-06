# Product Requirements Document (PRD) — Donaci
**Aplikasi Donasi Online Internal Lembaga**

---

## 1. Ringkasan Eksekutif & Visi Produk

### 1.1 Visi Produk
**Donaci** adalah platform donasi daring mandiri (*single-tenant/internal-only*) yang dirancang khusus untuk satu lembaga/yayasan sosial. Donaci hadir dengan filosofi **"Mudah, Terpercaya, dan Bersahabat untuk Semua Usia"**. Aplikasi ini memberikan pengalaman berdonasi yang sangat sederhana, transparan, dan inklusif—terutama bagi kalangan **donatur senior/lansia**—sekaligus memfasilitasi rekonsiliasi pembayaran otomatis melalui **Tripay Payment Gateway** dan komunikasi kuitansi/laporan terotomatisasi via **Mailketing**.

### 1.2 Masalah yang Diselesaikan
1. **Kompleksitas Platform Donasi Umum**: Platform aggregator publik sering kali rumit, penuh iklan/pop-up, meminta registrasi akun yang berbelit, dan ukuran font kecil yang menyulitkan lansia.
2. **Ketergantungan Biaya Potongan Pihak Ketiga**: Dengan memiliki platform donasi internal, lembaga memiliki kontrol penuh 100% atas data donatur, transparansi penyaluran, serta tanpa biaya komisi platform perantara selain biaya transaksi payment gateway murni.
3. **Konfirmasi Manual yang Melelahkan**: Sistem transfer bank manual menyita waktu admin dan sering tertunda; Donaci mengotomatisasi verifikasi lewat Tripay dan mengirimkan kuitansi instan lewat Mailketing.

---

## 2. Pengguna Sasaran & Persona

| Persona | Profil & Karakteristik | Kebutuhan Utama |
| :--- | :--- | :--- |
| **Donatur Senior / Lansia (50 - 70+ thn)** | Pengguna smartphone dengan keterbatasan daya lihat dan motorik halus; kurang sabar dengan form panjang atau alur rumit. | • Teks berukuran besar dan kontras tinggi.<br>• Tombol besar dan mudah ditekan.<br>• Alur donasi tanpa login (*Direct / Guest Checkout*).<br>• Dropdown metode pembayaran yang jelas dan terbaca.<br>• Instruksi QRIS/VA yang jelas dengan langkah 1-2-3. |
| **Donatur Umum & Rutin (25 - 45 thn)** | Aktif berdonasi via smartphone di sela kesibukan; menyukai kepraktisan QRIS dan transparansi dana. | • Pembayaran hitungan detik via QRIS / VA.<br>• Kuitansi resmi digital langsung masuk email.<br>• Notifikasi penyaluran berkala via Mailketing. |
| **Pengurus / Admin Lembaga** | Tim operasional & keuangan internal yayasan. | • Dashboard ringkasan donasi real-time.<br>• Pengelolaan kampanye & laporan penyaluran.<br>• Ekspor data rekap donasi (Excel/PDF) untuk audit.<br>• Pengaturan API Tripay & Mailketing langsung dari web. |

---

## 3. Kebijakan Bisnis & Keputusan Desain Utama

1. **Alur Tanpa Akun (*100% Direct / Guest Checkout*)**:
   - Donatur **tidak perlu mendaftar atau mengingat kata sandi**.
   - Identifikasi donatur berbasis alamat email dan nomor telepon.
   - Bukti pembayaran dan tautan pemantauan dikirim langsung ke email donatur melalui Mailketing.
2. **Skema Biaya Transaksi (*Transaction Fee Policy*)**:
   - Biaya admin payment gateway Tripay **ditanggung oleh Donatur**.
   - Sistem secara transparan menampilkan rincian:
     $$\text{Total Pembayaran} = \text{Nominal Donasi} + \text{Biaya Transaksi (Admin)}$$
   - Biaya admin dihitung secara otomatis secara *real-time* sesuai saluran pembayaran yang dipilih pada dropdown.
3. **Pilihan Saluran Pembayaran (*Payment Channels via Dropdown*)**:
   - Mengaktifkan **seluruh channel pembayaran Tripay** yang dikelompokkan secara teratur di dalam **Dropdown ramah lansia**:
     - **QRIS**: Seluruh e-wallet & m-Banking (BCA, Mandiri, GoPay, OVO, ShopeePay, dll).
     - **Virtual Account**: BCA, Mandiri, BRI, BNI, BSI Syariah, Permata, Danamon, CIMB Niaga.
     - **E-Wallet Langsung**: OVO, DANA, ShopeePay.
     - **Gerai Minimarket**: Indomaret & Alfamart (untuk donatur yang lebih nyaman setor tunai).
4. **Teknologi Frontend**:
   - Menggunakan **Laravel Blade + Livewire 3 + Alpine.js + Tailwind CSS** untuk interaksi instan tanpa *page reload*, sangat ringan pada smartphone dengan spesifikasi terbatas.

---

## 4. Prinsip Desain: *Clean & Senior-Friendly UI/UX*

1. **Prinsip Ukuran & Keterbacaan (*Typography & Legibility*)**:
   - Ukuran font isi/body minimal **16px - 18px**; judul dan angka nominal **24px - 36px**.
   - Huruf tanpa kait (*sans-serif*) yang bersih dan renggang (*Plus Jakarta Sans*).
   - Opsi tombol praktis pengubah ukuran font (**A- / A+**) di navigasi atas.
2. **Prinsip Kontras & Warna (*High Contrast*)**:
   - Memenuhi standar **WCAG 2.1 AA/AAA**.
   - Teks hitam pekat (`#0F172A`) di atas latar putih gading/bersih (`#F8FAFC`), menghindari abu-abu tipis yang kabur.
   - Tombol utama berwarna tegas dan kontras (Hijau Teduh Lembaga `#0D6838` & Oranye Aksi `#E06D06`).
3. **Komponen Dropdown Khusus Lansia (*Senior-Friendly Payment Dropdown*)**:
   - Tinggi target sentuh minimal **56px** agar tidak meleset saat ditekan.
   - Mengelompokkan channel pembayaran dengan *optgroup* atau *accordion* yang jelas (QRIS, Virtual Account Bank, E-Wallet, Minimarket).
   - Menampilkan logo/nama metode dan keterangan biaya admin secara eksplisit.
4. **Prinsip Minimal Form Input (*Zero Friction*)**:
   - Form donasi 1 halaman: **Pilih Nominal -> Tulis Nama & Email -> Pilih Metode di Dropdown -> Bayar**.
   - Fitur 1-klik nominal instan (contoh: Rp 25.000, Rp 50.000, Rp 100.000, Rp 250.000, Rp 500.000).
   - Opsi centang **"Hamba Allah"** (Anonim) bagi yang tidak ingin namanya tampil di publik.
5. **Instruksi Visual yang Jelas**:
   - Tampilan kode QRIS berukuran besar dilengkapi tombol **"Simpan Gambar QR"** atau **"Buka Aplikasi Perbankan"**.
   - Nomor Virtual Account dilengkapi tombol **"Salin Nomor"** dengan notifikasi pop-up yang besar dan ramah.

---

## 5. Ruang Lingkup Fitur (Feature Scope)

### 5.1 Modul Donatur (Frontend Publik)
1. **Beranda Lembaga (Homepage)**:
   - Banner profil lembaga terpercaya (legalitas singkat, visi, no. kontak resmi).
   - Statistik dampak sosial (Total Dana Disalurkan, Jumlah Donatur, Program Selesai).
   - Daftar Program Donasi aktif dengan filter kategori (Zakat, Infaq, Bencana, Pendidikan, Wakaf).
2. **Halaman Detail Program**:
   - Judul jelas, foto asli beresolusi tajam, indikator batas waktu/sisa hari.
   - Bilah Kemajuan (*Progress Bar*) pengumpulan donasi dan persentase yang jelas terbaca.
   - Kisah/Latar Belakang program dengan format artikel yang mudah dibaca.
   - Tab "Kabar Penyaluran" (riwayat transparansi penggunaan dana).
   - Tab "Doa & Dukungan" (daftar nama donatur dan doa yang dipanjatkan).
3. **Komponen Donasi Interaktif (Livewire 3 Component)**:
   - Tombol pilihan nominal instan + input nominal kustom.
   - Checkbox "Donasi sebagai Hamba Allah".
   - Dropdown pemilihan seluruh metode pembayaran Tripay.
   - Rincian real-time: Nominal Donasi + Biaya Admin = Total Pembayaran.
   - Form data donatur: Nama Lengkap, Email (wajib untuk kuitansi), No. WhatsApp (opsional), Doa/Harapan.
4. **Halaman Instruksi Pembayaran**:
   - Tampilan QRIS besar / Nomor Virtual Account tebal dengan tombol salin.
   - Hitung mundur (*countdown timer*) kedaluwarsa (misal: 24 jam).
   - Petunjuk pembayaran langkah-demi-langkah (ATM, Mobile Banking, Internet Banking).
5. **Kuitansi Digital Resmi**:
   - Halaman kuitansi donasi digital setelah status terverifikasi `PAID`.
   - Tombol unduh kuitansi dalam format PDF.

---

### 5.2 Modul Integrasi Tripay (Payment Gateway)
1. **Mode Integrasi**: *Tripay Closed Payment API v2*.
2. **Kalkulasi Biaya Real-time**:
   - Mengambil biaya transaksi dinamis dari Tripay Calculator API atau konfigurasi flat fee per channel.
3. **Mekanisme Callback / Webhook**:
   - Endpoint aman dengan verifikasi `HMAC-SHA256` Signature menggunakan Private Key Tripay.
   - Idempoten: Menghindari duplikasi status donasi jika webhook diterima berulang kali.
   - Auto-expiry: Menandai donasi kedaluwarsa jika melewati batas waktu.

---

### 5.3 Modul Integrasi Mailketing (Email Service)
1. **Email Transaksional Otomatis**:
   - **Email Instruksi Pembayaran**: Dikirim saat donatur memilih VA/metode tertunda, berisi nomor VA, panduan transfer, dan tautan halaman pembayaran.
   - **Email Kuitansi Pembayaran Sukses**: Dikirim otomatis segera setelah webhook Tripay mengonfirmasi `PAID`. Berisi nomor invoice resmi, rincian donasi, rincian biaya admin, dan doa ucapan terima kasih.
   - **Email Notifikasi Penyaluran Dana**: Dikirim ke seluruh donatur pada suatu program saat admin menerbitkan "Kabar Penyaluran Baru".
2. **Sinkronisasi Kontak**:
   - Menambahkan donatur baru secara otomatis ke List Kontak di Mailketing untuk arsip donatur lembaga.

---

### 5.4 Modul Pengurus & Admin Lembaga (Backoffice)
1. **Dashboard Eksekutif**:
   - Ringkasan total donasi masuk (hari ini, bulan ini, sepanjang masa).
   - Grafik tren donasi mingguan/bulanan.
   - Donasi terbaru yang membutuhkan perhatian.
2. **Manajemen Program Donasi (Campaigns)**:
   - Tambah/edit/arsip program donasi.
   - Atur target donasi, batas waktu, foto banner, dan kategori.
   - Status program: `DRAFT`, `ACTIVE`, `COMPLETED`, `CLOSED`.
3. **Manajemen Transaksi Donasi**:
   - Tabel riwayat donasi dengan filter status (`PENDING`, `PAID`, `EXPIRED`, `FAILED`).
   - Fitur pencarian berdasarkan Nomor Invoice, Nama Donatur, atau Email.
   - Verifikasi manual khusus (bila ada donatur transfer manual langsung ke rekening yayasan).
   - Fitur ekspor data transaksi ke format CSV / Excel / PDF.
4. **Kabar Penyaluran Dana (Transparency Updates)**:
   - Form publikasi berita penyaluran dana untuk setiap program.
   - Input nominal yang dicairkan (*disbursed amount*) dan upload foto dokumentasi kegiatan/struk pengeluaran.
   - Opsi centang: *"Kirimkan update ini via email Mailketing ke semua donatur program ini"*.
5. **Pengaturan Sistem (Settings)**:
   - Profil Lembaga: Nama yayasan, alamat, nomor SK Kemenkumham, logo, nomor rekening darurat, kontak WA.
   - Konfigurasi Tripay: Merchant Code, API Key, Private Key, Environment (Sandbox/Production).
   - Konfigurasi Mailketing: API Token, Sender Name, Sender Email, Default List ID.

---

## 6. Alur Pengguna (User Flow)

```mermaid
sequenceDiagram
    autonumber
    actor Donatur as Donatur (Lansia/Umum)
    participant Livewire as Livewire 3 (Form Donasi)
    participant Controller as Laravel Backend
    participant Tripay as Tripay Payment Gateway
    participant Mailketing as Mailketing Email API

    Donatur->>Livewire: Pilih Nominal Donasi (misal: Rp 100.000)
    Donatur->>Livewire: Pilih Channel di Dropdown (misal: BCA Virtual Account)
    Livewire-->>Donatur: Hitung Real-time: Donasi Rp 100.000 + Biaya Admin Rp 4.500 = Total Rp 104.500
    Donatur->>Livewire: Masukkan Nama, Email & Submit Donasi
    Livewire->>Controller: Buat Transaksi di DB (Invoice: DNC-YYYYMMDD-XXXX)
    Controller->>Tripay: Request Closed Payment v2 (HMAC Signature)
    Tripay-->>Controller: Return Data Bayar (QRIS / No VA / Pay Code)
    Controller-->>Donatur: Tampilkan Halaman Instruksi Bayar (Teks Besar & Tombol Salin)
    Controller->>Mailketing: Queue Kirim Email Instruksi Bayar

    Donatur->>Tripay: Melakukan Pembayaran (Scan QRIS / Transfer VA)
    Tripay->>Controller: Webhook Callback (Status: PAID, Validasi Signature)
    Controller->>Controller: Update Status Donasi ke "PAID" & Update Saldo Program
    Controller->>Mailketing: Queue Kirim Email Kuitansi Resmi PDF
    Mailketing-->>Donatur: Email Kuitansi Diterima Donatur
```
