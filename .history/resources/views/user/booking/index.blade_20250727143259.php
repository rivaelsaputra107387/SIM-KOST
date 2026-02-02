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
                --danger-color: #dc3545;
                --success-color: #28a745;
                --warning-color: #ffc107;
                --info-color: #17a2b8;
            }

            /* Main Container */
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 15px;
            }

            /* Dashboard Header */
            .az-dashboard-one-title {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                padding: 30px;
                margin-bottom: 30px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
            }

            .az-dashboard-title {
                font-size: 32px;
                font-weight: 700;
                margin-bottom: 8px;
                color: white;
            }

            .az-dashboard-text {
                font-size: 16px;
                color: rgba(255, 255, 255, 0.85);
                margin: 0;
            }

            /* Filter Navigation */
            .az-filter-bar {
                background: white;
                border: 1px solid var(--border-light);
                border-radius: 12px;
                padding: 10px;
                margin-bottom: 30px;
                box-shadow: 0 2px 12px var(--shadow-light);
            }

            .az-nav-line {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .az-nav-line .nav-link {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 12px 18px;
                border-radius: 8px;
                color: var(--text-muted);
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                white-space: nowrap;
            }

            .az-nav-line .nav-link:hover {
                color: var(--primary-dark);
                background-color: rgba(255, 182, 3, 0.1);
                text-decoration: none;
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
                font-weight: 600;
                border-radius: 20px;
                min-width: 20px;
                text-align: center;
            }

            .badge-warning { background-color: var(--warning-color); color: var(--primary-dark); }
            .badge-success { background-color: var(--success-color); color: white; }
            .badge-secondary { background-color: #6c757d; color: white; }
            .badge-danger { background-color: var(--danger-color); color: white; }

            /* Booking Cards */
            .booking-card {
                background: white;
                border: 1px solid var(--border-light);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 20px var(--shadow-light);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                height: 100%;
                display: flex;
                flex-direction: column;
            }

            .booking-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 40px rgba(7, 22, 88, 0.15);
                border-color: var(--primary-gold);
            }

            /* Card Header */
            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                padding: 18px 20px;
                border-bottom: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .card-header .card-title {
                color: white;
                font-weight: 600;
                font-size: 15px;
                letter-spacing: 0.5px;
                margin: 0;
            }

            .card-header .badge {
                padding: 6px 12px;
                font-size: 12px;
                font-weight: 600;
                border-radius: 20px;
            }

            /* Property Image */
            .property-img-container {
                height: 220px;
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
                background: linear-gradient(180deg, transparent 0%, rgba(7, 22, 88, 0.1) 100%);
                pointer-events: none;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.08);
            }

            /* Card Body */
            .card-body {
                padding: 24px 20px;
                flex-grow: 1;
                display: flex;
                flex-direction: column;
            }

            .property-title {
                font-weight: 700;
                font-size: 18px;
                line-height: 1.3;
                color: var(--text-dark);
                margin-bottom: 8px;
            }

            .property-location {
                color: var(--text-muted);
                font-size: 14px;
                font-weight: 500;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
            }

            .property-location i {
                margin-right: 8px;
                color: var(--primary-gold);
                font-size: 13px;
            }

            /* Booking Details */
            .booking-details {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border: 1px solid var(--border-light);
                border-radius: 10px;
                padding: 20px;
                margin-top: auto;
            }

            .detail-item {
                display: flex;
                flex-direction: column;
                margin-bottom: 12px;
            }

            .detail-item:last-child {
                margin-bottom: 0;
            }

            .detail-item .label {
                font-size: 12px;
                color: var(--text-muted);
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 6px;
                display: flex;
                align-items: center;
            }

            .detail-item .label i {
                margin-right: 6px;
                color: var(--primary-gold);
                width: 14px;
            }

            .detail-item .value {
                font-weight: 700;
                color: var(--text-dark);
                font-size: 14px;
            }

            /* Card Footer */
            .card-footer {
                background: white;
                border-top: 1px solid var(--border-light);
                padding: 18px 20px;
                margin-top: auto;
            }

            .footer-actions {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 10px;
            }

            /* Button Styles */
            .btn {
                border-radius: 8px;
                font-weight: 600;
                padding: 8px 16px;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
            }

            .btn i {
                font-size: 12px;
            }

            .btn-outline-primary {
                border: 1px solid var(--primary-dark);
                color: var(--primary-dark);
                background: transparent;
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-dark);
                color: white;
                transform: translateY(-1px);
                text-decoration: none;
            }

            .btn-danger {
                background-color: var(--danger-color);
                color: white;
                border: 1px solid var(--danger-color);
            }

            .btn-danger:hover {
                background-color: #c82333;
                border-color: #c82333;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                color: var(--primary-dark);
                border: 1px solid var(--primary-gold);
                box-shadow: 0 2px 8px rgba(255, 182, 3, 0.3);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--gold-hover) 0%, #cc8f02 100%);
                color: var(--primary-dark);
                transform: translateY(-1px);
                box-shadow: 0 4px 16px rgba(255, 182, 3, 0.4);
                text-decoration: none;
            }

            /* Alert Styles */
            .alert {
                border-radius: 10px;
                border: none;
                padding: 16px 20px;
                font-weight: 500;
                margin-bottom: 20px;
                position: relative;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
                border-left: 4px solid #10b981;
            }

            .alert-danger {
                background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
                color: #7f1d1d;
                border-left: 4px solid #ef4444;
            }

            .alert .close {
                position: absolute;
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
                background: none;
                border: none;
                font-size: 20px;
                cursor: pointer;
                opacity: 0.5;
            }

            .alert .close:hover {
                opacity: 1;
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 60px 40px;
            }

            .empty-state img {
                width: 200px;
                margin-bottom: 20px;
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

            /* Responsive Design */
            @media (max-width: 768px) {
                .az-dashboard-one-title {
                    padding: 20px;
                    text-align: center;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }

                .az-nav-line {
                    flex-direction: column;
                    gap: 2px;
                }

                .az-nav-line .nav-link {
                    justify-content: center;
                    padding: 10px 14px;
                    font-size: 14px;
                }

                .property-img-container {
                    height: 180px;
                }

                .footer-actions {
                    flex-direction: column;
                    gap: 8px;
                }

                .footer-actions .btn {
                    width: 100%;
                    justify-content: center;
                }

                .booking-details .row {
                    margin: 0;
                }

                .booking-details .col-6 {
                    padding: 0 5px;
                }
            }

            /* Utility Classes */
            .mg-b-20 { margin-bottom: 20px; }
            .mg-t-10 { margin-top: 10px; }
            .mg-t-20 { margin-top: 20px; }
            .pd-y-40 { padding-top: 40px; padding-bottom: 40px; }
            .wd-200 { width: 200px; }
            
            /* Row and Column Spacing */
            .row {
                margin-left: -10px;
                margin-right: -10px;
            }
            
            .col-lg-6, .col-xl-4, .col-12 {
                padding-left: 10px;
                padding-right: 10px;
            }
        </style>
    @endsection
    
    <div class="container">
        <div class="az-content-body">
            <!-- Dashboard Header -->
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

            <!-- Status Filter Navigation -->
            <div class="az-filter-bar">
                <nav class="az-nav-line">
                    <a href="{{ route('user.bookings.index') }}"
                        class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">
                        Semua Pemesanan
                    </a>
                    <a href="{{ route('user.bookings.index', ['status' => 'pending']) }}"
                        class="nav-link {{ request()->query('status') == 'pending' ? 'active' : '' }}">
                        <span class="badge badge-warning badge-pill">
                            {{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count() }}
                        </span>
                        Tertunda
                    </a>
                    <a href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}"
                        class="nav-link {{ request()->query('status') == 'confirmed' ? 'active' : '' }}">
                        <span class="badge badge-success badge-pill">
                            {{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'confirmed')->count() }}
                        </span>
                        Aktif
                    </a>
                    <a href="{{ route('user.bookings.index', ['status' => 'completed']) }}"
                        class="nav-link {{ request()->query('status') == 'completed' ? 'active' : '' }}">
                        <span class="badge badge-secondary badge-pill">
                            {{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'completed')->count() }}
                        </span>
                        Selesai
                    </a>
                    <a href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}"
                        class="nav-link {{ request()->query('status') == 'cancelled' ? 'active' : '' }}">
                        <span class="badge badge-danger badge-pill">
                            {{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'cancelled')->count() }}
                        </span>
                        Dibatalkan
                    </a>
                </nav>
            </div>

            <!-- Booking Cards -->
            <div class="row">
                @if ($bookings->count() > 0)
                    @foreach ($bookings as $booking)
                        <div class="col-lg-6 col-xl-4 mg-b-20">
                            <div class="card booking-card">
                                <!-- Card Header with Booking Code and Status -->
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
                                            alt="{{ $booking->property->name }}">
                                    @else
                                        <img src="{{ asset('assets/img/property-placeholder.jpg') }}"
                                            alt="Property Image">
                                    @endif
                                </div>

                                <!-- Card Body -->
                                <div class="card-body">
                                    <!-- Property Information -->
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
                                                    <span class="value">
                                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-calendar-check"></i>
                                                        Check-out
                                                    </span>
                                                    <span class="value">
                                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}
                                                    </span>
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
                                                    <span class="value">
                                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer with Action Buttons -->
                                <div class="card-footer">
                                    <div class="footer-actions">
                                        <!-- View Details Button -->
                                        <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-outline-primary">
                                            <i class="fa fa-eye"></i>
                                            Lihat Detail
                                        </a>

                                        <!-- Cancel Booking Button -->
                                        @if ($booking->status == 'pending' || 
                                             ($booking->status == 'confirmed' && 
                                              \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) > 7))
                                            <form action="{{ route('user.bookings.cancel', $booking->id) }}" 
                                                  method="POST" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika Anda sudah membayar, uang tidak dapat dikembalikan.');">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fa fa-times"></i>
                                                    Batalkan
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
                                    <i class="fa fa-search"></i>
                                    Jelajahi Properti
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if ($bookings->hasPages())
                <div class="d-flex justify-content-center mg-t-20">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>