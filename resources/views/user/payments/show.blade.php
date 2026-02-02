<x-app-layout title="Detail Pembayaran">
    @section('css')
        <style>

        :root {
            --navy-blue: #071658;
            --gold: #ffb603;
            --light-navy: #1a237e;
            --light-gold: #fff3c4;
            --gradient-primary: linear-gradient(135deg, #071658 0%, #1a237e 100%);
            --gradient-gold: linear-gradient(135deg, #ffb603 0%, #ffc107 100%);
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-light: #e2e8f0;
        }

        :root {
            --primary-dark: #ffb603;
            --primary-gold: #ffb603;
            --gold-hover: #e6a302;
            --light-bg: #f8f9fc;
            --text-dark: #071658;
            --text-muted: #6c757d;
            --text-primary: #2d3748;
            --text-secondary: #718096;
             --success-color: #10b981;
                --warning-color: #f59e0b;
                 --danger-color: #ef4444;
            --border-light: #e2e8f0;
            --border-light: #e2e8f0;
              --info-color: #3b82f6;
            --shadow-light: rgba(7, 22, 88, 0.08);
        }

            /* Header Styles */
            .az-dashboard-one-title {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                padding: 25px;
                margin-bottom: 30px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 20px;
            }

            .az-dashboard-title {
                color: white;
                font-weight: 700;
                font-size: 28px;
                margin-bottom: 8px;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 0;
                font-size: 16px;
            }

            /* Card Styles */
            .card {
                border: none;
                border-radius: 16px;
                box-shadow: 0 8px 32px var(--shadow-light);
                overflow: hidden;
                margin-bottom: 20px;
                transition: all 0.3s ease;
            }

            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 40px rgba(7, 22, 88, 0.15);
            }

            .card-title {
                color: var(--text-dark);
                font-weight: 700;
                font-size: 20px;
                margin-bottom: 20px;
                padding-bottom: 15px;
                border-bottom: 3px solid var(--primary-gold);
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .card-body {
                padding: 30px;
            }

            /* Status Badge */
            .status-display {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 25px;
                border-left: 4px solid var(--primary-gold);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .status-label {
                font-size: 16px;
                font-weight: 600;
                color: var(--text-dark);
            }

            .status-badge {
                padding: 8px 16px;
                border-radius: 20px;
                font-weight: 600;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .badge-success {
                background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
                color: white;
            }

            .badge-warning {
                background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
                color: white;
            }

            .badge-danger {
                background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
                color: white;
            }

            .badge-info {
                background: linear-gradient(135deg, var(--info-color) 0%, #2563eb 100%);
                color: white;
            }

            .badge-primary {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                color: white;
            }

            .badge-secondary {
                background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
                color: white;
            }

            /* Table Styles */
            .table-modern {
                margin-bottom: 0;
            }

            .table-modern th {
                background: transparent;
                color: var(--text-muted);
                font-weight: 600;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                border-bottom: 2px solid var(--border-light);
                padding: 15px 0;
            }

            .table-modern td {
                color: var(--text-dark);
                font-weight: 500;
                font-size: 15px;
                border-bottom: 1px solid var(--border-light);
                padding: 15px 0;
                vertical-align: middle;
            }

            .table-modern .font-weight-bold {
                font-weight: 700;
                color: var(--primary-dark);
                font-size: 16px;
            }

            /* Section Headers */
            .section-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                color: white;
                padding: 12px 15px;
                margin: 0 -15px;
                font-weight: 600;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            /* Alert Styles */
            .alert {
                border-radius: 12px;
                border: none;
                padding: 16px 20px;
                font-weight: 500;
                margin-bottom: 20px;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
                border-left: 4px solid var(--success-color);
            }

            .alert-danger {
                background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
                color: #7f1d1d;
                border-left: 4px solid var(--danger-color);
            }

            .alert-info {
                background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                color: #1e3a8a;
                border-left: 4px solid var(--info-color);
            }

            .alert-warning {
                background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                color: #92400e;
                border-left: 4px solid var(--warning-color);
            }

            /* Button Styles */
            .btn {
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
                transition: all 0.3s ease;
                margin-right: 8px;
                margin-bottom: 8px;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
                box-shadow: 0 2px 8px rgba(255, 182, 3, 0.3);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--gold-hover) 0%, #cc8f02 100%);
                transform: translateY(-1px);
                box-shadow: 0 4px 16px rgba(255, 182, 3, 0.4);
                color: var(--primary-dark);
            }

            .btn-success {
                background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
                border-color: var(--success-color);
                color: white;
            }

            .btn-success:hover {
                background: linear-gradient(135deg, #059669 0%, #047857 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-info {
                background: linear-gradient(135deg, var(--info-color) 0%, #2563eb 100%);
                border-color: var(--info-color);
                color: white;
            }

            .btn-info:hover {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-warning {
                background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
                border-color: var(--warning-color);
                color: white;
            }

            .btn-warning:hover {
                background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-danger {
                background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
                border-color: var(--danger-color);
                color: white;
            }

            .btn-danger:hover {
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
                border-color: #6b7280;
                color: white;
            }

            .btn-secondary:hover {
                background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
                transform: translateY(-1px);
                color: white;
            }

            /* Action Buttons Container */
            .action-buttons {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 12px;
                padding: 20px;
                margin-top: 25px;
                border: 1px solid var(--border-light);
            }

            .action-buttons .btn {
                margin-right: 10px;
                margin-bottom: 10px;
            }

            /* Timeline Styles */
            .timeline {
                position: relative;
                padding-left: 30px;
            }

            .timeline-item {
                position: relative;
                margin-bottom: 25px;
            }

            .timeline-item:not(:last-child)::before {
                content: '';
                position: absolute;
                left: -22px;
                top: 25px;
                width: 2px;
                height: calc(100% + 10px);
                background-color: #dee2e6;
            }

            .timeline-marker {
                position: absolute;
                left: -30px;
                top: 0;
                width: 16px;
                height: 16px;
                border-radius: 50%;
                border: 3px solid white;
                box-shadow: 0 0 0 3px #dee2e6;
            }

            .timeline-content {
                padding-left: 15px;
            }

            .timeline-title {
                margin-bottom: 5px;
                font-weight: 600;
                color: #071658;
            }

            .timeline-text {
                margin-bottom: 5px;
                color: #495057;
            }

            .custom-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
                border: none;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .custom-card-header {
                background: linear-gradient(135deg, #071658 0%, #0d2478 100%);
                color: white;
                padding: 20px 25px;
                border-bottom: none;
            }

            /* Dev Controls */
            .dev-controls {
                background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
                border-radius: 12px;
                padding: 20px;
                margin-top: 20px;
                border-left: 4px solid #f59e0b;
            }

            .dev-controls h6 {
                color: white;
                font-weight: 700;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .dev-controls .btn {
                margin-right: 10px;
                margin-bottom: 10px;
            }

            .dev-note {
                background: rgba(245, 158, 11, 0.1);
                color: #92400e;
                padding: 10px;
                border-radius: 6px;
                font-size: 14px;
                margin-top: 10px;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }

                .card-body {
                    padding: 20px;
                }

                .status-display {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 10px;
                }

                .action-buttons .btn {
                    width: 100%;
                    margin-right: 0;
                }

                .table-modern th,
                .table-modern td {
                    padding: 10px 0;
                    font-size: 14px;
                }
            }

            /* Loading States */
            .btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none !important;
            }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Detail Pembayaran</h2>
                    <p class="az-dashboard-text">Informasi detail pembayaran #{{ $payment->payment_code }}</p>
                </div>
                <div>
                    <a href="{{ route('user.payments.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> {{ session('info') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i> {{ session('warning') }}
                </div>
            @endif

            <!-- Status Timeline -->
            <div class="card custom-card mb-4">
                <div class="custom-card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history mr-2"></i>Timeline Pembayaran
                    </h5>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <div class="timeline">
                        <!-- Payment Created -->
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Pembayaran Dibuat</h6>
                                <p class="timeline-text">{{ $payment->created_at->format('d M Y, H:i') }}</p>
                                <small class="text-muted">Kode: {{ $payment->payment_code }}</small>
                            </div>
                        </div>

                        @if ($payment->status === 'paid')
                            <!-- Payment Success -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Pembayaran Berhasil</h6>
                                    <p class="timeline-text">{{ $payment->verified_at ? $payment->verified_at->format('d M Y, H:i') : 'Otomatis' }}</p>
                                    <small class="text-muted">Konfirmasi otomatis dari Midtrans</small>
                                </div>
                            </div>

                            <!-- Booking Confirmed -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Booking Dikonfirmasi</h6>
                                    <p class="timeline-text">{{ $payment->booking->updated_at->format('d M Y, H:i') }}</p>
                                    <small class="text-muted">Status booking: {{ ucfirst($payment->booking->status) }}</small>
                                </div>
                            </div>

                        @elseif(in_array($payment->status, ['cancelled', 'expired']))
                            <!-- Payment Failed/Cancelled -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        {{ $payment->status === 'cancelled' ? 'Pembayaran Dibatalkan' : 'Pembayaran Kedaluwarsa' }}
                                    </h6>
                                    <p class="timeline-text">{{ $payment->updated_at->format('d M Y, H:i') }}</p>
                                    @if ($payment->notes)
                                        <small class="text-muted">Catatan: {{ $payment->notes }}</small>
                                    @endif
                                </div>
                            </div>

                        @else
                            <!-- Payment Pending -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Menunggu Pembayaran</h6>
                                    <p class="timeline-text">Status saat ini</p>
                                    <small class="text-muted">Silakan selesaikan pembayaran melalui Midtrans</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fa fa-credit-card"></i>
                                Informasi Pembayaran
                            </h5>

                            <!-- Status Display -->
                            <div class="status-display">
                                <span class="status-label">Status Pembayaran</span>
                                @if ($payment->status == 'pending')
                                    <span class="status-badge badge-warning">
                                        <i class="fa fa-clock"></i> Menunggu Pembayaran
                                    </span>
                                @elseif($payment->status == 'paid')
                                    <span class="status-badge badge-success">
                                        <i class="fa fa-check-circle"></i> Dibayar
                                    </span>
                                @elseif($payment->status == 'expired')
                                    <span class="status-badge badge-danger">
                                        <i class="fa fa-clock"></i> Kedaluwarsa
                                    </span>
                                @elseif($payment->status == 'cancelled')
                                    <span class="status-badge badge-secondary">
                                        <i class="fa fa-times-circle"></i> Dibatalkan
                                    </span>
                                @endif
                            </div>

                            <!-- Payment Information Table -->
                            <table class="table table-modern">
                                <tr>
                                    <th width="40%">Kode Pembayaran</th>
                                    <td><strong>{{ $payment->payment_code }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Diajukan</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td class="font-weight-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Pembayaran</th>
                                    <td>
                                        <span class="badge badge-info">Sewa Bulanan</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>
                                        <i class="fa fa-credit-card"></i> Midtrans
                                    </td>
                                </tr>
                            </table>

                            <!-- Midtrans Specific Information -->
                            <div class="mt-4">
                                <div class="section-header">
                                    <i class="fas fa-credit-card"></i> Detail Pembayaran Midtrans
                                </div>
                                <table class="table table-modern mt-3">
                                    <tr>
                                        <th width="40%">Order ID</th>
                                        <td>{{ $payment->midtrans_order_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <td>{{ $payment->midtrans_transaction_id ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status Transaksi</th>
                                        <td>
                                            @if ($payment->midtrans_transaction_status)
                                                <span class="badge
                                                @if ($payment->midtrans_transaction_status === 'settlement') badge-success
                                                @elseif($payment->midtrans_transaction_status === 'pending') badge-warning
                                                @elseif($payment->midtrans_transaction_status === 'deny') badge-danger
                                                @elseif($payment->midtrans_transaction_status === 'cancel') badge-secondary
                                                @elseif($payment->midtrans_transaction_status === 'expire') badge-danger
                                                @else badge-info @endif">
                                                    {{ ucfirst($payment->midtrans_transaction_status) }}
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">Belum ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($payment->midtrans_payment_type)
                                        <tr>
                                            <th>Tipe Pembayaran</th>
                                            <td>
                                                <span class="badge badge-info">{{ strtoupper($payment->midtrans_payment_type) }}</span>
                                            </td>
                                        </tr>
                                    @endif
                                </table>

                                @if ($payment->midtrans_response && isset($payment->midtrans_response['simulated']))
                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-flask mr-2"></i>
                                        <strong>Simulasi Development:</strong> Pembayaran ini diproses melalui simulasi untuk keperluan testing dan demo.
                                    </div>
                                @endif
                            </div>

                            @if ($payment->notes)
                                <div class="mt-4">
                                    <div class="section-header">
                                        <i class="fa fa-sticky-note"></i> Catatan
                                    </div>
                                    <div class="mt-3">
                                        <p class="mb-0">{{ $payment->notes }}</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                @if ($payment->status == 'pending')
                                    <a href="{{ route('user.payments.midtrans.pay', $payment->id) }}" class="btn btn-primary">
                                        <i class="fas fa-credit-card mr-2"></i>Lanjutkan Pembayaran
                                    </a>
                                @endif

                                @php
                                    // Check if payment can be retried (dalam 24 jam dan status expired/cancelled)
                                    $canRetry = in_array($payment->status, ['expired', 'cancelled', 'pending']) &&
                                               $payment->created_at->diffInHours(now()) < 24;
                                @endphp

                                @if ($canRetry && in_array($payment->status, ['expired', 'cancelled']))

                                 <form action="{{ route('user.payments.retry', $payment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="fas fa-redo mr-2"></i>Bayar Ulang
                                                </button>
                                            </form>

                                @endif

                                @if ($payment->status === 'paid' && $payment->midtrans_response)
                                    <a href="{{ route('user.payments.download-receipt', $payment->id) }}" class="btn btn-success">
                                        <i class="fa fa-download"></i> Unduh Kuitansi
                                    </a>
                                @endif

                                <a href="{{ route('user.payments.invoice', $payment->booking->id) }}" class="btn btn-info">
                                    <i class="fa fa-file-invoice"></i> Lihat Invoice
                                </a>
                            </div>

                            <!-- Development Controls (Only in Local Environment) -->
                            @if (app()->environment('local') && $payment->payment_method === 'midtrans' && $payment->status === 'pending')
                                <div class="dev-controls">
                                    <h6>
                                        <i class="fas fa-flask"></i>
                                        Development Controls
                                    </h6>
                                    <a href="{{ route('user.payments.simulate.success', $payment->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-check-circle mr-2"></i>Simulasi Sukses
                                    </a>
                                    <a href="{{ route('user.payments.simulate.failure', $payment->id) }}" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times-circle mr-2"></i>Simulasi Gagal
                                    </a>
                                    <div class="dev-note">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        <strong>Note:</strong> Tombol simulasi hanya tersedia di environment local untuk testing purposes.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Booking Details -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fa fa-home"></i>
                                Detail Pemesanan
                            </h5>

                            <table class="table table-modern">
                                <tr>
                                    <th width="40%">Properti</th>
                                    <td><strong>{{ $payment->booking->property->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Kode Booking</th>
                                    <td><strong>{{ $payment->booking->booking_code }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Periode Sewa</th>
                                    <td>
                                        {{ \Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Durasi</th>
                                    <td>{{ $payment->booking->duration_months }} bulan</td>
                                </tr>
                                <tr>
                                    <th>Total Harga Sewa</th>
                                    <td class="font-weight-bold">Rp {{ number_format($payment->booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Status Booking</th>
                                    <td>
                                        @if ($payment->booking->status == 'pending')
                                            <span class="badge badge-warning">
                                                <i class="fa fa-clock"></i> Menunggu Konfirmasi
                                            </span>
                                        @elseif($payment->booking->status == 'confirmed')
                                            <span class="badge badge-success">
                                                <i class="fa fa-check-circle"></i> Dikonfirmasi
                                            </span>
                                        @elseif($payment->booking->status == 'cancelled')
                                            <span class="badge badge-danger">
                                                <i class="fa fa-times-circle"></i> Dibatalkan
                                            </span>
                                        @elseif($payment->booking->status == 'completed')
                                            <span class="badge badge-info">
                                                <i class="fa fa-flag-checkered"></i> Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <!-- Payment Timeline Info -->
                            @if (in_array($payment->status, ['expired', 'cancelled']) && $payment->created_at->diffInHours(now()) < 24)
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Informasi:</strong> Anda masih dapat melakukan pembayaran ulang dalam
{{ floor( (24*3600 - $payment->created_at->diffInSeconds(now())) / 3600 ) }} jam lagi

                                </div>
                            @elseif (in_array($payment->status, ['expired', 'cancelled']) && $payment->created_at->diffInHours(now()) >= 24)
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    <strong>Informasi:</strong> Periode pembayaran telah berakhir. Booking dan properti telah dikembalikan ke status tersedia.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Status Card -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-info-circle"></i>
                                Status Pembayaran
                            </h5>

                            @if ($payment->status === 'pending')
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-clock mr-2"></i>Menunggu Pembayaran</h6>
                                    <p class="mb-2">Silakan selesaikan pembayaran melalui Midtrans untuk mengkonfirmasi booking Anda.</p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Batas waktu: {{ $payment->created_at->addHours(24)->format('d M Y, H:i') }}
                                    </small>
                                </div>

                            @elseif ($payment->status === 'paid')
                                <div class="alert alert-success">
                                    <h6><i class="fas fa-check-circle mr-2"></i>Pembayaran Berhasil</h6>
                                    <p class="mb-2">Pembayaran Anda telah berhasil diproses melalui Midtrans.</p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Dikonfirmasi pada: {{ $payment->verified_at ? $payment->verified_at->format('d M Y, H:i') : '-' }}
                                    </small>
                                </div>

                            @elseif ($payment->status === 'expired')
                                <div class="alert alert-danger">
                                <div class="alert alert-danger">
                                    <h6><i class="fas fa-clock mr-2"></i>Pembayaran Kedaluwarsa</h6>
                                    <p class="mb-2">Waktu pembayaran telah habis.
                                        @if ($payment->created_at->diffInHours(now()) < 24)
                                            Anda masih dapat melakukan pembayaran ulang.
                                        @else
                                            Booking telah dibatalkan otomatis.
                                        @endif
                                    </p>
                                    @if ($payment->created_at->diffInHours(now()) < 24)
                                        <small class="text-muted">
                                            <i class="fas fa-calendar mr-1"></i>
                                            Batas retry: {{ $payment->created_at->addHours(24)->format('d M Y, H:i') }}
                                        </small>
                                    @endif
                                </div>

                            @elseif ($payment->status === 'cancelled')
                                <div class="alert alert-secondary">
                                <div class="alert alert-secondary">
                                    <h6><i class="fas fa-times-circle mr-2"></i>Pembayaran Dibatalkan</h6>
                                    <p class="mb-2">Pembayaran telah dibatalkan.
                                        @if ($payment->created_at->diffInHours(now()) < 24)
                                            Anda masih dapat melakukan pembayaran ulang.
                                        @else
                                            Booking telah dibatalkan otomatis.
                                        @endif
                                    </p>
                                    @if ($payment->created_at->diffInHours(now()) < 24)
                                        <small class="text-muted">
                                            <i class="fas fa-calendar mr-1"></i>
                                            Batas retry: {{ $payment->created_at->addHours(24)->format('d M Y, H:i') }}
                                        </small>
                                    @endif
                                </div>
                            @endif

                            <!-- Auto-refresh for pending payments -->
                            @if ($payment->status === 'pending')
                                <div class="mt-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="checkPaymentStatus()">
                                        <i class="fas fa-sync-alt mr-2"></i>Refresh Status
                                    </button>
                                    <small class="text-muted ml-2">Status akan diperbarui otomatis</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal untuk Detail Transaksi Midtrans -->
            @if ($payment->midtrans_response)
                <div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-labelledby="transactionDetailModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="transactionDetailModalLabel">
                                    <i class="fas fa-receipt mr-2"></i>Detail Transaksi Midtrans
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        @foreach ($payment->midtrans_response as $key => $value)
                                            @if (!in_array($key, ['snap_token', 'redirect_url']))
                                                <tr>
                                                    <th style="width: 30%; background-color: #f8f9fa;">
                                                        {{ ucwords(str_replace('_', ' ', $key)) }}
                                                    </th>
                                                    <td>
                                                        @if (is_array($value))
                                                            <pre style="font-size: 0.8rem; margin: 0;">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            // Auto-refresh payment status untuk pending payments
            @if ($payment->status === 'pending')
                let refreshInterval;

                function startAutoRefresh() {
                    refreshInterval = setInterval(checkPaymentStatus, 30000); // Check setiap 30 detik
                }

                function stopAutoRefresh() {
                    if (refreshInterval) {
                        clearInterval(refreshInterval);
                    }
                }

                // Start auto-refresh when page loads
                document.addEventListener('DOMContentLoaded', function() {
                    startAutoRefresh();
                });

                // Stop auto-refresh when user leaves the page
                window.addEventListener('beforeunload', function() {
                    stopAutoRefresh();
                });
            @endif

            function checkPaymentStatus() {
                fetch(`{{ route('user.payments.check-status', $payment->id) }}`)
                    .then(response => response.json())
                    .then(data => {
                        // Jika status berubah dari pending, refresh halaman
                        if (data.status !== 'pending' && '{{ $payment->status }}' === 'pending') {
                            location.reload();
                        }
                    })
                    .catch(error => {
                        console.error('Error checking payment status:', error);
                    });
            }

            // Show transaction detail modal if button exists
            @if ($payment->midtrans_response)
                function showTransactionDetail() {
                    const modal = new bootstrap.Modal(document.getElementById('transactionDetailModal'));
                    modal.show();
                }
            @endif
        </script>
    @endpush
</x-app-layout>
