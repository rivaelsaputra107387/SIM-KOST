<x-app-layout title="Tagihan">
    @section('css')
        <style>
            :root {
                --primary-dark: #071658;
                --primary-gold: #ffb603;
                --gold-hover: #e6a302;
                --light-bg: #f8f9fc;
                --text-dark: #071658;
                --text-muted: #6c757d;
                --border-light: rgba(7, 22, 88, 0.1);
                --shadow-light: rgba(7, 22, 88, 0.08);
                --success-color: #10b981;
                --warning-color: #f59e0b;
                --danger-color: #ef4444;
            }

            /* Invoice Header */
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

            .az-content-header-right {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            /* Invoice Card */
            .card-dashboard-five {
                border: none;
                border-radius: 16px;
                box-shadow: 0 8px 32px var(--shadow-light);
                overflow: hidden;
            }

            .card-header {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-bottom: 2px solid var(--border-light);
                padding: 25px;
            }

            .card-title {
                color: var(--text-dark);
                font-weight: 700;
                font-size: 20px;
                margin-bottom: 0;
            }

            /* Invoice Details */
            .invoice-info {
                background: white;
                padding: 25px;
                border-radius: 12px;
                margin-bottom: 20px;
                border: 1px solid var(--border-light);
            }

            .invoice-section-title {
                color: var(--text-dark);
                font-weight: 700;
                font-size: 16px;
                margin-bottom: 15px;
                padding-bottom: 8px;
                border-bottom: 2px solid var(--primary-gold);
                display: inline-block;
            }

            .invoice-detail {
                margin-bottom: 8px;
                color: var(--text-dark);
                font-size: 14px;
                line-height: 1.5;
            }

            .invoice-detail strong {
                color: var(--text-dark);
                font-weight: 600;
            }

            /* Status Badges */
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

            /* Tables */
            .table-modern {
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 16px var(--shadow-light);
                margin-bottom: 0;
            }

            .table-modern thead th {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                color: white;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 0.5px;
                padding: 18px 15px;
                border: none;
            }

            .table-modern tbody td {
                padding: 15px;
                border-bottom: 1px solid var(--border-light);
                vertical-align: middle;
                font-size: 14px;
            }

            .table-modern tbody tr:hover {
                background-color: rgba(255, 182, 3, 0.05);
            }

            .table-modern tfoot th {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                color: var(--text-dark);
                font-weight: 700;
                padding: 18px 15px;
                border: none;
                font-size: 14px;
            }

            .table-modern tfoot tr:last-child th {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                color: var(--primary-dark);
                font-size: 16px;
            }

            /* Payment History Card */
            .payment-history-card {
                background: white;
                border-radius: 16px;
                box-shadow: 0 4px 20px var(--shadow-light);
                margin-top: 30px;
                overflow: hidden;
            }

            .payment-history-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                color: white;
                padding: 20px 25px;
            }

            .payment-history-title {
                color: white;
                font-weight: 700;
                font-size: 18px;
                margin-bottom: 0;
            }

            /* Payment Instructions */
            .payment-instructions {
                background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                border-radius: 16px;
                padding: 25px;
                margin-top: 30px;
                border-left: 4px solid var(--primary-gold);
            }

            .payment-instructions h6 {
                color: var(--text-dark);
                font-weight: 700;
                margin-bottom: 15px;
                font-size: 18px;
            }

            .payment-instructions p {
                color: var(--text-dark);
                margin-bottom: 20px;
                line-height: 1.6;
            }

            /* Account Table */
            .account-table {
                background: white;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 12px rgba(245, 158, 11, 0.15);
            }

            .account-table thead th {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                color: var(--primary-dark);
                font-weight: 600;
                padding: 15px;
                border: none;
            }

            .account-table tbody td {
                padding: 15px;
                border-bottom: 1px solid rgba(245, 158, 11, 0.1);
                font-weight: 500;
            }

            .account-table tbody tr:last-child td {
                border-bottom: none;
            }

            /* Buttons */
            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
                transition: all 0.3s ease;
                box-shadow: 0 2px 8px rgba(255, 182, 3, 0.3);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--gold-hover) 0%, #cc8f02 100%);
                transform: translateY(-1px);
                box-shadow: 0 4px 16px rgba(255, 182, 3, 0.4);
                color: var(--primary-dark);
            }

            .btn-info {
                background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
                border-color: #0ea5e9;
                color: white;
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
                transition: all 0.3s ease;
            }

            .btn-info:hover {
                background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
                border-color: #6b7280;
                color: white;
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
                transition: all 0.3s ease;
            }

            .btn-secondary:hover {
                background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
                transform: translateY(-1px);
                color: white;
            }

            .btn-sm {
                padding: 6px 12px;
                font-size: 12px;
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 40px 20px;
                color: var(--text-muted);
            }

            .empty-state i {
                font-size: 48px;
                margin-bottom: 15px;
                color: var(--primary-gold);
            }

            /* Notes Section */
            .notes-section {
                background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                border-radius: 12px;
                padding: 20px;
                margin-top: 30px;
                border-left: 4px solid #3b82f6;
            }

            .notes-section h6 {
                color: var(--text-dark);
                font-weight: 700;
                margin-bottom: 10px;
            }

            .notes-section p {
                color: var(--text-dark);
                margin-bottom: 0;
                line-height: 1.6;
            }

            /* Alert Styles */
            .alert-warning {
                background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                border: 1px solid var(--warning-color);
                border-radius: 12px;
                color: #92400e;
                padding: 15px 20px;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                }

                .az-content-header-right {
                    width: 100%;
                    justify-content: flex-start;
                }

                .card-header .row {
                    flex-direction: column;
                    gap: 15px;
                }

                .card-header .col-md-6:last-child {
                    text-align: left !important;
                }

                .table-responsive {
                    border-radius: 12px;
                    overflow: auto;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }
            }

            /* Print Styles */
            @media print {
                body * {
                    visibility: hidden;
                }

                #printableArea,
                #printableArea * {
                    visibility: visible;
                }

                #printableArea {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 100%;
                }

                .az-content-header-right,
                .btn,
                .no-print {
                    display: none !important;
                }

                .card-dashboard-five {
                    box-shadow: none;
                    border: 1px solid #ddd;
                }

                .table-modern {
                    box-shadow: none;
                }

                .payment-history-card,
                .payment-instructions,
                .notes-section {
                    box-shadow: none;
                    border: 1px solid #ddd;
                }
            }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Tagihan</h2>
                    <p class="az-dashboard-text">Detail tagihan untuk pemesanan #{{ $booking->booking_code }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.payments.download-pdf', $booking->id) }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-download"></i> Unduh PDF
                    </a>
                    <button class="btn btn-info btn-sm" onclick="window.print()">
                        <i class="fa fa-print"></i> Cetak
                    </button>
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card card-dashboard-five" id="printableArea">
                        <!-- Invoice Header -->
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6 class="card-title">TAGIHAN #{{ $booking->invoice->invoice_number }}</h6>
                                </div>
                                <div class="col-md-6 text-md-right text-left">
                                    <div class="invoice-detail">
                                        <strong>Tanggal Terbit:</strong>
                                        {{ date('d M Y', strtotime($booking->invoice->issue_date)) }}
                                    </div>
                                    <div class="invoice-detail mt-2">
                                        <strong>Status:</strong>
                                        @if ($booking->invoice->status == 'paid')
                                            <span class="status-badge badge-success">LUNAS</span>
                                        @elseif($booking->invoice->status == 'partially_paid')
                                            <span class="status-badge badge-warning">SEBAGIAN LUNAS</span>
                                        @else
                                            <span class="status-badge badge-danger">BELUM LUNAS</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Billing Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="invoice-info">
                                        <h6 class="invoice-section-title">Detail Properti</h6>
                                        <div class="invoice-detail"><strong>Nama:</strong>
                                            {{ $booking->property->name }}</div>
                                        <div class="invoice-detail"><strong>Alamat:</strong>
                                            {{ $booking->property->address }}</div>
                                        <div class="invoice-detail"><strong>Kota:</strong>
                                            {{ $booking->property->city }}, {{ $booking->property->province }}
                                            {{ $booking->property->postal_code }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="invoice-info">
                                        <h6 class="invoice-section-title">Ditagihkan Kepada</h6>
                                        <div class="invoice-detail"><strong>Nama:</strong> {{ Auth::user()->name }}
                                        </div>
                                        <div class="invoice-detail"><strong>Email:</strong> {{ Auth::user()->email }}
                                        </div>
                                        @if (Auth::user()->profile)
                                            <div class="invoice-detail"><strong>Telepon:</strong>
                                                {{ Auth::user()->profile->phone_number ?? 'Tidak tersedia' }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Invoice Items -->
                            <div class="table-responsive mt-4">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <th class="text-right">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <strong>Sewa Bulanan</strong><br>
                                                <small class="text-muted">{{ $booking->duration_months }} bulan × Rp
                                                    {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</small>
                                            </td>
                                            <td class="text-right">Rp
                                                {{ number_format($booking->property->monthly_price * $booking->duration_months, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @if ($booking->deposit_amount > 0)
                                            <tr>
                                                <td>
                                                    <strong>Deposit Keamanan</strong><br>
                                                    <small class="text-muted">Deposit yang dapat dikembalikan</small>
                                                </td>
                                                <td class="text-right">Rp
                                                    {{ number_format($booking->deposit_amount, 0, ',', '.') }}</td>
                                            </tr>
                                        @endif
                                        @if ($booking->property->additional_fees > 0)
                                            <tr>
                                                <td>
                                                    <strong>Biaya Tambahan</strong><br>
                                                    <small class="text-muted">Biaya administrasi dan lainnya</small>
                                                </td>
                                                <td class="text-right">Rp
                                                    {{ number_format($booking->property->additional_fees, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Subtotal</th>
                                            <th class="text-right">Rp
                                                {{ number_format($booking->invoice->total_amount, 0, ',', '.') }}</th>
                                        </tr>
                                        <tr>
                                            <th>Jumlah Terbayar</th>
                                            <th class="text-right">Rp
                                                {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}</th>
                                        </tr>
                                        <tr>
                                            <th>Sisa Tagihan</th>
                                            <th class="text-right">Rp
                                                {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <!-- Payment History -->
                            <div class="payment-history-card">
                                <div class="payment-history-header">
                                    <h6 class="payment-history-title">
                                        <i class="fa fa-history"></i> Riwayat Pembayaran
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if ($booking->payments->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-modern">
                                                <thead>
                                                    <tr>
                                                        <th>Kode Pembayaran</th>
                                                        <th>Tanggal</th>
                                                        <th>Jumlah</th>
                                                        <th>Jenis</th>
                                                        <th>Metode</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($booking->payments as $payment)
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $payment->payment_code }}</strong>
                                                                @if ($payment->payment_method === 'midtrans' && $payment->midtrans_order_id)
                                                                    <br><small
                                                                        class="text-muted">{{ $payment->midtrans_order_id }}</small>
                                                                @endif
                                                            </td>
                                                            <td>{{ date('d M Y', strtotime($payment->payment_date)) }}
                                                            </td>
                                                            <td><strong>Rp
                                                                    {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-info">
                                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if ($payment->payment_method === 'midtrans')
                                                                    <i class="fa fa-credit-card"></i>
                                                                    <strong>Midtrans</strong>
                                                                    @if ($payment->midtrans_payment_type)
                                                                        <br><small
                                                                            class="text-muted">{{ strtoupper($payment->midtrans_payment_type) }}</small>
                                                                    @endif
                                                                @elseif($payment->payment_method === 'bank_transfer')
                                                                    <i class="fa fa-university"></i> <strong>Transfer
                                                                        Bank</strong>
                                                                    @if ($payment->paymentAccount)
                                                                        <br><small
                                                                            class="text-muted">{{ $payment->paymentAccount->bank_name }}
                                                                            -
                                                                            {{ $payment->paymentAccount->account_number }}</small>
                                                                    @endif
                                                                @else
                                                                    <i class="fa fa-money-bill"></i>
                                                                    <strong>Tunai</strong>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($payment->status == 'verified')
                                                                    <span
                                                                        class="status-badge badge-success">Terverifikasi</span>
                                                                @elseif($payment->status == 'paid')
                                                                    <span
                                                                        class="status-badge badge-success">Dibayar</span>
                                                                @elseif($payment->status == 'pending')
                                                                    <span
                                                                        class="status-badge badge-warning">Menunggu</span>
                                                                @elseif($payment->status == 'rejected')
                                                                    <span
                                                                        class="status-badge badge-danger">Ditolak</span>
                                                                @elseif($payment->status == 'cancelled')
                                                                    <span
                                                                        class="status-badge badge-secondary">Dibatalkan</span>
                                                                @endif

                                                                @if ($payment->payment_method === 'midtrans' && $payment->midtrans_transaction_status)
                                                                    <br>
                                                                    <small
                                                                        class="badge
                                                                @if ($payment->midtrans_transaction_status === 'settlement') badge-success
                                                                @elseif($payment->midtrans_transaction_status === 'pending') badge-warning
                                                                @elseif($payment->midtrans_transaction_status === 'deny') badge-danger
                                                                @elseif($payment->midtrans_transaction_status === 'cancel') badge-secondary
                                                                @elseif($payment->midtrans_transaction_status === 'expire') badge-dark
                                                                @else badge-info @endif">
                                                                        {{ ucfirst($payment->midtrans_transaction_status) }}
                                                                    </small>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class="btn-group-vertical btn-group-sm">
                                                                    <a href="{{ route('user.payments.show', $payment->id) }}"
                                                                        class="btn btn-primary btn-sm">
                                                                        <i class="fa fa-eye"></i> Lihat
                                                                    </a>
                                                                    @if ($payment->status == 'verified' || $payment->status == 'paid')
                                                                        <a href="{{ route('user.payments.download-receipt', $payment->id) }}"
                                                                            class="btn btn-info btn-sm">
                                                                            <i class="fa fa-download"></i> Kwitansi
                                                                        </a>
                                                                    @endif
                                                                    @if ($payment->payment_method === 'midtrans' && $payment->status === 'pending')
                                                                        <a href="{{ route('user.payments.midtrans.pay', $payment->id) }}"
                                                                            class="btn btn-success btn-sm">
                                                                            <i class="fa fa-credit-card"></i> Bayar
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="empty-state">
                                            <i class="fa fa-credit-card"></i>
                                            <h6>Belum Ada Pembayaran</h6>
                                            <p class="text-muted">Tidak ada catatan pembayaran ditemukan untuk tagihan
                                                ini.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Instructions -->
                            @if ($booking->invoice->status != 'paid')
                                <div class="payment-instructions">
                                    <h6><i class="fa fa-info-circle"></i> Petunjuk Pembayaran</h6>
                                    <p>Untuk melakukan pembayaran, Anda dapat memilih salah satu metode berikut:</p>

                                    <!-- Midtrans Payment Option -->
                                    <div class="payment-method-section mb-4">
                                        <h6><i class="fa fa-credit-card"></i> Pembayaran Online (Midtrans)</h6>
                                        <p class="text-muted">Bayar langsung menggunakan kartu kredit, e-wallet, atau
                                            virtual account melalui Midtrans.</p>
                                        <div class="alert alert-info">
                                            <i class="fa fa-shield-alt"></i> <strong>Keamanan Terjamin:</strong>
                                            Pembayaran diproses melalui gateway pembayaran yang aman dan terpercaya.
                                        </div>
                                    </div>

                                    <!-- Bank Transfer Option -->
                                    <div class="payment-method-section">
                                        <h6><i class="fa fa-university"></i> Transfer Bank Manual</h6>
                                        <p class="text-muted">Transfer manual ke rekening di bawah ini, kemudian
                                            konfirmasi pembayaran melalui sistem kami.</p>

                                        @php
                                            $paymentAccounts = \App\Models\PaymentAccount::where(
                                                'is_active',
                                                true,
                                            )->get();
                                        @endphp

                                        @if ($paymentAccounts->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table account-table">
                                                    <thead>
                                                        <tr>
                                                            <th><i class="fa fa-university"></i> Nama Bank</th>
                                                            <th><i class="fa fa-credit-card"></i> Nomor Rekening</th>
                                                            <th><i class="fa fa-user"></i> Pemilik Rekening</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($paymentAccounts as $account)
                                                            <tr>
                                                                <td><strong>{{ $account->bank_name }}</strong></td>
                                                                <td><strong>{{ $account->account_number }}</strong>
                                                                </td>
                                                                <td>{{ $account->account_name }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="alert alert-warning" role="alert">
                                                <i class="fa fa-exclamation-triangle"></i>
                                                <strong>Perhatian!</strong> Tidak ada rekening pembayaran yang tersedia
                                                saat ini. Silakan hubungi administrator untuk informasi lebih lanjut.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Notes -->
                            @if ($booking->invoice->notes)
                                <div class="notes-section">
                                    <h6><i class="fa fa-sticky-note"></i> Catatan Khusus</h6>
                                    <p>{{ $booking->invoice->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
