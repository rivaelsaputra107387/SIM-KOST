<x-app-layout title="Edit Pembayaran">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Edit Pembayaran</h2>
                    <p class="az-dashboard-text">Edit detail pembayaran Anda</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn btn-secondary btn-sm">Kembali ke Pembayaran</a>
                </div>
            </div>

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Pembayaran #{{ $payment->payment_code }}</h6>
                        </div>
                        <div class="card-body">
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

                            <form action="{{ route('user.payments.update', $payment->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Kode Pembayaran</label>
                                            <input type="text" class="form-control" value="{{ $payment->payment_code }}" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Jumlah</label>
                                            <input type="text" class="form-control" value="Rp {{ number_format($payment->amount, 0, ',', '.') }}" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                                <option value="">Pilih Metode Pembayaran</option>
                                                <option value="bank_transfer" {{ old('payment_method', $payment->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                                <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Tunai</option>
                                            </select>
                                            @error('payment_method')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_date">Tanggal Pembayaran <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $payment->payment_date) }}" max="{{ date('Y-m-d') }}" required>
                                            @error('payment_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div id="bank_details" class="{{ old('payment_method', $payment->payment_method) == 'cash' ? 'd-none' : '' }}">
                                    <div class="form-group">
                                        <label for="payment_account_id">Transfer ke Rekening Bank <span class="text-danger">*</span></label>
                                        <select class="form-control @error('payment_account_id') is-invalid @enderror" id="payment_account_id" name="payment_account_id">
                                            <option value="">Pilih Rekening Tujuan</option>
                                            @foreach($paymentAccounts as $account)
                                                <option value="{{ $account->id }}" {{ old('payment_account_id', $payment->payment_account_id) == $account->id ? 'selected' : '' }}>
                                                    {{ $account->bank_name }} - {{ $account->account_number }} ({{ $account->account_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('payment_account_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Pilih rekening bank tempat Anda melakukan transfer</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="bank_name">Nama Bank Anda <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" value="{{ old('bank_name', $payment->bank_name) }}" placeholder="cth: BCA, Mandiri, BRI">
                                                @error('bank_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="account_number">Nomor Rekening Anda <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" name="account_number" value="{{ old('account_number', $payment->account_number) }}" placeholder="Nomor rekening Anda">
                                                @error('account_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="account_name">Nama Pemilik Rekening <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" value="{{ old('account_name', $payment->account_name) }}" placeholder="Nama pemilik rekening">
                                                @error('account_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="proof_of_payment">Bukti Pembayaran</label>
                                        <input type="file" class="form-control @error('proof_of_payment') is-invalid @enderror" id="proof_of_payment" name="proof_of_payment" accept="image/*">
                                        @error('proof_of_payment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        @if($payment->proof_of_payment)
                                            <div class="mt-2">
                                                <p class="text-muted">Bukti pembayaran saat ini:</p>
                                                <img src="{{ Storage::url($payment->proof_of_payment) }}" alt="Bukti Pembayaran" class="img-fluid mt-2" style="max-height: 200px; border: 1px solid #ddd; border-radius: 4px;">
                                            </div>
                                        @endif
                                        <small class="form-text text-muted">Unggah gambar baru hanya jika Anda ingin mengganti bukti pembayaran saat ini. Ukuran maksimal: 2MB</small>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Catatan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Catatan opsional...">{{ old('notes', $payment->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group text-right">
                                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn btn-secondary mr-2">Batal</a>
                                    <button type="submit" class="btn btn-primary">Perbarui Pembayaran</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Tampilkan/sembunyikan detail bank berdasarkan metode pembayaran
            $('#payment_method').change(function() {
                const paymentMethod = $(this).val();
                if (paymentMethod === 'bank_transfer') {
                    $('#bank_details').removeClass('d-none');
                    // Buat field transfer bank menjadi wajib
                    $('#payment_account_id, #bank_name, #account_number, #account_name').attr('required', true);
                } else {
                    $('#bank_details').addClass('d-none');
                    // Hapus atribut wajib untuk field transfer bank
                    $('#payment_account_id, #bank_name, #account_number, #account_name').removeAttr('required');
                }
            });

            // Trigger event change saat halaman dimuat untuk mengatur status awal
            $('#payment_method').trigger('change');
        });
    </script>
    @endpush
</x-app-layout>
