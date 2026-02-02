<x-admin-layout title="Laporan Keuangan">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Keuangan</h1>
        <div>
            <a href="{{ route('admin.reports.export.financial', request()->all()) }}"
                class="d-none d-sm-inline-block btn btn-success shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Export CSV
            </a>
            <a href="{{ route('admin.reports.export-financial-pdf', request()->all()) }}"
                class="d-none d-sm-inline-block btn btn-danger shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <!-- Warning Alert -->
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div>
                Silakan filter data terlebih dahulu sebelum mencetak laporan.
            </div>
        </div>

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reports.financial') }}" method="GET" id="filter-form">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date"
                                value="{{ $startDate }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date"
                                value="{{ $endDate }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="property_id">Properti</label>
                            <select class="form-control" id="property_id" name="property_id">
                                <option value="">Semua Properti</option>
                                @foreach ($properties as $property)
                                    <option value="{{ $property->id }}"
                                        {{ $propertyId == $property->id ? 'selected' : '' }}>
                                        {{ $property->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status">Status Pembayaran</label>
                            @php
                                $statusOptions = [
                                    'pending' => 'Pending',
                                    'verified' => 'Verified',
                                    'rejected' => 'Rejected',
                                    'paid' => 'Paid',
                                    'expired' => 'Expired',
                                    'cancelled' => 'Cancelled',
                                    'refunded' => 'Refunded',
                                ];
                            @endphp

                            <select class="form-control" id="status" name="status">
                                <option value="">Semua Status</option>
                                @foreach ($statusOptions as $key => $label)
                                    <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>
                                        {{ $label }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.reports.financial') }}" class="btn btn-secondary ml-2">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($totalPending, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rejected</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($totalRejected, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Expired</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($totalExpired, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hourglass-end fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Cancelled</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">Rp
                                {{ number_format($totalCancelled, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ban fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalPayments, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Revenue by Property Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pendapatan Berdasarkan Properti</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="revenueByPropertyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Midtrans Payment Types Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pembayaran Berdasarkan Tipe Midtrans</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="paymentTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Trend Chart -->
    @if (count($monthlyTrend) > 1)
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tren Bulanan Periode
                            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
                            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-line">
                            <canvas id="monthlyTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Payment Details Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Pembayaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tanggal Bayar</th>
                            <th>Kode Pembayaran</th>
                            <th>Kode Booking</th>
                            <th>Properti</th>
                            <th>Penyewa</th>
                            <th>Tipe Pembayaran</th>
                            <th>Jumlah</th>
                            <th>Tipe Midtrans</th>
                            <th>Order ID</th>
                            <th>Status</th>
                            <th>Diverifikasi Oleh</th>
                            <th>Tanggal Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                                <td>{{ $payment->payment_code }}</td>
                                <td>{{ $payment->booking->booking_code }}</td>
                                <td>{{ $payment->booking->property->name }}</td>
                                <td>{{ $payment->booking->user->name }}</td>
                                <td>
                                    <span
                                        class="badge badge-success">Bulanan</span>
                                    {{-- <span
                                        class="badge badge-success">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span> --}}
                                </td>
                                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td>{{ $payment->midtrans_payment_type ?: 'Midtrans' }}</td>
                                <td>{{ $payment->midtrans_order_id ?: '-' }}</td>
                                <td>
                                    @switch($payment->status)
                                        @case('verified')
                                            <span class="badge badge-success">Verified</span>
                                        @break

                                        @case('paid')
                                            <span class="badge badge-primary">Paid</span>
                                        @break

                                        @case('pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @break

                                        @case('rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @break

                                        @case('expired')
                                            <span class="badge badge-secondary">Expired</span>
                                        @break

                                        @case('cancelled')
                                            <span class="badge badge-dark">Cancelled</span>
                                        @break

                                        @case('refunded')
                                            <span class="badge badge-info">Refunded</span>
                                        @break

                                        @default
                                            <span class="badge badge-light">Unknown</span>
                                    @endswitch
                                </td>

                                <td>{{ $payment->verifier ? $payment->verifier->name : 'N/A' }}</td>
                                <td>{{ $payment->verified_at ? \Carbon\Carbon::parse($payment->verified_at)->format('d/m/Y H:i') : 'N/A' }}
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">Tidak ada data pembayaran yang tersedia</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                // Set new default font family and font color to mimic Bootstrap's default styling
                Chart.defaults.global.defaultFontFamily = 'Nunito',
                    '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
                Chart.defaults.global.defaultFontColor = '#858796';

                document.addEventListener('DOMContentLoaded', function() {
                    // Revenue by Property Chart
                    var propertyCtx = document.getElementById("revenueByPropertyChart");
                    var propertyLabels = [];
                    var propertyData = [];

                    @foreach ($revenueByProperty->take(10) as $property => $data)
                        propertyLabels.push("{{ $property }}");
                        propertyData.push({{ $data['total'] }});
                    @endforeach

                    var myBarChart = new Chart(propertyCtx, {
                        type: 'bar',
                        data: {
                            labels: propertyLabels,
                            datasets: [{
                                label: "Pendapatan",
                                backgroundColor: "#4e73df",
                                hoverBackgroundColor: "#2e59d9",
                                borderColor: "#4e73df",
                                data: propertyData,
                            }],
                        },
                        options: {
                            maintainAspectRatio: false,
                            layout: {
                                padding: {
                                    left: 10,
                                    right: 25,
                                    top: 25,
                                    bottom: 0
                                }
                            },
                            scales: {
                                xAxes: [{
                                    time: {
                                        unit: 'property'
                                    },
                                    gridLines: {
                                        display: false,
                                        drawBorder: false
                                    },
                                    ticks: {
                                        maxTicksLimit: 10
                                    },
                                    maxBarThickness: 50,
                                }],
                                yAxes: [{
                                    ticks: {
                                        min: 0,
                                        maxTicksLimit: 5,
                                        padding: 10,
                                        callback: function(value, index, values) {
                                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                        }
                                    },
                                    gridLines: {
                                        color: "rgb(234, 236, 244)",
                                        zeroLineColor: "rgb(234, 236, 244)",
                                        drawBorder: false,
                                        borderDash: [2],
                                        zeroLineBorderDash: [2]
                                    }
                                }],
                            },
                            legend: {
                                display: false
                            },
                            tooltips: {
                                titleMarginBottom: 10,
                                titleFontColor: '#6e707e',
                                titleFontSize: 14,
                                backgroundColor: "rgb(255,255,255)",
                                bodyFontColor: "#858796",
                                borderColor: '#dddfeb',
                                borderWidth: 1,
                                xPadding: 15,
                                yPadding: 15,
                                displayColors: false,
                                caretPadding: 10,
                                callbacks: {
                                    label: function(tooltipItem, chart) {
                                        return 'Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(
                                            tooltipItem.yLabel);
                                    }
                                }
                            },
                        }
                    });

                    // Midtrans Payment Types Pie Chart
                    var typeCtx = document.getElementById("paymentTypeChart");
                    var typeLabels = [];
                    var typeData = [];
                    var typeColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'];

                    @foreach ($paymentsByMidtransType as $type => $data)
                        typeLabels.push("{{ $type ?: 'Midtrans' }}");
                        typeData.push({{ $data['total'] }});
                    @endforeach

                    var myPieChart = new Chart(typeCtx, {
                        type: 'doughnut',
                        data: {
                            labels: typeLabels,
                            datasets: [{
                                data: typeData,
                                backgroundColor: typeColors,
                                hoverBorderColor: "rgba(234, 236, 244, 1)",
                            }],
                        },
                        options: {
                            maintainAspectRatio: false,
                            tooltips: {
                                backgroundColor: "rgb(255,255,255)",
                                bodyFontColor: "#858796",
                                borderColor: '#dddfeb',
                                borderWidth: 1,
                                xPadding: 15,
                                yPadding: 15,
                                displayColors: false,
                                caretPadding: 10,
                                callbacks: {
                                    label: function(tooltipItem, chart) {
                                        var dataLabel = chart.labels[tooltipItem.index];
                                        var value = chart.datasets[tooltipItem.datasetIndex].data[tooltipItem
                                            .index];
                                        return dataLabel + ': Rp ' + new Intl.NumberFormat('id-ID').format(
                                            value);
                                    }
                                }
                            },
                            legend: {
                                display: false
                            },
                            cutoutPercentage: 80,
                        },
                    });

                    @if (count($monthlyTrend) > 1)
                        // Monthly Trend Line Chart
                        var trendCtx = document.getElementById("monthlyTrendChart");
                        var trendLabels = [];
                        var trendData = [];

                        @foreach ($monthlyTrend as $trend)
                            trendLabels.push("{{ $trend['month'] }}");
                            trendData.push({{ $trend['total'] }});
                        @endforeach

                        var myLineChart = new Chart(trendCtx, {
                            type: 'line',
                            data: {
                                labels: trendLabels,
                                datasets: [{
                                    label: "Pendapatan",
                                    lineTension: 0.3,
                                    backgroundColor: "rgba(78, 115, 223, 0.05)",
                                    borderColor: "#4e73df",
                                    pointRadius: 3,
                                    pointBackgroundColor: "#4e73df",
                                    pointBorderColor: "#4e73df",
                                    pointHoverRadius: 3,
                                    pointHoverBackgroundColor: "#4e73df",
                                    pointHoverBorderColor: "#4e73df",
                                    pointHitRadius: 10,
                                    pointBorderWidth: 2,
                                    data: trendData,
                                }],
                            },
                            options: {
                                maintainAspectRatio: false,
                                layout: {
                                    padding: {
                                        left: 10,
                                        right: 25,
                                        top: 25,
                                        bottom: 0
                                    }
                                },
                                scales: {
                                    xAxes: [{
                                        time: {
                                            unit: 'date'
                                        },
                                        gridLines: {
                                            display: false,
                                            drawBorder: false
                                        },
                                        ticks: {
                                            maxTicksLimit: 7
                                        }
                                    }],
                                    yAxes: [{
                                        ticks: {
                                            maxTicksLimit: 5,
                                            padding: 10,
                                            callback: function(value, index, values) {
                                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(
                                                    value);
                                            }
                                        },
                                        gridLines: {
                                            color: "rgb(234, 236, 244)",
                                            zeroLineColor: "rgb(234, 236, 244)",
                                            drawBorder: false,
                                            borderDash: [2],
                                            zeroLineBorderDash: [2]
                                        }
                                    }],
                                },
                                legend: {
                                    display: false
                                },
                                tooltips: {
                                    backgroundColor: "rgb(255,255,255)",
                                    bodyFontColor: "#858796",
                                    titleMarginBottom: 10,
                                    titleFontColor: '#6e707e',
                                    titleFontSize: 14,
                                    borderColor: '#dddfeb',
                                    borderWidth: 1,
                                    xPadding: 15,
                                    yPadding: 15,
                                    displayColors: false,
                                    intersect: false,
                                    mode: 'index',
                                    caretPadding: 10,
                                    callbacks: {
                                        label: function(tooltipItem, chart) {
                                            return 'Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(
                                                tooltipItem.yLabel);
                                        }
                                    }
                                }
                            }
                        });
                    @endif

                    // Initialize DataTable
                    $('#dataTable').DataTable({
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json'
                        },
                        order: [
                            [0, 'desc']
                        ], // Order by payment date desc
                        pageLength: 25
                    });
                });
            </script>
        @endpush
    </x-admin-layout>
