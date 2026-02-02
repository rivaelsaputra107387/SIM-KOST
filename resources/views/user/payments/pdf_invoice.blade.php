<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Faktur #{{ $booking->invoice->invoice_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #2c3e50;
            margin: 0;
            padding: 10px;
            background: #ffffff;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: #ffffff;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .company-info {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #ecf0f1;
            border-radius: 5px;
        }

        .company-info h3 {
            color: #2c3e50;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .company-info p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .row {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .col-6 {
            flex: 1;
        }

        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
        }

        .info-header {
            background: #34495e;
            color: #ffffff;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: bold;
        }

        .info-content {
            padding: 15px;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
            align-items: flex-start;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            width: 120px;
            flex-shrink: 0;
        }

        .info-value {
            flex: 1;
            color: #34495e;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-partial {
            background: #fff3cd;
            color: #856404;
        }

        .status-unpaid {
            background: #f8d7da;
            color: #721c24;
        }

        .items-section {
            margin-bottom: 20px;
        }

        .section-title {
            color: #2c3e50;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #3498db;
            display: inline-block;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
        }

        .items-table th {
            background: #34495e;
            color: #ffffff;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }

        .items-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
            font-size: 11px;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .total-table {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            overflow: hidden;
            width: 300px;
        }

        .total-table th {
            background: #34495e;
            color: #ffffff;
            padding: 10px 15px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
        }

        .total-table td {
            padding: 8px 15px;
            border-bottom: 1px solid #dee2e6;
            font-size: 12px;
        }

        .total-table tr:last-child td {
            border-bottom: none;
            background: #ecf0f1;
            font-weight: bold;
            color: #2c3e50;
            font-size: 14px;
        }

        .total-label {
            font-weight: bold;
            text-align: right;
            width: 60%;
        }

        .total-value {
            text-align: right;
            font-weight: bold;
        }

        .payment-info {
            margin-bottom: 20px;
        }

        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-left: 4px solid #f39c12;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 0 5px 5px 0;
        }

        .warning-box h4 {
            color: #856404;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .warning-box p {
            color: #856404;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 10px;
            margin-bottom: 15px;
        }

        .payment-method {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 12px;
        }

        .payment-method h5 {
            color: #2c3e50;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .payment-method p {
            margin: 3px 0;
            color: #34495e;
            font-size: 11px;
        }

        .cancellation-policy {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-left: 4px solid #dc3545;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 0 5px 5px 0;
        }

        .cancellation-policy h4 {
            color: #721c24;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .cancellation-policy p {
            color: #721c24;
            font-size: 11px;
            margin: 0;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background: #ecf0f1;
            border-radius: 5px;
            margin-top: 20px;
        }

        .footer p {
            margin: 3px 0;
            color: #7f8c8d;
            font-size: 11px;
        }

        .footer p:first-child {
            font-weight: bold;
            color: #2c3e50;
            font-size: 13px;
        }

        .currency {
            font-weight: bold;
            color: #2c3e50;
        }

        @media print {
            body {
                padding: 5px;
                font-size: 11px;
            }

            .container {
                max-width: none;
            }

            .header {
                padding: 15px;
                margin-bottom: 15px;
            }

            .row {
                margin-bottom: 15px;
            }

            .items-section {
                margin-bottom: 15px;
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

        <div class="row">
            <div class="col-6">
                <div class="info-box">
                    <div class="info-header">Detail Faktur</div>
                    <div class="info-content">
                        <div class="info-row">
                            <span class="info-label">Nomor Faktur:</span>
                            <span class="info-value">{{ $booking->invoice->invoice_number }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Kode Booking:</span>
                            <span class="info-value">{{ $booking->booking_code }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tanggal Terbit:</span>
                            <span class="info-value">{{ date('d F Y', strtotime($booking->invoice->issue_date)) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Properti:</span>
                            <span class="info-value">{{ $booking->property->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                @if($booking->invoice->status == 'paid')
                                    <span class="status-badge status-paid">LUNAS</span>
                                @elseif($booking->invoice->status == 'partially_paid')
                                    <span class="status-badge status-partial">SEBAGIAN LUNAS</span>
                                @else
                                    <span class="status-badge status-unpaid">BELUM LUNAS</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="info-box">
                    <div class="info-header">Tagihan Kepada</div>
                    <div class="info-content">
                        <div class="info-row">
                            <span class="info-label">Nama:</span>
                            <span class="info-value">{{ $booking->user->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email:</span>
                            <span class="info-value">{{ $booking->user->email }}</span>
                        </div>
                        @if($booking->user->profile)
                        <div class="info-row">
                            <span class="info-label">Telepon:</span>
                            <span class="info-value">{{ $booking->user->profile->phone_number ?? 'Tidak ada' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Alamat:</span>
                            <span class="info-value">{{ $booking->user->profile->address ?? 'Tidak ada' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="items-section">
            <h3 class="section-title">Detail Sewa</h3>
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
                        <td><strong>{{ $booking->property->name }}</strong><br><small style="color: #7f8c8d;">Sewa Bulanan</small></td>
                        <td>{{ date('d F Y', strtotime($booking->start_date)) }}</td>
                        <td>{{ date('d F Y', strtotime($booking->end_date)) }}</td>
                        <td><strong>{{ $booking->duration_months }} bulan</strong></td>
                        <td class="currency">Rp {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($booking->property->deposit > 0)
                    <tr>
                        <td><strong>Uang Jaminan</strong><br><small style="color: #7f8c8d;">Deposito Keamanan</small></td>
                        <td>-</td>
                        <td>-</td>
                        <td><strong>Sekali bayar</strong></td>
                        <td class="currency">Rp {{ number_format($booking->property->deposit, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($booking->property->additional_fees > 0)
                    <tr>
                        <td><strong>Biaya Tambahan</strong><br><small style="color: #7f8c8d;">Biaya Administrasi</small></td>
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
                        <td class="total-label">Jumlah Total:</td>
                        <td class="total-value currency">Rp {{ number_format($booking->invoice->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="total-label">Jumlah Terbayar:</td>
                        <td class="total-value currency">Rp {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="total-label">Sisa Pembayaran:</td>
                        <td class="total-value currency">Rp {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="cancellation-policy">
            <h4>🚫 Kebijakan Pembatalan</h4>
            <p><strong>PENTING:</strong> Apabila booking dibatalkan setelah melakukan pembayaran, uang yang telah dibayarkan tidak dapat dikembalikan. Pastikan Anda telah mempertimbangkan dengan matang sebelum melakukan pembayaran.</p>
        </div>

        @if($booking->invoice->status != 'paid')
        <div class="payment-info">
            <div class="warning-box">
                <h4>⚠️ Petunjuk Pembayaran</h4>
                <p>Silakan melakukan pembayaran menggunakan salah satu metode pembayaran berikut.</p>
                <p>Pastikan untuk menyimpan bukti transfer sebagai konfirmasi pembayaran.</p>
                <p><strong>Perhatian:</strong> Setelah transfer, segera konfirmasi pembayaran melalui sistem kami.</p>
            </div>

            @if($paymentAccounts->count() > 0)
            <h4 class="section-title">Opsi Transfer Bank</h4>
            <div class="payment-methods">
                @foreach($paymentAccounts as $account)
                    <div class="payment-method">
                        <h5>🏦 {{ $account->bank_name }}</h5>
                        <p><strong>No. Rekening:</strong> {{ $account->account_number }}</p>
                        <p><strong>Atas Nama:</strong> {{ $account->account_name }}</p>
                    </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Jika ada pertanyaan tentang faktur ini, silakan hubungi kami melalui email atau telepon.</p>
            <p>Dokumen ini dibuat secara otomatis dan tidak memerlukan tanda tangan.</p>
        </div>
    </div>
</body>
</html>
