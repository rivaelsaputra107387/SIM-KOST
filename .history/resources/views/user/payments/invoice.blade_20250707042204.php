<x-app-layout title="Tagihan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Tagihan</h2>
                    <p class="az-dashboard-text">Detail tagihan untuk pemesanan #{{ $booking->booking_code }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.payments.download-pdf', $booking->id) }}" class="btn btn-primary btn-sm"><i class="fa fa-download"></i> Unduh PDF</a>
                    <button class="btn btn-info btn-sm" onclick="window.print()"><i class="fa fa-print"></i> Cetak</button>
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-secondary btn-sm">Kembali ke Pemesanan</a>
                </div>
            </div>

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-five" id="printableArea">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="card-title">TAGIHAN #{{ $booking->invoice->invoice_number }}</h6>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h6>Tanggal Terbit: {{ date('d M Y', strtotime($booking->invoice->issue_date)) }}</h6>

                                    <h6>Status:
                                        @if($booking->invoice->status == 'paid')
                                            <span class="badge badge-success">LUNAS</span>
                                        @elseif($booking->invoice->status == 'partially_paid')
                                            <span class="badge badge-warning">SEBAGIAN LUNAS</span>
                                        @else
                                            <span class="badge badge-danger">BELUM LUNAS</span>
                                        @endif
                                    </h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mg-b-20">
                                <div class="col-md-6">
                                    <h6 class="tx-15 mg-b-10">Detail Properti:</h6>
                                    <p class="tx-13 mg-b-0">{{ $booking->property->name }}</p>
                                    <p class="tx-13 mg-b-0">{{ $booking->property->address }}</p>
                                    <p class="tx-13 mg-b-0">{{ $booking->property->city }}, {{ $booking->property->province }} {{ $booking->property->postal_code }}</p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h6 class="tx-15 mg-b-10">Ditagihkan Kepada:</h6>
                                    <p class="tx-13 mg-b-0">{{ Auth::user()->name }}</p>
                                    <p class="tx-13 mg-b-0">{{ Auth::user()->email }}</p>
                                    @if(Auth::user()->profile)
                                    <p class="tx-13 mg-b-0">{{ Auth::user()->profile->phone_number ?? 'Tidak ada nomor telepon' }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="table-responsive mg-t-20">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <th class="text-right">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Sewa Bulanan ({{ $booking->duration_months }} bulan)</td>
                                            <td class="text-right">{{ number_format($booking->property->monthly_price * $booking->duration_months, 2) }}</td>
                                        </tr>
                                        @if($booking->deposit_amount > 0)
                                        <tr>
                                            <td>Deposit Keamanan</td>
                                            <td class="text-right">{{ number_format($booking->deposit_amount, 2) }}</td>
                                        </tr>
                                        @endif
                                        @if($booking->property->additional_fees > 0)
                                        <tr>
                                            <td>Biaya Tambahan</td>
                                            <td class="text-right">{{ number_format($booking->property->additional_fees, 2) }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Total Jumlah</th>
                                            <th class="text-right">{{ number_format($booking->invoice->total_amount, 2) }}</th>
                                        </tr>
                                        <tr>
                                            <th>Jumlah Terbayar</th>
                                            <th class="text-right">{{ number_format($booking->invoice->paid_amount, 2) }}</th>
                                        </tr>
                                        <tr>
                                            <th>Jumlah Tersisa</th>
                                            <th class="text-right">{{ number_format($booking->invoice->remaining_amount, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row mg-t-20">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Riwayat Pembayaran</h6>
                                        </div>
                                        <div class="card-body">
                                            @if($booking->payments->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Kode Pembayaran</th>
                                                            <th>Tanggal</th>
                                                            <th>Jumlah</th>
                                                            <th>Jenis</th>
                                                            <th>Rekening Bank</th>
                                                            <th>Status</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($booking->payments as $payment)
                                                        <tr>
                                                            <td>{{ $payment->payment_code }}</td>
                                                            <td>{{ date('d M Y', strtotime($payment->payment_date)) }}</td>
                                                            <td>{{ number_format($payment->amount, 2) }}</td>
                                                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</td>
                                                            <td>
                                                                @if($payment->paymentAccount)
                                                                    {{ $payment->paymentAccount->bank_name }} - {{ $payment->paymentAccount->account_number }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($payment->status == 'verified')
                                                                <span class="badge badge-success">Terverifikasi</span>
                                                                @elseif($payment->status == 'pending')
                                                                <span class="badge badge-warning">Menunggu</span>
                                                                @else
                                                                <span class="badge badge-danger">Ditolak</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('user.payments.show', $payment->id) }}" class="btn btn-sm btn-primary">Lihat</a>
                                                                @if($payment->status == 'verified')
                                                                <a href="{{ route('user.payments.download-receipt', $payment->id) }}" class="btn btn-sm btn-info">Kwitansi</a>
                                                                @endif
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
                                </div>
                            </div>

                            @if($booking->invoice->status != 'paid')
                            <div class="row mg-t-20">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="card-title">Petunjuk Pembayaran</h6>
                                        </div>
                                        <div class="card-body">
                                            <p>Untuk melakukan pembayaran, silakan transfer ke salah satu rekening pembayaran yang tersedia di bawah ini:</p>

                                            @php
                                                $paymentAccounts = \App\Models\PaymentAccount::where('is_active', true)->get();
                                            @endphp

                                            @if($paymentAccounts->count() > 0)
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Nama Bank</th>
                                                                <th>Nomor Rekening</th>
                                                                <th>Pemilik Rekening</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($paymentAccounts as $account)
                                                            <tr>
                                                                <td>{{ $account->bank_name }}</td>
                                                                <td>{{ $account->account_number }}</td>
                                                                <td>{{ $account->account_name }}</td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="alert alert-warning">
                                                    Tidak ada rekening pembayaran yang tersedia saat ini. Silakan hubungi administrator.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($booking->invoice->notes)
                            <div class="mg-t-20">
                                <h6>Catatan:</h6>
                                <p>{{ $booking->invoice->notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('css')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printableArea, #printableArea * {
                visibility: visible;
            }
            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .az-content-header-right, .btn, .no-print {
                display: none !important;
            }
        }
    </style>
    @endsection
</x-app-layout>
