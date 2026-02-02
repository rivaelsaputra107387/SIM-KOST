<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #{{ $payment->payment_code }}</title>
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
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            padding: 30px;
            background: #ffffff;
            box-shadow: 0 0 30px rgba(7, 22, 88, 0.12);
            border-radius: 16px;
            margin-top: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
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
            background: linear-gradient(45deg, transparent, rgba(255, 182, 3, 0.15), transparent);
            transform: rotate(-45deg);
        }
        
        .logo {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
            color: #ffb603;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .header h1 {
            font-size: 32px;
            margin: 0 0 10px;
            font-weight: 700;
            letter-spacing: 1px;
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
        
        .receipt-info {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .receipt-info-left, .receipt-info-right {
            flex: 1;
            background: #ffffff;
            border: 2px solid #e8ecf7;
            border-radius: 12px;
            padding: 20px;
            position: relative;
        }
        
        .receipt-info-left::before {
            content: '📋';
            position: absolute;
            top: -12px;
            left: 20px;
            background: #ffb603;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .receipt-info-right::before {
            content: '👤';
            position: absolute;
            top: -12px;
            left: 20px;
            background: #071658;
            color: #ffffff;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .info-section {
            margin-bottom: 30px;
            background: #ffffff;
            border: 2px solid #e8ecf7;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(7, 22, 88, 0.08);
        }
        
        .section-header {
            background: linear-gradient(90deg, #071658 0%, #ffb603 100%);
            color: #ffffff;
            padding: 15px 25px;
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-content {
            padding: 25px;
        }
        
        .property-info .section-header::before {
            content: '🏠';
            font-size: 18px;
        }
        
        .payment-details .section-header::before {
            content: '💳';
            font-size: 18px;
        }
        
        .verification-info .section-header::before {
            content: '✅';
            font-size: 18px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid #f5f6fa;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #071658;
            margin-bottom: 5px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            color: #5a6c7d;
            font-weight: 500;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(7, 22, 88, 0.08);
        }
        
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f5f6fa;
        }
        
        th {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            background: #ffffff;
        }
        
        tr:nth-child(even) td {
            background: #f8f9ff;
        }
        
        tr:hover td {
            background: #e8ecf7;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .amount-row {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecf7 100%) !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            color: #071658 !important;
        }
        
        .verification-info {
            border: 2px solid #28a745 !important;
            position: relative;
        }
        
        .verification-info .section-header {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
        }
        
        .status-verified {
            display: inline-block;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #c3e6cb;
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
        }
        
        .stamp {
            position: absolute;
            top: 280px;
            right: 40px;
            width: 160px;
            height: 90px;
            border: 4px solid #28a745;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #28a745;
            font-weight: 900;
            font-size: 24px;
            transform: rotate(-15deg);
            opacity: 0.8;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            letter-spacing: 2px;
            animation: stampPulse 2s ease-in-out infinite;
        }
        
        @keyframes stampPulse {
            0%, 100% { transform: rotate(-15deg) scale(1); }
            50% { transform: rotate(-15deg) scale(1.05); }
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #f8f9ff 0%, #e8ecf7 100%);
            border-radius: 12px;
            border: 1px solid #e8ecf7;
        }
        
        .footer p {
            margin: 8px 0;
            color: #5a6c7d;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .footer p:first-child {
            font-weight: 700;
            color: #071658;
            font-size: 14px;
        }
        
        .currency {
            font-weight: 700;
            color: #071658;
            font-size: 16px;
        }
        
        .highlight-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #ffb603;
            border-radius: 12px;
            padding: 20px;
            margin: 15px 0;
            position: relative;
        }
        
        .highlight-box::before {
            content: '💡';
            position: absolute;
            top: -12px;
            left: 20px;
            background: #ffb603;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .notes-section {
            background: #f8f9ff;
            border-left: 4px solid #ffb603;
            padding: 15px 20px;
            border-radius: 0 8px 8px 0;
            margin-top: 15px;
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
            .stamp {
                opacity: 1;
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
            
            .receipt-info {
                flex-direction: column;
                gap: 20px;
            }
            
            .stamp {
                top: 200px;
                right: 10px;
                width: 120px;
                height: 70px;
                font-size: 18px;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 10px 12px;
            }
        }
        
        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .section-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">KONTRAKAN</div>
            <h1>KWITANSI PEMBAYARAN</h1>
            <p>Bukti pembayaran resmi yang telah terverifikasi</p>
        </div>

        <div class="receipt-info">
            <div class="receipt-info-left">
                <div class="info-item">
                    <div class="info-label">Nomor Kwitansi</div>
                    <div class="info-value"><strong>{{ $payment->payment_code }}</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kode Booking</div>
                    <div class="info-value"><strong>{{ $payment->booking->booking_code }}</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Pembayaran</div>
                    <div class="info-value">{{ Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Verifikasi</div>
                    <div class="info-value">{{ $payment->verified_at ? Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') : 'Belum diverifikasi' }}</div>
                </div>
            </div>
            <div class="receipt-info-right">
                <div class="info-item">
                    <div class="info-label">Informasi Penyewa</div>
                    <div class="info-value"><strong>{{ $payment->booking->user->name }}</strong></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">{{ $payment->booking->user->profile->phone_number ?? 'Tidak ada nomor telepon' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $payment->booking->user->email }}</div>
                </div>
            </div>
        </div>

        <div class="info-section property-info">
            <h3 class="section-header">Detail Properti</h3>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nama Properti</div>
                        <div class="info-value"><strong>{{ $payment->booking->property->name }}</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Alamat Properti</div>
                        <div class="info-value">{{ $payment->booking->property->address }}, {{ $payment->booking->property->city }}, {{ $payment->booking->property->province }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Periode Sewa</div>
                        <div class="info-value">{{ Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }} - {{ Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Durasi</div>
                        <div class="info-value"><strong>{{ $payment->booking->duration_months }} bulan</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-section payment-details">
            <h3 class="section-header">Detail Pembayaran</h3>
            <div class="section-content">
                <table>
                    <tbody>
                        <tr>
                            <td><strong>Jenis Pembayaran</strong></td>
                            <td>
                                @if($payment->payment_type == 'monthly_rent')
                                    <span style="background: #e3f2fd; color: #1565c0; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Pembayaran Sewa Bulanan</span>
                                @else
                                    {{ $payment->payment_type }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Metode Pembayaran</strong></td>
                            <td>
                                @if($payment->payment_method == 'bank_transfer')
                                    <span style="background: #f3e5f5; color: #7b1fa2; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Transfer Bank</span>
                                @elseif($payment->payment_method == 'cash')
                                    <span style="background: #e8f5e8; color: #2e7d32; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Tunai</span>
                                @else
                                    {{ $payment->payment_method }}
                                @endif
                            </td>
                        </tr>
                        @if($payment->payment_method == 'bank_transfer')
                        <tr>
                            <td><strong>Nama Bank</strong></td>
                            <td>{{ $payment->bank_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nomor Rekening</strong></td>
                            <td><code style="background: #f5f6fa; padding: 2px 8px; border-radius: 4px; font-family: monospace;">{{ $payment->account_number }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>Nama Rekening</strong></td>
                            <td>{{ $payment->account_name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td><strong>Rekening Penerima</strong></td>
                            <td>
                                @if($payment->paymentAccount)
                                    <strong>{{ $payment->paymentAccount->bank_name }}</strong><br>
                                    <code style="background: #f5f6fa; padding: 2px 8px; border-radius: 4px; font-family: monospace;">{{ $payment->paymentAccount->account_number }}</code><br>
                                    <small style="color: #5a6c7d;">{{ $payment->paymentAccount->account_name }}</small>
                                @else
                                    Tidak ditentukan
                                @endif
                            </td>
                        </tr>
                        <tr class="amount-row">
                            <td><strong>Jumlah Dibayar</strong></td>
                            <td class="currency">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="info-section verification-info">
            <h3 class="section-header">Informasi Verifikasi</h3>
            <div class="section-content">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-verified">TERVERIFIKASI</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Diverifikasi Oleh</div>
                        <div class="info-value"><strong>{{ $payment->verifier ? $payment->verifier->name : 'Sistem' }}</strong></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Verifikasi</div>
                        <div class="info-value">{{ $payment->verified_at ? Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') : 'Tidak berlaku' }}</div>
                    </div>
                </div>

                @if($payment->notes)
                <div class="notes-section">
                    <div class="info-label">Catatan</div>
                    <div class="info-value">{{ $payment->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        <div class="stamp">LUNAS</div>

        <div class="footer">
            <p>Kwitansi ini adalah bukti pembayaran yang sah dan telah terverifikasi</p>
            <p>Ini adalah dokumen yang dibuat komputer. Tidak diperlukan tanda tangan.</p>
            <p>Jika ada pertanyaan mengenai kwitansi ini, silakan hubungi tim dukungan kami.</p>
            <p>&copy; {{ date('Y') }} Kontrakan. Hak cipta dilindungi.</p>
        </div>
    </div>
</body>
</html>