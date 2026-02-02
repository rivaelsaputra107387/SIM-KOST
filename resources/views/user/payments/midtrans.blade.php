<x-app-layout title="Pembayaran via Midtrans">

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title mb-4">
                <div>
                    <h2 class="az-dashboard-title" style="color: #071658; font-weight: 700; font-size: 2rem;">
                        <i class="fas fa-credit-card custom-icon" style="font-size: 1.8rem;"></i>Pembayaran via Midtrans
                    </h2>
                    <p class="az-dashboard-text" style="color: #ffb603; font-weight: 600; font-size: 1.1rem;">
                        Selesaikan pembayaran untuk booking #{{ $payment->booking->booking_code }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn-custom-secondary">
                        <i class="fa fa-arrow-left mr-2"></i> Kembali ke Detail Pembayaran
                    </a>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    @if (session('error'))
                        <div class="alert alert-custom"
                            style="background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%); color: #721c24; border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-custom"
                            style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border-left: 4px solid #28a745;">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-custom"
                            style="background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%); color: #e65100; border-left: 4px solid #ff9800;">
                            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-7">
                    <!-- Detail Pembayaran Card -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt mr-2"></i>Detail Pembayaran
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <tr>
                                        <th width="40%" style="color: #071658;"><i
                                                class="fas fa-code custom-icon"></i>Kode Pembayaran</th>
                                        <td><span class="badge badge-custom"
                                                style="background: #ffb603; color: #071658;">{{ $payment->payment_code }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-building custom-icon"></i>Kontrakan
                                        </th>
                                        <td style="font-weight: 600;">{{ $payment->booking->property->name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i
                                                class="fas fa-calendar-alt custom-icon"></i>Periode Sewa</th>
                                        <td>{{ \Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }}
                                            - {{ \Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i
                                                class="fas fa-money-bill-wave custom-icon"></i>Jumlah Pembayaran</th>
                                        <td style="font-weight: 700; color: #28a745; font-size: 1.2rem;">Rp
                                            {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-credit-card custom-icon"></i>Metode
                                        </th>
                                        <td><span class="badge badge-custom"
                                                style="background: #4caf50; color: white;">Midtrans Online
                                                Payment</span></td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-info-circle custom-icon"></i>Status
                                        </th>
                                        <td>
                                            @if ($payment->status == 'pending')
                                                <span class="badge badge-custom status-badge-warning">Menunggu
                                                    Pembayaran</span>
                                            @elseif($payment->status == 'paid')
                                                <span class="badge badge-custom status-badge-success">Berhasil</span>
                                            @elseif($payment->status == 'cancelled')
                                                <span class="badge badge-custom status-badge-danger">Dibatalkan</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Security Info -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-shield-alt mr-2"></i>Keamanan Pembayaran
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="alert alert-custom"
                                style="background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%); color: #2e7d32; border-left: 4px solid #4caf50;">
                                <h6><i class="fas fa-lock custom-icon"></i><strong>Pembayaran Aman</strong></h6>
                                <ul class="mb-2" style="padding-left: 20px;">
                                    <li>Data Anda dilindungi enkripsi SSL 256-bit</li>
                                    <li>Midtrans telah tersertifikasi PCI DSS Level 1</li>
                                    <li>Tidak ada biaya tambahan dari kami</li>
                                    <li>Konfirmasi pembayaran otomatis</li>
                                </ul>
                            </div>

                            <div class="text-center mt-3">
                                <div class="row">
                                    <div class="col-6">
                                        <i class="fas fa-credit-card"
                                            style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                        <p style="margin: 0; font-size: 0.9rem; color: #666;">Kartu Kredit/Debit</p>
                                    </div>
                                    <div class="col-6">
                                        <i class="fas fa-mobile-alt"
                                            style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                        <p style="margin: 0; font-size: 0.9rem; color: #666;">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <i class="fas fa-university"
                                            style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                        <p style="margin: 0; font-size: 0.9rem; color: #666;">Virtual Account</p>
                                    </div>
                                    <div class="col-6">
                                        <i class="fas fa-exchange-alt"
                                            style="font-size: 2rem; color: #4caf50; margin-bottom: 10px;"></i>
                                        <p style="margin: 0; font-size: 0.9rem; color: #666;">Transfer Bank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Development Simulation Panel - HANYA TAMPIL DI LOCAL -->
                    @if (app()->environment('local') && $payment->status == 'pending')
                        <div class="card custom-card mb-4" style="border: 2px dashed #ff9800;">
                            <div class="custom-card-header"
                                style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);">
                                <h5 class="mb-0">
                                    <i class="fas fa-flask mr-2"></i>Panel Simulasi (Development Only)
                                </h5>
                            </div>
                            <div class="card-body" style="padding: 25px;">
                                <div class="alert alert-warning" style="margin-bottom: 20px;">
                                    <small><i class="fas fa-info-circle mr-1"></i>Panel ini hanya muncul di environment
                                        development untuk testing dan demo.</small>
                                </div>

                                <div class="text-center">
                                    <p style="margin-bottom: 20px; color: #666; font-size: 0.9rem;">
                                        Simulasikan hasil pembayaran untuk testing:
                                    </p>

                                    <div class="d-flex flex-column">
                                        <button type="button" class="btn btn-success mb-2 btn-block"
                                            onclick="simulatePayment('success')" id="simulate-success-btn">
                                            <i class="fas fa-check-circle mr-2"></i>Simulasi: Pembayaran Berhasil
                                        </button>

                                        <button type="button" class="btn btn-danger btn-block"
                                            onclick="simulatePayment('failure')" id="simulate-failure-btn">
                                            <i class="fas fa-times-circle mr-2"></i>Simulasi: Pembayaran Gagal
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-5">
                    <div class="card custom-card">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-payment-card mr-2"></i>Halaman Pembayaran Midtrans
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 0; background: #f8f9fa;">
                            <!-- Loading Animation -->
                            <div id="loading-payment" class="text-center" style="padding: 60px 30px;">
                                <div class="spinner-border text-primary" role="status"
                                    style="width: 3rem; height: 3rem; color: #ffb603 !important;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <h5 style="color: #071658; margin-top: 20px; font-weight: 600;">Memuat Halaman
                                    Pembayaran...</h5>
                                <p style="color: #666; margin-top: 10px;">Mohon tunggu sebentar, kami sedang menyiapkan
                                    halaman pembayaran yang aman untuk Anda.</p>

                                <div class="alert alert-custom alert-info-custom mt-4"
                                    style="max-width: 400px; margin: 20px auto;">
                                    <h6 style="color: #071658; margin-bottom: 15px;">
                                        <i class="fas fa-info-circle mr-2"></i>Informasi Penting:
                                    </h6>
                                    <ul style="text-align: left; color: #071658; margin: 0; padding-left: 20px;">
                                        <li>Jangan refresh halaman ini</li>
                                        <li>Pastikan koneksi internet stabil</li>
                                        <li>Siapkan kartu/e-wallet Anda</li>
                                        <li>Waktu pembayaran terbatas</li>
                                    </ul>
                                </div>

                                @if (app()->environment('local'))
                                    <div class="alert alert-custom mt-4"
                                        style="background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%); color: #e65100; border-left: 4px solid #ff9800; max-width: 500px; margin: 20px auto;">
                                        <h6 style="color: #e65100; margin-bottom: 10px;">
                                            <i class="fas fa-lightbulb mr-2"></i>Tips untuk Demo:
                                        </h6>
                                        <p style="font-size: 0.9rem; margin: 0; color: #e65100;">
                                            Setelah halaman Midtrans muncul, gunakan tombol simulasi di panel kiri untuk
                                            demo pembayaran berhasil/gagal tanpa perlu transaksi nyata.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <!-- Midtrans Snap Container -->
                            <div id="snap-container" style="min-height: 600px; display: none;">
                                <!-- Snap will be embedded here -->
                            </div>

                            <!-- Payment Instructions -->
                            <div class="p-4" style="background: white; border-top: 3px solid #ffb603;">
                                <h6 style="color: #071658; font-weight: 600; margin-bottom: 15px;">
                                    <i class="fas fa-question-circle mr-2"></i>Butuh Bantuan?
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="help-item mb-3">
                                            <h6 style="color: #ffb603; font-size: 0.9rem; margin-bottom: 5px;">
                                                <i class="fas fa-clock mr-1"></i>Batas Waktu Pembayaran
                                            </h6>
                                            <p style="color: #666; font-size: 0.8rem; margin: 0;">Selesaikan pembayaran
                                                dalam 24 jam setelah halaman ini dimuat untuk menghindari pembatalan
                                                otomatis.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="help-item mb-3">
                                            <h6 style="color: #ffb603; font-size: 0.9rem; margin-bottom: 5px;">
                                                <i class="fas fa-redo mr-1"></i>Pembayaran Gagal?
                                            </h6>
                                            <p style="color: #666; font-size: 0.8rem; margin: 0;">Jika pembayaran
                                                gagal, Anda dapat mencoba lagi atau menggunakan metode pembayaran lain
                                                yang tersedia.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <div class="alert alert-custom"
                                            style="background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%); color: #e65100; border-left: 4px solid #ff9800; margin-bottom: 0;">
                                            <h6 style="color: #e65100; margin-bottom: 10px;">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>Penting untuk
                                                Diperhatikan:
                                            </h6>
                                            <ul
                                                style="margin: 0; padding-left: 20px; color: #e65100; font-size: 0.9rem;">
                                                <li>Pastikan saldo atau limit kartu mencukupi</li>
                                                <li>Periksa kembali nomor kartu dan CVV</li>
                                                <li>Gunakan jaringan internet yang stabil</li>
                                                <li>Simpan bukti pembayaran untuk arsip</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <!-- Action Buttons -->
                    <div class="text-center mt-4">
                        <div class="btn-group" role="group">
                            <a href="{{ route('user.payments.show', $payment->id) }}" class="btn-custom-secondary mr-2">
                                <i class="fas fa-arrow-left mr-2"></i>Detail Pembayaran
                            </a>
                            <a href="{{ route('user.bookings.show', $payment->booking->id) }}" class="btn-custom-secondary mr-2">
                                <i class="fas fa-home mr-2"></i>Detail Booking
                            </a>
                            <button type="button" class="btn-custom-primary" onclick="refreshPayment()" id="refresh-btn">
                                <i class="fas fa-sync-alt mr-2"></i>Refresh Pembayaran
                            </button>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- Midtrans Snap JS -->
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}">
        </script>

        <script>
            $(document).ready(function() {
                const snapToken = '{{ $snapToken }}';
                const paymentId = '{{ $payment->id }}';
                const paymentCode = '{{ $payment->payment_code }}';

                // TAMBAHAN: Tracking state payment
                let paymentCompleted = false;
                let isSimulation = false;
                let paymentInProgress = false;

                console.log('Initializing Midtrans Snap with token:', snapToken);

                if (!snapToken) {
                    showError('Token pembayaran tidak valid. Silakan coba lagi.');
                    return;
                }

                // Initialize Midtrans Snap
                setTimeout(function() {
                    initializeSnapPayment();
                }, 1500);

                function initializeSnapPayment() {
                    try {
                        snap.embed(snapToken, {
                            embedId: 'snap-container',
                            onSuccess: function(result) {
                                console.log('Payment success:', result);
                                paymentCompleted = true;
                                handlePaymentSuccess(result);
                            },
                            onPending: function(result) {
                                console.log('Payment pending:', result);
                                paymentCompleted = true;
                                handlePaymentPending(result);
                            },
                            onError: function(result) {
                                console.log('Payment error:', result);
                                paymentCompleted = false;
                                handlePaymentError(result);
                            },
                            onClose: function() {
                                console.log('Payment popup closed');
                                handlePaymentClose();
                            }
                        });

                        $('#loading-payment').fadeOut(500, function() {
                            $('#snap-container').fadeIn(500);
                            paymentInProgress = true;
                        });

                    } catch (error) {
                        console.error('Error initializing Snap:', error);
                        showError('Gagal memuat halaman pembayaran. Silakan refresh halaman ini.');
                    }
                }

                // UPDATE FUNGSI handlePaymentSuccess - Yang terpenting!
                function handlePaymentSuccess(result) {
                    console.log('Payment success detected from Midtrans simulator');

                    // Set paymentCompleted = true untuk semua jenis payment success
                    paymentCompleted = true;

                    // Tampilkan loading message
                    showAlert('Memverifikasi pembayaran...', 'info');

                    // Panggil force update untuk mengubah status di database
                    // Delay sedikit untuk memastikan Midtrans sudah selesai prosesnya
                    setTimeout(() => {
                        $.post("{{ route('user.payments.force-update-sandbox', $payment->id) }}", {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            })
                            .done(function(response) {
                                console.log('Force update response:', response);
                                if (response.success) {
                                    showAlert('Pembayaran berhasil diproses!', 'success');
                                    setTimeout(() => {
                                        window.location.href =
                                            "{{ route('user.payments.show', $payment->id) }}?success=1";
                                    }, 1500);
                                } else {
                                    showAlert('Gagal update payment: ' + (response.message ||
                                        'Unknown error'), 'error');
                                    paymentCompleted = false;
                                }
                            })
                            .fail(function(xhr, status, error) {
                                console.error('Force update failed:', xhr.responseJSON);
                                showAlert('Gagal update payment: ' + (xhr.responseJSON?.message || error),
                                    'error');
                                paymentCompleted = false;
                            });
                    }, 1000); // Delay 1 detik untuk memastikan callback Midtrans selesai
                }

                // UPDATE FUNGSI handlePaymentPending
                function handlePaymentPending(result) {
                    console.log('Payment pending detected from Midtrans simulator');

                    paymentCompleted = true; // Set juga untuk pending

                    // Untuk sandbox/simulator, pending biasanya juga berarti success
                    showAlert('Pembayaran sedang diproses...', 'warning');

                    // Untuk sandbox, treat pending sama seperti success
                    setTimeout(() => {
                        $.post("{{ route('user.payments.force-update-sandbox', $payment->id) }}", {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            })
                            .done(function(response) {
                                if (response.success) {
                                    showAlert('Pembayaran berhasil dikonfirmasi!', 'success');
                                    setTimeout(() => {
                                        window.location.href =
                                            "{{ route('user.payments.show', $payment->id) }}?success=1";
                                    }, 1500);
                                }
                            })
                            .fail(function(xhr) {
                                showAlert('Gagal update payment', 'error');
                                // Mulai checker status untuk pending payments
                                startPendingStatusChecker();
                            });
                    }, 1000);
                }

                // FUNGSI untuk cek status pending (fallback jika force update gagal)
                function startPendingStatusChecker() {
                    let checkCount = 0;
                    const maxChecks = 10; // Check maksimal 10 kali (5 menit)

                    const statusChecker = setInterval(() => {
                        checkCount++;

                        $.get("{{ route('user.payments.check-status', $payment->id) }}")
                            .done(function(response) {
                                if (response.status === 'paid') {
                                    clearInterval(statusChecker);
                                    showAlert('Pembayaran berhasil dikonfirmasi!', 'success');
                                    setTimeout(() => {
                                        window.location.href =
                                            "{{ route('user.payments.show', $payment->id) }}?success=1";
                                    }, 1500);
                                } else if (response.status === 'expired' || response.status ===
                                    'cancelled') {
                                    clearInterval(statusChecker);
                                    showAlert('Pembayaran expired atau dibatalkan.', 'error');
                                }
                            });

                        if (checkCount >= maxChecks) {
                            clearInterval(statusChecker);
                            showAlert(
                                'Status pembayaran akan diupdate otomatis. Anda dapat meninggalkan halaman ini.',
                                'info');
                        }
                    }, 30000); // Check setiap 30 detik
                }

                // FUNGSI handlePaymentClose - hanya handle jika payment belum completed
                function handlePaymentClose() {
                    // Jika payment belum completed, jangan update apapun
                    if (!paymentCompleted) {
                        console.log('Payment closed without completion');
                        showAlert('Pembayaran dibatalkan. Anda dapat melanjutkan pembayaran kapan saja.', 'info');
                        paymentInProgress = false;
                        return;
                    }

                    // Jika sudah completed, biarkan flow normal berjalan
                    console.log('Payment closed after completion');
                }

                function handlePaymentError(result) {
                    console.error('Payment error details:', result);
                    paymentCompleted = false;
                    showAlert('Pembayaran gagal. Silakan coba lagi atau gunakan metode pembayaran lain.', 'error');
                    $('#refresh-btn').prop('disabled', false).html('<i class="fas fa-sync-alt mr-2"></i>Coba Lagi');
                }

                // FUNGSI simulatePayment untuk tombol simulasi manual (tetap ada)
                window.simulatePayment = function(type) {
                    isSimulation = true;

                    if (type === 'success') {
                        $('#simulate-success-btn').prop('disabled', true).html(
                            '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...');

                        if (confirm('Apakah Anda yakin ingin mensimulasikan pembayaran berhasil?')) {
                            paymentCompleted = true;
                            handlePaymentSuccess({
                                simulation: true
                            });
                        } else {
                            $('#simulate-success-btn').prop('disabled', false).html(
                                '<i class="fas fa-check-circle mr-2"></i>Simulasi: Pembayaran Berhasil');
                            isSimulation = false;
                        }
                    } else if (type === 'failure') {
                        $('#simulate-failure-btn').prop('disabled', true).html(
                            '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...');

                        if (confirm('Apakah Anda yakin ingin mensimulasikan pembayaran gagal?')) {
                            paymentCompleted = false;
                            window.location.href = `{{ route('user.payments.simulate.failure', $payment->id) }}`;
                            showAlert('Simulasi: Pembayaran gagal diproses.', 'error');
                        } else {
                            $('#simulate-failure-btn').prop('disabled', false).html(
                                '<i class="fas fa-times-circle mr-2"></i>Simulasi: Pembayaran Gagal');
                        }
                        isSimulation = false;
                    }
                };

                // Refresh payment function
                window.refreshPayment = function() {
                    $('#refresh-btn').prop('disabled', true).html(
                        '<i class="fas fa-spinner fa-spin mr-2"></i>Memuat...');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                };

                function showError(message) {
                    $('#loading-payment').html(`
            <div class="text-center" style="padding: 60px 30px;">
                <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #dc3545; margin-bottom: 20px;"></i>
                <h5 style="color: #dc3545; margin-bottom: 15px;">Terjadi Kesalahan</h5>
                <p style="color: #666; margin-bottom: 25px;">${message}</p>
                <button type="button" class="btn-custom-primary" onclick="window.location.reload()">
                    <i class="fas fa-refresh mr-2"></i>Coba Lagi
                </button>
            </div>
        `);
                }

                function showAlert(message, type) {
                    let bgColor, borderColor, textColor, icon;

                    switch (type) {
                        case 'success':
                            bgColor = 'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
                            borderColor = '#28a745';
                            textColor = '#155724';
                            icon = 'fas fa-check-circle';
                            break;
                        case 'warning':
                            bgColor = 'linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%)';
                            borderColor = '#ff9800';
                            textColor = '#e65100';
                            icon = 'fas fa-exclamation-triangle';
                            break;
                        case 'error':
                            bgColor = 'linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%)';
                            borderColor = '#dc3545';
                            textColor = '#721c24';
                            icon = 'fas fa-exclamation-circle';
                            break;
                        default:
                            bgColor = 'linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%)';
                            borderColor = '#2196f3';
                            textColor = '#071658';
                            icon = 'fas fa-info-circle';
                    }

                    const alertHtml = `
            <div class="alert alert-custom" style="background: ${bgColor}; border-left: 4px solid ${borderColor}; color: ${textColor}; margin-bottom: 20px; animation: slideDown 0.3s ease; position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                <i class="${icon} mr-2"></i>${message}
            </div>
        `;

                    $('body').append(alertHtml);

                    // Auto remove after 5 seconds
                    setTimeout(function() {
                        $('.alert-custom').last().fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 5000);
                }

                // Add custom styles (unchanged)
                $('<style>').prop('type', 'text/css').html(`
        .custom-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .custom-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .custom-card-header {
            background: linear-gradient(135deg, #071658 0%, #0d2478 100%);
            color: white;
            padding: 20px 25px;
            border-bottom: none;
        }

        .custom-card-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table-custom {
            margin: 0;
        }

        .table-custom th {
            border: none;
            padding: 12px 8px;
            font-weight: 600;
            font-size: 0.9rem;
            background: transparent;
        }

        .table-custom td {
            border: none;
            padding: 12px 8px;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .table-custom tr:nth-child(even) {
            background: rgba(7, 22, 88, 0.02);
        }

        .badge-custom {
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-badge-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-badge-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-badge-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%);
            color: #721c24;
            border: 1px solid #f1aeb5;
        }

        .btn-custom-primary {
            background: linear-gradient(135deg, #ffb603 0%, #ff9800 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(255, 182, 3, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 182, 3, 0.4);
            color: white;
        }

        .btn-custom-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-custom-secondary:hover {
            background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
        }

        .alert-custom {
            border-radius: 8px;
            padding: 15px 20px;
            border: none;
            font-size: 0.9rem;
        }

        .alert-info-custom {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #071658;
            border-left: 4px solid #2196f3;
        }

        .custom-icon {
            width: 20px;
            text-align: center;
            margin-right: 8px;
            opacity: 0.8;
        }

        .help-item {
            padding: 15px;
            background: rgba(255, 182, 3, 0.05);
            border-radius: 8px;
            border-left: 3px solid #ffb603;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #snap-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .spinner-border {
            border-width: 4px;
        }

        @media (max-width: 768px) {
            .az-dashboard-one-title {
                text-align: center;
            }

            .az-dashboard-one-title > div:last-child {
                margin-top: 15px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn-custom-secondary,
            .btn-group .btn-custom-primary {
                margin: 5px 0;
                width: 100%;
            }
        }
    `).appendTo('head');

                // Check for URL parameters to show appropriate messages
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('payment_success')) {
                    showAlert('Pembayaran berhasil! Booking Anda telah dikonfirmasi.', 'success');
                } else if (urlParams.get('payment_pending')) {
                    showAlert('Pembayaran sedang diproses. Kami akan memberitahu Anda segera setelah konfirmasi.',
                        'warning');
                }
            });
        </script>
    @endpush

</x-app-layout>
