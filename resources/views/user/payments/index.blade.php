<x-app-layout title="Daftar Pembayaran">
    
    @section('css')
    <style>
        :root {
                --primary-dark: #ffb603;
                --primary-gold: #ffb603;
                --gold-hover: #e6a302;
                --light-bg: #f8f9fc;
                --text-dark: #071658;
                --text-muted: #6c757d;
                --border-light: rgba(7, 22, 88, 0.1);
                --shadow-light: rgba(7, 22, 88, 0.08);
            }
        .custom-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(7, 22, 88, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }

        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(7, 22, 88, 0.15);
        }

        .custom-card-header {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            border: none;
            padding: 20px;
            color: #ffb603;
        }

        .stats-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ffb603 0%, #ff9800 100%);
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(7, 22, 88, 0.12);
        }

        .icon-wrapper-custom {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .icon-wrapper-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--bg-color, #007bff) 0%, var(--bg-color-end, #0056b3) 100%);
            opacity: 0.1;
        }

        .icon-wrapper-custom i {
            font-size: 24px;
            color: var(--icon-color, #007bff);
            position: relative;
            z-index: 1;
        }

        .payment-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(7, 22, 88, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .payment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--status-color, #6c757d);
        }

        .payment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(7, 22, 88, 0.12);
        }

        .payment-card.status-pending::before {
            background: linear-gradient(90deg, #ffc107 0%, #ff9800 100%);
        }

        .payment-card.status-paid::before,
        .payment-card.status-verified::before {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
        }

        .payment-card.status-expired::before,
        .payment-card.status-cancelled::before {
            background: linear-gradient(90deg, #dc3545 0%, #e74c3c 100%);
        }

        .badge-custom {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-pending {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
        }

        .badge-paid, .badge-verified {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .badge-expired, .badge-cancelled {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
            color: white;
        }

        .btn-custom-primary {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #0a1d6b 0%, #071658 100%);
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(7, 22, 88, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-custom-outline {
            background: transparent;
            border: 2px solid var(--border-color, #071658);
            color: var(--text-color, #071658);
            border-radius: 10px;
            padding: 6px 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-custom-outline:hover {
            background: var(--border-color, #071658);
            color: white;
            text-decoration: none;
        }

        .btn-retry {
            background: linear-gradient(135deg, #fd7e14 0%, #f76707 100%);
            border: none;
            color: white;
        }

        .btn-retry:hover {
            background: linear-gradient(135deg, #f76707 0%, #fd7e14 100%);
            color: white;
        }

        .filter-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(7, 22, 88, 0.08);
            margin-bottom: 25px;
        }

        .custom-form-control {
            border: 2px solid #e8ecf0;
            border-radius: 10px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .custom-form-control:focus {
            border-color: #ffb603;
            box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(7, 22, 88, 0.08);
        }

        .empty-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }

        .property-link {
            color: #071658;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .property-link:hover {
            color: #ffb603;
            text-decoration: none;
        }

        .amount-display {
            font-size: 1.2rem;
            font-weight: 700;
            color: #28a745;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #071658;
            margin: 10px 0;
        }

        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timer-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left: 4px solid #ffc107;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }

         .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 25px;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
            }
    </style>
    @endsection
    <div class="container">
        <div class="az-content-body">
            <!-- Header Section -->
             <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Daftar Pembayaran</h2>
                    <p class="az-dashboard-text">   Histori pembayaran dan status kontrakan Anda</p>
                </div>
            </div>


            <!-- Alert Notifications -->
            @if (session('success'))
                <div class="alert mb-4" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: none; border-radius: 12px; padding: 15px; color: #155724; border-left: 4px solid #28a745;">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert mb-4" style="background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%); border: none; border-radius: 12px; padding: 15px; color: #721c24; border-left: 4px solid #dc3545;">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div class="alert mb-4" style="background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%); border: none; border-radius: 12px; padding: 15px; color: #0c5460; border-left: 4px solid #17a2b8;">
                    <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                </div>
            @endif

            <!-- Payment Stats Summary -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="icon-wrapper-custom" style="--bg-color: #28a745; --bg-color-end: #20c997; --icon-color: #28a745;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stats-label">Pembayaran Berhasil</div>
                        <div class="stats-number">{{ $payments->whereIn('status', ['verified', 'paid'])->count() }}</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="icon-wrapper-custom" style="--bg-color: #ffc107; --bg-color-end: #ff9800; --icon-color: #ffc107;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stats-label">Menunggu Pembayaran</div>
                        <div class="stats-number">{{ $payments->where('status', 'pending')->count() }}</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="icon-wrapper-custom" style="--bg-color: #dc3545; --bg-color-end: #e74c3c; --icon-color: #dc3545;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stats-label">Expired/Cancelled</div>
                        <div class="stats-number">{{ $payments->whereIn('status', ['expired', 'cancelled'])->count() }}</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stats-card">
                        <div class="icon-wrapper-custom" style="--bg-color: #071658; --bg-color-end: #0a1d6b; --icon-color: #071658;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stats-label">Total Pembayaran</div>
                        <div class="stats-number" style="font-size: 1.8rem;">Rp {{ number_format($payments->whereIn('status', ['verified', 'paid'])->sum('amount'), 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-card">
                <div class="card-body" style="padding: 25px;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 style="color: #071658; font-weight: 600; margin: 0; font-size: 1.1rem;">
                            <i class="fas fa-filter me-2" style="color: #ffb603;"></i>Filter Pembayaran
                        </h6>
                        <button class="btn-custom-primary" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="false">
                            <i class="fas fa-sliders-h"></i>Toggle Filter
                        </button>
                    </div>
                    <div class="collapse" id="filterCollapse">
                        <form action="{{ route('user.payments.index') }}" method="GET" class="row">
                            <div class="col-md-4 mb-3">
                                <label style="color: #071658; font-weight: 600; margin-bottom: 8px;">Status</label>
                                <select name="status" class="form-control custom-form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Berhasil Dibayar</option>
                                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label style="color: #071658; font-weight: 600; margin-bottom: 8px;">Dari Tanggal</label>
                                <input type="date" name="date_from" class="form-control custom-form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label style="color: #071658; font-weight: 600; margin-bottom: 8px;">Sampai Tanggal</label>
                                <input type="date" name="date_to" class="form-control custom-form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-12 text-right">
                                <button type="submit" class="btn-custom-primary me-2">
                                    <i class="fas fa-search"></i>Terapkan Filter
                                </button>
                                <a href="{{ route('user.payments.index') }}" class="btn-custom-outline">
                                    <i class="fas fa-undo"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payment Cards -->
            <div class="row">
                @if ($payments->count() > 0)
                    @foreach ($payments as $payment)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="payment-card status-{{ $payment->status }}" style="padding: 25px; height: 100%;">

                                <!-- Timer Warning untuk Pending Payments -->
                                @if ($payment->status == 'pending')
                                    @php
                                        $created = \Carbon\Carbon::parse($payment->created_at);
                                        $now = \Carbon\Carbon::now();
                                        $hoursLeft = 24 - $created->diffInHours($now);
                                    @endphp
                                    @if ($hoursLeft > 0)
                                        <div class="timer-warning">
                                            <i class="fas fa-hourglass-half me-2"></i>
                                            <strong>{{ $hoursLeft }} jam</strong> tersisa untuk menyelesaikan pembayaran
                                        </div>
                                    @endif
                                @endif

                                <!-- Header with Status and Date -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge-custom
                                        @if ($payment->status == 'pending') badge-pending
                                        @elseif(in_array($payment->status, ['verified', 'paid'])) badge-paid
                                        @elseif(in_array($payment->status, ['expired', 'cancelled'])) badge-expired @endif">
                                        @if ($payment->status == 'pending')
                                            <i class="fas fa-clock"></i>Menunggu Pembayaran
                                        @elseif($payment->status == 'paid')
                                            <i class="fas fa-check-circle"></i>Berhasil Dibayar
                                        @elseif($payment->status == 'verified')
                                            <i class="fas fa-check-double"></i>Terverifikasi
                                        @elseif($payment->status == 'expired')
                                            <i class="fas fa-times-circle"></i>Kadaluarsa
                                        @elseif($payment->status == 'cancelled')
                                            <i class="fas fa-ban"></i>Dibatalkan
                                        @endif
                                    </span>
                                    <span style="color: #6c757d; font-size: 0.85rem;">
                                        {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y') }}
                                    </span>
                                </div>

                                <!-- Payment Code and Type -->
                                <div class="d-flex align-items-center mb-3">
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                        <i class="fab fa-cc-visa" style="color: #ffb603; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 style="color: #071658; font-weight: 600; margin: 0;">{{ $payment->payment_code }}</h6>
                                        <span style="color: #6c757d; font-size: 0.85rem;">
                                            <i class="fas fa-credit-card me-1"></i>Midtrans Gateway
                                        </span>
                                    </div>
                                </div>

                                <!-- Property Info -->
                                <div class="mb-3">
                                    <a href="{{ route('user.properties.show', $payment->booking->property->id) }}" class="property-link d-block mb-1">
                                        <i class="fas fa-home me-2"></i>{{ $payment->booking->property->name }}
                                    </a>
                                    <span style="color: #6c757d; font-size: 0.85rem;">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $payment->booking->property->city }}
                                    </span>
                                </div>

                                <!-- Booking Duration -->
                                <div class="mb-3" style="padding: 12px; background: #f8f9fa; border-radius: 8px;">
                                    <span style="color: #6c757d; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Durasi Sewa</span>
                                    <div style="font-weight: 600; color: #071658; margin-top: 2px;">
                                        <i class="fas fa-calendar me-2" style="color: #ffb603;"></i>{{ $payment->booking->duration_months }} Bulan
                                    </div>
                                </div>

                                <!-- Payment Details -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <span style="color: #6c757d; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Tanggal Bayar</span>
                                        <div style="font-weight: 600; color: #071658;">
                                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span style="color: #6c757d; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Total</span>
                                        <div class="amount-display">
                                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn-custom-outline" style="--border-color: #071658; --text-color: #071658;">
                                        <i class="fas fa-eye"></i>Detail
                                    </a>

                                    <div class="d-flex gap-2">
                                        @if ($payment->status == 'pending')
                                            <a href="{{ route('user.payments.midtrans.pay', $payment->id) }}" class="btn-custom-primary">
                                                <i class="fas fa-credit-card"></i>Bayar
                                            </a>
                                        @endif

                                        @if (in_array($payment->status, ['expired', 'cancelled']) && isset($payment->can_retry) && $payment->can_retry)
                                            <form action="{{ route('user.payments.retry', $payment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn-custom-primary btn-retry">
                                                    <i class="fas fa-redo"></i>Bayar Ulang
                                                </button>
                                            </form>
                                        @endif

                                        @if (in_array($payment->status, ['verified', 'paid']))
                                            <a href="{{ route('user.payments.download-receipt', $payment->id) }}" class="btn-custom-outline" style="--border-color: #28a745; --text-color: #28a745;">
                                                <i class="fas fa-download"></i>Kuitansi
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="col-12">
                        <div class="d-flex justify-content-center mt-4">
                            {{ $payments->appends(request()->all())->links() }}
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-credit-card" style="font-size: 3rem; color: #071658;"></i>
                            </div>
                            <h4 style="color: #071658; font-weight: 600; margin-bottom: 15px;">Belum ada riwayat pembayaran</h4>
                            <p style="color: #6c757d; margin-bottom: 30px; max-width: 400px; margin-left: auto; margin-right: auto;">
                                Saat ini Anda belum memiliki riwayat pembayaran. Mulai dengan menjelajahi kontrakan dan buat booking.
                            </p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ route('user.properties.index') }}" class="btn-custom-primary">
                                    <i class="fas fa-search"></i>Jelajahi Kontrakan
                                </a>
                                <a href="{{ route('user.bookings.index') }}" class="btn-custom-outline">
                                    <i class="fas fa-calendar-check"></i>Lihat Booking
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @section('js')
        <script>
            $(function() {
                // Initialize select2 if available
                if ($.fn.select2) {
                    $('.select2').select2({
                        placeholder: 'Pilih opsi',
                        minimumResultsForSearch: Infinity
                    });
                }

                // Add smooth animations
                $('.payment-card, .stats-card').each(function(index) {
                    $(this).css({
                        'animation': `fadeInUp 0.6s ease forwards`,
                        'animation-delay': `${index * 0.1}s`,
                        'opacity': '0'
                    });
                });

                // Add CSS animations
                $('<style>').prop('type', 'text/css').html(`
                    @keyframes fadeInUp {
                        from {
                            opacity: 0;
                            transform: translateY(30px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }

                    .custom-form-control:focus {
                        border-color: #ffb603 !important;
                        box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25) !important;
                    }

                    .pagination .page-link {
                        border: 2px solid #e8ecf0;
                        color: #071658;
                        padding: 8px 16px;
                        margin: 0 2px;
                        border-radius: 8px;
                        transition: all 0.3s ease;
                    }

                    .pagination .page-link:hover {
                        background: #ffb603;
                        border-color: #ffb603;
                        color: white;
                    }

                    .pagination .page-item.active .page-link {
                        background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
                        border-color: #071658;
                        color: white;
                    }
                `).appendTo('head');

                // Auto refresh page setiap 5 menit untuk update status
                setInterval(function() {
                    if ($('.badge-pending').length > 0) {
                        location.reload();
                    }
                }, 300000); // 5 menit
            });
        </script>
    @endsection
</x-app-layout>
