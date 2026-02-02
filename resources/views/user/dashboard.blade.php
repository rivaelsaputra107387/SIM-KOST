<x-app-layout title="User Dashboard">
    <div class="container">
        <div class="az-content-body">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="az-content-body">
                <!-- Dashboard Header -->
                <div class="dashboard-header mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="dashboard-title mb-2">Hai, {{ Auth::user()->name }}!</h2>
                            <p class="dashboard-subtitle">Selamat datang di dashboard.
                            </p>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="header-actions">
                                <div class="date-info mb-2">
                                    <small class="text-muted-light">Tanggal Hari Ini</small>
                                    <h6 class="mb-0">{{ now()->format('d M Y') }}</h6>
                                </div>
                                <a href="{{ route('user.bookings.index') }}"
                                    class="btn rounded btn-primary btn-sm mr-2">
                                    <i class="fas fa-calendar-alt"></i> Lihat Semua Pemesanan
                                </a>
                                <a href="{{ route('user.panduan') }}" class="btn rounded btn-sm"
                                    style="background-color: #667eea; color: white"
                                    onmouseover="this.style.backgroundColor = '#4e60b3'"
                                    onmouseout="this.style.backgroundColor = '#667eea'">
                                    <i class="fas fa-book"></i> Panduan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!$isProfileComplete)
                    <a href="{{ route('user.profile.index') }}" style="text-decoration: none;">
                        <div class="alert alert-warning alert-profile-incomplete" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle fa-lg mr-3"></i>
                                <div>
                                    <strong>Lengkapi Profil Anda!</strong><br>
                                    <small>Harap lengkapi informasi profil Anda untuk memastikan pengalaman pemesanan
                                        yang lancar.</small>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Stats Cards Row -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card stat-card-primary">
                            <div class="stat-card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="stat-number">{{ $activeBookings->count() }}</h3>
                                        <p class="stat-label">Pemesanan Aktif</p>
                                        <small class="stat-sublabel">
                                            {{ $completedBookings ?? 0 }} Selesai | {{ $totalBookings ?? 0 }} Total
                                        </small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-home"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card stat-card-warning">
                            <div class="stat-card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="stat-number">{{ $pendingPayments }}</h3>
                                        <p class="stat-label">Pembayaran Tertunda</p>
                                        <small class="stat-sublabel">
                                            {{ $verifiedPayments ?? 0 }} Terverifikasi | {{ $totalPayments ?? 0 }}
                                            Total
                                        </small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card stat-card-info">
                            <div class="stat-card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="stat-number">{{ $notifications->count() }}</h3>
                                        <p class="stat-label">Notifikasi Baru</p>
                                        <small class="stat-sublabel">
                                            {{ $notifications->where('created_at', '>=', now()->subWeek())->count() }}
                                            Minggu Ini
                                        </small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card stat-card-success">
                            <div class="stat-card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="stat-number">
                                            {{ number_format($recentBookings->sum('total_price'), 0) }}</h3>
                                        <p class="stat-label">Total Pengeluaran</p>
                                        <small class="stat-sublabel">30 hari terakhir</small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mb-4">
                    <div class="col-xl-8">
                        <div class="card chart-card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fas fa-chart-area text-primary"></i> Tren Pemesanan
                                </h5>
                                <p class="card-subtitle">Ringkasan aktivitas pemesanan bulanan</p>
                            </div>
                            <div class="card-body">
                                <canvas id="bookingTrendsChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="card chart-card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fas fa-chart-pie text-success"></i> Status Pembayaran
                                </h5>
                                <p class="card-subtitle">Distribusi pembayaran</p>
                            </div>
                            <div class="card-body">
                                <canvas id="paymentStatusChart" height="150"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Row -->
                <div class="row">
                    <div class="col-xl-8">
                        <div class="card modern-card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title">
                                            <i class="fas fa-calendar-check text-primary"></i> Pemesanan Aktif
                                        </h5>
                                        <p class="card-subtitle">Pemesanan properti yang sudah dikonfirmasi</p>
                                    </div>
                                    <a href="{{ route('user.bookings.index') }}"
                                        class="btn btn-outline-primary rounded btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Semua
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                @if ($activeBookings->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover modern-table">
                                            <thead>
                                                <tr>
                                                    <th>Properti</th>
                                                    <th>Kode</th>
                                                    <th>Durasi</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($activeBookings->take(5) as $booking)
                                                    <tr>
                                                        <td>
                                                            <div class="property-info">
                                                                <h6 class="mb-0">{{ $booking->property->name }}</h6>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-map-marker-alt"></i>
                                                                    {{ $booking->property->city }}
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge badge-primary">{{ $booking->booking_code }}</span>
                                                        </td>
                                                        <td>
                                                            <small class="text-muted">
                                                                {{ $booking->start_date->format('d M') }} -
                                                                {{ $booking->end_date->format('d M Y') }}
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge badge-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'completed' ? 'info' : 'warning') }}">
                                                                {{ $booking->status == 'confirmed' ? 'Dikonfirmasi' : ($booking->status == 'completed' ? 'Selesai' : 'Tertunda') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('user.bookings.show', $booking->id) }}"
                                                                class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="empty-state">
                                        <i class="fas fa-home fa-3x text-muted mb-3"></i>
                                        <h6>Tidak Ada Pemesanan Aktif</h6>
                                        <p class="text-muted">Anda belum memiliki pemesanan properti aktif saat ini.
                                        </p>
                                        <a href="{{ route('user.properties.index') }}"
                                            class="btn rounded btn-primary">
                                            <i class="fas fa-search" style="margin-bottom: -2px"></i> Jelajahi
                                            Properti
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <!-- Recent Notifications -->
                        <div class="card modern-card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fas fa-bell text-warning"></i> Notifikasi Terbaru
                                </h5>
                                <p class="card-subtitle">Anda memiliki {{ $notifications->count() }} notifikasi yang
                                    belum dibaca
                                </p>
                            </div>
                            <div class="card-body">
                                @if ($notifications->count() > 0)
                                    <div class="notifications-list">
                                        @foreach ($notifications->take(3) as $notification)
                                            <div class="notification-item">
                                                <div class="notification-icon">
                                                    <i
                                                        class="fas fa-{{ $notification->type == 'warning' ? 'exclamation-triangle text-warning' : ($notification->type == 'success' ? 'check-circle text-success' : 'info-circle text-info') }}"></i>
                                                </div>
                                                <div class="notification-content">
                                                    <h6 class="notification-title">{{ $notification->title }}</h6>
                                                    <p class="notification-message">
                                                        {{ Str::limit($notification->message, 60) }}</p>
                                                    <small
                                                        class="notification-time">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state">
                                        <i class="fas fa-bell fa-2x text-muted mb-2"></i>
                                        <h6>Tidak Ada Notifikasi Baru</h6>
                                        <p class="text-muted">Anda sudah membaca semua notifikasi!</p>
                                    </div>
                                @endif
                                <div class="text-center mt-3">
                                    <a href="{{ route('user.notifications.index') }}"
                                        class="btn btn-outline-primary rounded btn-sm">
                                        <i class="fas fa-bell"></i> Lihat Semua Notifikasi
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="card modern-card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fas fa-bolt text-primary"></i> Aksi Cepat
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="quick-actions">
                                    <a href="{{ route('user.properties.index') }}" class="quick-action-btn">
                                        <i class="fas fa-search"></i>
                                        <span>Jelajahi Properti</span>
                                    </a>
                                    <a href="{{ route('user.bookings.index') }}" class="quick-action-btn">
                                        <i class="fas fa-calendar"></i>
                                        <span>Pemesanan Saya</span>
                                    </a>
                                    <a href="{{ route('user.payments.index') }}" class="quick-action-btn">
                                        <i class="fas fa-credit-card"></i>
                                        <span>Pembayaran</span>
                                    </a>
                                    <a href="{{ route('user.profile.index') }}" class="quick-action-btn">
                                        <i class="fas fa-user"></i>
                                        <span>Profil</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
        <script>
            $(document).ready(function() {
                // Auto-hide alerts after 5 seconds
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 5000);

                // Initialize Charts
                initBookingTrendsChart();
                initPaymentStatusChart();

                // Initialize tooltips
                $('[data-toggle="tooltip"]').tooltip();
            });

            function initBookingTrendsChart() {
                const ctx = document.getElementById('bookingTrendsChart').getContext('2d');

                // Sample data - replace with actual data from controller
                const bookingData = {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Bookings',
                        data: [2, 4, 3, 5, 7, 6],
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                };

                new Chart(ctx, {
                    type: 'line',
                    data: bookingData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            function initPaymentStatusChart() {
                const ctx = document.getElementById('paymentStatusChart').getContext('2d');

                const paymentData = {
                    labels: ['Verified', 'Pending', 'Failed'],
                    datasets: [{
                        data: [{{ $verifiedPayments ?? 0 }}, {{ $pendingPayments }}, 1],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.8)',
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(220, 53, 69, 0.8)'
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(220, 53, 69, 1)'
                        ],
                        borderWidth: 2
                    }]
                };

                new Chart(ctx, {
                    type: 'doughnut',
                    data: paymentData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        </script>
    @endpush

    @section('css')
        <style>
            .dashboard-header {
                background: linear-gradient(135deg, #f4b802 0%, #9e8331 100%);
                color: white;
                padding: 2rem;
                border-radius: 1rem;
                margin-bottom: 2rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .dashboard-title {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .dashboard-subtitle {
                opacity: 0.9;
                font-size: 1.1rem;
            }

            .header-actions .date-info {
                background: rgba(255, 255, 255, 0.1);
                padding: 0.5rem 1rem;
                border-radius: 0.5rem;
                backdrop-filter: blur(10px);
            }

            .stat-card {
                background: white;
                border-radius: 1rem;
                padding: 1.5rem;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                border: none;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            }

            .stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, #fad76e, #ffbf00);
            }

            .stat-card-primary::before {
                background: linear-gradient(90deg, #f4b802, #0056b3);
            }

            .stat-card-warning::before {
                background: linear-gradient(90deg, #ffc107, #e0a800);
            }

            .stat-card-info::before {
                background: linear-gradient(90deg, #17a2b8, #138496);
            }

            .stat-card-success::before {
                background: linear-gradient(90deg, #28a745, #1e7e34);
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: 700;
                color: #333;
                margin-bottom: 0.5rem;
            }

            .stat-label {
                font-size: 1rem;
                color: #666;
                margin-bottom: 0.25rem;
            }

            .stat-sublabel {
                font-size: 0.875rem;
                color: #999;
            }

            .stat-icon {
                font-size: 2.5rem;
                color: #e9ecef;
                opacity: 0.7;
            }

            .chart-card,
            .modern-card {
                background: white;
                border-radius: 1rem;
                border: none;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }

            .chart-card:hover,
            .modern-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            }

            .card-header {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-bottom: 1px solid #dee2e6;
                border-radius: 1rem 1rem 0 0 !important;
            }

            .card-title {
                font-size: 1.2rem;
                font-weight: 600;
                margin-bottom: 0.25rem;
            }

            .card-subtitle {
                font-size: 0.9rem;
                color: #6c757d;
                margin-bottom: 0;
            }

            .modern-table {
                border-collapse: separate;
                border-spacing: 0;
            }

            .modern-table th {
                background: #f8f9fa;
                border: none;
                font-weight: 600;
                color: #495057;
                padding: 1rem 0.75rem;
            }

            .modern-table td {
                border: none;
                padding: 1rem 0.75rem;
                vertical-align: middle;
            }

            .modern-table tbody tr {
                transition: all 0.2s ease;
            }

            .modern-table tbody tr:hover {
                background: #f8f9fa;
                transform: scale(1.02);
            }

            .property-info h6 {
                color: #333;
                font-weight: 600;
            }

            .badge {
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
                font-weight: 500;
                border-radius: 0.5rem;
            }

            .empty-state {
                text-align: center;
                padding: 3rem 2rem;
                color: #6c757d;
            }

            .empty-state i {
                margin-bottom: 1rem;
            }

            .notifications-list {
                max-height: 300px;
                overflow-y: auto;
            }

            .notification-item {
                display: flex;
                align-items: flex-start;
                padding: 1rem;
                margin-bottom: 1rem;
                background: #f8f9fa;
                border-radius: 0.5rem;
                transition: all 0.2s ease;
            }

            .notification-item:hover {
                background: #e9ecef;
                transform: translateX(5px);
            }

            .notification-icon {
                margin-right: 1rem;
                font-size: 1.2rem;
            }

            .notification-content {
                flex: 1;
            }

            .notification-title {
                font-size: 0.9rem;
                font-weight: 600;
                margin-bottom: 0.25rem;
            }

            .notification-message {
                font-size: 0.8rem;
                color: #6c757d;
                margin-bottom: 0.25rem;
            }

            .notification-time {
                font-size: 0.7rem;
                color: #999;
            }

            .quick-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }

            .quick-action-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: 1rem;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-radius: 0.5rem;
                text-decoration: none;
                color: #495057;
                transition: all 0.3s ease;
            }

            .quick-action-btn:hover {
                color: #f4b802;
                background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                transform: translateY(-2px);
                text-decoration: none;
            }

            .quick-action-btn i {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }

            .quick-action-btn span {
                font-size: 0.8rem;
                font-weight: 500;
            }

            .alert-profile-incomplete {
                background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
                border: 1px solid #ffeaa7;
                border-radius: 0.5rem;
                margin-bottom: 2rem;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .alert-profile-incomplete:hover {
                background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(253, 203, 110, 0.3);
            }

            @media (max-width: 768px) {
                .dashboard-header {
                    text-align: center;
                    padding: 1.5rem;
                }

                .header-actions {
                    margin-top: 1rem;
                }

                .stat-number {
                    font-size: 2rem;
                }

                .quick-actions {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endsection
</x-app-layout>
