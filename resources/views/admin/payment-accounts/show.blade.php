<x-admin-layout title="Detail Rekening Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Rekening Pembayaran</h1>
        <div>
            <a href="{{ route('admin.payment-accounts.edit', $paymentAccount->id) }}" class="d-none d-sm-inline-block btn btn-warning shadow-sm mr-2">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit
            </a>
            <a href="{{ route('admin.payment-accounts.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Rekening</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th class="bg-light" width="35%">ID</th>
                                <td>{{ $paymentAccount->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Bank</th>
                                <td>{{ $paymentAccount->bank_name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nomor Rekening</th>
                                <td>{{ $paymentAccount->account_number }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Pemilik</th>
                                <td>{{ $paymentAccount->account_name }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status</th>
                                <td>
                                    @if($paymentAccount->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Catatan</th>
                                <td>{{ $paymentAccount->notes ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Dibuat</th>
                                <td>{{ $paymentAccount->created_at->format('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Terakhir Diperbarui</th>
                                <td>{{ $paymentAccount->updated_at->format('d F Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="mt-3">
                        <form action="{{ route('admin.payment-accounts.toggle-active', $paymentAccount->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-{{ $paymentAccount->is_active ? 'danger' : 'success' }} btn-sm">
                                <i class="fas fa-{{ $paymentAccount->is_active ? 'ban' : 'check' }}"></i>
                                {{ $paymentAccount->is_active ? 'Nonaktifkan Rekening' : 'Aktifkan Rekening' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Pembayaran Terverifikasi Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Booking</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paymentAccount->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_code }}</td>
                                        <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $payment->booking_id) }}">
                                                {{ $payment->booking->booking_code }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada pembayaran yang terverifikasi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(count($paymentAccount->payments) > 0)
                        <div class="mt-3">
                            <a href="{{ route('admin.payments.index', ['account' => $paymentAccount->id]) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-list"></i> Lihat Semua Pembayaran
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
