<x-admin-layout title="Statistik Rekening Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Statistik Rekening Pembayaran</h1>
        <a href="{{ route('admin.payment-accounts.index') }}"
            class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Total Per Rekening Card -->
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Total Penerimaan Per Rekening</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Bank</th>
                                    <th>Nomor Rekening</th>
                                    <th>Nama Pemilik</th>
                                    <th>Jumlah Transaksi</th>
                                    <th>Total Penerimaan</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accountStats as $stat)
                                    <tr>
                                        <td>{{ $stat->bank_name }}</td>
                                        <td>{{ $stat->account_number }}</td>
                                        <td>{{ $stat->account_name }}</td>
                                        <td class="text-center">{{ $stat->total_payments }}</td>
                                        <td class="text-right">Rp {{ number_format($stat->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.payment-accounts.show', $stat->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Chart Card -->
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Penerimaan Bulanan (12 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="monthlyPaymentsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const monthNames = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                // Data for monthly chart
                const monthlyData = @json($monthlyStats);
                const labels = [];
                const data = [];

                // Prepare last 12 months data
                const today = new Date();
                for (let i = 11; i >= 0; i--) {
                    const d = new Date(today);
                    d.setMonth(today.getMonth() - i);
                    const monthYear = monthNames[d.getMonth()] + ' ' + d.getFullYear();
                    labels.unshift(monthYear);

                    // Find matching data or use 0
                    const matchingMonth = monthlyData.find(item =>
                        parseInt(item.year) === d.getFullYear() &&
                        parseInt(item.month) === (d.getMonth() + 1)
                    );

                    data.unshift(matchingMonth ? parseFloat(matchingMonth.monthly_amount) : 0);
                }

                // Create monthly chart
                const ctx = document.getElementById('monthlyPaymentsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Penerimaan (Rp)',
                            data: data,
                            backgroundColor: 'rgba(78, 115, 223, 0.5)',
                            borderColor: 'rgba(78, 115, 223, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush

</x-admin-layout>
