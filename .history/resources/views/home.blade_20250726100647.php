<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            /* Force override existing styles */
            * {
                box-sizing: border-box;
            }
            /* Custom styles for the booking cards */
            .booking-card {
                transition: all 0.3s ease;
                border: 2px solid #ffb603;
                box-shadow: 0 4px 15px rgba(255, 182, 3, 0.15);
                height: 100%;
                border-radius: 12px;
                overflow: hidden;
                background: linear-gradient(135deg, #ffffff 0%, #fff9e6 100%);
            }

            .booking-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 8px 25px rgba(255, 182, 3, 0.25);
                border-color: #e6a303;
            }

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
                transition: transform 0.5s ease;
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.1);
            }

            .card-header {
                background: linear-gradient(135deg, #ffb603 0%, #e6a303 100%);
                border-bottom: none;
                padding: 18px 20px;
                color: #071658;
            }

            .card-header h6 {
                font-weight: 700;
                font-size: 16px;
                color: #071658;
                margin: 0;
            }

            .property-title {
                font-weight: 700;
                margin-bottom: 8px;
                color: #071658;
                font-size: 18px;
                line-height: 1.3;
            }

            .property-location {
                color: #071658;
                opacity: 0.7;
                font-size: 14px;
                margin-bottom: 20px;
                font-weight: 500;
            }

            .property-location i {
                margin-right: 6px;
                color: #ffb603;
            }

            .booking-details {
                background: linear-gradient(135deg, #fff9e6 0%, #ffffff 100%);
                border: 1px solid rgba(255, 182, 3, 0.2);
                border-radius: 10px;
                padding: 20px;
                margin-top: 15px;
            }

            .detail-item {
                display: flex;
                flex-direction: column;
                margin-bottom: 15px;
            }

            .detail-item:last-child {
                margin-bottom: 0;
            }

            .detail-item .label {
                font-size: 13px;
                color: #071658;
                opacity: 0.8;
                margin-bottom: 6px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .detail-item .label i {
                margin-right: 6px;
                color: #ffb603;
            }

            .detail-item .value {
                font-weight: 700;
                color: #071658;
                font-size: 15px;
            }

            .card-footer {
                background: linear-gradient(135deg, #ffffff 0%, #fff9e6 100%);
                border-top: 1px solid rgba(255, 182, 3, 0.2);
                padding: 20px;
            }

            .az-filter-bar {
                background: linear-gradient(135deg, #ffffff 0%, #fff9e6 100%);
                border: 2px solid #ffb603;
                border-radius: 12px;
                padding: 8px;
                margin-bottom: 30px;
                box-shadow: 0 4px 15px rgba(255, 182, 3, 0.1);
            }

            .az-nav-line .nav-link {
                color: #071658;
                opacity: 0.7;
                font-weight: 600;
                padding: 12px 20px;
                position: relative;
                border-radius: 8px;
                transition: all 0.3s ease;
                margin: 2px;
            }

            .az-nav-line .nav-link:hover {
                color: #071658;
                background-color: rgba(255, 182, 3, 0.1);
                opacity: 1;
            }

            .az-nav-line .nav-link.active {
                color: #071658;
                background: linear-gradient(135deg, #ffb603 0%, #e6a303 100%);
                opacity: 1;
                font-weight: 700;
            }

            .az-nav-line .nav-link.active::after {
                display: none;
            }

            /* Badge styling */
            .badge {
                font-weight: 600;
                font-size: 11px;
                padding: 4px 8px;
                border-radius: 20px;
            }

            .badge-warning {
                background-color: #ffb603;
                color: #071658;
            }

            .badge-success {
                background-color: #28a745;
                color: white;
            }

            .badge-secondary {
                background-color: #6c757d;
                color: white;
            }

            .badge-danger {
                background-color: #dc3545;
                color: white;
            }

            .badge-pill {
                padding-right: 10px;
                padding-left: 10px;
                border-radius: 20px;
            }

            /* Button styling - FORCE OVERRIDE */
            .btn-outline-primary,
            .btn.btn-outline-primary,
            .btn-sm.btn-outline-primary {
                border-color: #ffb603 !important;
                color: #071658 !important;
                background-color: transparent !important;
                font-weight: 600 !important;
                border-width: 2px !important;
                border-radius: 8px !important;
                padding: 8px 16px !important;
                transition: all 0.3s ease !important;
            }

            .btn-outline-primary:hover,
            .btn.btn-outline-primary:hover,
            .btn-sm.btn-outline-primary:hover {
                background-color: #ffb603 !important;
                border-color: #ffb603 !important;
                color: #071658 !important;
                transform: translateY(-2px) !important;
                box-shadow: 0 4px 10px rgba(255, 182, 3, 0.3) !important;
            }

            .btn-primary,
            .btn.btn-primary,
            .btn-sm.btn-primary {
                background: linear-gradient(135deg, #ffb603 0%, #e6a303 100%) !important;
                border-color: #ffb603 !important;
                color: #071658 !important;
                font-weight: 600 !important;
                border-radius: 8px !important;
                padding: 8px 16px !important;
                transition: all 0.3s ease !important;
            }

            .btn-primary:hover,
            .btn.btn-primary:hover,
            .btn-sm.btn-primary:hover {
                background: linear-gradient(135deg, #e6a303 0%, #cc9203 100%) !important;
                border-color: #e6a303 !important;
                color: #071658 !important;
                transform: translateY(-2px) !important;
                box-shadow: 0 4px 10px rgba(255, 182, 3, 0.3) !important;
            }

            .btn-sm {
                padding: 6px 12px;
                font-size: 13px;
            }

            /* Dashboard title styling */
            .az-dashboard-title {
                color: #071658;
                font-weight: 700;
                font-size: 32px;
                margin-bottom: 8px;
            }

            .az-dashboard-text {
                color: #071658;
                opacity: 0.8;
                font-size: 16px;
                font-weight: 500;
            }

            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 20px 0;
            }

            /* Alert styling */
            .alert-success {
                background-color: rgba(40, 167, 69, 0.1);
                border-color: #28a745;
                color: #155724;
                border-radius: 10px;
            }

            .alert-danger {
                background-color: rgba(220, 53, 69, 0.1);
                border-color: #dc3545;
                color: #721c24;
                border-radius: 10px;
            }

            /* Dropdown styling */
            .dropdown-menu {
                border: 2px solid #ffb603;
                border-radius: 10px;
                box-shadow: 0 8px 25px rgba(255, 182, 3, 0.2);
                background: #ffffff;
            }

            .dropdown-item {
                color: #071658;
                font-weight: 500;
                padding: 10px 20px;
                transition: all 0.3s ease;
            }

            .dropdown-item:hover {
                background-color: rgba(255, 182, 3, 0.1);
                color: #071658;
            }

            .dropdown-item.text-danger {
                color: #dc3545 !important;
            }

            .dropdown-item.text-danger:hover {
                background-color: rgba(220, 53, 69, 0.1);
                color: #dc3545 !important;
            }

            /* Empty state styling */
            .card {
                border: 2px solid #ffb603;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(255, 182, 3, 0.1);
            }

            .card-body {
                padding: 25px;
            }

            .text-muted {
                color: #071658 !important;
                opacity: 0.7;
            }

            /* Responsive adjustments */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .az-content-header-right {
                    margin-top: 20px;
                }

                .booking-card {
                    margin-bottom: 25px;
                }

                .property-img-container {
                    height: 200px;
                }

                .az-nav-line .nav-link {
                    padding: 10px 15px;
                    font-size: 14px;
                }

                .detail-item {
                    margin-bottom: 12px;
                }
            }

            /* Container improvements */
            .container {
                background: linear-gradient(135deg, #ffffff 0%, #fff9e6 100%);
                min-height: 100vh;
                padding: 20px;
                border-radius: 15px;
            }

            .az-content-body {
                background: transparent;
            }

            /* Pagination styling */
            .pagination .page-link {
                color: #071658;
                border-color: #ffb603;
                font-weight: 600;
            }

            .pagination .page-link:hover {
                background-color: #ffb603;
                border-color: #ffb603;
                color: #071658;
            }

            .pagination .page-item.active .page-link {
                background-color: #ffb603;
                border-color: #ffb603;
                color: #071658;
            }
        </style>
    @endsection
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pemesanan Saya</h2>
                    <p class="az-dashboard-text">Lihat dan kelola semua pemesanan properti Anda</p>
                </div>
            </div><!-- az-dashboard-one-title -->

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
                                class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">All
                                Bookings</a>
                            <a href="{{ route('user.bookings.index', ['status' => 'pending']) }}"
                                class="nav-link {{ request()->query('status') == 'pending' ? 'active' : '' }}">
                                <span
                                    class="badge badge-warning badge-pill mg-r-5">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count() }}</span>
                                Tertunda
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}"
                                class="nav-link {{ request()->query('status') == 'confirmed' ? 'active' : '' }}">
                                <span
                                    class="badge badge-success badge-pill mg-r-5">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'confirmed')->count() }}</span>
                                Aktif
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'completed']) }}"
                                class="nav-link {{ request()->query('status') == 'completed' ? 'active' : '' }}">
                                <span
                                    class="badge badge-secondary badge-pill mg-r-5">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'completed')->count() }}</span>
                                Selesai
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}"
                                class="nav-link {{ request()->query('status') == 'cancelled' ? 'active' : '' }}">
                                <span
                                    class="badge badge-danger badge-pill mg-r-5">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'cancelled')->count() }}</span>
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
                                <!-- Card header with status badge -->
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

                                <!-- Property image -->
                                <div class="property-img-container">
                                    @if ($booking->property->images->isNotEmpty())
                                        <img src="{{ asset('storage/' . $booking->property->images->where('is_primary', true)->first()->image_path ?? $booking->property->images->first()->image_path) }}"
                                            class="card-img-top" alt="{{ $booking->property->name }}">
                                    @else
                                        <img src="{{ asset('assets/img/property-placeholder.jpg') }}"
                                            class="card-img-top" alt="Property Image">
                                    @endif
                                </div>

                                <div class="card-body">
                                    <!-- Property Name and Location -->
                                    <h5 class="property-title">{{ $booking->property->name }}</h5>
                                    <p class="property-location">
                                        <i class="fa fa-map-marker-alt"></i>
                                        {{ $booking->property->city }}, {{ $booking->property->province }}
                                    </p>

                                    <!-- Booking details -->
                                    <div class="booking-details">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-calendar-alt"></i>
                                                        Check-in</span>
                                                    <span
                                                        class="value">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-calendar-check"></i>
                                                        Check-out</span>
                                                    <span
                                                        class="value">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mg-t-10">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-clock"></i> Durasi</span>
                                                    <span class="value">{{ $booking->duration_months }} Bulan</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-money-bill"></i> Total
                                                        Harga</span>
                                                    <span class="value">Rp
                                                        {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('user.bookings.show', $booking->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye"></i> Lihat Selengkapnya
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                id="dropdownMenuButton{{ $booking->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenuButton{{ $booking->id }}">
                                                {{-- @if ($booking->status == 'pending')
                                                    <a class="dropdown-item"
                                                        href="{{ route('user.payments.create', $booking->id) }}">
                                                        <i class="fa fa-credit-card"></i> Lakukan Pembayaran
                                                    </a>
                                                @endif --}}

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
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); if(confirm('Are you sure you want to cancel this booking? If you have paid, the money cannot be refunded. ')) document.getElementById('cancel-form-{{ $booking->id }}').submit();">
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center pd-y-40">
                                <img src="{{ asset('notfound.png') }}"
                                    alt="No Bookings" class="wd-200 mg-b-20">
                                <h4>Belum Ada Pemesanan</h4>
                                <p class="text-muted mg-b-20">Anda belum membuat pemesanan properti apa pun.</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary">Jelajahi Properti</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div><!-- row -->

            <!-- Pagination -->
            <div class="d-flex justify-content-center mg-t-20">
                {{ $bookings->links() }}
            </div>
        </div><!-- az-content-body -->
    </div>
</x-app-layout>