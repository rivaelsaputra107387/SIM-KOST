<x-app-layout title="Buat Pembayaran Baru">

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title mb-4">
                <div>
                    <h2 class="az-dashboard-title" style="color: #071658; font-weight: 700; font-size: 2rem;">
                        <i class="fas fa-credit-card custom-icon" style="font-size: 1.8rem;"></i>Buat Pembayaran Baru
                    </h2>
                    <p class="az-dashboard-text" style="color: #ffb603; font-weight: 600; font-size: 1.1rem;">
                        Buat pembayaran untuk booking #{{ $booking->booking_code }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn-custom-secondary">
                        <i class="fa fa-arrow-left me-2"></i> Kembali ke Detail Booking
                    </a>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    @if (session('error'))
                        <div class="alert alert-custom"
                            style="background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%); color: #721c24; border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <!-- Detail Booking Card -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-home me-2"></i>Detail Booking
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <tr>
                                        <th width="35%" style="color: #071658;"><i
                                                class="fas fa-building custom-icon"></i>Kontrakan</th>
                                        <td style="font-weight: 600;">{{ $booking->property->name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-code custom-icon"></i>Kode Booking
                                        </th>
                                        <td><span class="badge badge-custom"
                                                style="background: #ffb603; color: #071658;">{{ $booking->booking_code }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i
                                                class="fas fa-calendar-alt custom-icon"></i>Periode Sewa</th>
                                        <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} -
                                            {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-clock custom-icon"></i>Durasi Sewa
                                        </th>
                                        <td><span class="badge badge-custom"
                                                style="background: #e3f2fd; color: #071658;">{{ $booking->duration_months }}
                                                Bulan</span></td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i
                                                class="fas fa-money-bill-wave custom-icon"></i>Total Harga</th>
                                        <td style="font-weight: 700; color: #28a745; font-size: 1.1rem;">Rp
                                            {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-info-circle custom-icon"></i>Status
                                            Booking</th>
                                        <td>
                                            @if ($booking->status == 'pending')
                                                <span class="badge badge-custom status-badge-warning">Menunggu
                                                    Pembayaran</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="badge badge-custom status-badge-success">Dikonfirmasi</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="badge badge-custom status-badge-danger">Dibatalkan</span>
                                            @elseif($booking->status == 'completed')
                                                <span class="badge badge-custom status-badge-info">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Biaya Sewa Card -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>Detail Biaya Sewa
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <tr>
                                        <th width="40%" style="color: #071658;">Sewa per Bulan</th>
                                        <td style="font-weight: 600;">Rp
                                            {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;">Durasi Sewa</th>
                                        <td><span class="badge badge-custom"
                                                style="background: #e3f2fd; color: #071658;">{{ $booking->duration_months }}
                                                Bulan</span></td>
                                    </tr>
                                    <tr style="background: rgba(255, 182, 3, 0.1);">
                                        <th style="color: #071658; font-size: 1.1rem;">Total yang Harus Dibayar</th>
                                        <td style="font-weight: 700; color: #28a745; font-size: 1.2rem;">Rp
                                            {{ number_format($fixedAmount, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran Guide Card -->
                    <div class="card custom-card">
                        <div class="custom-card-header">
                            <h5 class="mb-1">
                                <i class="fas fa-credit-card me-2"></i>Pembayaran Online (Midtrans)
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <!-- Midtrans Payment Info -->
                            <div class="alert alert-custom"
                                style="background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%); color: #2e7d32; border-left: 4px solid #4caf50; margin-bottom: 20px;">
                                <h6><i class="fas fa-credit-card custom-icon"></i><strong>Metode Pembayaran
                                        Tersedia:</strong></h6>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div
                                            style="text-align: center; padding: 15px; background: white; border-radius: 8px; margin-bottom: 10px;">
                                            <i class="fas fa-credit-card"
                                                style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                            <p style="margin: 0; font-weight: 600; color: #2e7d32;">Kartu Kredit/Debit
                                            </p>
                                            <small style="color: #666;">Visa, MasterCard</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div
                                            style="text-align: center; padding: 15px; background: white; border-radius: 8px; margin-bottom: 10px;">
                                            <i class="fas fa-mobile-alt"
                                                style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                            <p style="margin: 0; font-weight: 600; color: #2e7d32;">E-Wallet</p>
                                            <small style="color: #666;">GoPay, OVO, DANA</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div
                                            style="text-align: center; padding: 15px; background: white; border-radius: 8px; margin-bottom: 10px;">
                                            <i class="fas fa-university"
                                                style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                            <p style="margin: 0; font-weight: 600; color: #2e7d32;">Virtual Account</p>
                                            <small style="color: #666;">BCA, BNI, BRI, Mandiri</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div
                                            style="text-align: center; padding: 15px; background: white; border-radius: 8px; margin-bottom: 10px;">
                                            <i class="fas fa-qrcode"
                                                style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                            <p style="margin: 0; font-weight: 600; color: #2e7d32;">QRIS</p>
                                            <small style="color: #666;">Scan & Pay</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-custom"
                                style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; border-radius: 8px; padding: 15px;">
                                <h6 style="color: #856404; margin-bottom: 10px;">
                                    <i class="fas fa-info-circle me-2"></i>Keuntungan Pembayaran Online:
                                </h6>
                                <ul style="margin: 0; padding-left: 20px; color: #856404;">
                                    <li>Pembayaran langsung diproses otomatis</li>
                                    <li>Notifikasi real-time status pembayaran</li>
                                    <li>Lebih aman dan cepat</li>
                                    <li>Tidak perlu upload bukti transfer</li>
                                    <li>Booking otomatis dikonfirmasi setelah berhasil</li>
                                </ul>
                            </div>

                            <div class="alert alert-custom alert-info-custom">
                                <h6 class="mb-3" style="color: #ffb603;">
                                    <i class="fas fa-credit-card me-2"></i>Pembayaran Penuh (Full Payment)
                                </h6>
                                <h4 style="color: #28a745; font-weight: 700; margin: 10px 0;">Rp
                                    {{ number_format($fixedAmount, 0, ',', '.') }}</h4>
                                <p class="mb-2"><small style="font-style: italic;">Sistem pembayaran kontrakan ini hanya
                                        menerima pembayaran penuh (tidak dapat dicicil).</small></p>
                                <p class="mb-0"><small style="color: #dc3545;">⚠️ Pembayaran harus diselesaikan dalam
                                        {{ setting('booking_confirmation_time', 24) }} jam setelah dibuat.</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card custom-card">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-edit me-2"></i>Form Pembayaran
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 30px; background: #fafbfc;">
                            <form action="{{ route('user.payments.store', $booking->id) }}" method="POST">
                                @csrf

                                <!-- Payment Info Alert -->
                                <div class="alert alert-custom alert-primary-custom mb-4">
                                    <h6 class="mb-3" style="color: #ffb603;">
                                        <i class="fas fa-credit-card me-2"></i>Pembayaran: Sewa Kontrakan (Full Payment)
                                    </h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="mb-1" style="opacity: 0.9;"><strong>Jumlah yang Harus
                                                    Dibayar:</strong></p>
                                            <h4 style="color: #ffb603; font-weight: 700;">Rp
                                                {{ number_format($fixedAmount, 0, ',', '.') }}</h4>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-1" style="opacity: 0.9;"><strong>Jenis Pembayaran:</strong></p>
                                            <span class="badge badge-custom"
                                                style="background: #ffb603; color: #071658; font-size: 0.9rem;">Pembayaran
                                                Penuh</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden Fields -->
                                <input type="hidden" name="amount" value="{{ $fixedAmount }}">
                                <input type="hidden" name="payment_type" value="monthly_rent">
                                <input type="hidden" name="payment_method" value="midtrans">

                                <!-- Payment Method Display (Read Only) -->
                                <div class="form-group mb-4">
                                    <label class="custom-label">
                                        <i class="fas fa-wallet custom-icon"></i> Metode Pembayaran
                                    </label>
                                    <div class="payment-method-display"
                                        style="background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%); border: 2px solid #4caf50; border-radius: 8px; padding: 20px; text-align: center;">
                                        <i class="fas fa-credit-card"
                                            style="font-size: 2rem; color: #2e7d32; margin-bottom: 10px;"></i>
                                        <h6 style="color: #2e7d32; margin: 0; font-weight: 600;">Pembayaran Online
                                            (Midtrans)</h6>
                                        <small style="color: #2e7d32; opacity: 0.8;">Aman, Cepat & Terpercaya</small>
                                    </div>
                                </div>

                                <!-- Payment Date and Notes -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="payment_date" class="custom-label">
                                            <i class="fas fa-calendar-alt custom-icon"></i>Tanggal Pembayaran
                                        </label>
                                        <input type="date"
                                            class="form-control custom-form-control @error('payment_date') is-invalid @enderror"
                                            id="payment_date" name="payment_date"
                                            value="{{ old('payment_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                                            required>
                                        @error('payment_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="notes" class="custom-label">
                                            <i class="fas fa-sticky-note custom-icon"></i>Catatan (Opsional)
                                        </label>
                                        <textarea
                                            class="form-control custom-form-control @error('notes') is-invalid @enderror"
                                            id="notes" name="notes" rows="3"
                                            placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="form-group text-center mb-4">
                                    <button type="submit" class="btn-custom-primary" id="submit_btn"
                                        style="font-size: 1.1rem; padding: 15px 40px;">
                                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang via Midtrans
                                        <br><small style="opacity: 0.9;">Rp
                                            {{ number_format($fixedAmount, 0, ',', '.') }}</small>
                                    </button>
                                </div>

                                <!-- Process Info -->
                                <div class="alert alert-custom alert-info-custom">
                                    <h6 style="color: #071658; font-weight: 600; margin-bottom: 15px;">
                                        <i class="fas fa-shield-alt custom-icon"></i>Proses Pembayaran:
                                    </h6>
                                    <div style="color: #071658; line-height: 1.6;">
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span
                                                style="background: #4caf50; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">1</span>
                                            Klik tombol "Bayar Sekarang via Midtrans"
                                        </div>
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span
                                                style="background: #4caf50; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">2</span>
                                            Pilih metode pembayaran di halaman Midtrans
                                        </div>
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span
                                                style="background: #4caf50; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">3</span>
                                            Selesaikan pembayaran sesuai instruksi
                                        </div>
                                        <div style="display: flex; align-items: center;">
                                            <span
                                                style="background: #4caf50; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">✓</span>
                                            <strong>Status booking otomatis dikonfirmasi setelah pembayaran
                                                berhasil</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Important Notice -->
                                <div class="alert alert-custom"
                                    style="background: #fff3cd; border-left: 4px solid #ffc107; color: #856404;">
                                    <h6 style="color: #856404; margin-bottom: 10px;">
                                        <i class="fas fa-exclamation-triangle me-2"></i>Penting:
                                    </h6>
                                    <ul style="margin: 0; padding-left: 20px; color: #856404;">
                                        <li><strong>Batas waktu pembayaran:
                                                {{ setting('booking_confirmation_time', 24) }} jam</strong> sejak dibuat
                                        </li>
                                        <li>Jika tidak dibayar dalam {{ setting('booking_confirmation_time', 24) }} jam,
                                            pembayaran akan otomatis dihapus</li>
                                        <li>Jika pembayaran expired/gagal dalam
                                            {{ setting('booking_confirmation_time', 24) }} jam, Anda dapat mencoba lagi
                                        </li>
                                        <li>Setelah {{ setting('booking_confirmation_time', 24) }} jam, property akan
                                            tersedia untuk disewa kembali</li>
                                    </ul>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                const fixedAmount = {{ $fixedAmount }};

                // Enhanced form validation
                $('form').on('submit', function (e) {
                    // Show loading state
                    $('#submit_btn').prop('disabled', true);
                    $('#submit_btn').html('<i class="fas fa-spinner fa-spin me-2"></i>Mengarahkan ke Midtrans...');

                    // Final confirmation before submit
                    const confirmMessage = `Anda akan diarahkan ke halaman pembayaran Midtrans untuk membayar Rp ${fixedAmount.toLocaleString('id-ID')}. \n\nPenting: Pembayaran harus diselesaikan dalam {{ setting('booking_confirmation_time', 24) }} jam!\n\nLanjutkan?`;

                    if (!confirm(confirmMessage)) {
                        e.preventDefault();
                        resetSubmitBtn();
                        return false;
                    }

                    console.log('Form validation passed, submitting to Midtrans...');
                    return true;
                });

                // Helper function
                function resetSubmitBtn() {
                    $('#submit_btn').prop('disabled', false);
                    $('#submit_btn').html('<i class="fas fa-credit-card me-2"></i>Bayar Sekarang via Midtrans<br><small style="opacity: 0.9;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</small>');
                }

                // Add smooth animations
                $('.custom-form-control').on('focus', function () {
                    $(this).css({
                        'transform': 'translateY(-1px)',
                        'box-shadow': '0 5px 15px rgba(7, 22, 88, 0.1)'
                    });
                }).on('blur', function () {
                    $(this).css({
                        'transform': 'translateY(0)',
                        'box-shadow': 'none'
                    });
                });

                // Add CSS animations
                $('<style>').prop('type', 'text/css').html(`
                        .custom-form-control:focus {
                            border-color: #ffb603 !important;
                            box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25) !important;
                        }

                        .btn-custom-primary:active {
                            transform: translateY(1px) !important;
                        }

                        .btn-custom-primary:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 8px 25px rgba(7, 22, 88, 0.3);
                        }

                        .table-custom tr:hover {
                            background: rgba(255, 182, 3, 0.05);
                        }

                        .payment-method-display {
                            transition: all 0.3s ease;
                        }

                        .payment-method-display:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.2);
                        }

                        @keyframes pulse {
                            0% {
                                box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7);
                            }
                            70% {
                                box-shadow: 0 0 0 10px rgba(76, 175, 80, 0);
                            }
                            100% {
                                box-shadow: 0 0 0 0 rgba(76, 175, 80, 0);
                            }
                        }

                        .payment-method-display {
                            animation: pulse 2s infinite;
                        }

                        /* Warning highlight for 24 hour notice */
                        .alert-custom ul li:first-child {
                            font-weight: bold;
                            color: #dc3545 !important;
                        }
                    `).appendTo('head');

                // Add countdown timer display (optional visual enhancement)
                const paymentDate = new Date();
                const expiryDate = new Date(paymentDate.getTime() + (24 * 60 * 60 * 1000));

                // You can add a countdown timer here if needed
                console.log('Payment will expire at:', expiryDate.toLocaleString('id-ID'));
            });
        </script>
    @endpush
</x-app-layout>