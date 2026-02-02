<x-app-layout title="Daftar Pembayaran">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Daftar Pembayaran</h2>
                    <p class="az-dashboard-text">Histori dan status semua pembayaran kontrakan Anda</p>
                </div>
                <div class="az-content-header-right">
                    <div class="media">
                        <div class="media-body">
                            <div class="az-btn-group">
                                <a href="{{ route('user.dashboard') }}"
                                    class="btn rounded btn-outline-indigo">Dashboard</a>
                                <a href="{{ route('user.bookings.index') }}"
                                    class="btn rounded btn-outline-primary">Booking Saya</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- az-dashboard-one-title -->

            <!-- Alert Notifications -->
            <div class="row mt-3">
                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info">
                            {{ session('info') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Stats Summary -->
            <div class="row row-sm mg-b-20">
                <div class="col-lg-3">
                    <div class="card card-dashboard-twenty">
                        <div class="card-body">
                            <div class="icon-wrapper rounded-circle bg-success-transparent">
                                <i class="typcn typcn-tick-outline tx-success"></i>
                            </div>
                            <h5 class="tx-14 mt-3">Pembayaran Terverifikasi</h5>
                            <h2 class="tx-30">{{ $payments->where('status', 'verified')->count() }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
                <div class="col-lg-3 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-twenty">
                        <div class="card-body">
                            <div class="icon-wrapper rounded-circle bg-warning-transparent">
                                <i class="typcn typcn-time tx-warning"></i>
                            </div>
                            <h5 class="tx-14 mt-3">Menunggu Verifikasi</h5>
                            <h2 class="tx-30">{{ $payments->where('status', 'pending')->count() }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
                <div class="col-lg-3 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-twenty">
                        <div class="card-body">
                            <div class="icon-wrapper rounded-circle bg-danger-transparent">
                                <i class="typcn typcn-times tx-danger"></i>
                            </div>
                            <h5 class="tx-14 mt-3">Ditolak</h5>
                            <h2 class="tx-30">{{ $payments->where('status', 'rejected')->count() }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
                <div class="col-lg-3 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-twenty">
                        <div class="card-body">
                            <div class="icon-wrapper rounded-circle bg-primary-transparent">
                                <i class="typcn typcn-credit-card tx-primary"></i>
                            </div>
                            <h5 class="tx-14 mt-3">Total Pembayaran</h5>
                            <h2 class="tx-30">Rp {{ number_format($payments->sum('amount'), 0, ',', '.') }}</h2>
                        </div>
                    </div>
                </div><!-- col -->
            </div><!-- row -->

            <!-- Filter Section -->
            <div class="card mg-b-20">
                <div class="card-body pd-20">
                    <div class="d-flex align-items-center justify-content-between mg-b-10">
                        <h6 class="mg-b-0">Filter Pembayaran</h6>
                        <button class="btn btn-sm btn-primary rounded" data-toggle="collapse"
                            data-target="#filterCollapse" aria-expanded="false">
                            <i class="typcn typcn-filter"></i> Filter
                        </button>
                    </div>
                    <div class="collapse" id="filterCollapse">
                        <form action="{{ route('user.payments.index') }}" method="GET" class="row row-sm">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control select2">
                                        <option value="">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Menunggu Verifikasi</option>
                                        <option value="verified"
                                            {{ request('status') == 'verified' ? 'selected' : '' }}>Terverifikasi
                                        </option>
                                        <option value="rejected"
                                            {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Dari Tanggal</label>
                                    <input type="date" name="date_from" class="form-control"
                                        value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Sampai Tanggal</label>
                                    <input type="date" name="date_to" class="form-control"
                                        value="{{ request('date_to') }}">
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                                <a href="{{ route('user.payments.index') }}"
                                    class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payment Cards -->
            <div class="row">
                <div class="col-12">
                    @if ($payments->count() > 0)
                        <!-- Modern Card-Based Layout -->
                        <div class="row">
                            @foreach ($payments as $payment)
                                <div class="col-md-6 col-lg-4 mg-b-20">
                                    <div class="card card-body h-100">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span
                                                class="badge
                                                @if ($payment->status == 'pending') badge-warning
                                                @elseif($payment->status == 'verified') badge-success
                                                @elseif($payment->status == 'rejected') badge-danger @endif
                                                tx-12 py-1 px-2">
                                                @if ($payment->status == 'pending')
                                                    <i class="typcn typcn-time"></i> Menunggu Verifikasi
                                                @elseif($payment->status == 'verified')
                                                    <i class="typcn typcn-tick"></i> Terverifikasi
                                                @elseif($payment->status == 'rejected')
                                                    <i class="typcn typcn-times"></i> Ditolak
                                                @endif
                                            </span>
                                            <span
                                                class="tx-12 text-muted">{{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y') }}</span>
                                        </div>

                                        <div class="d-flex align-items-center mt-3">
                                            <div
                                                class="d-flex align-items-center justify-content-center rounded-circle bg-primary-light wd-50 ht-50 mg-r-15">
                                                <i class="typcn typcn-calendar tx-primary tx-24"></i>
                                            </div>
                                            <div>
                                                <h6 class="tx-13 tx-inverse tx-semibold mg-b-0">
                                                    {{ $payment->payment_code }}</h6>
                                                <span class="tx-12 text-muted">Sewa Bulanan</span>
                                            </div>
                                        </div>

                                        <div class="mg-t-15">
                                            <a href="{{ route('user.properties.show', $payment->booking->property->id) }}"
                                                class="tx-13 tx-semibold text-truncate d-block">
                                                <i class="typcn typcn-home"></i>
                                                {{ $payment->booking->property->name }}
                                            </a>
                                            <span class="tx-12 text-muted d-block">
                                                <i class="typcn typcn-location-outline"></i>
                                                {{ $payment->booking->property->city }}
                                            </span>
                                        </div>

                                        <!-- Payment Method Info -->
                                        <div class="mg-t-10">
                                            <span class="tx-12 text-muted">Metode Pembayaran:</span>
                                            <span class="tx-12 tx-medium d-block">
                                                @if ($payment->payment_method == 'bank_transfer')
                                                    <i class="typcn typcn-credit-card"></i> Transfer Bank
                                                @elseif($payment->payment_method == 'cash')
                                                    <i class="typcn typcn-ticket"></i> Tunai
                                                @else
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                                @endif
                                            </span>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mg-t-15">
                                            <div>
                                                <span class="tx-12 text-muted">Tanggal Bayar</span>
                                                <h6 class="tx-13 mg-b-0">
                                                    {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                                                </h6>
                                            </div>
                                            <div class="text-right">
                                                <span class="tx-12 text-muted">Jumlah</span>
                                                <h5 class="tx-16 tx-primary tx-semibold mg-b-0">Rp
                                                    {{ number_format($payment->amount, 0, ',', '.') }}</h5>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mg-t-15">
                                            <a href="{{ route('user.payments.show', $payment->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="typcn typcn-eye"></i> Detail
                                            </a>

                                            <div>
                                                @if ($payment->status == 'pending')
                                                    <a href="{{ route('user.payments.edit', $payment->id) }}"
                                                        class="btn btn-sm btn-outline-info">
                                                        <i class="typcn typcn-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('user.payments.destroy', $payment->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus pembayaran ini? Uang yang sudah di transfer, tidak dapat dikembalikan!')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="typcn typcn-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($payment->status == 'verified')
                                                    <a href="{{ route('user.payments.download-receipt', $payment->id) }}"
                                                        class="btn btn-sm btn-outline-success">
                                                        <i class="typcn typcn-download"></i> Kuitansi
                                                    </a>
                                                @endif

                                                @if ($payment->status == 'rejected')
                                                    <a href="{{ route('user.payments.edit', $payment->id) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="typcn typcn-refresh"></i> Perbaiki
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $payments->links() }}
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <div class="d-flex justify-content-center">
                                    <div
                                        class="wd-80 ht-80 d-flex align-items-center justify-content-center rounded-circle bg-light">
                                        <i class="typcn typcn-credit-card tx-primary tx-32"></i>
                                    </div>
                                </div>
                                <h5 class="mg-t-20 mg-b-10">Belum ada riwayat pembayaran</h5>
                                <p class="tx-color-03 mg-b-20">Saat ini Anda belum memiliki riwayat pembayaran sewa
                                    bulanan.</p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('user.properties.index') }}"
                                        class="btn rounded btn-primary mr-2">Jelajahi
                                        Kontrakan</a>
                                    <a href="{{ route('user.bookings.index') }}"
                                        class="btn rounded btn-outline-primary">Lihat Booking</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>

    @section('js')
        <script>
            $(function() {
                // Initialize select2 if available
                if ($.fn.select2) {
                    $('.select2').select2({
                        placeholder: 'Pilih opsi',
                        minimumResultsForSearch: Infinity
                    });
                }

                // Check every 5 minutes
                setInterval(checkUpcomingPayments, 300000);
            });
        </script>
    @endsection
</x-app-layout>
