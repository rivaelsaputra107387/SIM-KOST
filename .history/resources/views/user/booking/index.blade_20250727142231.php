<x-app-layout title="Pemesanan Saya">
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
                --danger-color: #ef4444;
                --warning-color: #f59e0b;
                --secondary-color: #6b7280;
            }

            /* Page Header */
            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 30px;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
            }

            .az-dashboard-title {
                color: white;
                font-weight: 700;
                font-size: 28px;
                margin-bottom: 8px;
                letter-spacing: -0.5px;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.85);
                margin-bottom: 0;
                font-size: 16px;
                font-weight: 400;
            }

            /* Filter Navigation */
            .az-filter-bar {
                background: white;
                border: 1px solid var(--border-light);
                border-radius: 12px;
                padding: 8px;
                margin-bottom: 30px;
                box-shadow: 0 2px 12px var(--shadow-light);
            }

            .az-nav-line {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                margin: 0;
                padding: 0;
            }

            .az-nav-line .nav-link {
                color: var(--text-muted);
                font-weight: 600;
                padding: 12px 18px;
                border-radius: 8px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 8px;
                white-space: nowrap;
            }

            .az-nav-line .nav-link:hover {
                color: var(--primary-dark);
                background-color: rgba(255, 182, 3, 0.1);
                transform: translateY(-1px);
            }

            .az-nav-line .nav-link.active {
                color: white;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
            }

            /* Badge Styles */
            .badge-pill {
                padding: 4px 10px;
                font-size: 11px;
                font-weight: 700;
                border-radius: 12px;
                letter-spacing: 0.3px;
            }

            .badge-warning {
                background-color: var(--warning-color);
                color: white;
            }

            .badge-success {
                background-color: var(--success-color);
                color: white;
            }

            .badge-secondary {
                background-color: var(--secondary-color);
                color: white;
            }

            .badge-danger {
                background-color: var(--danger-color);
                color: white;
            }

            /* Booking Cards */
            .booking-card {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid var(--border-light);
                box-shadow: 0 4px 20px var(--shadow-light);
                height: 100%;
                border-radius: 16px;
                overflow: hidden;
                background: white;
                position: relative;
            }

            .booking-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 16px 48px rgba(7, 22, 88, 0.18);
                border-color: var(--primary-gold);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-bottom: none;
                padding: 20px 24px;
                color: white;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .card-header .card-title {
                color: white;
                font-weight: 700;
                font-size: 16px;
                letter-spacing: 0.5px;
                margin: 0;
            }

            .card-header .badge {
                padding: 6px 14px;
                font-size: 12px;
                font-weight: 700;
                border-radius: 20px;
                letter-spacing: 0.3px;
            }

            /* Property Image */
            .property-img-container {
                height: 240px;
                overflow: hidden;
                position: relative;
            }

            .property-img-container::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(180deg, transparent 60%, rgba(7, 22, 88, 0.1) 100%);
                pointer-events: none;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.05);
            }

            /* Card Body */
            .booking-card .card-body {
                padding: 24px;
            }

            .property-title {
                font-weight: 700;
                margin-bottom: 10px;
                color: var(--text-dark);
                font-size: 18px;
                line-height: 1.3;
                letter-spacing: -0.3px;
            }

            .property-location {
                color: var(--text-muted);
                font-size: 14px;
                margin-bottom: 24px;
                display: flex;
                align-items: center;
                font-weight: 500;
            }

            .property-location i {
                margin-right: 8px;
                color: var(--primary-gold);
                font-size: 13px;
                width: 14px;
            }

            /* Booking Details */
            .booking-details {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 12px;
                padding: 20px;
                border: 1px solid var(--border-light);
            }

            .detail-item {
                display: flex;
                flex-direction: column;
                margin-bottom: 16px;
            }

            .detail-item:last-child {
                margin-bottom: 0;
            }

            .detail-item .label {
                font-size: 12px;
                color: var(--text-muted);
                margin-bottom: 6px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                display: flex;
                align-items: center;
            }

            .detail-item .label i {
                margin-right: 8px;
                color: var(--primary-gold);
                width: 14px;
                font-size: 12px;
            }

            .detail-item .value {
                font-weight: 700;
                color: var(--text-dark);
                font-size: 15px;
                letter-spacing: -0.2px;
            }

            /* Card Footer */
            .card-footer {
                background: white;
                border-top: 1px solid var(--border-light);
                padding: 20px 24px;
            }

            /* Buttons */
            .btn {
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 18px;
                transition: all 0.3s ease;
                letter-spacing: 0.3px;
                font-size: 14px;
            }

            .btn-outline-primary {
                border-color: var(--primary-dark);
                color: var(--primary-dark);
                background: transparent;
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
            }

            .btn-danger {
                background-color: var(--danger-color);
                border-color: var(--danger-color);
                color: white;
            }

            .btn-danger:hover {
                background-color: #dc2626;
                border-color: #dc2626;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
                box-shadow: 0 2px 8px rgba(255, 182, 3, 0.3);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--gold-hover) 0%, #cc8f02 100%);
                border-color: var(--gold-hover);
                color: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 4px 16px rgba(255, 182, 3, 0.4);
            }

            /* Alerts */
            .alert {
                border-radius: 12px;
                border: none;
                padding: 18px 24px;
                font-weight: 500;
                margin-bottom: 20px;
                position: relative;
                overflow: hidden;
            }

            .alert::before {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 4px;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
            }

            .alert-success::before {
                background-color: var(--success-color);
            }

            .alert-danger {
                background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
                color: #7f1d1d;
            }

            .alert-danger::before {
                background-color: var(--danger-color);
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 60px 40px;
            }

            .empty-state img {
                max-width: 200px;
                margin-bottom: 24px;
                opacity: 0.8;
            }

            .empty-state h4 {
                color: var(--text-dark);
                font-weight: 700;
                margin-bottom: 12px;
                font-size: 24px;
            }

            .empty-state .text-muted {
                color: var(--text-muted);
                font-size: 16px;
                margin-bottom: 24px;
            }

            /* Pagination */
            .pagination {
                margin-top: 40px;
                justify-content: center;
            }

            .pagination .page-link {
                color: var(--primary-dark);
                border-color: var(--border-light);
                padding: 12px 18px;
                font-weight: 600;
                border-radius: 8px;
                margin: 0 4px;
                transition: all 0.3s ease;
            }

            .pagination .page-link:hover {
                background-color: rgba(255, 182, 3, 0.1);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
                transform: translateY(-1px);
            }

            .pagination .page-item.active .page-link {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-color: var(--primary-dark);
                color: white;
                box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
            }

            /* Responsive Design */
            @media (max-width: 991px) {
                .az-dashboard-one-title {
                    padding: 24px;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }

                .booking-card {
                    margin-bottom: 24px;
                }
            }

            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                    padding: 20px;
                }

                .az-dashboard-title {
                    font-size: 22px;
                }

                .az-nav-line {
                    justify-content: center;
                }

                .az-nav-line .nav-link {
                    font-size: 13px;
                    padding: 10px 14px;
                }

                .property-img-container {
                    height: 200px;
                }

                .booking-card .card-body {
                    padding: 20px;
                }

                .card-footer {
                    padding: 16px 20px;
                }

                .card-footer .d-flex {
                    flex-direction: column;
                    gap: 12px;
                }

                .btn {
                    width: 100%;
                    justify-content: center;
                }

                .detail-item {
                    margin-bottom: 12px;
                }

                .booking-details {
                    padding: 16px;
                }
            }

            @media (max-width: 575px) {
                .container {
                    padding-left: 15px;
                    padding-right: 15px;
                }

                .az-nav-line .nav-link {
                    flex: 1;
                    text-align: center;
                    min-width: 0;
                }

                .property-title {
                    font-size: 16px;
                }

                .empty-state {
                    padding: 40px 20px;
                }
            }

            /* Loading Animation */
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

            .booking-card {
                animation: fadeInUp 0.6s ease-out;
                animation-fill-mode: both;
            }

            .booking-card:nth-child(1) { animation-delay: 0.1s; }
            .booking-card:nth-child(2) { animation-delay: 0.2s; }  
            .booking-card:nth-child(3) { animation-delay: 0.3s; }
            .booking-card:nth-child(4) { animation-delay: 0.4s; }
            .booking-card:nth-child(5) { animation-delay: 0.5s; }
            .booking-card:nth-child(6) { animation-delay: 0.6s; }

            /* Utility Classes */
            .mg-b-20 { margin-bottom: 20px; }
            .mg-t-10 { margin-top: 10px; }
            .mg-t-20 { margin-top: 20px; }
        </style>
    @endsection
    
    <div class="container">
        <div class="az-content-body">
            <!-- Page Header -->
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pemesanan Saya</h2>
                    <p class="az-dashboard-text">Lihat dan kelola semua pemesanan properti Anda</p>
                </div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Filter Navigation -->
            <div class="row mg-b-20">
                <div class="col-12">
                    <div class="az-filter-bar">
                        <nav class="az-nav-line">
                            <a href="{{ route('user.bookings.index') }}"
                                class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">
                                Semua Pemesanan
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'pending']) }}"
                                class="nav-link {{ request()->query('status') == 'pending' ? 'active' : '' }}">
                                <span class="badge badge-warning badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count() }}</span>
                                Tertunda
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}"
                                class="nav-link {{ request()->query('status') == 'confirmed' ? 'active' : '' }}">
                                <span class="badge badge-success badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'confirmed')->count() }}</span>
                                Aktif
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'completed']) }}"
                                class="nav-link {{ request()->query('status') == 'completed' ? 'active' : '' }}">
                                <span class="badge badge-secondary badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'completed')->count() }}</span>
                                Selesai
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}"
                                class="nav-link {{ request()->query('status') == 'cancelled' ? 'active' : '' }}">
                                <span class="badge badge-danger badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'cancelled')->count() }}</span>
                                Dibatalkan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row">
                @if ($bookings->count() > 0)
                    @foreach ($bookings as $booking)
                        <div class="col-lg-6 col-xl-4 mg-b-20">
                            <div class="card booking-card">
                                <!-- Card Header -->
                                <div class="card-header">
                                    <h6 class="card-title">#{{ $booking->booking_code }}</h6>
                                    <div>
                                        @if ($booking->status == 'pending')
                                            <span class="badge badge-warning">Tertunda</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge badge-success">Dikonfirmasi</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @elseif($booking->status == 'completed')
                                            <span class="badge badge-secondary">Selesai</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Property Image -->
                                <div class="property-img-container">
                                    @if ($booking->property->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $booking->property->images->where('is_primary', true)->first()->image_path ?? $booking->property->images->first()->image_path) }}"
                                            class="card-img-top" alt="{{ $booking->property->name }}">
                                    @else
                                        <img src="{{ asset('assets/img/property-placeholder.jpg') }}"
                                            class="card-img-top" alt="Property Image">
                                    @endif
                                </div>

                                <!-- Card Body -->
                                <div class="card-body">
                                    <h5 class="property-title">{{ $booking->property->name }}</h5>
                                    <p class="property-location">
                                        <i class="fa fa-map-marker-alt"></i>
                                        {{ $booking->property->city }}, {{ $booking->property->province }}
                                    </p>

                                    <!-- Booking Details -->
                                    <div class="booking-details">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-calendar-alt"></i>
                                                        Check-in
                                                    </span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-calendar-check"></i>
                                                        Check-out
                                                    </span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mg-t-10">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-clock"></i>
                                                        Durasi
                                                    </span>
                                                    <span class="value">{{ $booking->duration_months }} Bulan</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-money-bill"></i>
                                                        Total Harga
                                                    </span>
                                                    <span class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('user.bookings.show', $booking->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye"></i> Lihat Detail
                                        </a>

                                        @if (
                                            ($booking->status == 'pending' || $booking->status == 'confirmed') &&
                                                !(
                                                    $booking->status == 'confirmed' &&
                                                    \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) <= 7
                                                ))
                                            <form id="cancel-form-{{ $booking->id }}"
                                                action="{{ route('user.bookings.cancel', $booking->id) }}"
                                                method="POST" 
                                                onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika Anda sudah membayar, uang tidak dapat dikembalikan.');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fa fa-times"></i> Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Empty State -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body empty-state">
                                <img src="{{ asset('notfound.png') }}" alt="No Bookings">
                                <h4>Belum Ada Pemesanan</h4>
                                <p class="text-muted">Anda belum membuat pemesanan properti apa pun.</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Jelajahi Properti
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($bookings->hasPages())
                <div class="d-flex justify-content-center mg-t-20">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>