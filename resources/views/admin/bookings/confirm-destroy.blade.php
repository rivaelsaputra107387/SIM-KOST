<x-admin-layout title="Konfirmasi Hapus Booking">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Konfirmasi Hapus Booking</h6>
        </div>
        <div class="card-body">
            <div class="alert alert-danger" role="alert">
                <h4 class="alert-heading">Peringatan!</h4>
                <p>Anda akan menghapus data booking berikut. Tindakan ini tidak dapat dibatalkan dan akan mengubah status properti menjadi 'available'.</p>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            Detail Booking
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Kode Booking</th>
                                    <td>{{ $booking->booking_code }}</td>
                                </tr>
                                <tr>
                                    <th>Properti</th>
                                    <td>{{ $booking->property->name }}</td>
                                </tr>
                                <tr>
                                    <th>Penyewa</th>
                                    <td>{{ $booking->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Periode Sewa</th>
                                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi</th>
                                    <td>{{ $booking->duration_months }} bulan</td>
                                </tr>
                                <tr>
                                    <th>Total Biaya</th>
                                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($booking->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge badge-success">Confirmed</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                        @elseif($booking->status == 'completed')
                                            <span class="badge badge-info">Completed</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            Konfirmasi Penghapusan
                        </div>
                        <div class="card-body">
                            <p>Penghapusan booking akan:</p>
                            <ul>
                                <li>Mengubah status properti menjadi 'available'</li>
                                <li>Menghapus (soft delete) booking dan pembayaran terkait</li>
                                <li>Mengirim notifikasi kepada penyewa</li>
                            </ul>

                            <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="mt-4">
                                @csrf
                                @method('DELETE')

                                <div class="form-group">
                                    <label for="confirmation">Ketik "HAPUS" untuk konfirmasi</label>
                                    <input type="text" class="form-control" id="confirmation" required pattern="HAPUS" oninvalid="this.setCustomValidity('Silakan ketik HAPUS untuk konfirmasi')" oninput="this.setCustomValidity('')">
                                    <small class="form-text text-muted">Ketik kata "HAPUS" (huruf besar) untuk mengkonfirmasi.</small>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Hapus Booking
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
