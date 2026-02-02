<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            /* Custom styles for the booking cards */
            .booking-card {
                transition: all 0.3s ease;
                border: 1px solid rgba(72, 94, 144, 0.16);
                box-shadow: 0 0 10px rgba(28, 39, 60, 0.05);
                height: 100%;
            }

            .booking-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 5px 15px rgba(28, 39, 60, 0.1);
            }

            .property-img-container {
                height: 200px;
                overflow: hidden;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s ease;
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.05);
            }

            .card-header {
                background-color: #fff;
                border-bottom: 1px solid rgba(72, 94, 144, 0.16);
                padding: 15px;
            }

            .property-title {
                font-weight: 600;
                margin-bottom: 5px;
                color: #1c273c;
            }

            .property-location {
                color: #7987a1;
                font-size: 13px;
                margin-bottom: 15px;
            }

            .property-location i {
                margin-right: 5px;
            }

            .booking-details {
                background-color: #f8f9fa;
                border-radius: 5px;
                padding: 15px;
            }

            .detail-item {
                display: flex;
                flex-direction: column;
            }

            .detail-item .label {
                font-size: 12px;
                color: #7987a1;
                margin-bottom: 5px;
            }

            .detail-item .label i {
                margin-right: 5px;
            }

            .detail-item .value {
                font-weight: 500;
                color: #1c273c;
            }

            .card-footer {
                background-color: white;
                border-top: 1px solid rgba(72, 94, 144, 0.16);
                padding: 15px;
            }

            .az-filter-bar {
                background-color: #fff;
                border: 1px solid rgba(72, 94, 144, 0.16);
                border-radius: 5px;
                padding: 5px;
                margin-bottom: 20px;
            }

            .az-nav-line .nav-link {
                color: #7987a1;
                font-weight: 500;
                padding: 10px 15px;
                position: relative;
            }

            .az-nav-line .nav-link.active {
                color: #5b47fb;
            }

            .az-nav-line .nav-link.active::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 2px;
                background-color: #5b47fb;
            }

            .badge-pill {
                padding-right: 0.6em;
                padding-left: 0.6em;
            }

            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
            }

            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .az-content-header-right {
                    margin-top: 15px;
                }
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
