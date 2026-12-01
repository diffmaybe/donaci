<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Donasi - {{ $donation->invoice_number }}</title>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            color: #0F172A;
            line-height: 1.5;
            font-size: 13px;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #0D6838;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .logo-img {
            max-height: 50px;
            width: auto;
            display: block;
        }
        .institution-title {
            font-size: 20px;
            font-weight: bold;
            color: #0D6838;
            margin: 0;
        }
        .institution-subtitle {
            font-size: 11px;
            color: #64748B;
            margin-top: 4px;
        }
        .badge-receipt {
            font-size: 12px;
            font-weight: bold;
            color: #15803D;
            background-color: #DCFCE7;
            padding: 6px 14px;
            border-radius: 4px;
            border: 1px solid #86EFAC;
            display: inline-block;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            padding: 10px;
            border-bottom: 1px solid #E2E8F0;
        }
        .table th {
            text-align: left;
            background-color: #F8FAFC;
            color: #475569;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .total-box {
            background-color: #F0FDF4;
            border: 1px solid #BBF7D0;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            color: #0D6838;
            margin-top: 10px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #E2E8F0;
            font-size: 10px;
            color: #94A3B8;
            text-align: center;
        }
        .stamp-box {
            float: right;
            text-align: center;
            width: 220px;
            margin-top: 20px;
        }
        .signature-area {
            position: relative;
            width: 200px;
            height: 76px;
            margin: 6px auto 2px auto;
        }
        .stamp-overlay {
            position: absolute;
            top: 2px;
            left: 12px;
            width: 160px;
            height: auto;
            z-index: 1;
        }
        .signature-img {
            position: absolute;
            top: 14px;
            left: 34px;
            width: 134px;
            height: auto;
            z-index: 2;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('images/logo-yakesma.png');
        if (!file_exists($logoPath)) {
            $logoPath = public_path('images/logo.png');
        }
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;

        $stampPath = public_path('images/stamp-yakesma.png');
        $stampBase64 = file_exists($stampPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($stampPath)) : $logoBase64;

        $signaturePath = public_path('images/signature.png');
        $signatureBase64 = file_exists($signaturePath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($signaturePath)) : null;
    @endphp

    <div class="header">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="vertical-align: middle; width: 62%;">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" alt="Logo YAKESMA" class="logo-img" style="margin-bottom: 4px;">
                    @else
                        <h1 class="institution-title">{{ $institutionName }}</h1>
                    @endif
                    <div class="institution-subtitle">Bukti Tanda Terima Pembayaran Donasi Elektronik Resmi &bull; {{ $institutionName }}</div>
                </td>
                <td style="vertical-align: middle; text-align: right; width: 38%;">
                    <div class="badge-receipt">✓ LUNAS / TERVERIFIKASI</div>
                    <div style="font-size: 10px; color: #64748B; margin-top: 6px;">
                        No. Invoice: <strong style="color: #0F172A;">{{ $donation->invoice_number }}</strong>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <strong>Diterima Dari:</strong><br>
                <span style="font-size: 15px; font-weight: bold;">{{ $donation->display_donor_name }}</span><br>
                Email: {{ $donation->donor_email }}<br>
                @if($donation->donor_phone)
                    No. Telp: {{ $donation->donor_phone }}
                @endif
            </td>
            <td style="width: 50%; vertical-align: top; text-align: right;">
                <strong>Nomor Invoice:</strong><br>
                <span style="font-size: 15px; font-weight: bold; color: #0D6838;">{{ $donation->invoice_number }}</span><br>
                Tanggal: {{ $donation->paid_at ? $donation->paid_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} WIB<br>
                Kanal Bayar: {{ $donation->payment_channel }}
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Deskripsi Peruntukan</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Donasi Program: {{ $donation->campaign->title }}</strong><br>
                    <small style="color: #64748B;">Disalurkan melalui {{ $institutionName }}</small>
                </td>
                <td class="text-right font-bold">Rp {{ number_format($donation->donation_amount, 0, ',', '.') }}</td>
            </tr>
            @if($donation->unique_code > 0)
                <tr>
                    <td>
                        Kode Unik Transaksi (Pembeda Transfer)
                    </td>
                    <td class="text-right font-bold">Rp {{ number_format($donation->unique_code, 0, ',', '.') }}</td>
                </tr>
            @endif
            @if($donation->fee_amount > 0)
                <tr>
                    <td>
                        Biaya Layanan Pembayaran (Payment Gateway)
                    </td>
                    <td class="text-right font-bold">Rp {{ number_format($donation->fee_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="total-box">
        <table style="width: 100%;">
            <tr>
                <td>TOTAL PEMBAYARAN</td>
                <td class="text-right">Rp {{ number_format($donation->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    @if($donation->prayer_note)
        <div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; padding: 10px; margin-top: 15px; border-radius: 4px;">
            <strong>Doa & Pesan Kebaikan:</strong><br>
            <em>"{{ $donation->prayer_note }}"</em>
        </div>
    @endif

    <div style="margin-top: 30px;">
        <div class="stamp-box">
            <p style="margin: 0; font-size: 11px; color: #64748B;">Dikeluarkan Sah Oleh:</p>
            <strong style="color: #0D6838;">{{ $institutionName }}</strong>
            <div class="signature-area">
                @if($stampBase64)
                    <img src="{{ $stampBase64 }}" alt="Stempel {{ $institutionName }}" class="stamp-overlay">
                @endif
                @if($signatureBase64)
                    <img src="{{ $signatureBase64 }}" alt="Tanda Tangan" class="signature-img">
                @endif
            </div>
            <p style="margin: 0; font-weight: bold; border-top: 1px dashed #CBD5E1; padding-top: 5px; position: relative; z-index: 3;">Indra Kurniawan, S.E., M.E.</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        Dokumen ini diterbitkan secara otomatis oleh sistem Donaci dan merupakan bukti pembayaran yang sah.<br>
        Dicetak pada: {{ now()->translatedFormat('d F Y, H:i:s') }} WIB
    </div>
</body>
</html>
