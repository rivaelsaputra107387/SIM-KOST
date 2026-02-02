<x-admin-layout title="Pencarian Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pencarian Pembayaran</h1>
        <a href="{{ route('admin.payments.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar Pembayaran
        </a>
    </div>

    <!-- Search Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Pencarian</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.payments.search') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="payment_code">Kode Pembayaran</label>
                        <input type="text" class="form-control" id="payment_code" name="payment_code"
                            value="{{ request('payment_code') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="booking_code">Kode Booking</label>
                        <input type="text" class="form-control" id="booking_code" name="booking_code"
                            value="{{ request('booking_code') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="user_name">Nama Pengguna</label>
                        <input type="text" class="form-control" id="user_name" name="user_name"
                            value="{{ request('user_name') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="property_name">Nama Properti</label>
                        <input type="text" class="form-control" id="property_name" name="property_name"
                            value="{{ request('property_name') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu
                            </option>
                            <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>
                                Terverifikasi</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                            value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="end_date">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                            value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="min_amount">Jumlah Minimal</label>
                        <input type="number" class="form-control" id="min_amount" name="min_amount"
                            value="{{ request('min_amount') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="max_amount">Jumlah Maksimal</label>
                        <input type="number" class="form-control" id="max_amount" name="max_amount"
                            value="{{ request('max_amount') }}">
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search fa-sm"></i> Cari Pembayaran
                    </button>
                    <a href="{{ route('admin.payments.search') }}" class="btn btn-secondary">
                        <i class="fas fa-redo fa-sm"></i> Reset Filter
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Hasil Pencarian</h6>
        </div>
        <div class="card-body">
            @if (count($payments) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Properti</th>
                                <th>Penyewa</th>
                                <th>Jumlah</th>
                                <th>Tipe</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_code }}</td>
                                    <td>{{ $payment->booking->property->name }}</td>
                                    <td>{{ $payment->booking->user->name }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($payment->payment_type == 'deposit')
                                            <span class="badge badge-info">Deposit</span>
                                        @elseif($payment->payment_type == 'monthly_rent')
                                            <span class="badge badge-primary">Sewa Bulanan</span>
                                        @elseif($payment->payment_type == 'additional_fees')
                                            <span class="badge badge-dark">Biaya Tambahan</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                    <td>
                                        @if ($payment->status == 'pending')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @elseif($payment->status == 'verified')
                                            <span class="badge badge-success">Terverifikasi</span>
                                        @elseif($payment->status == 'rejected')
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.payments.show', $payment->id) }}"
                                            class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if ($payment->status == 'pending')
                                            <a href="{{ route('admin.payments.verify', $payment->id) }}"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        @endif
                                        @if ($payment->proof_of_payment)
                                            <a href="{{ route('admin.payments.download-proof', $payment->id) }}"
                                                class="btn btn-secondary btn-sm" target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $payments->appends(request()->all())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Tidak ada pembayaran yang sesuai dengan kriteria pencarian Anda.</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
