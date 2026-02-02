<x-app-layout title="Detail Pembayaran">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Detail Pembayaran</h2>
                    <p class="az-dashboard-text">Informasi detail pembayaran #{{ $payment->payment_code }}</p>
                </div>
                <div>
                    <a href="{{ route('user.payments.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali ke Daftar Pembayaran
                    </a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row mt-3">
                <div class="col-12">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info">
                            {{ session('info') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Informasi Pembayaran</h5>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="text-muted">Status Pembayaran</h6>
                                @if($payment->status == 'pending')
                                    <span class="badge badge-warning">Menunggu Verifikasi</span>
                                @elseif($payment->status == 'verified')
                                    <span class="badge badge-success">Terverifikasi</span>
                                @elseif($payment->status == 'rejected')
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </div>

                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Kode Pembayaran</th>
                                    <td>{{ $payment->payment_code }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Diajukan</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td class="font-weight-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Pembayaran</th>
                                    <td>
                                        @if($payment->payment_type == 'deposit')
                                            <span class="badge badge-primary">Deposit</span>
                                        @elseif($payment->payment_type == 'monthly_rent')
                                            <span class="badge badge-info">Sewa Bulanan</span>
                                        @elseif($payment->payment_type == 'additional_fees')
                                            <span class="badge badge-secondary">Biaya Tambahan</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>{{ $payment->payment_method == 'bank_transfer' ? 'Transfer Bank' : 'Tunai' }}</td>
                                </tr>
                                @if($payment->payment_method == 'bank_transfer')
                                    <tr>
                                        <th colspan="2" class="bg-light">Informasi Rekening Pengirim</th>
                                    </tr>
                                    <tr>
                                        <th>Nama Bank</th>
                                        <td>{{ $payment->bank_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nomor Rekening</th>
                                        <td>{{ $payment->account_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Atas Nama</th>
                                        <td>{{ $payment->account_name }}</td>
                                    </tr>

                                    @if($payment->paymentAccount)
                                    <tr>
                                        <th colspan="2" class="bg-light">Informasi Rekening Tujuan</th>
                                    </tr>
                                    <tr>
                                        <th>Nama Bank</th>
                                        <td>{{ $payment->paymentAccount->bank_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nomor Rekening</th>
                                        <td>{{ $payment->paymentAccount->account_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Atas Nama</th>
                                        <td>{{ $payment->paymentAccount->account_name }}</td>
                                    </tr>
                                    @endif
                                @endif
                                <tr>
                                    <th>Catatan</th>
                                    <td>{{ $payment->notes ?? '-' }}</td>
                                </tr>
                            </table>

                            @if($payment->status == 'verified')
                            <table class="table table-sm mt-4">
                                <tr>
                                    <th width="40%">Diverifikasi Oleh</th>
                                    <td>{{ $payment->verifier->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Verifikasi</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->verified_at)->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                            @endif

                            <div class="mt-4">
                                @if($payment->status == 'pending')
                                    <a href="{{ route('user.payments.edit', $payment->id) }}" class="btn btn-info">
                                        <i class="fa fa-edit"></i> Edit Pembayaran
                                    </a>
                                    <form action="{{ route('user.payments.destroy', $payment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?, Uang yang sudah di transfer tidak dapat dikembalikan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa fa-trash"></i> Batalkan Pembayaran
                                        </button>
                                    </form>
                                @endif

                                @if($payment->status == 'verified')
                                    <a href="{{ route('user.payments.download-receipt', $payment->id) }}" class="btn btn-success">
                                        <i class="fa fa-download"></i> Unduh Kuitansi
                                    </a>
                                @endif

                                <a href="{{ route('user.payments.invoice', $payment->booking->id) }}" class="btn btn-primary">
                                    <i class="fa fa-file-invoice"></i> Lihat Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Detail Kontrakan</h5>

                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Kontrakan</th>
                                    <td>{{ $payment->booking->property->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kode Booking</th>
                                    <td>{{ $payment->booking->booking_code }}</td>
                                </tr>
                                <tr>
                                    <th>Periode Sewa</th>
                                    <td>{{ \Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi</th>
                                    <td>{{ $payment->booking->duration_months }} bulan</td>
                                </tr>
                                <tr>
                                    <th>Total Harga Sewa</th>
                                    <td>Rp {{ number_format($payment->booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Status Booking</th>
                                    <td>
                                        @if($payment->booking->status == 'pending')
                                            <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                        @elseif($payment->booking->status == 'confirmed')
                                            <span class="badge badge-success">Dikonfirmasi</span>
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

                    @if($payment->payment_method == 'bank_transfer' && $payment->proof_of_payment)
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Bukti Pembayaran</h5>
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $payment->proof_of_payment) }}" alt="Bukti Pembayaran" class="img-fluid img-thumbnail" style="max-height: 400px;">
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div><!-- row -->
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
