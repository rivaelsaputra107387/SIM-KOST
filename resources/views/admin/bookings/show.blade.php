<!-- admin.bookings.show.blade.php -->
<x-admin-layout title="Detail Booking">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Booking</h1>
        <div>
            <a href="{{ route('admin.bookings.edit', $booking->id) }}"
                class="d-none d-sm-inline-block btn btn-primary shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Booking
            </a>
            <a href="{{ route('admin.bookings.index') }}"
                class="d-none d-sm-inline-block btn btn-secondary shadow-sm ml-2">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Booking Information Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Booking</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Aksi:</div>
                    <a class="dropdown-item" href="{{ route('admin.bookings.edit', $booking->id) }}">
                        <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i> Edit
                    </a>
                    <a class="dropdown-item" href="{{ route('admin.bookings.confirm-destroy', $booking->id) }}">
                        <i class="fas fa-trash fa-sm fa-fw mr-2 text-gray-400"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Kode Booking</th>
                            <td><span class="badge badge-info">{{ $booking->booking_code }}</span></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($booking->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge badge-success">Confirmed</span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="badge badge-danger">Cancelled</span>
                                @elseif($booking->status == 'completed')
                                    <span class="badge badge-secondary">Completed</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Pembuatan</th>
                            <td>{{ $booking->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Selesai</th>
                            <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>Durasi</th>
                            <td>{{ $booking->duration_months }} bulan</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 40%">Total Harga</th>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Total Pembayaran</th>
                            <td class="font-weight-bold">Rp
                                {{ number_format($booking->total_price + $booking->deposit_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Total Terbayar</th>
                            <td>
                                Rp
                                {{ number_format($booking->payments->where('status', 'verified')->sum('amount'), 0, ',', '.') }}
                                <span class="text-muted ml-2">
                                    ({{ round(($booking->payments->where('status', 'verified')->sum('amount') / ($booking->total_price + $booking->deposit_amount)) * 100) }}%)
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Sisa Pembayaran</th>
                            <td
                                class="font-weight-bold {{ $booking->total_price + $booking->deposit_amount - $booking->payments->where('status', 'verified','paid')->sum('amount') <= 0 ? 'text-success' : 'text-danger' }}">
                                Rp
                                {{ number_format($booking->total_price + $booking->deposit_amount - $booking->payments->where('status', 'verified','paid')->sum('amount'), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>{{ $booking->notes ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Property Information -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kontrakan</h6>
                </div>
                <div class="card-body">
                    @if ($booking->property->images->where('is_primary', true)->first())
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . $booking->property->images->where('is_primary', true)->first()->image_path) }}"
                                class="img-fluid rounded" style="max-height: 200px;"
                                alt="{{ $booking->property->name }}">
                        </div>
                    @endif

                    <h5 class="card-title font-weight-bold text-primary">{{ $booking->property->name }}</h5>
                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt text-secondary mr-2"></i>
                        {{ $booking->property->address }}, {{ $booking->property->city }},
                        {{ $booking->property->province }}
                    </p>
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="mb-1"><i class="fas fa-bed text-secondary mr-2"></i>
                                {{ $booking->property->bedrooms }} Kamar Tidur</p>
                            <p class="mb-1"><i class="fas fa-bath text-secondary mr-2"></i>
                                {{ $booking->property->bathrooms }} Kamar Mandi</p>
                            <p class="mb-1"><i class="fas fa-vector-square text-secondary mr-2"></i>
                                {{ $booking->property->size }} m²</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-1">
                                <i class="fas fa-couch text-secondary mr-2"></i>
                                {{ $booking->property->is_furnished ? 'Furnished' : 'Unfurnished' }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-snowflake text-secondary mr-2"></i>
                                {{ $booking->property->has_ac ? 'AC' : 'No AC' }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-wifi text-secondary mr-2"></i>
                                {{ $booking->property->has_wifi ? 'WiFi' : 'No WiFi' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- User Information -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Penyewa</h6>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-3">
                        <div class="col-md-3 text-center">
                            @if ($booking->user->profile && $booking->user->profile->profile_picture)
                                <img src="{{ asset('storage/' . $booking->user->profile->profile_picture) }}"
                                    class="img-profile rounded-circle" style="width: 80px; height: 80px;">
                            @else
                                <img src="{{ asset('img/undraw_profile.svg') }}" class="img-profile rounded-circle"
                                    style="width: 80px; height: 80px;">
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h5 class="card-title font-weight-bold text-primary mb-0">{{ $booking->user->name }}</h5>
                            <p class="text-muted mb-1">{{ $booking->user->email }}</p>
                            @if ($booking->user->profile && $booking->user->profile->phone_number)
                                <p class="mb-0"><i class="fas fa-phone text-secondary mr-2"></i>
                                    {{ $booking->user->profile->phone_number }}</p>
                            @endif
                        </div>
                    </div>

                    @if ($booking->user->profile)
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    @if ($booking->user->profile->address)
                                        <tr>
                                            <th style="width: 40%">Alamat</th>
                                            <td>
                                                {{ $booking->user->profile->address }},
                                                {{ $booking->user->profile->city }},
                                                {{ $booking->user->profile->province }},
                                                {{ $booking->user->profile->postal_code ?: '' }}
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($booking->user->profile->emergency_contact_name)
                                        <tr>
                                            <th>Kontak Darurat</th>
                                            <td>
                                                {{ $booking->user->profile->emergency_contact_name }}
                                                ({{ $booking->user->profile->emergency_contact_phone }})
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($booking->user->profile->id_card_number)
                                        <tr>
                                            <th>No. KTP</th>
                                            <td>{{ $booking->user->profile->id_card_number }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if ($booking->user->profile->id_card_image)
                            <div class="text-center mt-2">
                                <button class="btn btn-sm btn-outline-primary" data-toggle="modal"
                                    data-target="#idCardModal">
                                    <i class="fas fa-id-card fa-sm"></i> Lihat KTP
                                </button>
                            </div>

                            <!-- ID Card Modal -->
                            <div class="modal fade" id="idCardModal" tabindex="-1" role="dialog"
                                aria-labelledby="idCardModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="idCardModalLabel">KTP
                                                {{ $booking->user->name }}</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/' . $booking->user->profile->id_card_image) }}"
                                                class="img-fluid" alt="KTP">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            Pengguna belum melengkapi profil
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Payments List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Pembayaran</h6>
        </div>
        <div class="card-body">
            @if ($booking->payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode Pembayaran</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Tipe</th>
                                <th>Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_code }}</td>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>{{ ucfirst($payment->payment_method) }}</td>
                                    <td>
                                        @if ($payment->payment_type == 'deposit')
                                            <span class="badge badge-info">Deposit</span>
                                        @elseif($payment->payment_type == 'monthly_rent')
                                            <span class="badge badge-primary">Sewa Bulanan</span>
                                        @else
                                            <span
                                                class="badge badge-secondary">{{ ucfirst($payment->payment_type) }}</span>
                                        @endif
                                    </td>
                                <td>
    @php
        $statusBadge = [
            'pending' => ['label' => 'Pending', 'class' => 'badge-warning'],
            'verified' => ['label' => 'Verified', 'class' => 'badge-success'],
            'rejected' => ['label' => 'Rejected', 'class' => 'badge-danger'],
            'paid' => ['label' => 'Paid', 'class' => 'badge-primary'],
            'expired' => ['label' => 'Expired', 'class' => 'badge-secondary'],
            'cancelled' => ['label' => 'Cancelled', 'class' => 'badge-dark'],
            'refunded' => ['label' => 'Refunded', 'class' => 'badge-info'],
        ];

        $status = $payment->status;
    @endphp

    <span class="badge {{ $statusBadge[$status]['class'] ?? 'badge-light' }}">
        {{ $statusBadge[$status]['label'] ?? ucfirst($status) }}
    </span>
</td>


                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    Belum ada riwayat pembayaran untuk booking ini.
                </div>
            @endif
        </div>
    </div>

    <!-- Invoice Information -->
    @if (isset($booking->invoice))
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Invoice</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 40%">Nomor Invoice</th>
                                <td><span class="badge badge-info">{{ $booking->invoice->invoice_number }}</span></td>
                            </tr>
                            <tr>
                                <th>Tanggal Penerbitan</th>
                                <td>{{ \Carbon\Carbon::parse($booking->invoice->issue_date)->format('d-m-Y') }}</td>
                            </tr>
                            <tr>
                                <th>Jatuh Tempo</th>
                                <td>{{ \Carbon\Carbon::parse($booking->invoice->due_date)->format('d-m-Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 40%">Total Tagihan</th>
                                <td>Rp {{ number_format($booking->invoice->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Terbayar</th>
                                <td>Rp {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Sisa Tagihan</th>
                                <td
                                    class="font-weight-bold {{ $booking->invoice->remaining_amount <= 0 ? 'text-success' : 'text-danger' }}">
                                    Rp {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($booking->invoice->status == 'unpaid')
                                        <span class="badge badge-danger">Belum Dibayar</span>
                                    @elseif($booking->invoice->status == 'partially_paid')
                                        <span class="badge badge-warning">Sebagian Dibayar</span>
                                    @elseif($booking->invoice->status == 'paid')
                                        <span class="badge badge-success">Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                {{-- <div class="text-right mt-3">
                    <a href="{{ route('admin.reports.generate-invoice', $booking->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-print fa-sm"></i> Cetak Invoice
                    </a>
                </div> --}}
            </div>
        </div>
    @endif
</x-admin-layout>
