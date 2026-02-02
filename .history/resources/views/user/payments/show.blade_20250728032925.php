<x-app-layout title="Detail Pembayaran">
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
                --info-color: #3b82f6;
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

            /* Payment Proof Image */
            .proof-image {
                border-radius: 12px;
                box-shadow: 0 4px 20px var(--shadow-light);
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .proof-image:hover {
                transform: scale(1.02);
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.15);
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

            /* Verification Info */
            .verification-info {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                border-radius: 12px;
                padding: 20px;
                margin-top: 20px;
                border-left: 4px solid var(--success-color);
            }

            .verification-info h6 {
                color: #064e3b;
                font-weight: 700;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
                gap: 8px;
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

                .proof-image {
                    max-width: 100%;
                    height: auto;
                }
            }

            /* Loading States */
            .btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none !important;
            }

            /* Image Modal Styles */
            .image-modal {
                display: none;
                position: fixed;
                z-index: 9999;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.8);
                cursor: pointer;
            }

            .image-modal img {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                max-width: 90%;
                max-height: 90%;
                border-radius: 8px;
            }

            .close-modal {
                position: absolute;
                top: 20px;
                right: 30px;
                color: white;
                font-size: 40px;
                font-weight: bold;
                cursor: pointer;
                z-index: 10000;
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
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> {{ session('info') }}
                </div>
            @endif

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
                                @if($payment->status == 'pending')
                                    <span class="status-badge badge-warning">
                                        <i class="fa fa-clock"></i> Menunggu Verifikasi
                                    </span>
                                @elseif($payment->status == 'verified')
                                    <span class="status-badge badge-success">
                                        <i class="fa fa-check-circle"></i> Terverifikasi
                                    </span>
                                @elseif($payment->status == 'rejected')
                                    <span class="status-badge badge-danger">
                                        <i class="fa fa-times-circle"></i> Ditolak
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
                                        @if($payment->payment_type == 'deposit')
                                            <span class="badge badge-primary">Deposit</span>
                                        @elseif($payment->payment_type == 'monthly_rent')
                                            <span class="badge badge-info">Sewa Bulanan</span>
                                        @elseif($payment->payment_type == 'additional_fees')
                                            <span class="badge badge-secondary">Biaya Tambahan</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>
                                        <i class="fa fa-{{ $payment->payment_method == 'bank_transfer' ? 'university' : 'money-bill' }}"></i>
                                        {{ $payment->payment_method == 'bank_transfer' ? 'Transfer Bank' : 'Tunai' }}
                                    </td>
                                </tr>
                            </table>

                            @if($payment->payment_method == 'bank_transfer')
                                <!-- Bank Information -->
                                <div class="mt-4">
                                    <div class="section-header">
                                        <i class="fa fa-user"></i> Informasi Rekening Pengirim
                                    </div>
                                    <table class="table table-modern mt-3">
                                        <tr>
                                            <th width="40%">Nama Bank</th>
                                            <td>{{ $payment->bank_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Rekening</th>
                                            <td><strong>{{ $payment->account_number }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Atas Nama</th>
                                            <td>{{ $payment->account_name }}</td>
                                        </tr>
                                    </table>
                                </div>

                                @if($payment->paymentAccount)
                                    <div class="mt-4">
                                        <div class="section-header">
                                            <i class="fa fa-building"></i> Informasi Rekening Tujuan
                                        </div>
                                        <table class="table table-modern mt-3">
                                            <tr>
                                                <th width="40%">Nama Bank</th>
                                                <td>{{ $payment->paymentAccount->bank_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Nomor Rekening</th>
                                                <td><strong>{{ $payment->paymentAccount->account_number }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Atas Nama</th>
                                                <td>{{ $payment->paymentAccount->account_name }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                @endif
                            @endif

                            @if($payment->notes)
                                <div class="mt-4">
                                    <div class="section-header">
                                        <i class="fa fa-sticky-note"></i> Catatan
                                    </div>
                                    <div class="mt-3">
                                        <p class="mb-0">{{ $payment->notes }}</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Verification Information -->
                            @if($payment->status == 'verified')
                                <div class="verification-info">
                                    <h6>
                                        <i class="fa fa-check-circle"></i>
                                        Informasi Verifikasi
                                    </h6>
                                    <table class="table table-sm mb-0">
                                        <tr>
                                            <th width="40%">Diverifikasi Oleh</th>
                                            <td><strong>{{ $payment->verifier->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Verifikasi</th>
                                            <td>{{ \Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                @if($payment->status == 'pending')
                                    <a href="{{ route('user.payments.edit', $payment->id) }}" class="btn btn-info">
                                        <i class="fa fa-edit"></i> Edit Pembayaran
                                    </a>
                                    <form action="{{ route('user.payments.destroy', $payment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pembayaran ini? Uang yang sudah di transfer tidak dapat dikembalikan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa fa-trash"></i> Batalkan Pembayaran
                                        </button>
                                    </form>
                                @endif

                                @if($payment->status == 'verified')
                                    <a href="{{ route('user.payments.download-receipt', $payment->id) }}" class="btn btn-success">
                                        <i class="fa fa-download"></i> Unduh Kuitansi
                                    </a>
                                @endif

                                <a href="{{ route('user.payments.invoice', $payment->booking->id) }}" class="btn btn-primary">
                                    <i class="fa fa-file-invoice"></i> Lihat Invoice
                                </a>
                            </div>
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
                                        @if($payment->booking->status == 'pending')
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
                        </div>
                    </div>

                    <!-- Payment Proof -->
                    @if($payment->payment_method == 'bank_transfer' && $payment->proof_of_payment)
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fa fa-image"></i>
                                    Bukti Pembayaran
                                </h5>
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $payment->proof_of_payment) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="img-fluid proof-image" 
                                         style="max-height: 400px; cursor: pointer;"
                                         onclick="openImageModal(this.src)">
                                    <p class="text-muted mt-2 mb-0">
                                        <small><i class="fa fa-info-circle"></i> Klik gambar untuk memperbesar</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="image-modal" onclick="closeImageModal()">
        <span class="close-modal">&times;</span>
        <img id="modalImage" src="" alt="Bukti Pembayaran">
    </div>

    @section('js')
        <script>
            function openImageModal(src) {
                document.getElementById('modalImage').src = src;
                document.getElementById('imageModal').style.display = 'block';
                document.body.style.overflow = 'hidden';
            }

            function closeImageModal() {
                document.getElementById('imageModal').style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            // Close modal with ESC key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeImageModal();
                }
            });
        </script>
    @endsection
</x-app-layout>