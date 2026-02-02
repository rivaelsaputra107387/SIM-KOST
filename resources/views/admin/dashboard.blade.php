<x-admin-layout title="Admin Dashboard">
    <!-- Welcome Section -->
    <div class="card bg-gradient-primary text-white mb-4">
        <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div>
                <h4 class="mb-1">Selamat datang, {{ auth()->user()->name }}! 👋</h4>
                <p class="mb-0 opacity-75">
                    Anda telah login sebagai
                    <span class="badge bg-light text-primary">Admin</span>
                    <span class="ms-2">Terakhir login: {{ now()->subHours(3)->format('d M Y, H:i') }} WIB</span>
                </p>
            </div>
            <div class="text-end">
                <h5 class="mb-0">{{ now()->format('l, d F Y') }}</h5>
                <span class="opacity-75" id="live-time">{{ now()->format('H:i:s') }} WIB</span>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-xl-2">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="fs-3 text-primary mb-2">
                        <i class="fas fa-home"></i>
                    </div>
                    <h5 class="card-title mb-0">Total Kontrakan</h5>
                    <h2 class="mt-2 mb-0">{{ $stats['properties'] }}</h2>
                    <div class="small text-muted">
                        {{ $stats['availableProperties'] }} tersedia
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="fs-3 text-success mb-2">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 class="card-title mb-0">Total Penyewa</h5>
                    <h2 class="mt-2 mb-0">{{ $stats['users'] }}</h2>
                    <div class="small text-muted">
                        Pengguna terdaftar
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="fs-3 text-info mb-2">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h5 class="card-title mb-0">Booking Aktif</h5>
                    <h2 class="mt-2 mb-0">{{ $stats['activeBookings'] }}</h2>
                    <div class="small text-muted">
                        Sewa berjalan
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="fs-3 text-warning mb-2">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h5 class="card-title mb-0">Pembayaran</h5>
                    <h2 class="mt-2 mb-0">{{ $stats['pendingPayments'] }}</h2>
                    <div class="small text-muted">
                        Menunggu verifikasi
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="card text-center h-100">
                <div class="card-body">
                    <div class="fs-3 text-success mb-2">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h5 class="card-title mb-0">Pendapatan</h5>
                    <h2 class="mt-2 mb-0">{{ number_format($monthlyRevenue / 1000000, 1) }}jt</h2>
                    <div class="small text-muted">
                        Bulan ini
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Lists Section -->
    <div class="row g-4">
        <!-- Monthly Bookings Chart -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik Booking Tahun {{ $currentYear ?? now()->year }}</h5>
                </div>
                <div class="card-body">
                    <canvas id="bookingsChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Revenue Summary -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ringkasan Pendapatan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <div>
                            <h6 class="mb-0">Bulan Ini</h6>
                            <span class="text-muted small">{{ now()->format('F Y') }}</span>
                        </div>
                        <h4 class="text-success mb-0">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Tahun Ini</h6>
                            <span class="text-muted small">{{ now()->year }}</span>
                        </div>
                        <h4 class="text-primary mb-0">Rp {{ number_format($yearlyRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <div class="text-center mt-4">
                        <a href="{{ route('admin.reports.financial') }}" class="btn btn-outline-primary">
                            <i class="fas fa-chart-line me-2"></i>Lihat Laporan Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Bookings -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Booking Terbaru</h5>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">Lihat
                        Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Penyewa</th>
                                    <th>Kontrakan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBookings as $booking)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}">
                                                {{ $booking->booking_code }}
                                            </a>
                                        </td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->property->name }}</td>
                                        <td>
                                            @if ($booking->status == 'confirmed')
                                                <span class="badge bg-success">Confirmed</span>
                                            @elseif($booking->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-info">{{ ucfirst($booking->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $booking->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">Belum ada booking terbaru</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Payments -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Pembayaran Menunggu Verifikasi</h5>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary">Lihat
                        Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Penyewa</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPayments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_code }}</td>
                                        <td>{{ $payment->booking->user->name }}</td>
                                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                        <td>{{ $payment->payment_method }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.payments.verify', $payment) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="fas fa-check-circle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3">Tidak ada pembayaran yang menunggu
                                            verifikasi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Rated Properties -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Kontrakan dengan Rating Tertinggi</h5>
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-outline-primary">Lihat
                        Semua Kontrakan</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse($topProperties as $property)
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="card h-100 shadow-sm">
                                    <img src="{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : asset('images/property-placeholder.jpg') }}"
                                        class="card-img-top" alt="{{ $property->name }}"
                                        style="height: 180px; object-fit: cover;">
                                    <div class="card-body">
                                        <h6 class="card-title mb-1">{{ $property->name }}</h6>
                                        <div class="d-flex align-items-center small mb-2">
                                            <div class="text-warning me-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= round($property->average_rating))
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="text-muted">({{ $property->reviews_count }} ulasan)</span>
                                        </div>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $property->city }},
                                            {{ $property->province }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-primary">Rp
                                                {{ number_format($property->monthly_price, 0, ',', '.') }}</span>
                                            <a href="{{ route('admin.properties.show', $property) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-center py-4">Belum ada kontrakan dengan rating</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Live Time
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                document.getElementById('live-time').textContent = timeString + ' WIB';
            }

            setInterval(updateTime, 1000);

            // Monthly Bookings Chart
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('bookingsChart').getContext('2d');

                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                const chartData = @json($chartData);
                const dataValues = [];

                for (let i = 1; i <= 12; i++) {
                    dataValues.push(chartData[i] || 0);
                }

                const chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Total Booking',
                            data: dataValues,
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-admin-layout>
