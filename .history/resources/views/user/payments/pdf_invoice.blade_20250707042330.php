<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Faktur #{{ $booking->invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        .company-info {
            margin-bottom: 30px;
            text-align: center;
        }
        .invoice-details {
            margin-bottom: 30px;
            width: 100%;
        }
        .invoice-details table {
            width: 100%;
        }
        .customer-details {
            margin-bottom: 30px;
            width: 100%;
        }
        .customer-details table {
            width: 100%;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .items-table th {
            background-color: #f5f5f5;
        }
        .payment-instructions {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .payment-methods {
            margin-bottom: 30px;
        }
        .payment-method {
            margin-bottom: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-section table {
            width: 300px;
            margin-left: auto;
        }
        .total-section th, .total-section td {
            padding: 5px 10px;
            text-align: right;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>FAKTUR</h1>
            <p>{{ date('d F Y') }}</p>
        </div>

        <div class="company-info">
            <h3>Sistem Manajemen Kontrakan</h3>
            <p>Layanan Penyewaan Properti Profesional</p>
        </div>

        <div class="invoice-details">
            <table>
                <tr>
                    <td><strong>Nomor Faktur:</strong></td>
                    <td>{{ $booking->invoice->invoice_number }}</td>
                    <td><strong>Kode Booking:</strong></td>
                    <td>{{ $booking->booking_code }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal Terbit:</strong></td>
                    <td>{{ date('d F Y', strtotime($booking->invoice->issue_date)) }}</td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        @if($booking->invoice->status == 'paid')
                            <span style="color: green; font-weight: bold;">LUNAS</span>
                        @elseif($booking->invoice->status == 'partially_paid')
                            <span style="color: orange; font-weight: bold;">SEBAGIAN LUNAS</span>
                        @else
                            <span style="color: red; font-weight: bold;">BELUM LUNAS</span>
                        @endif
                    </td>
                    <td><strong>Properti:</strong></td>
                    <td>{{ $booking->property->name }}</td>
                </tr>
            </table>
        </div>

        <div class="customer-details">
            <h3>Tagihan Kepada:</h3>
            <table>
                <tr>
                    <td><strong>Nama:</strong></td>
                    <td>{{ $booking->user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $booking->user->email }}</td>
                </tr>
                @if($booking->user->profile)
                <tr>
                    <td><strong>Telepon:</strong></td>
                    <td>{{ $booking->user->profile->phone_number ?? 'Tidak ada' }}</td>
                </tr>
                <tr>
                    <td><strong>Alamat:</strong></td>
                    <td>{{ $booking->user->profile->address ?? 'Tidak ada' }}</td>
                </tr>
                @endif
            </table>
        </div>

        <h3>Detail Sewa</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Durasi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $booking->property->name }} (Sewa Bulanan)</td>
                    <td>{{ date('d F Y', strtotime($booking->start_date)) }}</td>
                    <td>{{ date('d F Y', strtotime($booking->end_date)) }}</td>
                    <td>{{ $booking->duration_months }} bulan</td>
                    <td>{{ number_format($booking->property->monthly_price, 2) }}</td>
                </tr>
                @if($booking->property->deposit > 0)
                <tr>
                    <td>Uang Jaminan</td>
                    <td>-</td>
                    <td>-</td>
                    <td>Sekali bayar</td>
                    <td>{{ number_format($booking->property->deposit, 2) }}</td>
                </tr>
                @endif
                @if($booking->property->additional_fees > 0)
                <tr>
                    <td>Biaya Tambahan</td>
                    <td>-</td>
                    <td>-</td>
                    <td>Sekali bayar</td>
                    <td>{{ number_format($booking->property->additional_fees, 2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="total-section">
            <table>
                <tr>
                    <td><strong>Jumlah Total:</strong></td>
                    <td>{{ number_format($booking->invoice->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Jumlah Terbayar:</strong></td>
                    <td>{{ number_format($booking->invoice->paid_amount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Sisa Pembayaran:</strong></td>
                    <td>{{ number_format($booking->invoice->remaining_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        @if($booking->invoice->status != 'paid')
        <div class="payment-instructions">
            <h3>Petunjuk Pembayaran</h3>
            <p>Silakan melakukan pembayaran menggunakan salah satu metode pembayaran berikut:</p>
        </div>

        <div class="payment-methods">
            @if($paymentAccounts->count() > 0)
                <h4>Opsi Transfer Bank:</h4>
                @foreach($paymentAccounts as $account)
                    <div class="payment-method">
                        <p><strong>{{ $account->bank_name }}</strong></p>
                        <p>Nomor Rekening: {{ $account->account_number }}</p>
                        <p>Nama Rekening: {{ $account->account_name }}</p>
                    </div>
                @endforeach
            @endif
        </div>
        @endif

        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Jika ada pertanyaan tentang faktur ini, silakan hubungi kami.</p>
            <p>Ini adalah dokumen yang dibuat komputer. Tidak diperlukan tanda tangan.</p>
        </div>
    </div>
</body>
</html>
