<x-admin-layout title="Verifikasi Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Verifikasi Pembayaran</h1>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Filter Pembayaran</h6>
            <a href="{{ route('admin.payments.search') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-search fa-sm"></i> Pencarian Lanjutan
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label for="status">Status Pembayaran:</label>
                    @php
                        $statusOptions = [
                            'pending' => 'Pending',
                            'verified' => 'Terverifikasi',
                            'paid' => 'Dibayar',
                            'rejected' => 'Ditolak',
                            'expired' => 'Kedaluwarsa',
                            'cancelled' => 'Dibatalkan',
                            'refunded' => 'Dikembalikan',
                        ];
                    @endphp

                    <select name="status" id="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach ($statusOptions as $key => $label)
                            <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>

                </div>
                <div class="col-md-3 mb-3">
                    <label for="payment_account_id">Rekening Tujuan:</label>
                    <select name="payment_account_id" id="payment_account_id" class="form-control">
                        <option value="">Semua Rekening</option>
                        @foreach ($paymentAccounts as $account)
                            <option value="{{ $account->id }}"
                                {{ $paymentAccountId == $account->id ? 'selected' : '' }}>
                                {{ $account->bank_name }} - {{ $account->account_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync"></i> Reset
                    </a>
                </div>
            </form>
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

    <!-- Payment List -->
    <div class="card shadow mb-4">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Pembayaran</th>
                            <th>Properti</th>
                            <th>Penyewa</th>
                            <th>Jumlah</th>
                            <th>Rekening Tujuan</th>
                            <th>Tipe Pembayaran</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_code ?? '-' }}</td>

                                <td>{{ optional(optional($payment->booking)->property)->name ?? '-' }}</td>

                                <td>{{ optional(optional($payment->booking)->user)->name ?? '-' }}</td>

                                <td>Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}</td>

                                <td>
                                    @if ($payment->paymentAccount)
                                        {{ $payment->paymentAccount->bank_name ?? '-' }} -
                                        {{ $payment->paymentAccount->account_number ?? '-' }}
                                    @else
                                        <span class="text-muted">midtrans</span>
                                    @endif
                                </td>

                                <td>
                                    <span
                                        class="badge
            {{ $payment->payment_type == 'deposit'
                ? 'badge-primary'
                : ($payment->payment_type == 'monthly_rent'
                    ? 'badge-info'
                    : 'badge-secondary') }}">
                                        {{ $payment->payment_type == 'deposit'
                                            ? 'Deposit'
                                            : ($payment->payment_type == 'monthly_rent'
                                                ? 'Sewa Bulanan'
                                                : 'Biaya Tambahan') }}
                                    </span>
                                </td>

                                <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') : '-' }}
                                </td>

                                @php
                                    $statusLabels = [
                                        'pending' => ['label' => 'Menunggu', 'class' => 'warning'],
                                        'verified' => ['label' => 'Terverifikasi', 'class' => 'success'],
                                        'paid' => ['label' => 'Dibayar', 'class' => 'primary'],
                                        'rejected' => ['label' => 'Ditolak', 'class' => 'danger'],
                                        'expired' => ['label' => 'Kedaluwarsa', 'class' => 'secondary'],
                                        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'dark'],
                                        'refunded' => ['label' => 'Dikembalikan', 'class' => 'info'],
                                    ];

                                    $status = $payment->status;
                                @endphp

                                <td>
                                    <span class="badge badge-{{ $statusLabels[$status]['class'] ?? 'secondary' }}">
                                        {{ $statusLabels[$status]['label'] ?? ucfirst($status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.payments.show', $payment->id) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if ($payment->status == 'pending')
                                        <a href="{{ route('admin.payments.verify', $payment->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data pembayaran</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $payments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
