<x-admin-layout title="Daftar Booking">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Pemesanan</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Booking Tersedia</h6>
            <div>
                <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-inline">
                    <select name="status" class="form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed
                        </option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                    </select>
                </form>
            </div>
        </div>
        <div class="card-body">
            @if ($success = session()->get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {!! $success !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if ($error = session()->get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {!! $error !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered" id="bookingTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Properti</th>
                            <th>Penyewa</th>
                            <th>Durasi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_code ?? '-' }}</td>

                                <td>{{ optional($booking->property)->name ?? '-' }}</td>

                                <td>{{ optional($booking->user)->name ?? '-' }}</td>

                                <td>{{ $booking->duration_months ?? 0 }} bulan</td>

                                <td>{{ optional($booking->start_date)->format('d M Y') ?? '-' }}</td>

                                <td>{{ optional($booking->end_date)->format('d M Y') ?? '-' }}</td>

                                <td>Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</td>

                                <td>
                                    @if ($booking->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($booking->status == 'confirmed')
                                        <span class="badge badge-success">Confirmed</span>
                                    @elseif($booking->status == 'cancelled')
                                        <span class="badge badge-danger">Cancelled</span>
                                    @elseif($booking->status == 'completed')
                                        <span class="badge badge-info">Completed</span>
                                    @else
                                        <span class="badge badge-secondary">Unknown</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.bookings.show', $booking->id ?? 0) }}"
                                            class="btn btn-info btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.bookings.edit', $booking->id ?? 0) }}"
                                            class="btn btn-primary btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.bookings.confirm-destroy', $booking->id ?? 0) }}"
                                            class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data booking yang tersedia</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div><!-- table-responsive -->

            <div class="mt-4">
                {{ $bookings->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
