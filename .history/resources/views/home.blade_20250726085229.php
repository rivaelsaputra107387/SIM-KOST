<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            :root {
                --primary-color: #ffb603;
                --text-primary: #071658;
                --text-secondary: #7987a1;
                --border-color: rgba(7, 22, 88, 0.12);
                --bg-light: #f8f9fa;
                --shadow-light: 0 2px 8px rgba(7, 22, 88, 0.08);
                --shadow-hover: 0 4px 16px rgba(7, 22, 88, 0.12);
                --border-radius: 8px;
            }

            /* Page Header */
            .page-header {
                background: linear-gradient(135deg, var(--primary-color) 0%, #ffd966 100%);
                border-radius: var(--border-radius);
                padding: 2rem;
                margin-bottom: 2rem;
                color: white;
            }

            .page-header h2 {
                color: white;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .page-header p {
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 0;
                font-size: 1.1rem;
            }

            /* Filter Navigation */
            .filter-container {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow-light);
                margin-bottom: 2rem;
                overflow: hidden;
            }

            .az-nav-line {
                display: flex;
                flex-wrap: wrap;
                border: none;
                padding: 0;
            }

            .az-nav-line .nav-link {
                color: var(--text-secondary);
                font-weight: 500;
                padding: 1rem 1.5rem;
                border: none;
                border-bottom: 3px solid transparent;
                transition: all 0.3s ease;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .az-nav-line .nav-link:hover {
                color: var(--text-primary);
                background-color: rgba(255, 182, 3, 0.05);
            }

            .az-nav-line .nav-link.active {
                color: var(--text-primary);
                background-color: rgba(255, 182, 3, 0.1);
                border-bottom-color: var(--primary-color);
                font-weight: 600;
            }

            .badge-pill {
                padding: 0.25em 0.6em;
                font-size: 0.75rem;
                font-weight: 600;
            }

            /* Booking Cards */
            .booking-card {
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow-light);
                border: 1px solid var(--border-color);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                height: 100%;
                overflow: hidden;
            }

            .booking-card:hover {
                transform: translateY(-4px);
                box-shadow: var(--shadow-hover);
                border-color: var(--primary-color);
            }

            .card-header {
                background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
                border-bottom: 1px solid var(--border-color);
                padding: 1rem 1.25rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .booking-code {
                font-weight: 700;
                color: var(--text-primary);
                font-size: 0.9rem;
                letter-spacing: 0.5px;
            }

            /* Property Image */
            .property-img-container {
                height: 220px;
                overflow: hidden;
                position: relative;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.08);
            }

            /* Card Body */
            .card-body {
                padding: 1.25rem;
            }

            .property-title {
                font-weight: 700;
                font-size: 1.1rem;
                color: var(--text-primary);
                margin-bottom: 0.5rem;
                line-height: 1.3;
            }

            .property-location {
                color: var(--text-secondary);
                font-size: 0.9rem;
                margin-bottom: 1.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .property-location i {
                color: var(--primary-color);
                font-size: 0.8rem;
            }

            /* Booking Details */
            .booking-details {
                background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
                border-radius: 6px;
                padding: 1rem;
                border: 1px solid var(--border-color);
            }

            .detail-item {
                margin-bottom: 0.75rem;
            }

            .detail-item:last-child {
                margin-bottom: 0;
            }

            .detail-label {
                font-size: 0.75rem;
                color: var(--text-secondary);
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 0.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .detail-label i {
                color: var(--primary-color);
                font-size: 0.7rem;
            }

            .detail-value {
                font-weight: 600;
                color: var(--text-primary);
                font-size: 0.9rem;
            }

            /* Card Footer */
            .card-footer {
                background: white;
                border-top: 1px solid var(--border-color);
                padding: 1rem 1.25rem;
            }

            /* Buttons */
            .btn-outline-primary {
                border-color: var(--primary-color);
                color: var(--primary-color);
                font-weight: 600;
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                color: white;
            }

            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                font-weight: 600;
            }

            .btn-primary:hover {
                background-color: #e6a503;
                border-color: #e6a503;
            }

            .dropdown-menu {
                border: 1px solid var(--border-color);
                box-shadow: var(--shadow-light);
                border-radius: 6px;
            }

            .dropdown-item {
                color: var(--text-primary);
                font-weight: 500;
            }

            .dropdown-item:hover {
                background-color: rgba(255, 182, 3, 0.1);
                color: var(--text-primary);
            }

            /* Status Badges */
            .badge-warning {
                background-color: #ffc107;
                color: #212529;
            }

            .badge-success {
                background-color: #28a745;
            }

            .badge-danger {
                background-color: #dc3545;
            }

            .badge-secondary {
                background-color: #6c757d;
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 3rem 2rem;
                background: white;
                border-radius: var(--border-radius);
                box-shadow: var(--shadow-light);
            }

            .empty-state img {
                max-width: 200px;
                margin-bottom: 1.5rem;
                opacity: 0.8;
            }

            .empty-state h4 {
                color: var(--text-primary);
                font-weight: 700;
                margin-bottom: 0.75rem;
            }

            .empty-state p {
                color: var(--text-secondary);
                margin-bottom: 1.5rem;
                font-size: 1rem;
            }

            /* Alert Messages */
            .alert {
                border-radius: var(--border-radius);
                border: none;
                font-weight: 500;
            }

            .alert-success {
                background-color: rgba(40, 167, 69, 0.1);
                color: #155724;
                border-left: 4px solid #28a745;
            }

            .alert-danger {
                background-color: rgba(220, 53, 69, 0.1);
                color: #721c24;
                border-left: 4px solid #dc3545;
            }

            /* Pagination */
            .pagination {
                margin-top: 2rem;
            }

            .page-link {
                color: var(--primary-color);
                border-color: var(--border-color);
            }

            .page-link:hover {
                color: #e6a503;
                background-color: rgba(255, 182, 3, 0.1);
                border-color: var(--primary-color);
            }

            .page-item.active .page-link {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .page-header {
                    padding: 1.5rem;
                    text-align: center;
                }

                .az-nav-line {
                    flex-direction: column;
                }

                .az-nav-line .nav-link {
                    border-bottom: 1px solid var(--border-color);
                    border-radius: 0;
                }

                .az-nav-line .nav-link.active {
                    border-bottom-color: var(--primary-color);
                    border-left: 4px solid var(--primary-color);
                }

                .booking-details .row {
                    margin-bottom: 0.5rem;
                }

                .card-footer .d-flex {
                    flex-direction: column;
                    gap: 0.75rem;
                }
            }

            @media (max-width: 576px) {
                .property-img-container {
                    height: 180px;
                }
                
                .empty-state {
                    padding: 2rem 1rem;
                }
            }
        </style>
    @endsection
    
    <div class="container">
        <div class="az-content-body">
            <!-- Page Header -->
            <div class="page-header">
                <h2>Pemesanan Saya</h2>
                <p>Lihat dan kelola semua pemesanan properti Anda dengan mudah</p>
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

            <!-- Booking Status Filters -->
            <div class="filter-container">
                <nav class="nav az-nav-line">
                    <a href="{{ route('user.bookings.index') }}"
                        class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">
                        <i class="fa fa-list"></i>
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

            <!-- Main Content -->
            <div class="row">
                @if ($bookings->count() > 0)
                    @foreach ($bookings as $booking)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="card booking-card">
                                <!-- Card Header -->
                                <div class="card-header">
                                    <span class="booking-code">#{{ $booking->booking_code }}</span>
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

                                <div class="card-body">
                                    <!-- Property Details -->
                                    <h5 class="property-title">{{ $booking->property->name }}</h5>
                                    <p class="property-location">
                                        <i class="fa fa-map-marker-alt"></i>
                                        {{ $booking->property->city }}, {{ $booking->property->province }}
                                    </p>

                                    <!-- Booking Information -->
                                    <div class="booking-details">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <div class="detail-label">
                                                        <i class="fa fa-calendar-alt"></i>
                                                        Check-in
                                                    </div>
                                                    <div class="detail-value">
                                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <div class="detail-label">
                                                        <i class="fa fa-calendar-check"></i>
                                                        Check-out
                                                    </div>
                                                    <div class="detail-value">
                                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <div class="detail-label">
                                                        <i class="fa fa-clock"></i>
                                                        Durasi
                                                    </div>
                                                    <div class="detail-value">{{ $booking->duration_months }} Bulan</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <div class="detail-label">
                                                        <i class="fa fa-money-bill"></i>
                                                        Total Harga
                                                    </div>
                                                    <div class="detail-value">
                                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                                    </div>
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
                                            <i class="fa fa-eye"></i> Detail
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                id="dropdownMenuButton{{ $booking->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-cog"></i> Aksi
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
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika sudah dibayar, uang tidak dapat dikembalikan.')) document.getElementById('cancel-form-{{ $booking->id }}').submit();">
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
                        <div class="empty-state">
                            <img src="{{ asset('notfound.png') }}" alt="No Bookings">
                            <h4>Belum Ada Pemesanan</h4>
                            <p>Anda belum membuat pemesanan properti apa pun. Mulai jelajahi properti yang tersedia dan temukan tempat ideal untuk Anda.</p>
                            <a href="{{ route('user.properties.index') }}" class="btn btn-primary btn-lg">
                                <i class="fa fa-search"></i> Jelajahi Properti
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if ($bookings->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>