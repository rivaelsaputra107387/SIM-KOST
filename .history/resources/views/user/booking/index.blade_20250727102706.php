<x-app-layout title="Pemesanan Saya">
    @section('css')
        <style>
            :root {
                --primary-dark: #071658;
                --primary-gold: #ffb603;
                --primary-gold-light: #ffc844;
                --primary-dark-light: #1a2980;
                --text-light: #f8f9fa;
                --text-muted: #6c757d;
                --border-color: rgba(255, 182, 3, 0.2);
                --shadow-light: rgba(7, 22, 88, 0.1);
                --shadow-medium: rgba(7, 22, 88, 0.2);
            }

            body {
                background: linear-gradient(135deg, #071658 0%, #1a2980 100%);
                min-height: 100vh;
            }

            .container {
                background: rgba(255, 255, 255, 0.95);
                border-radius: 20px;
                padding: 30px;
                margin-top: 20px;
                margin-bottom: 20px;
                box-shadow: 0 10px 30px var(--shadow-medium);
            }

            /* Custom styles for the booking cards */
            .booking-card {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                border: 2px solid var(--border-color);
                box-shadow: 0 8px 25px var(--shadow-light);
                height: 100%;
                border-radius: 20px;
                overflow: hidden;
                background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            }

            .booking-card:hover {
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 20px 40px var(--shadow-medium);
                border-color: var(--primary-gold);
            }

            .property-img-container {
                height: 220px;
                overflow: hidden;
                position: relative;
            }

            .property-img-container::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, var(--primary-dark) 0%, transparent 50%);
                opacity: 0;
                transition: opacity 0.3s ease;
                z-index: 1;
            }

            .booking-card:hover .property-img-container::before {
                opacity: 0.3;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.1) rotate(1deg);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-dark-light) 100%);
                border-bottom: 3px solid var(--primary-gold);
                padding: 20px;
                color: var(--text-light);
            }

            .card-header .card-title {
                color: var(--primary-gold);
                font-weight: 700;
                font-size: 16px;
                text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            }

            .property-title {
                font-weight: 700;
                margin-bottom: 8px;
                color: var(--primary-dark);
                font-size: 18px;
                line-height: 1.3;
            }

            .property-location {
                color: var(--text-muted);
                font-size: 14px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
            }

            .property-location i {
                margin-right: 8px;
                color: var(--primary-gold);
            }

            .booking-details {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-radius: 15px;
                padding: 20px;
                border: 1px solid var(--border-color);
                position: relative;
                overflow: hidden;
            }

            .booking-details::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--primary-gold) 0%, var(--primary-gold-light) 100%);
            }

            .detail-item {
                display: flex;
                flex-direction: column;
                margin-bottom: 15px;
            }

            .detail-item .label {
                font-size: 12px;
                color: var(--text-muted);
                margin-bottom: 6px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .detail-item .label i {
                margin-right: 6px;
                color: var(--primary-gold);
            }

            .detail-item .value {
                font-weight: 700;
                color: var(--primary-dark);
                font-size: 14px;
            }

            .card-footer {
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                border-top: 2px solid var(--primary-gold);
                padding: 20px;
            }

            .az-filter-bar {
                background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-dark-light) 100%);
                border: none;
                border-radius: 15px;
                padding: 8px;
                margin-bottom: 30px;
                box-shadow: 0 8px 25px var(--shadow-light);
            }

            .az-nav-line .nav-link {
                color: rgba(255, 255, 255, 0.8);
                font-weight: 600;
                padding: 12px 20px;
                position: relative;
                border-radius: 10px;
                transition: all 0.3s ease;
                margin: 2px;
            }

            .az-nav-line .nav-link:hover {
                color: var(--primary-gold);
                background: rgba(255, 182, 3, 0.1);
                transform: translateY(-2px);
            }

            .az-nav-line .nav-link.active {
                color: var(--primary-dark);
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-light) 100%);
                box-shadow: 0 4px 15px rgba(255, 182, 3, 0.4);
                font-weight: 700;
            }

            .az-nav-line .nav-link.active::after {
                display: none;
            }

            .badge-pill {
                padding: 6px 12px;
                font-weight: 600;
                border-radius: 20px;
            }

            .badge-warning {
                background: linear-gradient(135deg, #ffc107 0%, #ffb603 100%);
                color: var(--primary-dark);
            }

            .badge-success {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            }

            .badge-secondary {
                background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            }

            .badge-danger {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            }

            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 20px 0;
                border-bottom: 3px solid var(--primary-gold);
            }

            .az-dashboard-title {
                color: var(--primary-dark);
                font-weight: 800;
                font-size: 2.5rem;
                text-shadow: 0 2px 4px var(--shadow-light);
                margin-bottom: 5px;
            }

            .az-dashboard-text {
                color: var(--text-muted);
                font-size: 16px;
                margin: 0;
            }

            /* Button Styles */
            .btn-outline-primary {
                border: 2px solid var(--primary-dark);
                color: var(--primary-dark);
                font-weight: 600;
                border-radius: 25px;
                padding: 8px 20px;
                transition: all 0.3s ease;
            }

            .btn-outline-primary:hover {
                background: var(--primary-dark);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px var(--shadow-medium);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-light) 100%);
                border: none;
                color: var(--primary-dark);
                font-weight: 700;
                border-radius: 25px;
                padding: 8px 20px;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--primary-gold-light) 0%, var(--primary-gold) 100%);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(255, 182, 3, 0.4);
                color: var(--primary-dark);
            }

            .dropdown-menu {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 30px var(--shadow-medium);
                padding: 10px 0;
                background: white;
            }

            .dropdown-item {
                padding: 12px 20px;
                font-weight: 500;
                transition: all 0.3s ease;
                border-radius: 10px;
                margin: 2px 10px;
            }

            .dropdown-item:hover {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-light) 100%);
                color: var(--primary-dark);
                transform: translateX(5px);
            }

            .dropdown-item.text-danger:hover {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                color: white;
            }

            /* Status Badge Styles */
            .card-header .badge {
                font-size: 12px;
                padding: 8px 15px;
                border-radius: 20px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            /* Alert Styles */
            .alert {
                border: none;
                border-radius: 15px;
                padding: 20px;
                font-weight: 500;
            }

            .alert-success {
                background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                color: #155724;
                border-left: 4px solid #28a745;
            }

            .alert-danger {
                background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
                color: #721c24;
                border-left: 4px solid #dc3545;
            }

            /* Empty State */
            .card-body.text-center {
                padding: 60px 40px;
            }

            .card-body.text-center h4 {
                color: var(--primary-dark);
                font-weight: 700;
                margin-bottom: 15px;
            }

            .card-body.text-center .text-muted {
                font-size: 16px;
                margin-bottom: 30px;
            }

            /* Responsive Design */
            @media (max-width: 767px) {
                .container {
                    margin: 10px;
                    padding: 20px;
                    border-radius: 15px;
                }

                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: center;
                }

                .az-dashboard-title {
                    font-size: 2rem;
                }

                .az-content-header-right {
                    margin-top: 15px;
                }

                .booking-card {
                    margin-bottom: 20px;
                }

                .card-footer .d-flex {
                    flex-direction: column;
                    gap: 10px;
                }

                .card-footer .d-flex > * {
                    width: 100%;
                    text-align: center;
                }
            }

            /* Loading animation */
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }

            .loading {
                animation: pulse 1.5s ease-in-out infinite;
            }
        </style>
    @endsection
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pemesanan Saya</h2>
                    <p class="az-dashboard-text">Kelola dan pantau semua pemesanan properti Anda dengan mudah</p>
                </div>
            </div><!-- az-dashboard-one-title -->

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fa fa-check-circle mg-r-10"></i>{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fa fa-exclamation-triangle mg-r-10"></i>{{ session('error') }}
                </div>
            @endif

            <!-- Booking Status Filters -->
            <div class="row mg-b-20">
                <div class="col-12">
                    <div class="az-filter-bar">
                        <nav class="nav az-nav-line">
                            <a href="{{ route('user.bookings.index') }}"
                                class="nav-link {{ request()->query('status') == null ? 'active' : '' }}">
                                <i class="fa fa-list mg-r-5"></i>Semua Pemesanan
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'pending']) }}"
                                class="nav-link {{ request()->query('status') == 'pending' ? 'active' : '' }}">
                                <span class="badge badge-warning badge-pill mg-r-8">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count() }}</span>
                                <i class="fa fa-clock mg-r-5"></i>Tertunda
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}"
                                class="nav-link {{ request()->query('status') == 'confirmed' ? 'active' : '' }}">
                                <span class="badge badge-success badge-pill mg-r-8">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'confirmed')->count() }}</span>
                                <i class="fa fa-check-circle mg-r-5"></i>Aktif
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'completed']) }}"
                                class="nav-link {{ request()->query('status') == 'completed' ? 'active' : '' }}">
                                <span class="badge badge-secondary badge-pill mg-r-8">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'completed')->count() }}</span>
                                <i class="fa fa-flag-checkered mg-r-5"></i>Selesai
                            </a>
                            <a href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}"
                                class="nav-link {{ request()->query('status') == 'cancelled' ? 'active' : '' }}">
                                <span class="badge badge-danger badge-pill mg-r-8">{{ App\Models\Booking::where('user_id', Auth::id())->where('status', 'cancelled')->count() }}</span>
                                <i class="fa fa-times-circle mg-r-5"></i>Dibatalkan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row">
                @if ($bookings->count() > 0)
                    @foreach ($bookings as $booking)
                        <div class="col-lg-6 col-xl-4 mg-b-30">
                            <div class="card booking-card">
                                <!-- Card header with status badge -->
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">
                                        <i class="fa fa-bookmark mg-r-8"></i>#{{ $booking->booking_code }}
                                    </h6>
                                    <div>
                                        @if ($booking->status == 'pending')
                                            <span class="badge badge-warning">
                                                <i class="fa fa-clock mg-r-5"></i>Tertunda
                                            </span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge badge-success">
                                                <i class="fa fa-check-circle mg-r-5"></i>Dikonfirmasi
                                            </span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge badge-danger">
                                                <i class="fa fa-times-circle mg-r-5"></i>Dibatalkan
                                            </span>
                                        @elseif($booking->status == 'completed')
                                            <span class="badge badge-secondary">
                                                <i class="fa fa-flag-checkered mg-r-5"></i>Selesai
                                            </span>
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
                                                    <span class="label">
                                                        <i class="fa fa-calendar-alt"></i>Check-in
                                                    </span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-calendar-check"></i>Check-out
                                                    </span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-clock"></i>Durasi
                                                    </span>
                                                    <span class="value">{{ $booking->duration_months }} Bulan</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label">
                                                        <i class="fa fa-money-bill-wave"></i>Total Harga
                                                    </span>
                                                    <span class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('user.bookings.show', $booking->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye mg-r-5"></i>Lihat Detail
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                id="dropdownMenuButton{{ $booking->id }}" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-cog mg-r-5"></i>Aksi
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                aria-labelledby="dropdownMenuButton{{ $booking->id }}">
                                                
                                                @if ($booking->status == 'pending')
                                                    <a class="dropdown-item" href="{{ route('user.payments.create', $booking->id) }}">
                                                        <i class="fa fa-credit-card mg-r-8"></i>Lakukan Pembayaran
                                                    </a>
                                                @endif

                                                @if ($booking->status == 'completed' && !$booking->review)
                                                    <a class="dropdown-item" href="{{ route('user.bookings.review-form', $booking->id) }}">
                                                        <i class="fa fa-star mg-r-8"></i>Tinggalkan Ulasan
                                                    </a>
                                                @endif

                                                @if ($booking->status == 'confirmed')
                                                    <a class="dropdown-item" href="#" onclick="showCancelRentalModal('{{ $booking->id }}', '{{ $booking->property->name }}')">
                                                        <i class="fa fa-home mg-r-8"></i>Batalkan Unit Kontrakan
                                                    </a>
                                                @endif

                                                @if (($booking->status == 'pending' || $booking->status == 'confirmed') && 
                                                     !($booking->status == 'confirmed' && \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) <= 7))
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin membatalkan pemesanan ini? Jika sudah melakukan pembayaran, uang tidak dapat dikembalikan.')) document.getElementById('cancel-form-{{ $booking->id }}').submit();">
                                                        <i class="fa fa-times mg-r-8"></i>Batalkan Pemesanan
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
                        <div class="card booking-card" style="border-radius: 20px;">
                            <div class="card-body text-center pd-y-60">
                                <div style="font-size: 80px; color: var(--primary-gold); margin-bottom: 20px;">
                                    <i class="fa fa-calendar-times"></i>
                                </div>
                                <h4 style="color: var(--primary-dark); font-weight: 700;">Belum Ada Pemesanan</h4>
                                <p class="text-muted mg-b-30" style="font-size: 16px;">
                                    Anda belum membuat pemesanan properti apa pun. Mulai jelajahi properti terbaik kami sekarang!
                                </p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">
                                    <i class="fa fa-search mg-r-8"></i>Jelajahi Properti
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div><!-- row -->

            <!-- Pagination -->
            <div class="d-flex justify-content-center mg-t-30">
                {{ $bookings->links() }}
            </div>
        </div><!-- az-content-body -->
    </div>

    <!-- Modal Pembatalan Unit Kontrakan -->
    <div class="modal fade" id="cancelRentalModal" tabindex="-1" role="dialog" aria-labelledby="cancelRentalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-dark-light) 100%); color: white; border: none;">
                    <h5 class="modal-title" id="cancelRentalModalLabel" style="font-weight: 700;">
                        <i class="fa fa-home mg-r-10"></i>Pembatalan Unit Kontrakan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <div class="text-center mg-b-20">
                        <div style="font-size: 60px; color: var(--primary-gold); margin-bottom: 15px;">
                            <i class="fa fa-exclamation-triangle"></i>
                        </div>
                        <h6 style="color: var(--primary-dark); font-weight: 600; margin-bottom: 15px;">
                            Konfirmasi Pembatalan Unit Kontrakan
                        </h6>
                        <p style="color: var(--text-muted);">
                            Apakah Anda yakin ingin membatalkan unit kontrakan untuk properti: <br>
                            <strong id="propertyName" style="color: var(--primary-dark);"></strong>
                        </p>
                    </div>
                    
                    <div class="alert" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); border: none; border-left: 4px solid var(--primary-gold); color: #856404;">
                        <i class="fa fa-info-circle mg-r-8"></i>
                        <strong>Perhatian:</strong> Pembatalan unit kontrakan akan mengakhiri kontrak sewa Anda. Pastikan Anda telah menyelesaikan semua kewajiban sebelum melakukan pembatalan.
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 20px 30px; background: #f8f9fa;">
                    <button type="button" class="btn btn-outline-primary" data-dismiss="modal">
                        <i class="fa fa-times mg-r-5"></i>Batal
                    </button>
                    <form id="cancelRentalForm" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 10px 25px;">
                            <i class="fa fa-home mg-r-5"></i>Ya, Batalkan Unit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @section('js')
    <script>
        function showCancelRentalModal(bookingId, propertyName) {
            document.getElementById('propertyName').textContent = propertyName;
            document.getElementById('cancelRentalForm').action = '/user/bookings/' + bookingId + '/cancel-rental';
            $('#cancelRentalModal').modal('show');
        }

        // Add loading animation to buttons when clicked
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    if (this.type === 'submit' || this.getAttribute('onclick')) {
                        this.classList.add('loading');
                        setTimeout(() => {
                            this.classList.remove('loading');
                        }, 2000);
                    }
                });
            });
        });

        // Enhanced hover effects for cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.booking-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });
        });
    </script>
    @endsection
</x-app-layout>