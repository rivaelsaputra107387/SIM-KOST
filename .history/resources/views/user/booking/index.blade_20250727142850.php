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

            /* Main Container */
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 15px;
            }

            /* Enhanced booking cards */
            .booking-card {
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid var(--border-light);
                box-shadow: 0 8px 30px var(--shadow-light);
                height: 100%;
                border-radius: 16px;
                overflow: hidden;
                background: white;
                position: relative;
            }

            .booking-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, transparent 0%, rgba(255, 182, 3, 0.02) 100%);
                opacity: 0;
                transition: opacity 0.3s ease;
                pointer-events: none;
                z-index: 1;
            }

            .booking-card:hover {
                transform: translateY(-12px);
                box-shadow: 0 20px 60px rgba(7, 22, 88, 0.2);
                border-color: var(--primary-gold);
            }

            .booking-card:hover::before {
                opacity: 1;
            }

            /* Property image improvements */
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
                background: linear-gradient(180deg, transparent 0%, rgba(7, 22, 88, 0.3) 100%);
                pointer-events: none;
                z-index: 2;
            }

            .property-img-container img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.1);
            }

            /* Enhanced card header */
            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-bottom: none;
                padding: 20px 24px;
                color: white;
                position: relative;
                z-index: 3;
            }

            .card-header .card-title {
                color: white;
                font-weight: 700;
                font-size: 16px;
                letter-spacing: 0.5px;
                margin: 0;
            }

            /* Property content styling */
            .property-title {
                font-weight: 800;
                margin-bottom: 12px;
                color: var(--text-dark);
                font-size: 20px;
                line-height: 1.3;
                position: relative;
                z-index: 2;
            }

            .property-location {
                color: var(--text-muted);
                font-size: 15px;
                margin-bottom: 24px;
                display: flex;
                align-items: center;
                font-weight: 600;
                position: relative;
                z-index: 2;
            }

            .property-location i {
                margin-right: 10px;
                color: var(--primary-gold);
                font-size: 14px;
            }

            /* Enhanced booking details */
            .booking-details {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 12px;
                padding: 24px;
                border: 1px solid var(--border-light);
                position: relative;
                z-index: 2;
                margin-bottom: 8px;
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
                font-size: 13px;
                color: var(--text-muted);
                margin-bottom: 8px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.8px;
            }

            .detail-item .label i {
                margin-right: 8px;
                color: var(--primary-gold);
                width: 16px;
                text-align: center;
            }

            .detail-item .value {
                font-weight: 800;
                color: var(--text-dark);
                font-size: 15px;
            }

            /* Enhanced card footer */
            .card-footer {
                background: white;
                border-top: 1px solid var(--border-light);
                padding: 20px 24px;
                position: relative;
                z-index: 3;
            }

            /* Enhanced buttons */
            .btn-outline-primary {
                border: 2px solid var(--primary-dark);
                color: var(--primary-dark);
                font-weight: 700;
                border-radius: 10px;
                padding: 10px 20px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(7, 22, 88, 0.3);
            }

            .btn-danger {
                background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
                border: 2px solid var(--danger-color);
                color: white;
                font-weight: 700;
                border-radius: 10px;
                padding: 10px 20px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .btn-danger:hover {
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                border-color: #dc2626;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            }

            /* Status badges enhancement */
            .badge {
                padding: 8px 16px;
                font-size: 12px;
                font-weight: 700;
                border-radius: 20px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .badge-warning {
                background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
                color: white;
                box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            }

            .badge-success {
                background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
                color: white;
                box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            }

            .badge-secondary {
                background: linear-gradient(135deg, var(--secondary-color) 0%, #4b5563 100%);
                color: white;
                box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
            }

            .badge-danger {
                background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
                color: white;
                box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            }

            /* Enhanced filter navigation */
            .az-filter-bar {
                background: white;
                border: 1px solid var(--border-light);
                border-radius: 16px;
                padding: 12px;
                margin-bottom: 30px;
                box-shadow: 0 8px 30px var(--shadow-light);
            }

            .az-nav-line .nav-link {
                color: var(--text-muted);
                font-weight: 700;
                padding: 14px 22px;
                position: relative;
                border-radius: 12px;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                margin: 4px;
                text-decoration: none;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .az-nav-line .nav-link:hover {
                color: var(--primary-dark);
                background-color: rgba(255, 182, 3, 0.15);
                transform: translateY(-2px);
            }

            .az-nav-line .nav-link.active {
                color: white;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                box-shadow: 0 8px 25px rgba(7, 22, 88, 0.4);
                transform: translateY(-2px);
            }

            /* Enhanced title section */
            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 40px;
                padding: 30px;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 20px;
                color: white;
                box-shadow: 0 12px 40px rgba(7, 22, 88, 0.3);
                position: relative;
                overflow: hidden;
            }

            .az-dashboard-one-title::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 100%;
                height: 200%;
                background: linear-gradient(45deg, transparent 0%, rgba(255, 182, 3, 0.1) 100%);
                transform: rotate(15deg);
                pointer-events: none;
            }

            .az-dashboard-title {
                color: white;
                font-weight: 800;
                font-size: 32px;
                margin-bottom: 8px;
                position: relative;
                z-index: 2;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 0;
                font-size: 18px;
                font-weight: 500;
                position: relative;
                z-index: 2;
            }

            /* Enhanced alerts */
            .alert {
                border-radius: 12px;
                border: none;
                padding: 20px 24px;
                font-weight: 600;
                margin-bottom: 24px;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
                border-left: 5px solid var(--success-color);
                box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
            }

            .alert-danger {
                background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
                color: #7f1d1d;
                border-left: 5px solid var(--danger-color);
                box-shadow: 0 4px 15px rgba(239, 68, 68, 0.2);
            }

            /* Card body enhancement */
            .booking-card .card-body {
                padding: 28px 24px;
                position: relative;
                z-index: 2;
            }

            /* Empty state enhancement */
            .card-body.text-center {
                padding: 80px 40px;
            }

            .card-body.text-center h4 {
                color: var(--text-dark);
                font-weight: 800;
                margin-bottom: 16px;
                font-size: 24px;
            }

            .card-body.text-center .text-muted {
                color: var(--text-muted);
                font-size: 18px;
                font-weight: 500;
            }

            /* Button group styling */
            .button-group {
                display: flex;
                gap: 12px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Cancel confirmation modal styling */
            .cancel-confirmation {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: none;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            }

            .cancel-modal {
                background: white;
                border-radius: 16px;
                padding: 30px;
                max-width: 500px;
                margin: 20px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }

            .cancel-modal h4 {
                color: var(--text-dark);
                font-weight: 800;
                margin-bottom: 16px;
            }

            .cancel-modal p {
                color: var(--text-muted);
                margin-bottom: 24px;
                line-height: 1.6;
            }

            .cancel-modal .btn-group {
                display: flex;
                gap: 12px;
                justify-content: flex-end;
            }

            /* Responsive improvements */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                    padding: 24px;
                }

                .az-dashboard-title {
                    font-size: 28px;
                }

                .az-nav-line {
                    flex-wrap: wrap;
                }

                .az-nav-line .nav-link {
                    margin-bottom: 8px;
                    font-size: 12px;
                    padding: 12px 16px;
                }

                .booking-card {
                    margin-bottom: 24px;
                }

                .property-img-container {
                    height: 200px;
                }

                .button-group {
                    flex-direction: column;
                    align-items: stretch;
                }

                .button-group .btn {
                    width: 100%;
                    margin-bottom: 8px;
                }
            }

            /* Animation for page load */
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
            }

            .booking-card:nth-child(2) { animation-delay: 0.1s; }
            .booking-card:nth-child(3) { animation-delay: 0.2s; }
            .booking-card:nth-child(4) { animation-delay: 0.3s; }
        </style>
    @endsection
    
    <div class="container">
        <div class="az-content-body">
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
                    <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <!-- Booking Status Filters -->
            <div class="row mg-b-20">
                <div class="col-12">
                    <div class="az-filter-bar">
                        <nav class="nav az-nav-line">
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
                                <!-- Card header with status badge -->
                                <div class="card-header d-flex justify-content-between align-items-center">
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
                                                    <span class="label"><i class="fa fa-calendar-alt"></i>Check-in</span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-calendar-check"></i>Check-out</span>
                                                    <span class="value">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-clock"></i>Durasi</span>
                                                    <span class="value">{{ $booking->duration_months }} Bulan</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="detail-item">
                                                    <span class="label"><i class="fa fa-money-bill"></i>Total Harga</span>
                                                    <span class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <div class="button-group">
                                        <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye"></i> Lihat Detail
                                        </a>

                                        @if (
                                            ($booking->status == 'pending' || $booking->status == 'confirmed') &&
                                                !(
                                                    $booking->status == 'confirmed' &&
                                                    \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::now()) <= 7
                                                ))
                                            <button type="button" class="btn btn-sm btn-danger" onclick="showCancelModal({{ $booking->id }}, '{{ $booking->booking_code }}')">
                                                <i class="fa fa-times"></i> Batalkan
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden cancel form -->
                        <form id="cancel-form-{{ $booking->id }}" action="{{ route('user.bookings.cancel', $booking->id) }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="{{ asset('notfound.png') }}" alt="No Bookings" class="wd-200 mg-b-20">
                                <h4>Belum Ada Pemesanan</h4>
                                <p class="text-muted mg-b-20">Anda belum membuat pemesanan properti apa pun.</p>
                                <a href="{{ route('user.properties.index') }}" class="btn rounded btn-outline-primary">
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

    <!-- Cancel Confirmation Modal -->
    <div id="cancelModal" class="cancel-confirmation">
        <div class="cancel-modal">
            <h4><i class="fa fa-exclamation-triangle text-warning me-2"></i>Konfirmasi Pembatalan</h4>
            <p>Apakah Anda yakin ingin membatalkan pemesanan <strong id="bookingCode"></strong>?</p>
            <p class="text-danger"><small><i class="fa fa-info-circle"></i> Jika Anda sudah membayar, proses pengembalian dana akan diproses sesuai kebijakan perusahaan.</small></p>
            
            <div class="btn-group">
                <button type="button" class="btn btn-secondary" onclick="hideCancelModal()">
                    <i class="fa fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmCancel">
                    <i class="fa fa-check"></i> Ya, Batalkan Pemesanan
                </button>
            </div>
        </div>
    </div>

    @section('js')
        <script>
            let currentBookingId = null;

            function showCancelModal(bookingId, bookingCode) {
                currentBookingId = bookingId;
                document.getElementById('bookingCode').textContent = '#' + bookingCode;
                document.getElementById('cancelModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function hideCancelModal() {
                document.getElementById('cancelModal').style.display = 'none';
                document.body.style.overflow = 'auto';
                currentBookingId = null;
            }

            document.getElementById('confirmCancel').addEventListener('click', function() {
                if (currentBookingId) {
                    document.getElementById('cancel-form-' + currentBookingId).submit();
                }
            });

            // Close modal when clicking outside
            document.getElementById('cancelModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideCancelModal();
                }
            });

            // Close modal with ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideCancelModal();
                }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                });
            }, 5000);
        </script>
    @endsection
</x-app-layout>