{{-- resources/views/user/payments/midtrans-finish.blade.php --}}
<x-app-layout title="Pembayaran Selesai">

    <div class="container">
        <div class="az-content-body">
            <div class="row justify-content-center mt-5">
                <div class="col-md-8">
                    <div class="card custom-card text-center">
                        <div class="card-body" style="padding: 60px 40px;">
                            <div class="success-animation mb-4">
                                <i class="fas fa-check-circle" style="font-size: 5rem; color: #28a745; animation: successPulse 1.5s ease-in-out;"></i>
                            </div>

                            <h2 style="color: #28a745; font-weight: 700; margin-bottom: 20px;">
                                Pembayaran Berhasil!
                            </h2>

                            <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
                                Terima kasih! Pembayaran Anda telah berhasil diproses.
                            </p>

                            <div class="alert alert-custom" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border-left: 4px solid #28a745; margin-bottom: 30px;">
                                <h6><i class="fas fa-info-circle me-2"></i>Status Pembayaran:</h6>
                                <p class="mb-2">✓ Pembayaran telah dikonfirmasi</p>
                                <p class="mb-2">✓ Booking Anda telah diproses</p>
                                <p class="mb-0">✓ Email konfirmasi akan dikirim segera</p>
                            </div>

                            <div class="btn-group" role="group">
                                <a href="{{ route('user.payments.index') }}" class="btn-custom-primary me-2">
                                    <i class="fas fa-list me-2"></i>Lihat Semua Pembayaran
                                </a>
                                <a href="{{ route('user.bookings.index') }}" class="btn-custom-secondary">
                                    <i class="fas fa-home me-2"></i>Lihat Booking Saya
                                </a>
                            </div>

                            <div class="mt-4">
                                <small style="color: #999;">
                                    <i class="fas fa-clock me-1"></i>
                                    Halaman ini akan dialihkan otomatis dalam <span id="countdown">10</span> detik
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Countdown timer
                let countdown = 10;
                const countdownElement = $('#countdown');

                const timer = setInterval(function() {
                    countdown--;
                    countdownElement.text(countdown);

                    if (countdown <= 0) {
                        clearInterval(timer);
                        window.location.href = "{{ route('user.payments.index') }}";
                    }
                }, 1000);

                // Add success animation styles
                $('<style>').prop('type', 'text/css').html(`
                    @keyframes successPulse {
                        0% {
                            transform: scale(0.5);
                            opacity: 0;
                        }
                        50% {
                            transform: scale(1.1);
                            opacity: 1;
                        }
                        100% {
                            transform: scale(1);
                            opacity: 1;
                        }
                    }

                    .custom-card {
                        background: white;
                        border-radius: 15px;
                        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                        border: none;
                        transition: all 0.3s ease;
                    }

                    .custom-card:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
                    }

                    .btn-custom-primary {
                        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                        border: none;
                        color: white;
                        font-weight: 600;
                        padding: 12px 25px;
                        border-radius: 8px;
                        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                        transition: all 0.3s ease;
                        text-decoration: none;
                        display: inline-block;
                    }

                    .btn-custom-primary:hover {
                        background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
                        transform: translateY(-2px);
                        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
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
                        padding: 20px;
                        border: none;
                        font-size: 0.95rem;
                    }

                    body {
                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    }

                    @media (max-width: 768px) {
                        .btn-group {
                            flex-direction: column;
                        }

                        .btn-group .btn-custom-primary,
                        .btn-group .btn-custom-secondary {
                            margin: 5px 0;
                            width: 100%;
                        }

                        .card-body {
                            padding: 40px 20px !important;
                        }
                    }
                `).appendTo('head');
            });
        </script>
    @endpush

</x-app-layout>
