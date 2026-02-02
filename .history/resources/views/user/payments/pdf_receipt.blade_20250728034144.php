<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #{{ $payment->payment_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #071658;
            background: #f8f9ff;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(7, 22, 88, 0.1);
            overflow: hidden;
            position: relative;
        }
        
        /* Header Section */
        .header {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        
        .header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 182, 3, 0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }
        
        .logo {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #ffb603;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Main Content */
        .content {
            padding: 30px;
        }
        
        /* Info Cards */
        .info-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-card {
            flex: 1;
            background: #f8f9ff;
            border: 1px solid #e8ecf7;
            border-radius: 8px;
            padding: 20px;
            position: relative;
        }
        
        .info-card-title {
            font-size: 12px;
            font-weight: 700;
            color: #071658;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffb603;
            display: inline-block;
        }
        
        .info-item {
            margin-bottom: 12px;
        }
        
        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #5a6c7d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        
        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #071658;
        }
        
        /* Section Styles */
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            background: linear-gradient(90deg, #071658 0%, #ffb603 100%);
            color: #ffffff;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0;
            border-radius: 8px 8px 0 0;
        }
        
        .section-content {
            background: #ffffff;
            border: 1px solid #e8ecf7;
            border-top: none;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        
        /* Property Info Grid */
        .property-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .property-item {
            padding: 12px 0;
        }
        
        /* Payment Table */
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .payment-table tr {
            border-bottom: 1px solid #f5f6fa;
        }
        
        .payment-table tr:last-child {
            border-bottom: none;
        }
        
        .payment-table td {
            padding: 12px 0;
            vertical-align: top;
        }
        
        .payment-table td:first-child {
            font-weight: 600;
            color: #071658;
            width: 180px;
        }
        
        .payment-table td:last-child {
            color: #5a6c7d;
        }
        
        /* Amount Highlight */
        .amount-highlight {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ffb603;
            text-align: center;
            margin: 15px 0;
        }
        
        .amount-value {
            font-size: 24px;
            font-weight: 800;
            color: #071658;
            margin-bottom: 5px;
        }
        
        .amount-label {
            font-size: 12px;
            color: #5a6c7d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Verification Section */
        .verification {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            position: relative;
        }
        
        .verification-title {
            font-size: 14px;
            font-weight: 700;
            color: #155724;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .verification-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }
        
        .verification-item {
            text-align: center;
        }
        
        .verification-label {
            font-size: 10px;
            color: #155724;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .verification-value {
            font-size: 13px;
            font-weight: 600;
            color: #155724;
        }
        
        .status-badge {
            background: #28a745;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Notes */
        .notes {
            background: #f8f9ff;
            border-left: 4px solid #ffb603;
            padding: 15px;
            margin-top: 15px;
            border-radius: 0 4px 4px 0;
        }
        
        .notes-label {
            font-size: 12px;
            font-weight: 700;
            color: #071658;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .notes-content {
            font-size: 14px;
            color: #5a6c7d;
            line-height: 1.5;
        }
        
        /* Stamp */
        .stamp {
            position: absolute;
            top: 250px;
            right: 30px;
            width: 120px;
            height: 60px;
            border: 3px solid #28a745;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #28a745;
            font-weight: 900;
            font-size: 18px;
            transform: rotate(-15deg);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(40, 167, 69, 0.3);
            letter-spacing: 2px;
        }
        
        /* Footer */
        .footer {
            background: #f8f9ff;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #e8ecf7;
        }
        
        .footer p {
            margin: 5px 0;
            font-size: 12px;
            color: #5a6c7d;
        }
        
        .footer p:first-child {
            font-weight: 600;
            color: #071658;
            font-size: 13px;
        }
        
        /* Payment Method Badges */
        .method-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .method-transfer {
            background: #e3f2fd;
            color: #1565c0;
        }
        
        .method-cash {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .type-badge {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        /* Bank Info */
        .bank-info {
            background: #f8f9ff;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
            border: 1px solid #e8ecf7;
        }
        
        .account-number {
            font-family: 'Courier New', monospace;
            background: #e8ecf7;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }
            
            .content {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .property-grid {
                grid-template-columns: 1fr;
            }
            
            .verification-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            
            .stamp {
                top: 200px;
                right: 15px;
                width: 100px;
                height: 50px;
                font-size: 14px;
            }
        }
        
        @media print {
            body {
                background: #ffffff;
            }
            
            .container {
                box-shadow: none;
            }
            
            .stamp {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">KONTRAKAN</div>
            <h1>KWITANSI PEMBAYARAN</h1>
            <p>Bukti pembayaran resmi yang telah terverifikasi</p>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Receipt Info Cards -->
            <div class="info-row">
                <div class="info-card">
                    <div class="info-card-title">Detail Kwitansi</div>
                    <div class="info-item">
                        <div class="info-label">Nomor Kwitansi</div>
                        <div class="info-value">{{ $payment->payment_code }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Kode Booking</div>
                        <div class="info-value">{{ $payment->booking->booking_code }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pembayaran</div>
                        <div class="info-value">{{ Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-card-title">Informasi Penyewa</div>
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $payment->booking->user->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $payment->booking->user->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Telepon</div>
                        <div class="info-value">{{ $payment->booking->user->profile->phone_number ?? 'Tidak ada' }}</div>
                    </div>
                </div>
            </div>

            <!-- Property Information -->
            <div class="section">
                <h3 class="section-title">Detail Properti</h3>
                <div class="section-content">
                    <div class="property-grid">
                        <div class="property-item">
                            <div class="info-label">Nama Properti</div>
                            <div class="info-value">{{ $payment->booking->property->name }}</div>
                        </div>
                        <div class="property-item">
                            <div class="info-label">Durasi Sewa</div>
                            <div class="info-value">{{ $payment->booking->duration_months }} bulan</div>
                        </div>
                        <div class="property-item">
                            <div class="info-label">Alamat</div>
                            <div class="info-value">{{ $payment->booking->property->address }}, {{ $payment->booking->property->city }}</div>
                        </div>
                        <div class="property-item">
                            <div class="info-label">Periode Sewa</div>
                            <div class="info-value">{{ Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }} - {{ Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="section">
                <h3 class="section-title">Detail Pembayaran</h3>
                <div class="section-content">
                    <table class="payment-table">
                        <tr>
                            <td>Jenis Pembayaran</td>
                            <td>
                                @if($payment->payment_type == 'monthly_rent')
                                    <span class="method-badge type-badge">Sewa Bulanan</span>
                                @else
                                    {{ $payment->payment_type }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Metode Pembayaran</td>
                            <td>
                                @if($payment->payment_method == 'bank_transfer')
                                    <span class="method-badge method-transfer">Transfer Bank</span>
                                @elseif($payment->payment_method == 'cash')
                                    <span class="method-badge method-cash">Tunai</span>
                                @else
                                    {{ $payment->payment_method }}
                                @endif
                            </td>
                        </tr>
                        @if($payment->payment_method == 'bank_transfer')
                        <tr>
                            <td>Rekening Pengirim</td>
                            <td>
                                <div><strong>{{ $payment->bank_name }}</strong></div>
                                <div class="account-number">{{ $payment->account_number }}</div>
                                <div>{{ $payment->account_name }}</div>
                            </td>
                        </tr>
                        <tr>
                            <td>Rekening Penerima</td>
                            <td>
                                @if($payment->paymentAccount)
                                    <div class="bank-info">
                                        <div><strong>{{ $payment->paymentAccount->bank_name }}</strong></div>
                                        <div class="account-number">{{ $payment->paymentAccount->account_number }}</div>
                                        <div>{{ $payment->paymentAccount->account_name }}</div>
                                    </div>
                                @else
                                    Tidak ditentukan
                                @endif
                            </td>
                        </tr>
                        @endif
                    </table>
                    
                    <div class="amount-highlight">
                        <div class="amount-value">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
                        <div class="amount-label">Jumlah Dibayar</div>
                    </div>
                </div>
            </div>

            <!-- Verification -->
            <div class="verification">
                <div class="verification-title">Status Verifikasi</div>
                <div class="verification-grid">
                    <div class="verification-item">
                        <div class="verification-label">Status</div>
                        <div class="verification-value">
                            <span class="status-badge">TERVERIFIKASI</span>
                        </div>
                    </div>
                    <div class="verification-item">
                        <div class="verification-label">Diverifikasi Oleh</div>
                        <div class="verification-value">{{ $payment->verifier ? $payment->verifier->name : 'Sistem' }}</div>
                    </div>
                    <div class="verification-item">
                        <div class="verification-label">Tanggal Verifikasi</div>
                        <div class="verification-value">{{ $payment->verified_at ? Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') : 'Tidak berlaku' }}</div>
                    </div>
                </div>
                
                @if($payment->notes)
                <div class="notes">
                    <div class="notes-label">Catatan</div>
                    <div class="notes-content">{{ $payment->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Stamp -->
        <div class="stamp">LUNAS</div>

        <!-- Footer -->
        <div class="footer">
            <p>Kwitansi ini adalah bukti pembayaran yang sah dan telah terverifikasi</p>
            <p>Dokumen ini dibuat secara otomatis oleh sistem. Tidak diperlukan tanda tangan.</p>
            <p>Jika ada pertanyaan, silakan hubungi tim dukungan kami.</p>
            <p>&copy; {{ date('Y') }} Kontrakan. Semua hak cipta dilindungi.</p>
        </div>
    </div>
</body>
</html>