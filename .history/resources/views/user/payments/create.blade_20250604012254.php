<x-app-layout title="Buat Pembayaran Baru">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Buat Pembayaran Baru</h2>
                    <p class="az-dashboard-text">Buat pembayaran untuk booking #{{ $booking->booking_code }}</p>
                </div>
                <div>
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali ke Detail Booking
                    </a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row mt-3">
                <div class="col-12">
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Detail Booking</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th width="30%">Kontrakan</th>
                                    <td>{{ $booking->property->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kode Booking</th>
                                    <td>{{ $booking->booking_code }}</td>
                                </tr>
                                <tr>
                                    <th>Periode Sewa</th>
                                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} -
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Total Harga</th>
                                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Status Booking</th>
                                    <td>
                                        @if ($booking->status == 'pending')
                                            <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge badge-success">Dikonfirmasi</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @elseif($booking->status == 'completed')
                                            <span class="badge badge-info">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Updated Card: Only Monthly Rent Info -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Detail Biaya Sewa</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Sewa per Bulan</th>
                                    <td>Rp {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Durasi Sewa</th>
                                    <td>{{ $booking->duration_months }} Bulan</td>
                                </tr>
                                <tr>
                                    <th>Total Sewa</th>
                                    <td class="font-weight-bold">Rp
                                        {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Removed Payment Status Card since this is for full payment only -->

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Petunjuk Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <h6><i class="fa fa-info-circle"></i> <strong>Pembayaran Penuh (Full Payment)</strong></h6>
                                <p class="mb-2">Anda harus membayar <strong>seluruh biaya sewa</strong> sekaligus sebesar:</p>
                                <h5 class="text-primary mb-2">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</h5>
                                <p class="mb-0"><small>Pembayaran tidak dapat dilakukan secara bertahap/cicilan.</small></p>
                            </div>

                            <div class="alert alert-warning mb-3">
                                <p><strong>Untuk Transfer Bank:</strong></p>
                                <ol>
                                    <li>Pilih rekening tujuan dari daftar</li>
                                    <li>Transfer jumlah yang tepat: <strong>Rp {{ number_format($fixedAmount, 0, ',', '.') }}</strong></li>
                                    <li>Unggah bukti pembayaran (screenshot/foto)</li>
                                    <li>Lengkapi detail rekening pengirim</li>
                                    <li>Kirim formulir</li>
                                </ol>
                            </div>

                            <div class="alert alert-warning">
                                <p><strong>Untuk Pembayaran Tunai:</strong></p>
                                <ol>
                                    <li>Kunjungi kantor kami pada jam kerja</li>
                                    <li>Sebutkan kode booking Anda</li>
                                    <li>Bayar jumlah yang tepat: <strong>Rp {{ number_format($fixedAmount, 0, ',', '.') }}</strong></li>
                                    <li>Dapatkan tanda terima</li>
                                    <li>Kirim formulir ini setelah pembayaran</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Form Pembayaran Penuh</h5>

                            <form action="{{ route('user.payments.store', $booking->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <!-- Information about payment type and fixed amount -->
                                <div class="alert alert-primary mb-4">
                                    <h6 class="mb-2">
                                        <i class="fa fa-credit-card"></i>
                                        Pembayaran: {{ $paymentTypes[array_key_first($paymentTypes)] }}
                                    </h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="mb-1"><strong>Jumlah yang Harus Dibayar:</strong></p>
                                            <h4 class="text-success mb-0">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</h4>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-1"><strong>Jenis Pembayaran:</strong></p>
                                            <span class="badge badge-info">Pembayaran Penuh</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden amount field - user cannot change this -->
                                <input type="hidden" name="amount" value="{{ $fixedAmount }}">
                                <input type="hidden" name="payment_type" value="{{ array_key_first($paymentTypes) }}">

                                <div class="form-group">
                                    <label for="payment_method">Metode Pembayaran</label>
                                    <select class="form-control @error('payment_method') is-invalid @enderror"
                                        id="payment_method" name="payment_method" required>
                                        <option value="">Pilih Metode Pembayaran</option>
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method }}"
                                                {{ old('payment_method') == $method ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $method)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="bank_transfer_fields"
                                    style="{{ old('payment_method') == 'cash' ? 'display: none;' : '' }}">

                                    <!-- Payment Account Selection -->
                                    <div class="form-group">
                                        <label for="payment_account_id">Rekening Tujuan</label>
                                        <select class="form-control @error('payment_account_id') is-invalid @enderror"
                                            id="payment_account_id" name="payment_account_id">
                                            <option value="">Pilih Rekening Tujuan</option>
                                            @foreach ($paymentAccounts as $account)
                                                <option value="{{ $account->id }}"
                                                    {{ old('payment_account_id') == $account->id ? 'selected' : '' }}
                                                    data-bank="{{ $account->bank_name }}"
                                                    data-number="{{ $account->account_number }}"
                                                    data-name="{{ $account->account_name }}">
                                                    {{ $account->bank_name }} - {{ $account->account_number }}
                                                    ({{ $account->account_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">Pilih rekening tujuan untuk
                                            transfer</small>
                                        @error('payment_account_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Destination Account Info -->
                                    <div id="destination_account_info" class="mb-4" style="display: none;">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Detail Rekening Tujuan:</h6>
                                                <table class="table table-sm table-borderless">
                                                    <tr>
                                                        <th>Bank</th>
                                                        <td id="dest_bank_name">-</td>
                                                    </tr>
                                                    <tr>
                                                        <th>No. Rekening</th>
                                                        <td id="dest_account_number">-</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Atas Nama</th>
                                                        <td id="dest_account_name">-</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jumlah Transfer</th>
                                                        <td class="font-weight-bold text-success">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="mt-4 mb-3">Detail Rekening Pengirim:</h6>

                                    <div class="form-group">
                                        <label for="bank_name">Nama Bank Pengirim</label>
                                        <input type="text"
                                            class="form-control @error('bank_name') is-invalid @enderror"
                                            id="bank_name" name="bank_name" value="{{ old('bank_name') }}"
                                            placeholder="Contoh: BCA, BNI, Mandiri">
                                        <small class="form-text text-muted">Bank yang digunakan untuk transfer</small>
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_number">Nomor Rekening Pengirim</label>
                                        <input type="text"
                                            class="form-control @error('account_number') is-invalid @enderror"
                                            id="account_number" name="account_number"
                                            value="{{ old('account_number') }}"
                                            placeholder="Masukkan nomor rekening Anda">
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_name">Nama Pemilik Rekening Pengirim</label>
                                        <input type="text"
                                            class="form-control @error('account_name') is-invalid @enderror"
                                            id="account_name" name="account_name" value="{{ old('account_name') }}"
                                            placeholder="Nama lengkap sesuai rekening">
                                        @error('account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="proof_of_payment">Bukti Pembayaran</label>
                                        <input type="file"
                                            class="form-control-file @error('proof_of_payment') is-invalid @enderror"
                                            id="proof_of_payment" name="proof_of_payment" accept="image/*">
                                        <small class="form-text text-muted">Format: JPG, PNG. Maks: 2MB</small>
                                        @error('proof_of_payment')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="payment_date">Tanggal Pembayaran</label>
                                    <input type="date"
                                        class="form-control @error('payment_date') is-invalid @enderror"
                                        id="payment_date" name="payment_date"
                                        value="{{ old('payment_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                                        required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes">Catatan (Opsional)</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"
                                        placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-success btn-lg" id="submit_btn">
                                        <i class="fa fa-credit-card"></i> Submit Pembayaran
                                        <br><small>Rp {{ number_format($fixedAmount, 0, ',', '.') }}</small>
                                    </button>
                                </div>

                                <div class="form-group">
                                    <div class="alert alert-info">
                                        <p><strong>Proses Verifikasi Pembayaran:</strong></p>
                                        <ol>
                                            <li>Submit detail pembayaran Anda</li>
                                            <li>Admin akan memverifikasi pembayaran dalam 24 jam</li>
                                            <li>Setelah terverifikasi, status booking akan diperbarui</li>
                                            <li><strong>Pastikan jumlah transfer sesuai dengan yang tertera</strong></li>
                                        </ol>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div><!-- row -->
        </div><!-- az-content-body -->
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                const fixedAmount = {{ $fixedAmount }};
                const paymentMethods = @json($paymentMethods);

                // Toggle bank transfer fields visibility
                $('#payment_method').change(function() {
                    const paymentMethod = $(this).val();
                    console.log('Payment method selected:', paymentMethod);

                    if (paymentMethod === 'bank_transfer') {
                        $('#bank_transfer_fields').show();
                        // Enable required attributes for bank transfer fields
                        $('#payment_account_id').prop('required', true);
                        $('#bank_name').prop('required', true);
                        $('#account_number').prop('required', true);
                        $('#account_name').prop('required', true);
                        $('#proof_of_payment').prop('required', true);
                    } else {
                        $('#bank_transfer_fields').hide();
                        // Disable required attributes and clear values for bank transfer fields
                        $('#payment_account_id').prop('required', false).val('');
                        $('#bank_name').prop('required', false).val('');
                        $('#account_number').prop('required', false).val('');
                        $('#account_name').prop('required', false).val('');
                        $('#proof_of_payment').prop('required', false).val('');

                        // Hide destination account info
                        $('#destination_account_info').hide();
                    }
                });

                // Handle payment account selection
                $('#payment_account_id').change(function() {
                    var selectedOption = $(this).find('option:selected');

                    if (selectedOption.val()) {
                        // Display destination account info
                        $('#dest_bank_name').text(selectedOption.data('bank'));
                        $('#dest_account_number').text(selectedOption.data('number'));
                        $('#dest_account_name').text(selectedOption.data('name'));
                        $('#destination_account_info').show();
                    } else {
                        $('#destination_account_info').hide();
                    }
                });

                // Initialize destination account info if there's a value selected
                if ($('#payment_account_id').val()) {
                    $('#payment_account_id').trigger('change');
                }

                // Trigger payment method change on load to set initial state
                $('#payment_method').trigger('change');

                // Form validation
                $('form').on('submit', function(e) {
                    const paymentMethod = $('#payment_method').val();

                    console.log('Form submission - Payment method:', paymentMethod);
                    console.log('Available payment methods:', paymentMethods);

                    // Validate payment method selection
                    if (!paymentMethod) {
                        e.preventDefault();
                        alert('Silakan pilih metode pembayaran!');
                        return false;
                    }

                    // Validasi apakah payment method valid
                    if (!paymentMethods.includes(paymentMethod)) {
                        e.preventDefault();
                        alert('Metode pembayaran tidak valid!');
                        console.error('Invalid payment method:', paymentMethod);
                        return false;
                    }

                    // Additional validation for bank transfer
                    if (paymentMethod === 'bank_transfer') {
                        const requiredFields = [{
                                field: '#payment_account_id',
                                message: 'Silakan pilih rekening tujuan!'
                            },
                            {
                                field: '#bank_name',
                                message: 'Silakan isi nama bank pengirim!'
                            },
                            {
                                field: '#account_number',
                                message: 'Silakan isi nomor rekening pengirim!'
                            },
                            {
                                field: '#account_name',
                                message: 'Silakan isi nama pemilik rekening pengirim!'
                            }
                        ];

                        for (let item of requiredFields) {
                            if (!$(item.field).val().trim()) {
                                e.preventDefault();
                                alert(item.message);
                                $(item.field).focus();
                                return false;
                            }
                        }

                        // Check proof of payment
                        if (!$('#proof_of_payment')[0].files.length) {
                            e.preventDefault();
                            alert('Silakan upload bukti pembayaran!');
                            $('#proof_of_payment').focus();
                            return false;
                        }
                    }

                    // Final confirmation before submit
                    const confirmMessage = `Apakah Anda yakin ingin submit pembayaran sebesar Rp ${fixedAmount.toLocaleString('id-ID')}?`;
                    if (!confirm(confirmMessage)) {
                        e.preventDefault();
                        return false;
                    }

                    console.log('Form validation passed, submitting...');
                    return true;
                });
            });
        </script>
    @endpush
</x-app-layout>
