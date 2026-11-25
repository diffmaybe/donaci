<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran Donasi</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #F8FAFC; color: #0F172A; margin: 0; padding: 20px; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 12px; border: 2px solid #E2E8F0; overflow: hidden;">
        <!-- Header -->
        <div style="background-color: #0D6838; padding: 24px; text-align: center; color: #FFFFFF;">
            @php
                $logoUrl = 'https://images.seeklogo.com/logo-png/38/1/yakesma-laznas-logo-png_seeklogo-386122.png';
            @endphp
            <div style="margin-bottom: 14px;">
                <div style="background-color: #FFFFFF; display: inline-block; padding: 8px 20px; border-radius: 10px;">
                    <img src="{{ $logoUrl }}" alt="{{ $institutionName }}" style="height: 44px; width: auto; max-width: 220px; display: block; border: 0;">
                </div>
            </div>
            <h1 style="margin: 0; font-size: 22px; font-weight: bold; color: #FFFFFF;">{{ $institutionName }}</h1>
            <p style="margin: 6px 0 0 0; font-size: 14px; color: #DCFCE7; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Instruksi Pembayaran Donasi</p>
        </div>

        <!-- Body -->
        <div style="padding: 24px;">
            <p style="font-size: 18px; margin-top: 0;">Halo, <strong>{{ $donation->donor_name }}</strong>,</p>
            <p style="font-size: 16px; color: #334155;">
                Terima kasih atas niat mulia Anda berdonasi untuk program:
                <br>
                <strong style="color: #0D6838; font-size: 18px;">{{ $campaign->title }}</strong>
            </p>

            <!-- Box Pembayaran -->
            <div style="background-color: #F0FDF4; border: 2px dashed #16A34A; border-radius: 10px; padding: 20px; margin: 24px 0; text-align: center;">
                <div style="font-size: 15px; color: #166534; font-weight: bold; text-transform: uppercase;">Total Tagihan Pembayaran:</div>
                <div style="font-size: 32px; font-weight: bold; color: #0D6838; margin: 10px 0;">
                    Rp {{ number_format($donation->total_amount, 0, ',', '.') }}
                </div>
                @if($donation->unique_code > 0)
                    <div style="font-size: 14px; color: #166534; font-weight: bold; margin-top: 6px;">
                        (Donasi Murni: Rp {{ number_format($donation->donation_amount, 0, ',', '.') }} + Kode Unik: Rp {{ number_format($donation->unique_code, 0, ',', '.') }})
                    </div>
                    <div style="font-size: 13px; color: #9A3412; background: #FFEDD5; border: 1px solid #FDBA74; border-radius: 6px; padding: 6px 12px; margin-top: 8px; display: inline-block;">
                        ⚠️ Harap transfer tepat hingga 3 digit terakhir (<strong>Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</strong>) agar donasi Anda terverifikasi otomatis.
                    </div>
                @else
                    <div style="font-size: 14px; color: #475569;">
                        (Donasi: Rp {{ number_format($donation->donation_amount, 0, ',', '.') }} + Biaya Layanan: Rp {{ number_format($donation->fee_amount, 0, ',', '.') }})
                    </div>
                @endif

                @if($donation->payment_channel === 'MANUAL_BSI')
                    <div style="margin-top: 20px; border-top: 1px solid #BBF7D0; padding-top: 16px;">
                        <span style="font-size: 14px; color: #166534;">Metode: <strong>Bank Syariah Indonesia (BSI)</strong></span>
                        <div style="font-size: 14px; color: #475569; margin-top: 4px;">Nomor Rekening BSI Resmi Yayasan:</div>
                        <div style="font-size: 26px; font-weight: bold; letter-spacing: 2px; color: #0F172A; margin: 8px 0; background: #FFFFFF; padding: 10px; border-radius: 6px; border: 1px solid #CBD5E1;">
                            {{ $donation->tripay_pay_code }}
                        </div>
                        <div style="font-size: 14px; color: #166534; font-weight: bold; margin-top: 4px;">
                            Atas Nama: {{ \App\Models\Setting::get('bsi_account_name', $institutionName) }}
                        </div>
                        <div style="font-size: 12px; color: #64748B; margin-top: 6px;">
                            Bebas Biaya Admin Gateway (Rp 0)
                        </div>
                    </div>
                @elseif($donation->tripay_pay_code)
                    <div style="margin-top: 20px; border-top: 1px solid #BBF7D0; padding-top: 16px;">
                        <span style="font-size: 14px; color: #166534;">Metode: <strong>{{ $donation->payment_channel }}</strong></span>
                        <div style="font-size: 14px; color: #475569; margin-top: 4px;">Nomor Pembayaran / Virtual Account:</div>
                        <div style="font-size: 26px; font-weight: bold; letter-spacing: 2px; color: #0F172A; margin: 8px 0; background: #FFFFFF; padding: 10px; border-radius: 6px; border: 1px solid #CBD5E1;">
                            {{ $donation->tripay_pay_code }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Tombol Buka Halaman Bayar -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('donation.status', ['invoice' => $donation->invoice_number]) }}" 
                   style="display: inline-block; background-color: #0D6838; color: #FFFFFF; text-decoration: none; padding: 14px 28px; font-size: 18px; font-weight: bold; border-radius: 8px;">
                    Lihat Status & Petunjuk Lengkap
                </a>
            </div>

            <p style="font-size: 14px; color: #64748B; text-align: center;">
                Batas waktu pembayaran adalah 24 jam sejak donasi dibuat.<br>
                Nomor Invoice Anda: <strong>{{ $donation->invoice_number }}</strong>
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #F1F5F9; padding: 16px; text-align: center; font-size: 14px; color: #64748B;">
            &copy; {{ date('Y') }} {{ $institutionName }}. Semua Hak Dilindungi.
        </div>
    </div>
</body>
</html>
