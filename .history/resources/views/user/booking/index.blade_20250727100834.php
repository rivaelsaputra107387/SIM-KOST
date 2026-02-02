<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            /* ========== BOOKING CARDS ========== */
            .booking-card {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid rgba(72, 94, 144, 0.12);
                box-shadow: 0 2px 8px rgba(28, 39, 60, 0.06);
                height: 100%;
                border-radius: 12px;
                overflow: hidden;
                background: #fff;
            }

            .booking-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(28, 39, 60, 0.12);
                border-color: rgba(91, 71, 251, 0.2);
            }

            /* ========== PROPERTY IMAGE ========== */
            .property-img-container {
                height: 220px;
                overflow: hidden;
                position: relative;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.03);
            }

            /* ========== CARD SECTIONS ========== */
            .card-header {
                background: linear-gradient(135deg, #fff 0%, #fafbfc 100%);
                border-bottom: 1px solid rgba(72, 94, 144, 0.08);
                padding: 18px 20px;
                border-radius: 0;
            }

            .card-body {
                padding: 20px;
            }

            .card-footer {
                background: #fafbfc;
                border-top: 1px solid rgba(72, 94, 144, 0.08);
                padding: 16px 20px;
                border-radius: 0;
            }

            /* ========== TYPOGRAPHY ========== */
            .property-title {
                font-weight: 600;
                font-size: 1.1rem;
                margin-bottom: 8px;
                color: #1c273c;
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .property-location {
                color: #6c757d;
                font-size: 0.875rem;
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                font-weight: 500;
            }

            .property-location i {
                margin-right: 6px;
                color: #5b47fb;
                font-size: 0.8rem;
            }

            /* ========== BOOKING DETAILS ========== */
            .booking-details {
                background: linear-gradient(135deg, #f8f9ff 0%, #f1f3ff 100%);
                border-radius: 8px;
                padding: 18px;
                margin-top: 4px;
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
                font-size: 0.75rem;
                color: #6c757d;
                margin-bottom: 4px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                display: flex;
                align-items: center;
            }

            .detail-item .label i {
                margin-right: 6px;
                color: #5b47fb;
                font-size: 0.7rem;
            }

            .detail-item .value {
                font-weight: 600;
                color: #1c273c;
                font-size: 0.9rem;
            }

            /* ========== BADGES ========== */
            .badge {
                font-weight: 600;
                font-size: 0.75rem;
                padding: 6px 12px;
                border-radius: 20px;
                letter-spacing: 0.3px;
            }

            .badge-warning {
                background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
                color: #fff;
                box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
            }

            .badge-success {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                color: #fff;
                box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
            }

            .badge-danger {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                color: #fff;
                box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
            }

            .badge-secondary {
                background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
                color: #fff;
                box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
            }

            /* ========== FILTER BAR ========== */
            .az-filter-bar {
                background: #fff;
                border: 1px solid rgba(72, 94, 144, 0.12);
                border-radius: 12px;
                padding: 8px;
                margin-bottom: 24px;
                box-shadow: 0 2px 8px rgba(28, 39, 60, 0.04);
            }

            .az-nav-line {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
            }

            .az-nav-line .nav-link {
                color: #6c757d;
                font-weight: 500;
                padding: 12px 16px;
                position: relative;
                border-radius: 8px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: flex;
                align-items: center;
                font-size: 0.875rem;
                white-space: nowrap;
            }

            .az-nav-line .nav-link:hover {
                background-color: rgba(91, 71, 251, 0.05);
                color: #5b47fb;
            }

            .az-nav-line .nav-link.active {
                background: linear-gradient(135deg, #5b47fb 0%, #7c3aed 100%);
                color: #fff;
                box-shadow: 0 2px 8px rgba(91, 71, 251, 0.3);
            }

            .az-nav-line .nav-link.active::after {
                display: none;
            }

            .badge-pill {
                padding: 2px 8px;
                font-size: 0.7rem;
                margin-right: 6px;
                background: rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .nav-link.active .badge-pill {
                background: rgba(255, 255, 255, 0.2);
                color: #fff;
            }

            .nav-link:not(.active) .badge-pill {
                background: #e9ecef;
                color: #6c757d;
            }

            /* ========== BUTTONS ========== */
            .btn {
                font-weight: 500;
                border-radius: 8px;
                transition: all 0.3s ease;
                font-size: 0.875rem;
                padding: 8px 16px;
            }

            .btn-sm {
                padding: 6px 12px;
                font-size: 0.8rem;
            }

            .btn-outline-primary {
                border-color: #5b47fb;
                color: #5b47fb;
            }

            .btn-outline-primary:hover {
                background: #5b47fb;
                border-color: #5b47fb;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(91, 71, 251, 0.3);
            }

            .btn-primary {
                background: linear-gradient(135deg, #5b47fb 0%, #7c3aed 100%);
                border: none;
                box-shadow: 0 2px 8px rgba(91, 71, 251, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 15px rgba(91, 71, 251, 0.4);
            }

            /* ========== HEADER ========== */
            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
                padding-bottom: 16px;
                border-bottom: 1px solid rgba(72, 94, 144, 0.08);
            }

            .az-dashboard-title {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1c273c;
                margin-bottom: 4px;
            }

            .az-dashboard-text {
                color: #6c757d;
                margin-bottom: 0;
                font-size: 0.95rem;
            }

            /* ========== ALERTS ========== */
            .alert {
                border-radius: 8px;
                border: none;
                padding: 14px 18px;
                font-weight: 500;
            }

            .alert-success {
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                color: #155724;
            }

            .alert-danger {
                background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%);
                color: #721c24;
            }

            /* ========== EMPTY STATE ========== */
            .empty-state {
                text-align: center;
                padding: 60px 20px;
            }

            .empty-state img {
                max-width: 200px;
                opacity: 0.8;
                margin-bottom: 24px;
            }

            .empty-state h4 {
                color: #1c273c;
                font-weight: 600;
                margin-bottom: 12px;
            }

            .empty-state p {
                color: #6c757d;
                margin-bottom: 24px;
                font-size: 0.95rem;
            }

            /* ========== DROPDOWN ========== */
            .dropdown-menu {
                border-radius: 8px;
                border: 1px solid rgba(72, 94, 144, 0.12);
                box-shadow: 0 8px 25px rgba(28, 39, 60, 0.15);
                padding: 8px 0;
            }

            .dropdown-item {
                padding: 10px 16px;
                font-size: 0.875rem;
                color: #1c273c;
                transition: all 0.2s ease;
            }

            .dropdown-item:hover {
                background-color: #f8f9fa;
                color: #5b47fb;
            }

            .dropdown-item.text-danger:hover {
                background-color: #f8d7da;
                color: #dc3545;
            }

            .dropdown-item i {
                margin-right: 8px;
                width: 14px;
            }

            /* ========== RESPONSIVE ========== */
            @media (max-width: 991px) {
                .property-img-container {
                    height: 200px;
                }
                
                .booking-details {
                    padding: 16px;
                }
            }

            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                }

                .az-content-header-right {
                    margin-top: 16px;
                }

                .az-nav-line {
                    flex-direction: column;
                }

                .az-nav-line .nav-link {
                    justify-content: space-between;
                    width: 100%;
                }

                .property-img-container {
                    height: 180px;
                }

                .card-body, .card-header, .card-footer {
                    padding: 16px;
                }

                .booking-details {
                    padding: 14px;
                }

                .detail-item {
                    margin-bottom: 10px;
                }

                .btn-sm {
                    font-size: 0.75rem;
                    padding: 5px 10px;
                }
            }

            @media (max-width: 575px) {
                .property-img-container {
                    height: 160px;
                }
                
                .az-dashboard-title {
                    font-size: 1.5rem;
                }

                .card-body, .card-header, .card-footer {
                    padding: 12px;
                }

                .booking-details {
                    padding: 12px;
                }
            }

            /* ========== LOADING STATES ========== */
            .booking-card.loading {
                pointer-events: none;
                opacity: 0.6;
            }

            /* ========== ANIMATIONS ========== */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .booking-card {
                animation: fadeInUp 0.5s ease-out;
            }

            /* ========== UTILITY CLASSES ========== */
            .mg-b-20 { margin-bottom: 20px; }
            .mg-t-10 { margin-top: 10px; }
            .mg-t-20 { margin-top: 20px; }
            .mg-r-5 { margin-right: 5px; }
            .pd-y-40 { padding-top: 40px; padding-bottom: 40px; }
            .wd-200 { width: 200px; }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            <!-- Header Section -->
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pemesanan Saya</h2>
                    <p class="az-dashboard-text">Lihat dan kelola semua pemesanan properti Anda</p>
                </div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Booking Status Filters -->
            <div class="row mg-b-20">
                <div class="col-12">
                    <div class="az-filter-bar">
                        <nav class="nav az-nav-line">
                            <a href="{{ route('user.bookings.index') }}"
                                class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">
                                Semua Pesanan
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'pending']) }}"
                                class="nav-link {{ request()->query('status') == 'pending' ? 'active' : '' }}">
                                <span class="badge badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count() }}</span>
                                Tertunda
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}"
                                class="nav-link {{ request()->query('status') == 'confirmed' ? 'active' : '' }}">
                                <span class="badge badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'confirmed')->count() }}</span>
                                Aktif
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'completed']) }}"
                                class="nav-link {{ request()->query('status') == 'completed' ? 'active' : '' }}">
                                <span class="badge badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'completed')->count() }}</span>
                                Selesai
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}"
                                class="nav-link {{ request()->query('status') == 'cancelled' ? 'active' : '' }}">
                                <span class="badge badge-pill">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'cancelled')->count() }}</span>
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
                                <!-- Card Header with Status Badge -->
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">#{{ $booking->booking_code }}</h6>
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
                                    <!-- Property Name and Location -->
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
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                id="dropdownMenuButton{{ $booking->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenuButton{{ $booking->id }}">
                                                @if ($booking->status == 'completed' && !$booking->review)
                                                    <a class="dropdown-item"
                                                        href="{{ route('user.bookings.review-form', $booking->id) }}">
                                                        <i class="fa fa-star"></i> Tinggalkan Ulasan
                                                    </a>
                                                @endif

                                                @if (
                                                    ($booking->status == 'pending' || $booking->status == 'confirmed') &&
                                                        !(
                                                            $booking->status == 'confirmed' &&
                                                            \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) <= 7
                                                        ))
                                                    @if ($booking->status == 'completed' && !$booking->review)
                                                        <div class="dropdown-divider"></div>
                                                    @endif
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika sudah membayar, uang tidak dapat dikembalikan.')) document.getElementById('cancel-form-{{ $booking->id }}').submit();">
                                                        <i class="fa fa-times"></i> Batalkan Pemesanan
                                                    </a>
                                                    <form id="cancel-form-{{ $booking->id }}"
                                                        action="{{ route('user.bookings.cancel', $booking->id) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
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
                                <p class="text-muted">Anda belum membuat pemesanan properti apa pun. Mulai jelajahi properti yang tersedia dan buat pemesanan pertama Anda!</p>
                                <a href="{{ route('user.properties.index') }}"
                                    class="btn btn-primary">
                                    <i class="fa fa-search"></i> Jelajahi Properti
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