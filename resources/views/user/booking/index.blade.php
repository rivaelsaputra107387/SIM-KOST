<x-app-layout title="Pemesanan Saya">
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

            /* Custom styles for the booking cards */
            .booking-card {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: 1px solid var(--border-light);
                box-shadow: 0 4px 20px var(--shadow-light);
                height: 100%;
                border-radius: 12px;
                overflow: hidden;
                background: white;
            }

            .booking-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 40px rgba(7, 22, 88, 0.15);
                border-color: var(--primary-gold);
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
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .booking-card:hover .property-img-container img {
                transform: scale(1.08);
            }

            .card-header {
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-bottom: none;
                padding: 18px 20px;
                color: white;
            }

            .card-header .card-title {
                color: white;
                font-weight: 600;
                font-size: 15px;
                letter-spacing: 0.5px;
            }

            .property-title {
                font-weight: 700;
                margin-bottom: 8px;
                color: var(--text-dark);
                font-size: 18px;
                line-height: 1.3;
            }

            .property-location {
                color: var(--text-muted);
                font-size: 14px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                font-weight: 500;
            }

            .property-location i {
                margin-right: 8px;
                color: var(--primary-gold);
                font-size: 13px;
            }

            .booking-details {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 10px;
                padding: 20px;
                border: 1px solid var(--border-light);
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
                font-size: 11px;
                color: var(--text-muted);
                margin-bottom: 6px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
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

            .card-footer {
                background: white;
                border-top: 1px solid var(--border-light);
                padding: 18px 20px;
            }

            .az-filter-bar {
                background: white;
                border: 1px solid var(--border-light);
                border-radius: 12px;
                padding: 8px;
                margin-bottom: 25px;
                box-shadow: 0 2px 12px var(--shadow-light);
            }

            .az-nav-line {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 4px;
            }

            .az-nav-line .nav-link {
                color: var(--text-muted);
                font-weight: 600;
                padding: 12px 18px;
                position: relative;
                border-radius: 8px;
                transition: all 0.3s ease;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .az-nav-line .nav-link:hover {
                color: var(--primary-dark);
                background-color: rgba(255, 182, 3, 0.1);
            }

            .az-nav-line .nav-link.active {
                color: white;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
            }

            .badge-pill {
                padding: 4px 8px;
                font-size: 11px;
                font-weight: 600;
                border-radius: 12px;
            }

            .badge-warning {
                background-color: var(--primary-gold);
                color: var(--primary-dark);
            }

            .badge-success {
                background-color: #10b981;
                color: white;
            }

            .badge-secondary {
                background-color: #6b7280;
                color: white;
            }

            .badge-danger {
                background-color: #ef4444;
                color: white;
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

            .az-dashboard-title {
                color: white;
                font-weight: 700;
                font-size: 28px;
                margin-bottom: 8px;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 0;
                font-size: 16px;
            }

            /* Button Styles */
            .btn-outline-primary {
                border-color: var(--primary-dark);
                color: var(--primary-dark);
                font-weight: 600;
                border-radius: 8px;
                padding: 8px 16px;
                transition: all 0.3s ease;
                font-size: 13px;
            }

            .btn-outline-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: white;
                transform: translateY(-1px);
            }

            .btn-danger {
                background-color: #ef4444;
                border-color: #ef4444;
                color: white;
                font-weight: 600;
                border-radius: 8px;
                padding: 8px 16px;
                transition: all 0.3s ease;
                font-size: 13px;
            }

            .btn-danger:hover {
                background-color: #dc2626;
                border-color: #dc2626;
                color: white;
                transform: translateY(-1px);
            }

            /* Alert Styles */
            .alert {
                border-radius: 10px;
                border: none;
                padding: 16px 20px;
                font-weight: 500;
                margin-bottom: 20px;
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

            /* Empty State */
            .empty-state {
                padding: 60px 40px;
                text-align: center;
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
                font-size: 22px;
            }

            .empty-state .text-muted {
                color: var(--text-muted);
                font-size: 16px;
                margin-bottom: 30px;
            }

            /* Card body spacing */
            .booking-card .card-body {
                padding: 24px 20px;
            }

            /* Button group in footer */
            .card-footer .btn-group {
                display: flex;
                gap: 10px;
                width: 100%;
            }

            .card-footer .btn-group .btn {
                flex: 1;
            }

            /* Responsive Design */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                    padding: 20px;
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
                    font-size: 14px;
                    padding: 10px 14px;
                }

                .booking-card {
                    margin-bottom: 20px;
                }

                .property-img-container {
                    height: 180px;
                }

                .card-footer .btn-group {
                    flex-direction: column;
                    gap: 8px;
                }

                .detail-item {
                    margin-bottom: 12px;
                }

                .booking-details {
                    padding: 16px;
                }
            }

            @media (max-width: 576px) {
                .az-nav-line .nav-link {
                    padding: 8px 12px;
                    font-size: 13px;
                }

                .property-title {
                    font-size: 16px;
                }

                .booking-details .row .col-6 {
                    margin-bottom: 10px;
                }
            }

            /* Status badges in header */
            .card-header .badge {
                padding: 6px 12px;
                font-size: 12px;
                font-weight: 600;
                border-radius: 20px;
            }

            /* Pagination styling */
            .pagination {
                margin-top: 30px;
            }

            .pagination .page-link {
                color: var(--primary-dark);
                border-color: var(--border-light);
                padding: 10px 16px;
                font-weight: 500;
                border-radius: 8px;
                margin: 0 2px;
            }

            .pagination .page-link:hover {
                background-color: rgba(255, 182, 3, 0.1);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
            }

            .pagination .page-item.active .page-link {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                color: white;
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
                                                    <span class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <div class="btn-group">
                                        <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-outline-primary">
                                            <i class="fa fa-eye"></i> Lihat Detail
                                        </a>

                                        @php
                                            // Logika untuk menentukan apakah pesanan bisa dibatalkan
                                            $canCancel = false;

                                            if ($booking->status == 'pending') {
                                                // Pesanan pending selalu bisa dibatalkan
                                                $canCancel = true;
                                            } elseif ($booking->status == 'confirmed') {
                                                // Pesanan confirmed bisa dibatalkan jika masih lebih dari 7 hari sebelum check-in
                                                $daysUntilCheckIn = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($booking->start_date), false);
                                                if ($daysUntilCheckIn > 7) {
                                                    $canCancel = true;
                                                }
                                            }
                                        @endphp

                                        @if ($canCancel)
                                            <button type="button" class="btn btn-danger"
                                                    data-toggle="modal"
                                                    data-target="#cancelBookingModal"
                                                    data-booking-id="{{ $booking->id }}"
                                                    data-booking-code="{{ $booking->booking_code }}"
                                                    data-property-name="{{ $booking->property->name }}">
                                                <i class="fa fa-times"></i> Batalkan
                                            </button>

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
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body empty-state">
                                <img src="{{ asset('notfound.png') }}" alt="No Bookings">
                                <h4>Belum Ada Pemesanan</h4>
                                <p class="text-muted">Anda belum membuat pemesanan properti apa pun.</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-outline-primary">
                                    <i class="fa fa-search"></i> Jelajahi Properti
                                </a>
                            </div>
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

    <!-- Cancel Booking Modal -->
    <div class="modal fade" id="cancelBookingModal" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="cancelBookingModalLabel">
                        <i class="fa fa-exclamation-triangle"></i>
                        Konfirmasi Pembatalan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fa fa-exclamation-circle text-danger" style="font-size: 48px;"></i>
                    </div>

                    <h6 class="text-center mb-3">Apakah Anda yakin ingin membatalkan pemesanan ini?</h6>

                    <div class="bg-light p-3 rounded mb-3">
                        <div class="row">
                            <div class="col-4 text-muted">Kode Booking:</div>
                            <div class="col-8 font-weight-bold" id="modal-booking-code"></div>
                        </div>
                        <div class="row">
                            <div class="col-4 text-muted">Properti:</div>
                            <div class="col-8" id="modal-property-name"></div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="fa fa-info-circle"></i>
                            Perhatian Penting:
                        </h6>
                        <p class="mb-0">
                            <strong>Apabila booking dibatalkan setelah melakukan pembayaran, uang yang telah dibayarkan tidak dapat dikembalikan. Pastikan Anda telah mempertimbangkan dengan matang sebelum melakukan pembayaran.</strong>
                        </p>
                    </div>

                    {{-- <div class="alert alert-info">
                        <small>
                            <i class="fa fa-lightbulb"></i>
                            <strong>Tips:</strong> Jika Anda mengalami kendala atau memerlukan bantuan, silakan hubungi customer service kami sebelum melakukan pembatalan.
                        </small>
                    </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times"></i>
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmCancelBtn">
                        <i class="fa fa-check"></i>
                        Ya, Batalkan Pemesanan
                    </button>
                </div>
            </div>
        </div>
    </div>

    @section('js')
        <script>
            $(document).ready(function() {
                let currentBookingId = null;

                // Handle modal show event
                $('#cancelBookingModal').on('show.bs.modal', function (event) {
                    const button = $(event.relatedTarget);
                    currentBookingId = button.data('booking-id');
                    const bookingCode = button.data('booking-code');
                    const propertyName = button.data('property-name');

                    // Update modal content
                    $('#modal-booking-code').text('#' + bookingCode);
                    $('#modal-property-name').text(propertyName);
                });

                // Handle confirm cancellation
                $('#confirmCancelBtn').on('click', function() {
                    if (currentBookingId) {
                        // Show loading state
                        $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Membatalkan...');

                        // Submit the form
                        $('#cancel-form-' + currentBookingId).submit();
                    }
                });

                // Reset modal when hidden
                $('#cancelBookingModal').on('hidden.bs.modal', function () {
                    currentBookingId = null;
                    $('#confirmCancelBtn').prop('disabled', false).html('<i class="fa fa-check"></i> Ya, Batalkan Pemesanan');
                });
            });

            // Fallback function for browsers that don't support jQuery
            function confirmCancellation(bookingId) {
                if (confirm('Apakah Anda yakin ingin membatalkan pemesanan ini?\n\nApabila booking dibatalkan setelah melakukan pembayaran, uang yang telah dibayarkan tidak dapat dikembalikan. Pastikan Anda telah mempertimbangkan dengan matang sebelum melakukan pembayaran.')) {
                    document.getElementById('cancel-form-' + bookingId).submit();
                }
            }
        </script>
    @endsection
</x-app-layout>
