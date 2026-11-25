<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Resmi Donasi</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #F8FAFC; color: #0F172A; margin: 0; padding: 20px; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; border: 2px solid #E2E8F0; overflow: hidden;">
        <!-- Header -->
        <div style="background-color: #0D6838; padding: 24px; text-align: center; color: #FFFFFF;">
            @php
                // Gunakan URL publik online resmi YAKESMA agar Google Image Proxy / Gmail dapat me-load gambar tanpa broken icon
                $logoUrl = 'https://images.seeklogo.com/logo-png/38/1/yakesma-laznas-logo-png_seeklogo-386122.png';
            @endphp
            <div style="margin-bottom: 14px;">
                <div style="background-color: #FFFFFF; display: inline-block; padding: 8px 20px; border-radius: 10px;">
                    <img src="{{ $logoUrl }}" alt="{{ $institutionName }}" style="height: 44px; width: auto; max-width: 220px; display: block; border: 0;">
                </div>
            </div>
            <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #DCFCE7; font-weight: bold;">
                KUITANSI RESMI DONASI DIGITAL
            </div>
            <h1 style="margin: 6px 0 0 0; font-size: 22px; font-weight: bold; color: #FFFFFF;">
                {{ $institutionName }}
            </h1>
        </div>

        <!-- Body -->
        <div style="padding: 24px;">
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="display: inline-block; background-color: #DCFCE7; color: #15803D; font-size: 16px; font-weight: bold; padding: 8px 18px; border-radius: 9999px; border: 1px solid #86EFAC;">
                    ✓ PEMBAYARAN BERHASIL DITERIMA
                </span>
            </div>

            <p style="font-size: 18px; margin-top: 0;">Yth. <strong>{{ $donation->donor_name }}</strong>,</p>
            <p style="font-size: 16px; color: #334155;">
                Alhamdulillah, donasi Anda telah kami terima secara sah. Semoga Allah Ta'ala membalas kebaikan Anda dengan pahala yang berlipat ganda dan keberkahan rezeki. Aamiin.
            </p>

            <!-- Tabel Rincian -->
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 15px;">
                <tr style="border-bottom: 1px solid #E2E8F0;">
                    <td style="padding: 10px 0; color: #64748B;">Nomor Kuitansi</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold; color: #0F172A;">{{ $donation->invoice_number }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #E2E8F0;">
                    <td style="padding: 10px 0; color: #64748B;">Tanggal Bayar</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold;">{{ $donation->paid_at ? $donation->paid_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
                <tr style="border-bottom: 1px solid #E2E8F0;">
                    <td style="padding: 10px 0; color: #64748B;">Nama Program</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold; color: #0D6838;">{{ $campaign->title }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #E2E8F0;">
                    <td style="padding: 10px 0; color: #64748B;">Metode Pembayaran</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold;">{{ $donation->payment_channel === 'MANUAL_BSI' ? 'BSI' : $donation->payment_channel . ' (Tripay)' }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #E2E8F0;">
                    <td style="padding: 10px 0; color: #64748B;">Nominal Donasi Murni</td>
                    <td style="padding: 10px 0; text-align: right; font-weight: bold;">Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}</td>
                </tr>
                @if($donation->unique_code > 0)
                    <tr style="border-bottom: 1px solid #E2E8F0;">
                        <td style="padding: 10px 0; color: #64748B;">Kode Unik Transaksi</td>
                        <td style="padding: 10px 0; text-align: right; font-weight: bold; color: #0D6838;">+Rp {{ number_format($donation->unique_code, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if($donation->fee_amount > 0)
                    <tr style="border-bottom: 1px solid #E2E8F0;">
                        <td style="padding: 10px 0; color: #64748B;">Biaya Layanan Pembayaran</td>
                        <td style="padding: 10px 0; text-align: right; font-weight: bold;">Rp {{ number_format($donation->fee_amount, 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr style="border-top: 2px solid #0D6838; background-color: #F8FAFC;">
                    <td style="padding: 12px 10px; font-weight: bold; font-size: 16px; color: #0D6838;">TOTAL DIBAYAR</td>
                    <td style="padding: 12px 10px; text-align: right; font-weight: bold; font-size: 18px; color: #0D6838;">
                        Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            </table>

            @if($donation->prayer_note)
                <div style="background-color: #F1F5F9; border-left: 4px solid #0D6838; padding: 14px; margin: 20px 0; border-radius: 4px;">
                    <div style="font-size: 13px; color: #64748B; font-weight: bold;">Doa & Harapan Anda:</div>
                    <div style="font-style: italic; color: #1E293B; margin-top: 4px; font-size: 15px;">"{{ $donation->prayer_note }}"</div>
                </div>
            @endif

            <!-- Download Button -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('donation.receipt.download', ['invoice' => $donation->invoice_number]) }}" 
                   style="display: inline-block; background-color: #0D6838; color: #FFFFFF; text-decoration: none; padding: 14px 28px; font-size: 18px; font-weight: bold; border-radius: 8px;">
                    Unduh Kuitansi Resmi (PDF)
                </a>
            </div>

            <p style="font-size: 13px; color: #94A3B8; text-align: center;">
                Kuitansi ini dibuat secara elektronik oleh sistem Donaci dan sah tanpa tanda tangan basah.
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #F1F5F9; padding: 16px; text-align: center; font-size: 14px; color: #64748B;">
            &copy; {{ date('Y') }} {{ $institutionName }}.
        </div>
    </div>
</body>
</html>
