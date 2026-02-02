<x-app-layout title="Make Payment">
    @section('css')
        <link rel="stylesheet" href="{{ asset('dashboard/lib/select2/css/select2.min.css') }}">
        <style>
            :root {
                --primary-dark: #071658;
                --primary-gold: #ffb603;
                --gold-hover: #e6a302;
                --light-bg: #f8f9fc;
                --text-dark: #071658;
                --text-muted: #6c757d;
                --border-light: rgba(7, 22, 88, 0.1);
                --shadow-light: rgba(7, 22, 88, 0.08);
            }

            /* Main Layout Styling */
            .az-dashboard-one-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 30px;
                padding: 25px;
                background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
                border-radius: 16px;
                color: white;
                box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
            }

            .az-dashboard-title {
                color: white;
                font-weight: 700;
                font-size: 28px;
                margin-bottom: 8px;
            }

            .az-dashboard-text {
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 0;
                font-size: 16px;
                font-weight: 500;
            }

            /* Card Styling */
            .card {
                border: 1px solid var(--border-light);
                border-radius: 12px;
                box-shadow: 0 4px 20px var(--shadow-light);
                overflow: hidden;
                background: white;
                transition: all 0.3s ease;
            }

            .card:hover {
                box-shadow: 0 8px 30px rgba(7, 22, 88, 0.12);
                transform: translateY(-2px);
            }

            .card-header {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-bottom: 1px solid var(--border-light);
                padding: 20px 25px;
            }

            .card-title {
                color: var(--text-dark);
                font-weight: 700;
                font-size: 18px;
                margin-bottom: 0;
            }

            .card-body {
                padding: 25px;
            }

            /* Form Styling */
            .form-group {
                margin-bottom: 25px;
            }

            .form-group label {
                color: var(--text-dark);
                font-weight: 600;
                font-size: 14px;
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-control {
                border: 2px solid var(--border-light);
                border-radius: 8px;
                padding: 12px 15px;
                font-size: 14px;
                color: var(--text-dark);
                transition: all 0.3s ease;
                background-color: white;
            }

            .form-control:focus {
                border-color: var(--primary-gold);
                box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.15);
                background-color: white;
            }

            .form-control.is-invalid {
                border-color: #ef4444;
            }

            .invalid-feedback {
                color: #ef4444;
                font-weight: 500;
            }

            /* Select Styling */
            select.form-control {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
                background-position: right 12px center;
                background-repeat: no-repeat;
                background-size: 16px 12px;
                padding-right: 40px;
                appearance: none;
            }

            /* Custom File Input */
            .custom-file {
                position: relative;
                display: inline-block;
                width: 100%;
                height: 48px;
                margin-bottom: 0;
            }

            .custom-file-input {
                position: relative;
                z-index: 2;
                width: 100%;
                height: 48px;
                margin: 0;
                opacity: 0;
            }

            .custom-file-label {
                position: absolute;
                top: 0;
                right: 0;
                left: 0;
                z-index: 1;
                height: 48px;
                padding: 12px 15px;
                font-weight: 500;
                line-height: 1.5;
                color: var(--text-muted);
                background-color: white;
                border: 2px solid var(--border-light);
                border-radius: 8px;
                transition: all 0.3s ease;
            }

            .custom-file-label::after {
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                z-index: 3;
                display: block;
                height: 44px;
                padding: 12px 20px;
                line-height: 1.5;
                color: var(--text-dark);
                content: "Browse";
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                border-left: 2px solid var(--border-light);
                border-radius: 0 6px 6px 0;
                font-weight: 600;
            }

            .custom-file-input:focus ~ .custom-file-label {
                border-color: var(--primary-gold);
                box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.15);
            }

            /* Button Styling */
            .btn {
                font-weight: 600;
                border-radius: 8px;
                padding: 12px 24px;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-size: 13px;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold) 0%, var(--gold-hover) 100%);
                border-color: var(--primary-gold);
                color: var(--primary-dark);
                box-shadow: 0 4px 12px rgba(255, 182, 3, 0.3);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--gold-hover) 0%, #cc8f02 100%);
                border-color: var(--gold-hover);
                color: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(255, 182, 3, 0.4);
            }

            .btn-secondary {
                background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
                border-color: #6b7280;
                color: white;
                box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);
            }

            .btn-secondary:hover {
                background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
                border-color: #4b5563;
                color: white;
                transform: translateY(-1px);
            }

            .btn-block {
                width: 100%;
                padding: 15px 24px;
                font-size: 15px;
            }

            /* Alert Styling */
            .alert {
                border-radius: 10px;
                border: none;
                padding: 16px 20px;
                font-weight: 500;
                margin-bottom: 20px;
            }

            .alert-success {
                background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
                color: #064e3b;
                border-left: 4px solid #10b981;
            }

            .alert-danger {
                background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
                color: #7f1d1d;
                border-left: 4px solid #ef4444;
            }

            .alert-info {
                background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                color: #1e3a8a;
                border-left: 4px solid #3b82f6;
            }

            .alert-warning {
                background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                color: #92400e;
                border-left: 4px solid var(--primary-gold);
            }

            /* Table Styling */
            .table {
                margin-bottom: 0;
            }

            .table th {
                background-color: var(--light-bg);
                color: var(--text-dark);
                font-weight: 600;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                border-color: var(--border-light);
                padding: 15px 12px;
            }

            .table td {
                color: var(--text-dark);
                font-weight: 500;
                border-color: var(--border-light);
                padding: 15px 12px;
                vertical-align: middle;
            }

            .table-bordered {
                border: 1px solid var(--border-light);
            }

            /* Bank Transfer Details */
            .bank-transfer-details {
                background: linear-gradient(135deg, var(--light-bg) 0%, #f1f3f8 100%);
                border-radius: 10px;
                padding: 20px;
                margin-top: 15px;
                border: 1px solid var(--border-light);
            }

            /* Form Text */
            .form-text {
                color: var(--text-muted);
                font-size: 12px;
                font-weight: 500;
                margin-top: 5px;
            }

            /* Instructions List */
            .alert ol, .alert ul {
                margin-bottom: 0;
                padding-left: 20px;
            }

            .alert li {
                margin-bottom: 5px;
                font-weight: 500;
            }

            /* Responsive Design */
            @media (max-width: 767px) {
                .az-dashboard-one-title {
                    flex-direction: column;
                    align-items: flex-start;
                    text-align: left;
                    padding: 20px;
                }

                .az-content-header-right {
                    margin-top: 15px;
                }

                .az-dashboard-title {
                    font-size: 24px;
                }

                .card-body {
                    padding: 20px;
                }

                .btn {
                    padding: 10px 20px;
                }
            }

            /* Input Focus Enhancements */
            .form-control:focus,
            .custom-file-input:focus ~ .custom-file-label {
                outline: none;
                transform: translateY(-1px);
            }

            /* Payment Amount Highlight */
            #amount {
                font-size: 16px;
                font-weight: 600;
                color: var(--primary-dark);
            }

            /* Success State for File Upload */
            .custom-file-label.selected {
                color: var(--primary-dark);
                font-weight: 600;
            }

            /* Table Responsive Enhancement */
            .table-responsive {
                border-radius: 8px;
                overflow: hidden;
            }

            /* Card Margin */
            .mg-t-20 {
                margin-top: 20px;
            }

            /* Row Spacing */
            .row-sm {
                margin-left: -10px;
                margin-right: -10px;
            }

            .row-sm > [class*="col-"] {
                padding-left: 10px;
                padding-right: 10px;
            }
        </style>
    @endsection

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Lakukan Pembayaran</h2>
                    <p class="az-dashboard-text">Kode Booking: {{ $booking->booking_code }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-secondary btn-sm">Kembali ke Detail Booking</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row row-sm">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Form Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('user.bookings.payment.process', $booking->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="amount">Jumlah Pembayaran (Rp)</label>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                        id="amount" name="amount"
                                        value="{{ old('amount', $booking->invoice->remaining_amount) }}" required>
                                    <small class="form-text text-muted">
                                        Maksimal jumlah: Rp {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}
                                    </small>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_method">Metode Pembayaran</label>
                                    <select class="form-control @error('payment_method') is-invalid @enderror"
                                        id="payment_method" name="payment_method" required>
                                        <option value="bank_transfer"
                                            {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                            Tunai</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="bank_details" class="bank-transfer-details">
                                    <div class="form-group">
                                        <label for="bank_name">Nama Bank</label>
                                        <select class="form-control @error('bank_name') is-invalid @enderror"
                                            id="bank_name" name="bank_name">
                                            <option value="">Pilih Bank</option>
                                            @foreach ($bankAccounts as $bank)
                                                @if (Str::startsWith($bank->key, 'bank_account_name_'))
                                                    @php
                                                        $bankKey = str_replace('bank_account_name_', '', $bank->key);
                                                        $bankNumber = DB::table('settings')
                                                            ->where('key', 'bank_account_number_' . $bankKey)
                                                            ->first();
                                                        $bankAccountName = DB::table('settings')
                                                            ->where('key', 'bank_account_holder_' . $bankKey)
                                                            ->first();
                                                    @endphp
                                                    <option value="{{ $bank->value }}"
                                                        data-number="{{ $bankNumber ? $bankNumber->value : '' }}"
                                                        data-name="{{ $bankAccountName ? $bankAccountName->value : '' }}"
                                                        {{ old('bank_name') == $bank->value ? 'selected' : '' }}>
                                                        {{ $bank->value }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @error('bank_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_number">Nomor Rekening</label>
                                        <input type="text"
                                            class="form-control @error('account_number') is-invalid @enderror"
                                            id="account_number" name="account_number"
                                            value="{{ old('account_number') }}" readonly>
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_name">Nama Pemilik Rekening</label>
                                        <input type="text"
                                            class="form-control @error('account_name') is-invalid @enderror"
                                            id="account_name" name="account_name" value="{{ old('account_name') }}"
                                            readonly>
                                        @error('account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="proof_of_payment">Bukti Pembayaran</label>
                                        <div class="custom-file">
                                            <input type="file"
                                                class="custom-file-input @error('proof_of_payment') is-invalid @enderror"
                                                id="proof_of_payment" name="proof_of_payment">
                                            <label class="custom-file-label" for="proof_of_payment">Pilih file</label>
                                            @error('proof_of_payment')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">
                                            Format yang diterima: JPG, PNG, PDF. Maksimal ukuran: 2MB
                                        </small>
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
                                    <label for="notes">Catatan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="alert alert-info">
                                        <p><strong>Proses Verifikasi Pembayaran:</strong></p>
                                        <ol>
                                            <li>Kirim detail pembayaran Anda</li>
                                            <li>Admin kami akan memverifikasi pembayaran dalam 24 jam</li>
                                            <li>Setelah diverifikasi, booking Anda akan dikonfirmasi</li>
                                        </ol>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Kirim Pembayaran</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ringkasan Booking</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered mg-b-0">
                                    <tbody>
                                        <tr>
                                            <th>Properti</th>
                                            <td>{{ $booking->property->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Mulai</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Selesai</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Durasi</th>
                                            <td>{{ $booking->duration_months }} bulan</td>
                                        </tr>
                                        <tr>
                                            <th>Total Harga</th>
                                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Deposit</th>
                                            <td>Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Invoice</th>
                                            <td>{{ $booking->invoice->invoice_number }}</td>
                                        </tr>
                                        <tr>
                                            <th>Jumlah Terbayar</th>
                                            <td>Rp {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Sisa Pembayaran</th>
                                            <td><strong>Rp {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Jatuh Tempo</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->invoice->due_date)->format('d M Y') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Petunjuk Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning mb-3">
                                <p><strong>Untuk Transfer Bank:</strong></p>
                                <ol>
                                    <li>Pilih bank dari dropdown</li>
                                    <li>Transfer sesuai jumlah yang tepat</li>
                                    <li>Upload bukti pembayaran (screenshot/foto)</li>
                                    <li>Kirim formulir</li>
                                </ol>
                            </div>

                            <div class="alert alert-warning">
                                <p><strong>Untuk Pembayaran Tunai:</strong></p>
                                <ol>
                                    <li>Kunjungi kantor kami pada jam kerja</li>
                                    <li>Sebutkan kode booking Anda</li>
                                    <li>Bayar sesuai jumlah</li>
                                    <li>Dapatkan bukti pembayaran</li>
                                    <li>Kirim formulir ini setelah pembayaran</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>

    @section('js')
        <script src="{{ asset('dashboard/lib/select2/js/select2.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                // Show/hide bank transfer details based on payment method
                function toggleBankDetails() {
                    if ($('#payment_method').val() === 'bank_transfer') {
                        $('#bank_details').show();
                        $('#bank_name, #proof_of_payment').prop('required', true);
                    } else {
                        $('#bank_details').hide();
                        $('#bank_name, #proof_of_payment').prop('required', false);
                    }
                }

                // Initialize
                toggleBankDetails();

                // On change
                $('#payment_method').change(function() {
                    toggleBankDetails();
                });

                // Custom file input
                $('.custom-file-input').on('change', function() {
                    let fileName = $(this).val().split('\\').pop();
                    $(this).next('.custom-file-label').addClass("selected").html(fileName);
                });

                // Bank selection
                $('#bank_name').change(function() {
                    let selected = $(this).find('option:selected');
                    $('#account_number').val(selected.data('number'));
                    $('#account_name').val(selected.data('name'));
                });

                // Trigger change to populate values on page load if bank is selected
                $('#bank_name').trigger('change');

                // Format currency input
                $('#amount').on('input', function() {
                    let value = $(this).val();
                    if (value) {
                        $(this).css('color', 'var(--primary-dark)');
                        $(this).css('font-weight', '700');
                    }
                });
            });
        </script>
    @endsection
</x-app-layout>