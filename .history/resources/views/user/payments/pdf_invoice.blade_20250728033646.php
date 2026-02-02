<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Faktur #{{ $booking->invoice->invoice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #071658;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
        }
        
        .container {
            max-width: 850px;
            margin: 0 auto;
            padding: 30px;
            background: #ffffff;
            box-shadow: 0 0 30px rgba(7, 22, 88, 0.1);
            border-radius: 12px;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            margin: -30px -30px 40px -30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 182, 3, 0.1), transparent);
            transform: rotate(-45deg);
        }
        
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
        }
        
        .header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        
        .company-info {
            text-align: center;
            margin-bottom: 40px;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecf7 100%);
            border-radius: 12px;
            border: 1px solid #e8ecf7;
        }
        
        .company-info h3 {
            margin: 0 0 8px 0;
            color: #071658;
            font-size: 22px;
            font-weight: 700;
        }
        
        .company-info p {
            margin: 0;
            color: #5a6c7d;
            font-size: 16px;
            font-weight: 500;
        }
        
        .invoice-details, .customer-details {
            margin-bottom: 30px;
            background: #ffffff;
            border: 2px solid #e8ecf7;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .section-header {
            background: linear-gradient(90deg, #071658 0%, #ffb603 100%);
            color: #ffffff;
            padding: 15px 20px;
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        
        .invoice-details table, .customer-details table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .invoice-details td, .customer-details td {
            padding: 12px 20px;
            border-bottom: 1px solid #f5f6fa;
            vertical-align: top;
        }
        
        .invoice-details td:first-child, .customer-details td:first-child {
            font-weight: 600;
            color: #071658;
            width: 150px;
            background: #f8f9ff;
        }
        
        .invoice-details td:nth-child(3), .customer-details td:nth-child(3) {
            font-weight: 600;
            color: #071658;
            width: 150px;
            background: #f8f9ff;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-paid {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-partial {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-unpaid {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .items-section {
            margin-bottom: 30px;
        }
        
        .items-section h3 {
            color: #071658;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #ffb603;
            display: inline-block;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(7, 22, 88, 0.1);
        }
        
        .items-table th {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: #ffffff;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .items-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f5f6fa;
            vertical-align: top;
        }
        
        .items-table tbody tr:hover {
            background: #f8f9ff;
        }
        
        .items-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .total-section {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        
        .total-table {
            background: #ffffff;
            border: 2px solid #e8ecf7;
            border-radius: 12px;
            overflow: hidden;
            min-width: 350px;
        }
        
        .total-table th {
            background: linear-gradient(90deg, #071658 0%, #ffb603 100%);
            color: #ffffff;
            padding: 12px 20px;
            text-align: right;
            font-weight: 600;
        }
        
        .total-table td {
            padding: 12px 20px;
            text-align: right;
            border-bottom: 1px solid #f5f6fa;
            font-weight: 500;
        }
        
        .total-table tr:last-child td {
            border-bottom: none;
            background: #f8f9ff;
            font-weight: 700;
            color: #071658;
            font-size: 16px;
        }
        
        .payment-instructions {
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #ffb603;
            border-radius: 12px;
            position: relative;
        }
        
        .payment-instructions::before {
            content: '⚠️';
            position: absolute;
            top: -15px;
            left: 25px;
            background: #ffb603;
            color: #071658;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        
        .payment-instructions h3 {
            color: #071658;
            margin: 0 0 15px 0;
            font-size: 18px;
            font-weight: 700;
        }
        
        .payment-instructions p {
            margin: 0;
            color: #5a4a00;
            font-weight: 500;
        }
        
        .payment-methods {
            margin-bottom: 30px;
        }
        
        .payment-methods h4 {
            color: #071658;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffb603;
            display: inline-block;
        }
        
        .payment-method {
            margin-bottom: 15px;
            padding: 20px;
            background: #ffffff;
            border: 2px solid #e8ecf7;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .payment-method::before {
            content: '🏦';
            position: absolute;
            top: -10px;
            left: 20px;
            background: #ffb603;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .payment-method:hover {
            border-color: #ffb603;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(7, 22, 88, 0.1);
        }
        
        .payment-method p {
            margin: 5px 0;
            color: #071658;
        }
        
        .payment-method p:first-child {
            font-weight: 700;
            font-size: 16px;
            color: #071658;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            padding: 30px;
            background: #f8f9ff;
            border-radius: 12px;
            border: 1px solid #e8ecf7;
        }
        
        .footer p {
            margin: 8px 0;
            color: #5a6c7d;
            font-size: 13px;
        }
        
        .footer p:first-child {
            font-weight: 700;
            color: #071658;
            font-size: 16px;
        }
        
        .currency {
            font-weight: 600;
            color: #071658;
        }
        
        @media print {
            body {
                background: #ffffff;
            }
            .container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }
            .header::before {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            .header {
                margin: -20px -20px 30px -20px;
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 28px;
            }
            
            .items-table {
                font-size: 12px;
            }
            
            .items-table th, .items-table td {
                padding: 10px 8px;
            }
            
            .total-section {
                justify-content: center;
            }
            
            .total-table {
                min-width: auto;
                width: 100%;
            }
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
            <h3 class="section-header">Detail Faktur</h3>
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
                    <td><strong>Properti:</strong></td>
                    <td>{{ $booking->property->name }}</td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        @if($booking->invoice->status == 'paid')
                            <span class="status-badge status-paid">LUNAS</span>
                        @elseif($booking->invoice->status == 'partially_paid')
                            <span class="status-badge status-partial">SEBAGIAN LUNAS</span>
                        @else
                            <span class="status-badge status-unpaid">BELUM LUNAS</span>
                        @endif
                    </td>
                    <td colspan="2"></td>
                </tr>
            </table>
        </div>

        <div class="customer-details">
            <h3 class="section-header">Tagihan Kepada</h3>
            <table>
                <tr>
                    <td><strong>Nama:</strong></td>
                    <td>{{ $booking->user->name }}</td>
                    <td><strong>Email:</strong></td>
                    <td>{{ $booking->user->email }}</td>
                </tr>
                @if($booking->user->profile)
                <tr>
                    <td><strong>Telepon:</strong></td>
                    <td>{{ $booking->user->profile->phone_number ?? 'Tidak ada' }}</td>
                    <td><strong>Alamat:</strong></td>
                    <td>{{ $booking->user->profile->address ?? 'Tidak ada' }}</td>
                </tr>
                @endif
            </table>
        </div>

        <div class="items-section">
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
                        <td><strong>{{ $booking->property->name }}</strong><br><small style="color: #5a6c7d;">Sewa Bulanan</small></td>
                        <td>{{ date('d F Y', strtotime($booking->start_date)) }}</td>
                        <td>{{ date('d F Y', strtotime($booking->end_date)) }}</td>
                        <td><strong>{{ $booking->duration_months }} bulan</strong></td>
                        <td class="currency">Rp {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($booking->property->deposit > 0)
                    <tr>
                        <td><strong>Uang Jaminan</strong><br><small style="color: #5a6c7d;">Deposito Keamanan</small></td>
                        <td>-</td>
                        <td>-</td>
                        <td><strong>Sekali bayar</strong></td>
                        <td class="currency">Rp {{ number_format($booking->property->deposit, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($booking->property->additional_fees > 0)
                    <tr>
                        <td><strong>Biaya Tambahan</strong><br><small style="color: #5a6c7d;">Biaya Administrasi</small></td>
                        <td>-</td>
                        <td>-</td>
                        <td><strong>Sekali bayar</strong></td>
                        <td class="currency">Rp {{ number_format($booking->property->additional_fees, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="total-section">
            <table class="total-table">
                <thead>
                    <tr>
                        <th colspan="2">Ringkasan Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Jumlah Total:</strong></td>
                        <td class="currency">Rp {{ number_format($booking->invoice->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Terbayar:</strong></td>
                        <td class="currency">Rp {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Sisa Pembayaran:</strong></td>
                        <td class="currency">Rp {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($booking->invoice->status != 'paid')
        <div class="payment-instructions">
            <h3>Petunjuk Pembayaran</h3>
            <p>Silakan melakukan pembayaran menggunakan salah satu metode pembayaran berikut. Pastikan untuk menyimpan bukti transfer sebagai konfirmasi pembayaran.</p>
        </div>

        <div class="payment-methods">
            @if($paymentAccounts->count() > 0)
                <h4>Opsi Transfer Bank</h4>
                @foreach($paymentAccounts as $account)
                    <div class="payment-method">
                        <p>{{ $account->bank_name }}</p>
                        <p><strong>Nomor Rekening:</strong> {{ $account->account_number }}</p>
                        <p><strong>Nama Rekening:</strong> {{ $account->account_name }}</p>
                    </div>
                @endforeach
            @endif
        </div>
        @endif

        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Jika ada pertanyaan tentang faktur ini, silakan hubungi kami melalui email atau telepon.</p>
            <p>Ini adalah dokumen yang dibuat komputer. Tidak diperlukan tanda tangan.</p>
        </div>
    </div>
</body>
</html>