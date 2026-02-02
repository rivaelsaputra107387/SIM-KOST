<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #{{ $payment->payment_code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        h1 {
            font-size: 22px;
            margin: 0 0 10px;
        }
        .receipt-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .receipt-info-left, .receipt-info-right {
            width: 48%;
        }
        .property-info {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .payment-details {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .verification-info {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f0f7ff;
            border-radius: 5px;
            border-left: 5px solid #3490dc;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .stamp {
            width: 150px;
            height: 80px;
            border: 2px solid #25c865;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #25c865;
            font-weight: bold;
            font-size: 18px;
            transform: rotate(-15deg);
            position: absolute;
            top: 250px;
            right: 50px;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">KONTRAKAN</div>
            <h1>KWITANSI PEMBAYARAN</h1>
            <p>Ini adalah kwitansi resmi untuk pembayaran Anda</p>
        </div>

        <div class="receipt-info">
            <div class="receipt-info-left">
                <strong>Nomor Kwitansi:</strong> {{ $payment->payment_code }}<br>
                <strong>Kode Booking:</strong> {{ $payment->booking->booking_code }}<br>
                <strong>Tanggal Pembayaran:</strong> {{ Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}<br>
                <strong>Tanggal Verifikasi:</strong> {{ $payment->verified_at ? Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') : 'Belum diverifikasi' }}
            </div>
            <div class="receipt-info-right">
                <strong>Informasi Penyewa:</strong><br>
                {{ $payment->booking->user->name }}<br>
                {{ $payment->booking->user->profile->phone_number ?? 'Tidak ada nomor telepon' }}<br>
                {{ $payment->booking->user->email }}
            </div>
        </div>

        <div class="property-info">
            <h3>Detail Properti</h3>
            <strong>Nama Properti:</strong> {{ $payment->booking->property->name }}<br>
            <strong>Alamat Properti:</strong> {{ $payment->booking->property->address }}, {{ $payment->booking->property->city }}, {{ $payment->booking->property->province }}<br>
            <strong>Periode Sewa:</strong> {{ Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }} - {{ Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}<br>
            <strong>Durasi:</strong> {{ $payment->booking->duration_months }} bulan
        </div>

        <div class="payment-details">
            <h3>Detail Pembayaran</h3>
            <table>
                <tr>
                    <td><strong>Jenis Pembayaran:</strong></td>
                    <td>
                        @if($payment->payment_type == 'monthly_rent')
                            Pembayaran Sewa Bulanan
                        @else
                            {{ $payment->payment_type }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Metode Pembayaran:</strong></td>
                    <td>
                        @if($payment->payment_method == 'bank_transfer')
                            Transfer Bank
                        @elseif($payment->payment_method == 'cash')
                            Tunai
                        @else
                            {{ $payment->payment_method }}
                        @endif
                    </td>
                </tr>
                @if($payment->payment_method == 'bank_transfer')
                <tr>
                    <td><strong>Nama Bank:</strong></td>
                    <td>{{ $payment->bank_name }}</td>
                </tr>
                <tr>
                    <td><strong>Nomor Rekening:</strong></td>
                    <td>{{ $payment->account_number }}</td>
                </tr>
                <tr>
                    <td><strong>Nama Rekening:</strong></td>
                    <td>{{ $payment->account_name }}</td>
                </tr>
                @endif
                <tr>
                    <td><strong>Rekening Penerima:</strong></td>
                    <td>
                        @if($payment->paymentAccount)
                            {{ $payment->paymentAccount->bank_name }} - {{ $payment->paymentAccount->account_number }} ({{ $payment->paymentAccount->account_name }})
                        @else
                            Tidak ditentukan
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Jumlah Dibayar:</strong></td>
                    <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="verification-info">
            <h3>Informasi Verifikasi</h3>
            <p>
                <strong>Status:</strong>
                <span style="color: #25c865; font-weight: bold;">TERVERIFIKASI</span>
            </p>
            <p>
                <strong>Diverifikasi Oleh:</strong>
                {{ $payment->verifier ? $payment->verifier->name : 'Sistem' }}
            </p>
            <p>
                <strong>Tanggal Verifikasi:</strong>
                {{ $payment->verified_at ? Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') : 'Tidak berlaku' }}
            </p>

            @if($payment->notes)
            <p>
                <strong>Catatan:</strong><br>
                {{ $payment->notes }}
            </p>
            @endif
        </div>

        <div class="stamp">LUNAS</div>

        <div class="footer">
            <p>Ini adalah dokumen yang dibuat komputer. Tidak diperlukan tanda tangan.</p>
            <p>Jika ada pertanyaan mengenai kwitansi ini, silakan hubungi tim dukungan kami.</p>
            <p>&copy; {{ date('Y') }} Kontrakan. Hak cipta dilindungi.</p>
        </div>
    </div>
</body>
</html>
