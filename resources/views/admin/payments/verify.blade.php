<x-admin-layout title="Verifikasi Pembayaran">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Verifikasi Pembayaran</h1>
        <a href="{{ route('admin.payments.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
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

    <div class="row">
        <!-- Payment Details Card -->
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Pembayaran</h6>
                    <span class="badge badge-warning py-1 px-2">{{ ucfirst($payment->status) }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Kode Pembayaran:</p>
                            <p>{{ $payment->payment_code }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Tanggal Pembayaran:</p>
                            <p>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Jumlah:</p>
                            <p class="text-primary font-weight-bold">Rp
                                {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Jenis Pembayaran:</p>
                            <p>{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Metode Pembayaran:</p>
                            <p>{{ ucfirst($payment->payment_method) }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Bank:</p>
                            <p>{{ $payment->bank_name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Nomor Rekening:</p>
                            <p>{{ $payment->account_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <p class="mb-1 font-weight-bold">Nama Pemilik Rekening:</p>
                            <p>{{ $payment->account_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    @if ($payment->notes)
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <p class="mb-1 font-weight-bold">Catatan:</p>
                                <p>{{ $payment->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Booking & Property Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Booking</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Kode Booking:</p>
                            <p>{{ $payment->booking->booking_code }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Status Booking:</p>
                            <p>
                                @if ($payment->booking->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($payment->booking->status == 'confirmed')
                                    <span class="badge badge-success">Confirmed</span>
                                @elseif($payment->booking->status == 'cancelled')
                                    <span class="badge badge-danger">Cancelled</span>
                                @elseif($payment->booking->status == 'completed')
                                    <span class="badge badge-info">Completed</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Penyewa:</p>
                            <p>{{ $payment->booking->user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Email:</p>
                            <p>{{ $payment->booking->user->email }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Properti:</p>
                            <p>{{ $payment->booking->property->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Durasi Sewa:</p>
                            <p>{{ $payment->booking->duration_months }} bulan</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Tanggal Mulai:</p>
                            <p>{{ \Carbon\Carbon::parse($payment->booking->start_date)->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 font-weight-bold">Tanggal Selesai:</p>
                            <p>{{ \Carbon\Carbon::parse($payment->booking->end_date)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proof of Payment and Verification Form -->
        <div class="col-lg-5">
            <!-- Proof of Payment -->
            @if ($payment->proof_of_payment)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Bukti Pembayaran</h6>
                    </div>
                    <div class="card-body text-center">
                        <img src="{{ asset('storage/' . $payment->proof_of_payment) }}" class="img-fluid mb-3"
                            alt="Bukti Pembayaran">
                        <a href="{{ route('admin.payments.download-proof', $payment->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="fas fa-download"></i> Download Bukti
                        </a>
                    </div>
                </div>
            @endif

            <!-- Verification Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Verifikasi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.payments.process-verification', $payment->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="status">Status Verifikasi <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status"
                                name="status" required>
                                <option value="">Pilih Status</option>
                                <option value="verified">Terverifikasi</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="hidden" id="payment_type" value="{{ $payment->payment_type }}">
                            <label for="notes">Catatan</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4"
                                placeholder="Tambahkan catatan verifikasi jika diperlukan">{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> <strong>Penting:</strong>
                            <ul class="mb-0 pl-3">
                                <li>Verifikasi akan mengubah status pembayaran dan memperbarui invoice.</li>
                                <li>Jika booking masih berstatus pending dan pembayaran diverifikasi, status booking akan diubah menjadi confirmed.</li>
                                <li>Penyewa akan menerima notifikasi tentang hasil verifikasi pembayaran.</li>
                            </ul>
                        </div>

                        <div class="mt-4 text-center">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-check-circle mr-1"></i> Proses Verifikasi
                            </button>
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary px-4 ml-2">
                                <i class="fas fa-times-circle mr-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentType = document.getElementById('payment_type').value;
                const notesTextarea = document.getElementById('notes');

                let recommendedNote = '';

                // Sekarang hanya ada satu tipe pembayaran: monthly_rent
                if (paymentType === 'monthly_rent') {
                    recommendedNote = 'Pembayaran sewa bulanan. Pastikan periode sewa telah diperbarui di sistem.';
                } else {
                    recommendedNote = 'Periksa detail pembayaran sebelum memverifikasi.';
                }

                if (!notesTextarea.value) {
                    notesTextarea.value = recommendedNote;
                }
            });
        </script>
    @endpush

</x-admin-layout>
