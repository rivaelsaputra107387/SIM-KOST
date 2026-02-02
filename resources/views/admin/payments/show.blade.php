<x-admin-layout title="Detail Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pembayaran</h1>
        <div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
            @if ($payment->status == 'pending')
                <a href="{{ route('admin.payments.verify', $payment->id) }}" class="btn btn-primary shadow-sm ml-2">
                    <i class="fas fa-check-circle fa-sm text-white-50"></i> Verifikasi Pembayaran
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Messages -->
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

    @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Payment Information Card -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pembayaran</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="paymentOptionsDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                            aria-labelledby="paymentOptionsDropdown">
                            @if ($payment->proof_of_payment)
                                <a class="dropdown-item"
                                    href="{{ route('admin.payments.download-proof', $payment->id) }}">
                                    <i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Download Bukti Pembayaran
                                </a>
                            @endif
                            @if ($payment->status == 'pending')
                                <a class="dropdown-item" href="{{ route('admin.payments.verify', $payment->id) }}">
                                    <i class="fas fa-check-circle fa-sm fa-fw mr-2 text-success"></i>
                                    Verifikasi Pembayaran
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Kode Pembayaran</th>
                            <td>: {{ $payment->payment_code }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>: Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>: {{ $payment->payment_method }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Pembayaran</th>
                            <td>:
                                <span
                                    class="badge {{ $payment->payment_type == 'deposit' ? 'badge-primary' : ($payment->payment_type == 'monthly_rent' ? 'badge-info' : 'badge-secondary') }}">
                                    {{ $payment->payment_type == 'deposit' ? 'Deposit' : ($payment->payment_type == 'monthly_rent' ? 'Sewa Bulanan' : 'Biaya Tambahan') }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Pembayaran</th>
                            <td>: {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            @php
    $statusLabels = [
        'pending'   => ['label' => 'Menunggu', 'class' => 'warning'],
        'verified'  => ['label' => 'Terverifikasi', 'class' => 'success'],
        'paid'      => ['label' => 'Dibayar', 'class' => 'primary'],
        'rejected'  => ['label' => 'Ditolak', 'class' => 'danger'],
        'expired'   => ['label' => 'Kedaluwarsa', 'class' => 'secondary'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'dark'],
        'refunded'  => ['label' => 'Dikembalikan', 'class' => 'info'],
    ];

    $status = $payment->status;
@endphp

<td>:
    <span class="badge badge-{{ $statusLabels[$status]['class'] ?? 'secondary' }}">
        {{ $statusLabels[$status]['label'] ?? ucfirst($status) }}
    </span>
</td>

                        </tr>
                        @if ($payment->verified_by)
                            <tr>
                                <th>Diverifikasi Oleh</th>
                                <td>: {{ $payment->verifier ? $payment->verifier->name : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Waktu Verifikasi</th>
                                <td>: {{ \Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @endif
                    </table>

                    @if ($payment->notes)
                        <div class="alert alert-info">
                            <h6 class="font-weight-bold">Catatan:</h6>
                            <p class="mb-0">{{ $payment->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if ($payment->paymentAccount || ($payment->bank_name || $payment->account_number))
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Informasi Rekening</h6>
                    </div>

                    <!-- Rekening Tujuan (dari paymentAccount) -->
                    @if ($payment->paymentAccount)
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Rekening Tujuan</h6>
                            <table class="table table-borderless">
                                @if ($payment->paymentAccount->bank_name)
                                    <tr>
                                        <th width="40%">Nama Bank</th>
                                        <td>: {{ $payment->paymentAccount->bank_name }}</td>
                                    </tr>
                                @endif
                                @if ($payment->paymentAccount->account_number)
                                    <tr>
                                        <th>Nomor Rekening</th>
                                        <td>: {{ $payment->paymentAccount->account_number }}</td>
                                    </tr>
                                @endif
                                @if ($payment->paymentAccount->account_name)
                                    <tr>
                                        <th>Atas Nama</th>
                                        <td>: {{ $payment->paymentAccount->account_name }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif

                    <!-- Detail Bank (langsung dari payment) -->
                    @if ($payment->bank_name || $payment->account_number || $payment->account_name)
                        <div class="card-body {{ $payment->paymentAccount ? 'border-top' : '' }}">
                            <h6 class="font-weight-bold mb-3">Detail Bank</h6>
                            <table class="table table-borderless">
                                @if ($payment->bank_name)
                                    <tr>
                                        <th width="40%">Nama Bank</th>
                                        <td>: {{ $payment->bank_name }}</td>
                                    </tr>
                                @endif
                                @if ($payment->account_number)
                                    <tr>
                                        <th>Nomor Rekening</th>
                                        <td>: {{ $payment->account_number }}</td>
                                    </tr>
                                @endif
                                @if ($payment->account_name)
                                    <tr>
                                        <th>Atas Nama</th>
                                        <td>: {{ $payment->account_name }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="col-lg-6">
            <!-- Booking Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Booking</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Kode Booking</th>
                            <td>: {{ $payment->booking->booking_code }}</td>
                        </tr>
                        <tr>
                            <th>Properti</th>
                            <td>: {{ $payment->booking->property->name }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>: {{ \Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Berakhir</th>
                            <td>: {{ \Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th>Durasi</th>
                            <td>: {{ $payment->booking->duration_months }} bulan</td>
                        </tr>
                        <tr>
                            <th>Total Biaya Sewa</th>
                            <td>: Rp {{ number_format($payment->booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Status Booking</th>
                            <td>:
                                @if ($payment->booking->status == 'pending')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($payment->booking->status == 'confirmed')
                                    <span class="badge badge-success">Terkonfirmasi</span>
                                @elseif($payment->booking->status == 'cancelled')
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @elseif($payment->booking->status == 'completed')
                                    <span class="badge badge-info">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- User Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Penyewa</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            @if ($payment->booking->user->profile && $payment->booking->user->profile->profile_picture)
                                <img src="{{ asset('storage/' . $payment->booking->user->profile->profile_picture) }}"
                                    alt="Profile Picture" class="img-profile rounded-circle"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <img src="{{ asset('assets/img/undraw_profile.svg') }}" alt="Default Profile"
                                    class="img-profile rounded-circle"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                            @endif
                        </div>
                        <div>
                            <h5 class="font-weight-bold mb-0">{{ $payment->booking->user->name }}</h5>
                            <p class="text-muted mb-0">{{ $payment->booking->user->email }}</p>
                        </div>
                    </div>

                    @if ($payment->booking->user->profile)
                        <table class="table table-borderless">
                            @if ($payment->booking->user->profile->phone_number)
                                <tr>
                                    <th width="40%">No. Telepon</th>
                                    <td>: {{ $payment->booking->user->profile->phone_number }}</td>
                                </tr>
                            @endif
                            @if ($payment->booking->user->profile->address)
                                <tr>
                                    <th>Alamat</th>
                                    <td>: {{ $payment->booking->user->profile->address }}</td>
                                </tr>
                            @endif
                            @if ($payment->booking->user->profile->id_card_number)
                                <tr>
                                    <th>No. KTP</th>
                                    <td>: {{ $payment->booking->user->profile->id_card_number }}</td>
                                </tr>
                            @endif
                        </table>
                    @endif
                </div>
            </div>

            <!-- Proof of Payment (if available) -->
            @if ($payment->proof_of_payment)
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Bukti Pembayaran</h6>
                        <a href="{{ route('admin.payments.download-proof', $payment->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ asset('storage/' . $payment->proof_of_payment) }}" alt="Bukti Pembayaran"
                            class="img-fluid img-thumbnail" style="max-height: 300px;">
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
