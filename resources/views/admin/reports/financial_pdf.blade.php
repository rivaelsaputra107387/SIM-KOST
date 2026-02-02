<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan PDF</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 15px;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #4e73df;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 8px 0;
            color: #4e73df;
        }

        .header .subtitle {
            font-size: 12px;
            color: #666;
            margin: 3px 0;
        }

        .filter-info {
            background-color: #f8f9fc;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #4e73df;
        }

        .filter-info h3 {
            font-size: 12px;
            margin: 0 0 8px 0;
            color: #4e73df;
            font-weight: bold;
        }

        .filter-row {
            display: inline-block;
            margin-right: 20px;
            margin-bottom: 5px;
        }

        .filter-label {
            font-weight: bold;
            color: #5a5c69;
        }

        .summary-cards {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-card {
            display: table-cell;
            width: 16.66%;
            padding: 10px;
            margin-right: 1%;
            background-color: #f8f9fc;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid;
        }

        .card-primary {
            border-left-color: #4e73df;
        }

        .card-warning {
            border-left-color: #f6c23e;
        }

        .card-danger {
            border-left-color: #e74a3b;
        }

        .card-secondary {
            border-left-color: #6c757d;
        }

        .card-dark {
            border-left-color: #343a40;
        }

        .card-info {
            border-left-color: #36b9cc;
        }

        .card-title {
            font-size: 8px;
            font-weight: bold;
            color: #5a5c69;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .card-value {
            font-size: 12px;
            font-weight: bold;
            color: #5a5c69;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #4e73df;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e3e6f0;
        }

        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .stats-column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 15px;
        }

        .stats-item {
            display: table;
            width: 100%;
            margin-bottom: 8px;
            padding: 8px;
            background-color: #f8f9fc;
            border-radius: 4px;
        }

        .stats-item-left {
            display: table-cell;
            vertical-align: middle;
        }

        .stats-item-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
            font-weight: bold;
        }

        .stats-name {
            font-weight: bold;
            color: #5a5c69;
        }

        .stats-count {
            font-size: 9px;
            color: #858796;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 8px;
        }

        th {
            background-color: #4e73df;
            color: white;
            padding: 8px 3px;
            text-align: left;
            font-weight: bold;
            font-size: 8px;
        }

        td {
            padding: 6px 3px;
            border-bottom: 1px solid #e3e6f0;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f8f9fc;
        }

        .status-badge {
            padding: 3px 6px;
            border-radius: 3px;
            color: white;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-verified {
            background-color: #1cc88a;
        }

        .status-pending {
            background-color: #f6c23e;
            color: #333;
        }

        .status-rejected {
            background-color: #e74a3b;
        }

        .status-paid {
            background-color: #007bff;
        }

        .status-expired {
            background-color: #6c757d;
        }

        .status-cancelled {
            background-color: #343a40;
        }

        .status-refunded {
            background-color: #17a2b8;
        }

        .payment-type-badge {
            padding: 2px 5px;
            border-radius: 3px;
            background-color: #1cc88a;
            color: white;
            font-size: 7px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #858796;
            border-top: 1px solid #e3e6f0;
            padding-top: 15px;
        }

        .no-data {
            text-align: center;
            color: #858796;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN KEUANGAN</h1>
        <div class="subtitle">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
        @if(!empty($status))
            <div class="subtitle">Status: {{ ucfirst($status) }}</div>
        @endif
        <div class="subtitle">Tanggal Export: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</div>
    </div>

    <!-- Filter Information -->
    <div class="filter-info">
        <h3>Informasi Filter</h3>
        <div class="filter-row">
            <span class="filter-label">Periode:</span> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </div>
        @if(!empty($status))
            <div class="filter-row">
                <span class="filter-label">Status:</span> {{ ucfirst($status) }}
            </div>
        @endif
        @if(!empty($filterDescriptions))
            @foreach($filterDescriptions as $description)
                <div class="filter-row">
                    {{ $description }}
                </div>
            @endforeach
        @endif
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card card-primary">
            <div class="card-title">Total Revenue</div>
            <div class="card-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card card-warning">
            <div class="card-title">Total Pending</div>
            <div class="card-value">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card card-danger">
            <div class="card-title">Total Rejected</div>
            <div class="card-value">Rp {{ number_format($totalRejected, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card card-secondary">
            <div class="card-title">Total Expired</div>
            <div class="card-value">Rp {{ number_format($totalExpired, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card card-dark">
            <div class="card-title">Total Cancelled</div>
            <div class="card-value">Rp {{ number_format($totalCancelled, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card card-info">
            <div class="card-title">Total Transaksi</div>
            <div class="card-value">{{ number_format($payments->count(), 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Statistics Grid -->
    @if ($paymentsByMidtransType->count() > 0)
        <div class="stats-grid">
            <!-- Midtrans Payment Types -->
            <div class="stats-column">
                <div class="section-title">Pembayaran Berdasarkan Tipe Midtrans</div>
                @forelse($paymentsByMidtransType as $type => $data)
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">{{ $type ?: 'Midtrans' }}</div>
                            <div class="stats-count">{{ $data['count'] }} transaksi</div>
                        </div>
                        <div class="stats-item-right">
                            Rp {{ number_format($data['total'], 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="no-data">Tidak ada data tipe pembayaran Midtrans</div>
                @endforelse
            </div>

            <!-- Empty column or additional stats -->
            <div class="stats-column">
                <div class="section-title">Statistik Tambahan</div>
                <div class="stats-item">
                    <div class="stats-item-left">
                        <div class="stats-name">Tingkat Sukses</div>
                        <div class="stats-count">Verified + Paid</div>
                    </div>
                    <div class="stats-item-right">
                        {{ $payments->count() > 0 ? number_format(($payments->whereIn('status', ['verified', 'paid'])->count() / $payments->count()) * 100, 1) : 0 }}%
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Payment Details Table -->
    <div class="section">
        <div class="section-title">Detail Pembayaran ({{ $payments->count() }} transaksi)</div>
        @if ($payments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 8%;">Tanggal</th>
                        <th style="width: 10%;">Kode Payment</th>
                        <th style="width: 10%;">Kode Booking</th>
                        <th style="width: 15%;">Properti</th>
                        <th style="width: 12%;">Penyewa</th>
                        <th style="width: 8%;">Tipe</th>
                        <th style="width: 10%;">Jumlah</th>
                        <th style="width: 10%;">Tipe Midtrans</th>
                        <th style="width: 10%;">Order ID</th>
                        <th style="width: 7%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                            <td>{{ $payment->payment_code }}</td>
                            <td>{{ $payment->booking->booking_code }}</td>
                            <td>{{ $payment->booking->property->name }}</td>
                            <td>{{ $payment->booking->user->name }}</td>
                            <td>
                                <span  class="payment-type-badge">Bulanan</span>
                                {{-- <span
                                    class="payment-type-badge">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</span> --}}
                            </td>
                            <td class="text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->midtrans_payment_type ?: 'Midtrans' }}</td>
                            <td>{{ $payment->midtrans_order_id ?: '-' }}</td>
                            <td class="text-center">
                                @switch($payment->status)
                                    @case('verified')
                                        <span class="status-badge status-verified">Verified</span>
                                        @break
                                    @case('paid')
                                        <span class="status-badge status-paid">Paid</span>
                                        @break
                                    @case('pending')
                                        <span class="status-badge status-pending">Pending</span>
                                        @break
                                    @case('rejected')
                                        <span class="status-badge status-rejected">Rejected</span>
                                        @break
                                    @case('expired')
                                        <span class="status-badge status-expired">Expired</span>
                                        @break
                                    @case('cancelled')
                                        <span class="status-badge status-cancelled">Cancelled</span>
                                        @break
                                    @case('refunded')
                                        <span class="status-badge status-refunded">Refunded</span>
                                        @break
                                    @default
                                        <span class="status-badge status-pending">Unknown</span>
                                @endswitch
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                Tidak ada data pembayaran yang tersedia untuk periode dan filter yang dipilih.
            </div>
        @endif
    </div>

    <!-- Summary Footer -->
    @if ($payments->count() > 0)
        <div class="section">
            <div class="section-title">Ringkasan Laporan</div>
            <div class="stats-grid">
                <div class="stats-column">
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Total Transaksi</div>
                        </div>
                        <div class="stats-item-right">
                            {{ number_format($payments->count(), 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Transaksi Berhasil</div>
                        </div>
                        <div class="stats-item-right">
                            {{ number_format($payments->whereIn('status', ['verified', 'paid'])->count(), 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Transaksi Pending</div>
                        </div>
                        <div class="stats-item-right">
                            {{ number_format($payments->where('status', 'pending')->count(), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                <div class="stats-column">
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Total Nominal</div>
                        </div>
                        <div class="stats-item-right">
                            Rp {{ number_format($payments->sum('amount'), 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Total Berhasil</div>
                        </div>
                        <div class="stats-item-right">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-item-left">
                            <div class="stats-name">Total Pending</div>
                        </div>
                        <div class="stats-item-right">
                            Rp {{ number_format($totalPending, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
        <p>© {{ date('Y') }} Sistem Manajemen Properti - Laporan Keuangan</p>
    </div>
</body>

</html>
