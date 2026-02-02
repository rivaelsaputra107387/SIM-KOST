<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            /* ===== BOOKING CARD STYLES ===== */
            .booking-card {
                transition: all 0.3s ease;
                border: 1px solid rgba(72, 94, 144, 0.16);
                box-shadow: 0 0 10px rgba(28, 39, 60, 0.05);
                height: 100%;
                border-radius: 8px;
                overflow: hidden;
            }
            
            .booking-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 5px 15px rgba(28, 39, 60, 0.1);
            }
            
            /* ===== PROPERTY IMAGE STYLES ===== */
            .property-img-container {
                height: 200px;
                overflow: hidden;
                position: relative;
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
            
            /* ===== CARD HEADER STYLES ===== */
            .card-header {
                background-color: #fff;
                border-bottom: 1px solid rgba(72, 94, 144, 0.16);
                padding: 15px;
            }
            
            /* ===== PROPERTY INFO STYLES ===== */
            .property-title {
                font-weight: 600;
                margin-bottom: 5px;
                color: #1c273c;
                font-size: 1.1rem;
            }
            
            .property-location {
                color: #7987a1;
                font-size: 13px;
                margin-bottom: 15px;
                display: flex;
                align-items: center;
            }
            
            .property-location i {
                margin-right: 5px;
                color: #5b47fb;
            }
            
            /* ===== BOOKING DETAILS STYLES ===== */
            .booking-details {
                background-color: #f8f9fa;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 0;
            }
            
            .detail-item {
                display: flex;
                flex-direction: column;
                margin-bottom: 10px;
            }
            
            .detail-item:last-child {
                margin-bottom: 0;
            }
            
            .detail-item .label {
                font-size: 12px;
                color: #7987a1;
                margin-bottom: 5px;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .detail-item .label i {
                margin-right: 5px;
                color: #5b47fb;
            }
            
            .detail-item .value {
                font-weight: 600;
                color: #1c273c;
                font-size: 14px;
            }
            
            /* ===== CARD FOOTER STYLES ===== */
            .card-footer {
                background-color: white;
                border-top: 1px solid rgba(72, 94, 144, 0.16);
                padding: 15px;
            }
            
            /* ===== FILTER BAR STYLES ===== */
            .az-filter-bar {
                background-color: #fff;
                border: 1px solid rgba(72, 94, 144, 0.16);
                border-radius: 8px;
                padding: 5px;
                margin-bottom: 25px;
                box-shadow: 0 2px 4px rgba(28, 39, 60, 0.05);
            }
            
            .az-nav-line .nav-link {
                color: #7987a1;
                font-weight: 500;
                padding: 12px 20px;
                position: relative;
                border-radius: 6px;
                margin: 2px;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
            }
            
            .az-nav-line .nav-link:hover {
                background-color: rgba(91, 71, 251, 0.05);
                color: #5b47fb;
            }
            
            .az-nav-line .nav-link.active {
                color: #5b47fb;
                background-color: rgba(91, 71, 251, 0.1);
            }
            
            .az-nav-line .nav-link.active::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 80%;
                height: 2px;
                background-color: #5b47fb;
                border-radius: 1px;
            }
            
            /* ===== BADGE STYLES ===== */
            .badge-pill {
                padding: 4px 8px;
                font-size: 11px;
                margin-right: 8px;
            }
            
            .badge-warning { background-color: #ffc107; }
            .badge-success { background-color: #28a745; }
            .badge-secondary { background-color: #6c757d; }
            .badge-danger { background-color: #dc3545; }
            
            /* ===== DASHBOARD HEADER STYLES ===== */
            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 25px;
            }
            
            .az-dashboard-title {
                color: #1c273c;
                font-weight: 700;
                margin-bottom: 5px;
            }
            
            .az-dashboard-text {
                color: #7987a1;
                margin-bottom: 0;
            }
            
            /* ===== EMPTY STATE STYLES ===== */
            .empty-state {
                text-align: center;
                padding: 60px 20px;
            }
            
            .empty-state img {
                max-width: 200px;
                opacity: 0.7;
                margin-bottom: 20px;
            }
            
            .empty-state h4 {
                color: #1c273c;
                font-weight: 600;
                margin-bottom: 10px;
            }
            
            .empty-state p {
                color: #7987a1;
                margin-bottom: 25px;
            }
            
            /* ===== BUTTON STYLES ===== */
            .btn-outline-primary {
                border-color: #5b47fb;
                color: #5b47fb;
            }
            
            .btn-outline-primary:hover {
                background-color: #5b47fb;
                border-color: #5b47fb;
            }
            
            .btn-primary {
                background-color: #5b47fb;
                border-color: #5b47fb;
            }
            
            .btn-primary:hover {
                background-color: #4c3ed8;
                border-color: #4c3ed8;
            }
            
            /* ===== DROPDOWN STYLES ===== */
            .dropdown-menu {
                border: 1px solid rgba(72, 94, 144, 0.16);
                box-shadow: 0 5px 15px rgba(28, 39, 60, 0.1);
                border-radius: 6px;
            }
            
            .dropdown-item {
                padding: 8px 16px;
                transition: all 0.2s ease;
            }
            
            .dropdown-item:hover {
                background-color: rgba(91, 71, 251, 0.05);
            }
            
            .dropdown-item.text-danger:hover {
                background-color: rgba(220, 53, 69, 0.05);
            }
            
            /* ===== RESPONSIVE STYLES ===== */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                }
                
                .az-content-header-right {
                    margin-top: 15px;
                }
                
                .az-nav-line {
                    flex-wrap: wrap;
                }
                
                .az-nav-line .nav-link {
                    padding: 8px 12px;
                    font-size: 13px;
                }
                
                .property-img-container {
                    height: 180px;
                }
                
                .booking-details .row {
                    margin: 0;
                }
                
                .booking-details .col-6 {
                    padding: 0 5px;
                }
            }
            
            @media (max-width: 575px) {
                .card-footer .d-flex {
                    flex-direction: column;
                    gap: 10px;
                }
                
                .card-footer .btn,
                .card-footer .dropdown {
                    width: 100%;
                }
                
                .dropdown-toggle {
                    width: 100%;
                }
            }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            {{-- Dashboard Header --}}
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pemesanan Saya</h2>
                    <p class="az-dashboard-text">Lihat dan kelola semua pemesanan properti Anda</p>
                </div>
            </div>

            {{-- Alert Messages --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            {{-- Booking Status Filters --}}
            <div class="row">
                <div class="col-12">
                    <div class="az-filter-bar">
                        <nav class="nav az-nav-line">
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
                </div>
            </div>

            {{-- Main Content --}}
            <div class="row">
                @forelse ($bookings as $booking)
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card booking-card">
                            {{-- Card Header with Status Badge --}}
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">#{{ $booking->booking_code }}</h6>
                                <div>
                                    @switch($booking->status)
                                        @case('pending')
                                            <span class="badge badge-warning">Tertunda</span>
                                            @break
                                        @case('confirmed')
                                            <span class="badge badge-success">Dikonfirmasi</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                            @break
                                        @case('completed')
                                            <span class="badge badge-secondary">Selesai</span>
                                            @break
                                    @endswitch
                                </div>
                            </div>

                            {{-- Property Image --}}
                            <div class="property-img-container">
                                @if ($booking->property->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . ($booking->property->images->where('is_primary', true)->first()->image_path ?? $booking->property->images->first()->image_path)) }}"
                                         class="card-img-top" 
                                         alt="{{ $booking->property->name }}"
                                         loading="lazy">
                                @else
                                    <img src="{{ asset('assets/img/property-placeholder.jpg') }}"
                                         class="card-img-top" 
                                         alt="Property Image"
                                         loading="lazy">
                                @endif
                            </div>

                            {{-- Card Body --}}
                            <div class="card-body">
                                {{-- Property Info --}}
                                <h5 class="property-title">{{ $booking->property->name }}</h5>
                                <p class="property-location">
                                    <i class="fa fa-map-marker-alt"></i>
                                    {{ $booking->property->city }}, {{ $booking->property->province }}
                                </p>

                                {{-- Booking Details --}}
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

                                    <div class="row">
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

                            {{-- Card Footer --}}
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('user.bookings.show', $booking->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa fa-eye"></i> Lihat Detail
                                    </a>
                                    
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" 
                                                type="button"
                                                id="dropdownMenuButton{{ $booking->id }}" 
                                                data-toggle="dropdown"
                                                aria-haspopup="true" 
                                                aria-expanded="false">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right"
                                             aria-labelledby="dropdownMenuButton{{ $booking->id }}">
                                            
                                            {{-- Review Action --}}
                                            @if ($booking->status == 'completed' && !$booking->review)
                                                <a class="dropdown-item"
                                                   href="{{ route('user.bookings.review-form', $booking->id) }}">
                                                    <i class="fa fa-star"></i> Tinggalkan Ulasan
                                                </a>
                                            @endif

                                            {{-- Cancel Action --}}
                                            @if (
                                                ($booking->status == 'pending' || $booking->status == 'confirmed') &&
                                                !(
                                                    $booking->status == 'confirmed' &&
                                                    \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) <= 7
                                                )
                                            )
                                                @if ($booking->status == 'completed' && !$booking->review)
                                                    <div class="dropdown-divider"></div>
                                                @endif
                                                <a class="dropdown-item text-danger" 
                                                   href="#"
                                                   onclick="event.preventDefault(); 
                                                           if(confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika sudah melakukan pembayaran, uang tidak dapat dikembalikan.')) {
                                                               document.getElementById('cancel-form-{{ $booking->id }}').submit();
                                                           }">
                                                    <i class="fa fa-times"></i> Batalkan Pemesanan
                                                </a>
                                                <form id="cancel-form-{{ $booking->id }}"
                                                      action="{{ route('user.bookings.cancel', $booking->id) }}"
                                                      method="POST" 
                                                      style="display: none;">
                                                    @csrf
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Empty State --}}
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body empty-state">
                                <img src="{{ asset('notfound.png') }}" 
                                     alt="No Bookings" 
                                     class="img-fluid">
                                <h4>Belum Ada Pemesanan</h4>
                                <p class="text-muted">
                                    Anda belum membuat pemesanan properti apa pun. 
                                    Mulai jelajahi properti yang tersedia dan temukan tempat impian Anda.
                                </p>
                                <a href="{{ route('user.properties.index') }}" 
                                   class="btn btn-primary">
                                    <i class="fa fa-search"></i> Jelajahi Properti
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($bookings->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>