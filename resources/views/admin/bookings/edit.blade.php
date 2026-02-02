<!-- admin.bookings.edit.blade.php -->
<x-admin-layout title="Edit Booking">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Booking</h1>
        <a href="{{ route('admin.bookings.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Booking</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="booking_code">Kode Booking</label>
                            <input type="text" class="form-control" id="booking_code" value="{{ $booking->booking_code }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="created_at">Tanggal Pembuatan</label>
                            <input type="text" class="form-control" id="created_at" value="{{ $booking->created_at->format('d-m-Y H:i') }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="user_id">Penyewa</label>
                            <select class="form-control" id="user_id" name="user_id" disabled>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $booking->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Penyewa tidak dapat diubah setelah booking dibuat</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="property_id">Kontrakan</label>
                            <select class="form-control" id="property_id" name="property_id" disabled>
                                @foreach($properties as $property)
                                    <option value="{{ $property->id }}" {{ $booking->property_id == $property->id ? 'selected' : '' }}>
                                        {{ $property->name }} ({{ $property->address }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Kontrakan tidak dapat diubah setelah booking dibuat</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="start_date">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $booking->start_date }}" readonly>
                            <small class="form-text text-muted">Tanggal mulai tidak dapat diubah</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="end_date">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="end_date" value="{{ $booking->end_date }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="duration_months">Durasi (bulan)</label>
                            <input type="number" class="form-control" id="duration_months" name="duration_months" value="{{ $booking->duration_months }}" readonly>
                            <small class="form-text text-muted">Durasi tidak dapat diubah</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="total_price">Total Harga Sewa</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" class="form-control" id="total_price" value="{{ number_format($booking->total_price, 0, ',', '.') }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea class="form-control" id="notes" name="notes" rows="4">{{ $booking->notes }}</textarea>
                    @error('notes')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> Perhatian:
                    <ul class="mb-0">
                        <li>Mengubah status ke "Cancelled" akan membuat properti tersedia kembali</li>
                        <li>Notifikasi akan dikirim ke penyewa jika status diubah</li>
                        <li>Pastikan semua informasi sudah benar sebelum menyimpan perubahan</li>
                    </ul>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm text-white-50"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
