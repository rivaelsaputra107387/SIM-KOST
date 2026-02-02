<x-app-layout title="Detail Pemesanan">
    @section('css')
   
    <style>
        /* Custom color scheme */
        :root {
            --primary-color: #071658;
            --secondary-color: #ffb603;
            --primary-light: #0f2878;
            --secondary-light: #ffc133;
            --text-primary: #071658;
            --text-light: #ffffff;
        }

        /* Header styling */
        .az-dashboard-title {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        .az-dashboard-text {
            color: var(--primary-color);
            opacity: 0.8;
        }

        /* Button styling */
        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: var(--text-light) !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-light) !important;
            border-color: var(--primary-light) !important;
        }

        .btn-secondary {
            background-color: var(--secondary-color) !important;
            border-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-light) !important;
            border-color: var(--secondary-light) !important;
        }

        .btn-info {
            background-color: var(--secondary-color) !important;
            border-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        .btn-info:hover {
            background-color: var(--secondary-light) !important;
            border-color: var(--secondary-light) !important;
        }

        .btn-success {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: var(--text-light) !important;
        }

        /* Card styling */
        .card {
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 10px rgba(7, 22, 88, 0.1);
        }

        .card-header {
            background-color: var(--primary-color) !important;
            border-bottom: 1px solid var(--primary-color);
        }

        .card-header .card-title {
            color: var(--text-light) !important;
            margin-bottom: 0;
        }

        .card-title {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        /* Badge styling */
        .badge-warning {
            background-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        .badge-info {
            background-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        .badge-success {
            background-color: #28a745 !important;
        }

        .badge-danger {
            background-color: #dc3545 !important;
        }

        .badge-secondary {
            background-color: #6c757d !important;
        }

        /* Alert styling */
        .alert-info {
            background-color: rgba(255, 182, 3, 0.1) !important;
            border-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        .alert-info .alert-heading {
            color: var(--primary-color) !important;
        }

        .alert-warning {
            background-color: rgba(255, 182, 3, 0.1) !important;
            border-color: var(--secondary-color) !important;
            color: var(--text-primary) !important;
        }

        /* Table styling */
        .table th {
            background-color: var(--primary-color) !important;
            color: var(--text-light) !important;
            border-color: var(--primary-color) !important;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(7, 22, 88, 0.05) !important;
        }

        .table-bordered {
            border-color: var(--primary-color) !important;
        }

        .table-bordered th,
        .table-bordered td {
            border-color: rgba(7, 22, 88, 0.2) !important;
        }

        /* Timeline styling */
        .timeline-activity .timeline-item {
            border-left: 2px solid var(--secondary-color);
            padding-left: 20px;
            margin-bottom: 20px;
            position: relative;
        }

        .timeline-activity .timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--secondary-color);
        }

        .timeline-time {
            color: var(--primary-color) !important;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .timeline-body strong {
            color: var(--primary-color) !important;
        }

        /* Modal styling */
        .modal-header {
            background-color: var(--primary-color) !important;
            color: var(--text-light) !important;
        }

        .modal-title {
            color: var(--text-light) !important;
        }

        .close {
            color: var(--text-light) !important;
            opacity: 0.8;
        }

        .close:hover {
            color: var(--text-light) !important;
            opacity: 1;
        }

        /* Dropdown styling */
        .dropdown-menu {
            border: 1px solid rgba(7, 22, 88, 0.2);
        }

        .dropdown-item:hover {
            background-color: rgba(7, 22, 88, 0.1) !important;
            color: var(--primary-color) !important;
        }

        /* Custom property card styling */
        .property-card {
            background: linear-gradient(135deg, rgba(7, 22, 88, 0.05) 0%, rgba(255, 182, 3, 0.05) 100%);
            border: 1px solid rgba(7, 22, 88, 0.1);
        }

        /* Strong text styling */
        strong {
            color: var(--primary-color) !important;
        }
    </style>
 @endsection
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Detail Pemesanan</h2>
                    <p class="az-dashboard-text">Kode Pemesanan: {{ $booking->booking_code }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.bookings.index') }}" class="btn btn-secondary btn-sm">Kembali ke Pemesanan</a>

                    @if ($booking->status === 'pending')
                        <a href="{{ route('user.payments.create', $booking->id) }}"
                            class="btn btn-primary btn-sm">Lakukan
                            Pembayaran</a>

                                                    <a href="{{ route('user.payments.download-pdf', $booking->id) }}" class="btn btn-danger btn-sm"><i class="fa fa-download"></i> Unduh Invoice</a>

                    @endif

                    @if ($booking->status === 'confirmed')
                        <div class="dropdown">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="bookingActions"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Aksi
                            </button>
                            <div class="dropdown-menu" aria-labelledby="bookingActions">
                                @if (Carbon\Carbon::parse($booking->start_date)->diffInDays(Carbon\Carbon::now()) > 7)
                                    <a href="#" class="dropdown-item" data-toggle="modal"
                                        data-target="#cancelBookingModal">Batalkan Pemesanan</a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($booking->status === 'completed' && !$booking->review)
                        <a href="{{ route('user.bookings.review-form', $booking->id) }}"
                            class="btn btn-success btn-sm">Tulis Ulasan</a>
                    @endif
                </div>
            </div><!-- az-dashboard-one-title -->

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row row-sm mg-b-20">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title mb-3">Informasi Pemesanan</h5>
                                    <p><strong>Status:</strong>
                                        <span
                                            class="badge badge-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'info')) }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </p>
                                    <p><strong>Tanggal Mulai:</strong>
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</p>
                                    <p><strong>Tanggal Selesai:</strong>
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</p>
                                    <p><strong>Durasi:</strong> {{ $booking->duration_months }} bulan</p>
                                    <p><strong>Dibuat Pada:</strong> {{ $booking->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="card-title mb-3">Detail Pembayaran</h5>
                                    <p><strong>Total Harga:</strong> Rp
                                        {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                    <p><strong>Status Pembayaran:</strong>
                                        @php
                                            $status = $booking->invoice->status ?? null;
                                        @endphp

                                        @if ($status)
                                            <span class="badge badge-{{ $status === 'paid' ? 'success' : 'danger' }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Tersedia</span>
                                        @endif

                                    </p>
                                    <p><strong>Jumlah Dibayar:</strong> Rp
                                        {{ $booking->invoice ? number_format($booking->invoice->paid_amount ?? 0, 0, ',', '.') : 'Tidak Tersedia' }}
                                    </p>

                                </div>
                            </div>

                            @if ($booking->notes)
                                <hr>
                                <h5 class="card-title">Catatan</h5>
                                <p>{{ $booking->notes }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Riwayat Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            @if ($booking->payments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mg-b-0">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Kode Pembayaran</th>
                                                <th>Jumlah</th>
                                                <th>Tipe</th>
                                                <th>Metode</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($booking->payments as $payment)
                                                <tr>
                                                    <td>{{ $payment->created_at->format('d M Y') }}</td>
                                                    <td>{{ $payment->payment_code }}</td>
                                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                                    <td>{{ ucfirst($payment->payment_type) }}</td>
                                                    <td>{{ ucfirst($payment->payment_method) }}</td>
                                                    <td>
                                                        @php
                                                            $badgeColors = [
                                                                'pending' => 'warning',
                                                                'verified' => 'success',
                                                                'paid' => 'success',
                                                                'rejected' => 'danger',
                                                                'expired' => 'secondary',
                                                                'cancelled' => 'secondary',
                                                                'refunded' => 'info',
                                                            ];

                                                            $status = $payment->status;
                                                            $badgeClass = $badgeColors[$status] ?? 'dark';
                                                        @endphp

                                                        <span class="badge badge-{{ $badgeClass }}">
                                                            {{ ucfirst($status) }}
                                                        </span>

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada catatan pembayaran ditemukan.</p>
                            @endif
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Timeline Pemesanan</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled timeline-activity">
                                @foreach ($statusHistory as $history)
                                    <li class="timeline-item">
                                        <div class="timeline-time">{{ $history['date'] }}</div>
                                        <div class="timeline-body">
                                            <p class="mg-b-0"><strong>{{ $history['action'] }}</strong></p>
                                            @if ($history['amount'])
                                                <p class="text-muted mg-b-0">Jumlah: Rp
                                                    {{ number_format($history['amount'], 0, ',', '.') }}</p>
                                            @endif
                                            @php
                                                $badgeColors = [
                                                    'pending' => 'warning',
                                                    'verified' => 'success',
                                                    'paid' => 'success',
                                                    'confirmed' => 'success',
                                                    'rejected' => 'danger',
                                                    'expired' => 'secondary',
                                                    'cancelled' => 'secondary',
                                                    'refunded' => 'info',
                                                ];

                                                $status = $history['status'];
                                                $badgeClass = $badgeColors[$status] ?? 'dark';
                                            @endphp

                                            <p class="badge badge-{{ $badgeClass }} mg-t-5">
                                                {{ ucfirst($status) }}
                                            </p>

                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mg-t-20 mg-lg-t-0">
                    <div class="card property-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Informasi Properti</h5>
                        </div>
                        <div class="card-body pd-20">
                            @if ($booking->property->images->count() > 0)
                                <img src="{{ asset('storage/' . $booking->property->images->where('is_primary', true)->first()->image_path ?? $booking->property->images->first()->image_path) }}"
                                    class="img-fluid rounded mb-3" alt="{{ $booking->property->name }}">
                            @endif

                            <h5>{{ $booking->property->name }}</h5>
                            <p><strong>Tipe:</strong> {{ $booking->property->type }}</p>
                            <p><strong>Alamat:</strong> {{ $booking->property->address }},
                                {{ $booking->property->city }}, {{ $booking->property->province }}</p>
                            <p><strong>Ukuran:</strong> {{ $booking->property->size }} m²</p>
                            <p><strong>Kamar Tidur:</strong> {{ $booking->property->bedrooms }}</p>
                            <p><strong>Kamar Mandi:</strong> {{ $booking->property->bathrooms }}</p>
                            <p><strong>Harga Bulanan:</strong> Rp
                                {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</p>

                            @if ($booking->property->amenities->count() > 0)
                                <h6 class="mg-t-20">Fasilitas</h6>
                                <div class="d-flex flex-wrap">
                                    @foreach ($booking->property->amenities as $amenity)
                                        <span class="badge badge-info mg-r-5 mg-b-5">{{ $amenity->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mg-t-20">
                                <a href="{{ route('user.properties.show', $booking->property->id) }}"
                                    class="btn btn-outline-primary btn-block">Lihat Detail Properti</a>
                            </div>
                        </div>
                    </div>

                    @if (
                        !empty($booking->invoice) &&
                            $booking->invoice->status !== 'paid' &&
                            ($booking->status === 'pending' || $booking->status === 'confirmed'))
                        <div class="card mg-t-20">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Informasi Pembayaran</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info" role="alert">
                                    <h6 class="alert-heading">Silakan selesaikan pembayaran Anda</h6>
                                    <p>Untuk mengkonfirmasi pemesanan Anda, silakan selesaikan pembayaran dengan
                                        mengklik tombol
                                        di bawah ini.</p>
                                    <a href="{{ route('user.payments.create', $booking->id) }}"
                                        class="btn btn-primary btn-block">Lakukan Pembayaran</a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered mg-b-0">
                                        <tbody>
                                            <tr>
                                                <th>Nomor Invoice</th>
                                                <td>{{ $booking->invoice->invoice_number }}</td>
                                            </tr>

                                            <tr>
                                                <th>Total Jumlah</th>
                                                <td>Rp
                                                    {{ number_format($booking->invoice->total_amount, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Jatuh Tempo</th>
                                                <td>{{ \Carbon\Carbon::parse($booking->invoice->due_date)->format('d M Y') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div><!-- az-content-body -->
    </div>

    <!-- Cancel Booking Modal -->
    <div class="modal fade" id="cancelBookingModal" tabindex="-1" role="dialog"
        aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelBookingModalLabel">Batalkan Pemesanan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin membatalkan pemesanan ini?</p>
                    <p class="text-danger">Tindakan ini tidak dapat dibatalkan.</p>

                    @if ($booking->status === 'confirmed')
                        <div class="alert alert-warning">
                            <p><strong>Kebijakan Pembatalan:</strong></p>
                            <ul>
                                <li>Pembatalan dalam 7 hari dari tanggal mulai tidak diperbolehkan</li>
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <form action="{{ route('user.bookings.cancel', $booking->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Batalkan Pemesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
