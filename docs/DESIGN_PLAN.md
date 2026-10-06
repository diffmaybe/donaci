# Rencana Desain & Arsitektur Sistem (Design Plan) — Donaci
**Panduan Implementasi Arsitektur Laravel 11, Livewire 3, Integrasi Tripay, Mailketing, dan Desain Ramah Lansia**

---

## 1. Arsitektur Teknologi & Tumpukan Perangkat Lunak (Tech Stack)

### 1.1 Stack Utama
- **Backend Framework**: **Laravel 11.x** (PHP 8.2+).
- **Database**: **MySQL 8.0+** / MariaDB.
- **Frontend & Reaktivitas UI**:
  - **Laravel Livewire 3**: Menghasilkan interaktivitas real-time (kalkulasi biaya donasi seketika saat donatur mengganti saluran di dropdown) tanpa perlu reload halaman atau kerumitan client-side router.
  - **Alpine.js**: Untuk micro-interactions lokal (toggle ukuran font A-/A+, salin teks nomor rekening/VA ke clipboard, accordion instruksi bayar).
  - **Tailwind CSS**: Styling utility-first dengan ekstensi token khusus (skala font lebih besar, kontras AA/AAA, padding tombol touch-friendly).
- **Antrean Latar Belakang (Asynchronous Queue)**:
  - Driver `database` (sangat stabil untuk lembaga single-tenant) atau `redis`.
  - Memproses:
    1. Pembuatan & pengiriman email transaksional via Mailketing API.
    2. Pembuatan file PDF Kuitansi Resmi Donasi (`barryvdh/laravel-dompdf`).
    3. Eksekusi webhook Tripay secara non-blocking.
- **Pustaka Utama**:
  - `livewire/livewire: ^3.0`
  - `guzzlehttp/guzzle: ^7.8` (REST Client untuk Tripay dan Mailketing)
  - `barryvdh/laravel-dompdf: ^3.0`

---

## 2. Desain Antarmuka: Aksesibilitas & Ramah Donatur Lansia (*Senior-Centric UI*)

### 2.1 Palet Warna & Kontras Tinggi (Color System)
Mengikuti pedoman aksesibilitas internasional **WCAG 2.1 Level AAA** untuk keterbacaan mata lansia:

| Token Warna | Nilai HEX | Penggunaan & Rasio Kontras |
| :--- | :--- | :--- |
| **Brand Primary (Hijau Amanah)** | `#0D6838` | Warna identitas yayasan, header, tombol checkout. Kontras rasio > 7:1 terhadap putih (WCAG AAA). |
| **Brand Accent (Oranye Aksi)** | `#E06D06` | Tombol CTA "Donasi Sekarang", badge program mendesak. |
| **Dark Neutral (Teks Utama)** | `#0F172A` | Warna teks body, judul, dan angka nominal. Tidak menggunakan warna abu-abu tipis. |
| **Soft Background** | `#F8FAFC` | Latar halaman yang lembut, tidak menyilaukan mata lansia. |
| **Card Surface** | `#FFFFFF` | Latar kotak dengan border tegas `1.5px solid #CBD5E1`. |
| **Fee Badge / Info** | `#EFF6FF` / `#1D4ED8` | Latar kotak informasi biaya admin yang transparan. |

### 2.2 Tipografi & Pengatur Skala Teks
- **Font Family**: *Plus Jakarta Sans* (huruf geometris bersih, ruang antar-huruf terbuka).
- **Ukuran Teks Khusus Ponsel**:
  - Body Text: `17px` (nyaman tanpa kacamata baca).
  - Label Form: `16px - 18px` (Semi-bold, diletakkan tegas di atas input).
  - Pilihan Nominal: `20px - 22px` tebal.
  - Judul Halaman: `26px - 32px` tebal.
- **Komponen Pengubah Ukuran Teks (A- / A / A+)**:
  - Diletakkan di sudut kanan atas navbar.
  - Memanfaatkan class CSS root `html.text-scale-lg` via Alpine.js untuk memperbesar seluruh teks aplikasi secara instan hingga +25%.

### 2.3 Desain Dropdown Saluran Pembayaran Ramah Lansia
Untuk menyajikan seluruh metode pembayaran Tripay tanpa membingungkan orang tua:
1. **Ukuran Target Sentuh Besar (Tinggi 56px)**: Area klik dropdown dibuat lebar dan mudah ditekan ibu jari.
2. **Pengelompokan Rapi (*Grouped Options*)**:
   - `=== QRIS (Semua Bank & E-Wallet) ===` (Paling direkomendasikan & paling atas)
   - `=== Virtual Account Bank ===` (BCA, Mandiri, BRI, BNI, BSI Syariah, Permata)
   - `=== Dompet Digital (E-Wallet) ===` (OVO, DANA, ShopeePay)
   - `=== Gerai Minimarket ===` (Alfamart, Indomaret)
3. **Pemberitahuan Biaya Transaksi Transparan**:
   - Setiap kali donatur memilih salah satu opsi dari dropdown, Livewire 3 secara reaktif menampilkan rincian:
     ```
     Nominal Donasi          : Rp 100.000
     Biaya Transaksi (Admin) : Rp   4.500
     -------------------------------------
     Total Yang Dibayar      : Rp 104.500
     ```

---

## 3. Rancang Bangun Komponen Livewire 3

### 3.1 Komponen `DonationForm` (`app/Livewire/DonationForm.php`)
Mengelola seluruh alur formulir donasi dalam satu tampilan dinamis tanpa perpindahan halaman yang membingungkan.

```php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Campaign;
use App\Services\Tripay\TripayService;

class DonationForm extends Component
{
    public Campaign $campaign;
    
    // Form States
    public $amount = 50000;
    public $customAmount = '';
    public $paymentChannel = 'QRIS'; // Default ke QRIS
    public $donorName = '';
    public $donorEmail = '';
    public $donorPhone = '';
    public $isAnonymous = false;
    public $prayerNote = '';

    // Calculated States
    public $feeAmount = 750; // Estimasi fee QRIS (misal 0.7%)
    public $totalAmount = 50750;

    protected $rules = [
        'amount' => 'required|numeric|min:10000',
        'paymentChannel' => 'required|string',
        'donorName' => 'required|string|max:100',
        'donorEmail' => 'required|email|max:150',
        'donorPhone' => 'nullable|string|max:20',
        'prayerNote' => 'nullable|string|max:500',
    ];

    public function updatedPaymentChannel()
    {
        $this->recalculateFee();
    }

    public function updatedAmount()
    {
        $this->recalculateFee();
    }

    public function selectPresetAmount($value)
    {
        $this->amount = $value;
        $this->customAmount = '';
        $this->recalculateFee();
    }

    public function recalculateFee()
    {
        // Hitung fee Tripay berdasarkan channel
        $this->feeAmount = app(TripayService::class)->calculateFee($this->paymentChannel, $this->amount);
        $this->totalAmount = $this->amount + $this->feeAmount;
    }

    public function submitDonation()
    {
        $this->validate();
        // Proses pembuatan donasi & panggil Tripay Closed Transaction
        return redirect()->route('donation.instruction', ['invoice' => $invoiceNumber]);
    }

    public function render()
    {
        return view('livewire.donation-form');
    }
}
```

---

## 4. Rancang Bangun Integrasi Pihak Ketiga

### 4.1 Integrasi Tripay Payment Gateway (Closed Payment)
Tripay menangani penerimaan pembayaran langsung tanpa donatur harus mendaftar akun bank baru.

#### A. Alur Pembuatan Transaksi (Checkout)
```mermaid
sequenceDiagram
    participant User as Browser Donatur
    participant Livewire as Livewire (DonationForm)
    participant TripayService as TripayService (App/Services)
    participant TripayAPI as Tripay Server (api.tripay.co.id)

    User->>Livewire: Pilih Nominal & Saluran Pembayaran di Dropdown
    Livewire-->>User: Tampilkan Kalkulasi Fee & Total Tagihan Real-time
    User->>Livewire: Submit Data Donasi
    Livewire->>TripayService: createClosedTransaction($donation)
    Note over TripayService: Buat Signature HMAC-SHA256<br/>(merchantCode + merchantRef + totalAmount + privateKey)
    TripayService->>TripayAPI: POST /api/transaction/create
    TripayAPI-->>TripayService: Return Data Pembayaran (QRIS / No VA / Pay Code)
    TripayService-->>Livewire: Simpan tripay_reference & instruksi bayar ke DB
    Livewire-->>User: Redirect ke Halaman Instruksi Bayar (Teks Besar & Tombol Salin)
```

#### B. Rumus Signature Pembuatan Transaksi:
```php
$signature = hash_hmac('sha256', $merchantCode . $merchantRef . $totalAmount, $privateKey);
```

#### C. Penanganan Webhook / Callback Tripay:
- Endpoint: `POST /api/webhooks/tripay`
- Validasi Signature Callback:
  ```php
  $callbackSignature = $request->header('X-Callback-Signature');
  $rawJson = $request->getContent();
  $localSignature = hash_hmac('sha256', $rawJson, $privateKey);

  if ($callbackSignature !== $localSignature) {
      return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
  }
  ```
- Eksekusi Idempoten & Pembaruan Saldo:
  ```php
  DB::transaction(function () use ($donation) {
      if ($donation->payment_status === 'paid') {
          return; // Sudah diproses sebelumnya
      }
      $donation->update([
          'payment_status' => 'paid',
          'paid_at' => now(),
      ]);
      // Update saldo kampanye murni nominal donasi (tanpa fee tripay)
      $donation->campaign->increment('collected_amount', $donation->donation_amount);
      $donation->campaign->increment('donor_count', 1);

      // Dispatch Job Kirim Kuitansi Mailketing
      SendDonationReceiptJob::dispatch($donation);
  });
  ```

---

### 4.2 Integrasi Mailketing Email API
Mailketing digunakan untuk memastikan kuitansi dan kabar kegiatan yayasan sampai langsung ke inbox donatur dengan *deliverability* tinggi.

#### Struktur Layanan Mailketing (`App/Services/Mailketing/MailketingClient.php`)
1. **Email Kuitansi Donasi Berhasil (`SendDonationReceiptJob`)**:
   - Subjek: `[Kuitansi Resmi] Terima Kasih Atas Donasi Anda untuk: {Judul Program}`
   - Format: Email HTML berdesain bersih, font besar, logo yayasan, rincian donasi + rincian biaya admin, nomor referensi Tripay, serta tautan unduh kuitansi PDF resmi.
2. **Email Instruksi Pembayaran (Khusus Virtual Account & Minimarket)**:
   - Subjek: `[Menunggu Pembayaran] Panduan Transfer Donasi #{Nomor Invoice}`
   - Format: Nomor VA dicetak tebal besar (`font-size: 24px`), batas waktu pembayaran, dan petunjuk transfer ATM / m-Banking / Internet Banking.
3. **Email Kabar Penyaluran (`BroadcastCampaignUpdateJob`)**:
   - Subjek: `[Laporan Penyaluran] Donasi Anda Telah Diterima Manfaatnya: {Judul Update}`
   - Format: Foto dokumentasi penyaluran, rincian dana yang dicairkan, dan ucapan terima kasih dari pengurus yayasan.

---

## 5. Struktur Direktori Proyek Laravel 11

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Front/
│   │   │   ├── HomeController.php
│   │   │   ├── CampaignController.php
│   │   │   └── ReceiptController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── CampaignManagementController.php
│   │   │   ├── CampaignUpdateController.php
│   │   │   ├── DonationTransactionController.php
│   │   │   └── SettingController.php
│   │   └── Webhook/
│   │       └── TripayCallbackController.php
│   └── Requests/
│       └── StoreCampaignRequest.php
├── Livewire/
│   ├── DonationForm.php               <-- Komponen Inti Form Donasi + Kalkulator Fee
│   ├── CampaignList.php               <-- Filter Kategori Kampanye
│   └── DonationFeed.php               <-- Feed Doa & Dukungan Donatur
├── Models/
│   ├── User.php
│   ├── Donor.php
│   ├── CampaignCategory.php
│   ├── Campaign.php
│   ├── Donation.php
│   ├── CampaignUpdate.php
│   ├── PaymentLog.php
│   ├── EmailLog.php
│   └── Setting.php
├── Services/
│   ├── Tripay/
│   │   ├── TripayClient.php
│   │   └── TripayFeeCalculator.php
│   └── Mailketing/
│       ├── MailketingClient.php
│       └── MailketingTemplateBuilder.php
├── Jobs/
│   ├── SendPaymentInstructionJob.php
│   ├── SendDonationReceiptJob.php
│   └── BroadcastCampaignUpdateJob.php
└── Mail/
    ├── PaymentInstructionMail.php
    └── DonationReceiptMail.php
```

---

## 6. Rencana Tahapan Implementasi (Implementation Roadmap)

| Tahap | Fokus Utama | Luaran / Deliverables |
| :---: | :--- | :--- |
| **Fase 1** | **Inisialisasi & Fondasi Basis Data** | • Setup project Laravel 11 & instalasi Livewire 3 + Tailwind CSS.<br>• Pembuatan file migrasi database, model Eloquent, dan relasi tabel.<br>• Seeder data awal (Akun Admin, Kategori Program, Pengaturan Lembaga). |
| **Fase 2** | **Frontend Publik & UI Ramah Lansia** | • Halaman Beranda (Daftar program & statistik dampak sosial).<br>• Halaman Detail Kampanye dengan Progress Bar & Tab Penyaluran.<br>• Komponen Livewire `DonationForm` (Preset nominal besar, Dropdown lengkap seluruh metode Tripay, Live fee calculation).<br>• Fitur Pengatur Ukuran Font Navbar (A- / A+). |
| **Fase 3** | **Integrasi Pembayaran Tripay** | • Service integrasi Tripay Closed Payment API v2 & Fee Calculator.<br>• Halaman Instruksi Pembayaran (Render QRIS berukuran besar, Nomor VA dengan tombol salin, hitung mundur batas waktu).<br>• Endpoint Webhook Callback Tripay dengan validasi Signature HMAC-SHA256.<br>• Sistem otomatisasi status `PAID` dan `EXPIRED`. |
| **Fase 4** | **Integrasi Notifikasi Email Mailketing** | • Service REST API Mailketing.<br>• Template email responsif ramah lansia (Instruksi bayar & Kuitansi PDF).<br>• Setup Laravel Queue Worker untuk pengiriman email background. |
| **Fase 5** | **Panel Admin & Modul Transparansi** | • Dashboard ringkasan pemasukan & donatur.<br>• CRUD Manajemen Kampanye & Laporan Penyaluran (dengan galeri foto bukti).<br>• Ekspor rekap transaksi donasi (Excel / PDF).<br>• Halaman pengaturan dinamis (Kredensial Tripay & Mailketing). |
| **Fase 6** | **Pengujian, UAT & Peluncuran** | • Simulasi pengujian donasi menggunakan Sandbox Tripay.<br>• Uji keterbacaan pada perangkat ponsel orang tua/lansia.<br>• Konfigurasi produksi (SSL HTTPS, Cronjob Laravel Scheduler, Supervisor Queue). |
