<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\CampaignUpdate;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada akun admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@donaci.org'],
            [
                'name' => 'Pengurus Yayasan Donaci',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'phone' => '081234567890',
                'status' => 'active',
                'is_active' => true,
            ]
        );

        $lansiaCat = CampaignCategory::where('slug', 'peduli-lansia')->first();
        $zakatCat = CampaignCategory::where('slug', 'zakat')->first();
        $yatimCat = CampaignCategory::where('slug', 'pendidikan-yatim')->first();
        $kesehatanCat = CampaignCategory::where('slug', 'kesehatan')->first();

        // Kampanye 1: Makanan & Obat untuk Kakek Nenek Dhuafa
        $c1 = Campaign::updateOrCreate(
            ['slug' => 'bantu-makanan-bergizi-dan-obat-untuk-lansia-dhuafa'],
            [
                'category_id' => $lansiaCat->id,
                'user_id' => $admin->id,
                'title' => 'Bantu Makanan Bergizi & Obat-obatan untuk Lansia Dhuafa Sebatang Kara',
                'banner_image' => 'https://images.unsplash.com/photo-1516307365426-bea591f05011?auto=format&fit=crop&w=800&q=80',
                'short_description' => 'Banyak kakek dan nenek di pelosok yang hidup sebatang kara tanpa penghasilan tetap. Mari kita muliakan hari tua mereka.',
                'story_content' => "Di usia senja yang rapuh, banyak kakek dan nenek dhuafa harus bertahan hidup seorang diri di gubuk sederhana. Tak jarang mereka hanya makan nasi bertabur garam atau menahan lapar seharian karena keterbatasan fisik untuk bekerja.\n\nMelalui program ini, Yayasan Donaci menyalurkan:\n1. Paket Sembako Bergizi Bulanan (beras, telur, minyak, susu khusus lansia).\n2. Layanan Pemeriksaan Kesehatan Gratis & Vitamin Rutin.\n3. Pendampingan sosial dan perbaikan tempat tinggal yang bocor.\n\nMari kita ulurkan tangan. Kebaikan kecil kita adalah harapan hidup yang sangat besar bagi mereka.",
                'target_amount' => 50000000,
                'collected_amount' => 18500000,
                'donor_count' => 42,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(50),
                'is_urgent' => true,
                'is_featured' => true,
                'status' => 'active',
            ]
        );

        // Laporan Penyaluran untuk Kampanye 1
        CampaignUpdate::create([
            'campaign_id' => $c1->id,
            'user_id' => $admin->id,
            'title' => 'Penyaluran Tahap 1: 50 Paket Sembako & Vitamin untuk Lansia di Desa Sukamaju',
            'slug' => 'penyaluran-tahap-1-sembako-lansia',
            'content' => 'Alhamdulillah, puji syukur kepada Allah. Tim relawan Donaci telah menyalurkan 50 paket sembako lengkap dan susu kalsium untuk para lansia binaan di Desa Sukamaju. Terima kasih yang tak terhingga kepada seluruh donatur yang dermawan.',
            'disbursed_amount' => 7500000,
            'is_email_notified' => true,
        ]);

        // Kampanye 2: Zakat Maal
        $c2 = Campaign::updateOrCreate(
            ['slug' => 'tunaikan-zakat-maal-bersihkan-harta-berkahi-jiwa'],
            [
                'category_id' => $zakatCat->id,
                'user_id' => $admin->id,
                'title' => 'Tunaikan Zakat Maal: Bersihkan Harta, Berkahi Jiwa, Berdayakan Mustahik',
                'banner_image' => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=800&q=80',
                'short_description' => 'Salurkan kewajiban zakat harta Anda secara tepat sasaran kepada 8 asnaf melalui lembaga terpercaya.',
                'story_content' => 'Zakat maal adalah instrumen penyucian harta sekaligus pengangkat martabat kaum mustahik. Dana zakat yang terkumpul akan didistribusikan dalam bentuk program pemberdayaan ekonomi mikro, modal usaha pedagang kecil, serta beasiswa anak dhuafa.',
                'target_amount' => 100000000,
                'collected_amount' => 45000000,
                'donor_count' => 28,
                'start_date' => now()->subDays(20),
                'end_date' => null, // Program abadi
                'is_urgent' => false,
                'is_featured' => true,
                'status' => 'active',
            ]
        );

        // Kampanye 3: Beasiswa Yatim
        $c3 = Campaign::updateOrCreate(
            ['slug' => 'beasiswa-pendidikan-dan-buku-untuk-50-anak-yatim'],
            [
                'category_id' => $yatimCat->id,
                'user_id' => $admin->id,
                'title' => 'Sedekah Beasiswa & Perlengkapan Belajar untuk 50 Anak Yatim Dhuafa',
                'banner_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=800&q=80',
                'short_description' => 'Jangan biarkan cita-cita mereka terputus karena keterbatasan biaya. Beri mereka senyuman masa depan.',
                'story_content' => "Anak-anak yatim ini memiliki semangat juang yang tinggi untuk belajar dan menghafal Al-Qur'an. Program ini memberikan beasiswa SPP sekolah, tas, sepatu, serta buku pelajaran agar mereka dapat terus mengenyam pendidikan yang layak.",
                'target_amount' => 30000000,
                'collected_amount' => 12400000,
                'donor_count' => 19,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(40),
                'is_urgent' => false,
                'is_featured' => false,
                'status' => 'active',
            ]
        );

        // Sampel Donasi Riwayat untuk Testimoni / Doa Donatur
        $sampleDonors = [
            ['name' => 'H. Bambang Soedjarwo', 'email' => 'bambang@gmail.com', 'amount' => 500000, 'prayer' => 'Semoga kakek nenek selalu sehat dan dilimpahkan ketabahan. Aamiin ya Rabbal alamin.'],
            ['name' => 'Hj. Siti Nurhaliza', 'email' => 'siti@yahoo.com', 'amount' => 250000, 'prayer' => 'Pahala donasi ini diniatkan untuk kedua orang tua kami yang telah berpulang. Mohon doanya.'],
            ['name' => 'Hamba Allah', 'email' => 'anonim1@gmail.com', 'amount' => 1000000, 'prayer' => 'Bismillah, semoga berkah untuk semua yang membutuhkan.', 'anonymous' => true],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@outlook.com', 'amount' => 100000, 'prayer' => 'Semoga rezeki kita semua dilapangkan dan anak-anak dapat sekolah lancar.'],
        ];

        foreach ($sampleDonors as $s) {
            $donor = Donor::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'total_donated' => $s['amount'],
                    'donation_count' => 1,
                ]
            );

            Donation::create([
                'invoice_number' => 'DNC-'.date('Ymd').'-'.strtoupper(Str::random(5)),
                'campaign_id' => $c1->id,
                'donor_id' => $donor->id,
                'donor_name' => $s['name'],
                'donor_email' => $s['email'],
                'is_anonymous' => $s['anonymous'] ?? false,
                'prayer_note' => $s['prayer'],
                'donation_amount' => $s['amount'],
                'fee_amount' => 750,
                'total_amount' => $s['amount'] + 750,
                'payment_method' => 'TRIPAY',
                'payment_channel' => 'QRIS',
                'payment_status' => 'paid',
                'tripay_reference' => 'TP-SEED-'.strtoupper(Str::random(6)),
                'paid_at' => now()->subHours(rand(1, 48)),
            ]);
        }
    }
}
