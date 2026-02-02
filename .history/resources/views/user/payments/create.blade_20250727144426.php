<x-app-layout title="Buat Pembayaran Baru">
    <style>
        .custom-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(7, 22, 88, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .custom-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(7, 22, 88, 0.15);
        }
        
        .custom-card-header {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            border: none;
            padding: 20px;
            color: #ffb603;
        }
        
        .custom-form-control {
            border: 2px solid #e8ecf0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .custom-form-control:focus {
            border-color: #ffb603;
            box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25);
        }
        
        .custom-label {
            color: #071658;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }
        
        .custom-icon {
            color: #ffb603;
            margin-right: 8px;
        }
        
        .badge-custom {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .btn-custom-primary {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #0a1d6b 0%, #071658 100%);
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(7, 22, 88, 0.3);
        }
        
        .btn-custom-secondary {
            background: transparent;
            border: 2px solid #071658;
            color: #071658;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-custom-secondary:hover {
            background: #071658;
            color: white;
        }
        
        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .alert-info-custom {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-left: 4px solid #ffb603;
            color: #071658;
        }
        
        .alert-warning-custom {
            background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
            border-left: 4px solid #ff9800;
            color: #e65100;
        }
        
        .alert-primary-custom {
            background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%);
            color: white;
        }
        
        .table-custom {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table-custom th {
            background: #f8f9fa;
            color: #071658;
            font-weight: 600;
            border: none;
            padding: 15px;
        }
        
        .table-custom td {
            padding: 15px;
            border: none;
            color: #495057;
        }
        
        .status-badge-warning {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
        }
        
        .status-badge-success {
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
            color: white;
        }
        
        .status-badge-danger {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            color: white;
        }
        
        .status-badge-info {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
            color: white;
        }
        
        .file-upload-area {
            border: 2px dashed #ffb603;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            background: rgba(255, 182, 3, 0.05);
            transform: translateY(-2px);
        }
        
        .destination-info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            border-radius: 12px;
            padding: 20px;
        }
    </style>

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title mb-4">
                <div>
                    <h2 class="az-dashboard-title" style="color: #071658; font-weight: 700; font-size: 2rem;">
                        <i class="fas fa-credit-card custom-icon" style="font-size: 1.8rem;"></i>Buat Pembayaran Baru
                    </h2>
                    <p class="az-dashboard-text" style="color: #ffb603; font-weight: 600; font-size: 1.1rem;">
                        Buat pembayaran untuk booking #{{ $booking->booking_code }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn-custom-secondary">
                        <i class="fa fa-arrow-left me-2"></i> Kembali ke Detail Booking
                    </a>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    @if (session('error'))
                        <div class="alert alert-custom" style="background: linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%); color: #721c24; border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <!-- Detail Booking Card -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-home me-2"></i>Detail Booking
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <tr>
                                        <th width="35%" style="color: #071658;"><i class="fas fa-building custom-icon"></i>Kontrakan</th>
                                        <td style="font-weight: 600;">{{ $booking->property->name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-code custom-icon"></i>Kode Booking</th>
                                        <td><span class="badge badge-custom" style="background: #ffb603; color: #071658;">{{ $booking->booking_code }}</span></td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-calendar-alt custom-icon"></i>Periode Sewa</th>
                                        <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-money-bill-wave custom-icon"></i>Total Harga</th>
                                        <td style="font-weight: 700; color: #28a745; font-size: 1.1rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;"><i class="fas fa-info-circle custom-icon"></i>Status Booking</th>
                                        <td>
                                            @if ($booking->status == 'pending')
                                                <span class="badge badge-custom status-badge-warning">Menunggu Konfirmasi</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="badge badge-custom status-badge-success">Dikonfirmasi</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="badge badge-custom status-badge-danger">Dibatalkan</span>
                                            @elseif($booking->status == 'completed')
                                                <span class="badge badge-custom status-badge-info">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Biaya Sewa Card -->
                    <div class="card custom-card mb-4">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>Detail Biaya Sewa
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <tr>
                                        <th width="40%" style="color: #071658;">Sewa per Bulan</th>
                                        <td style="font-weight: 600;">Rp {{ number_format($booking->property->monthly_price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th style="color: #071658;">Durasi Sewa</th>
                                        <td><span class="badge badge-custom" style="background: #e3f2fd; color: #071658;">{{ $booking->duration_months }} Bulan</span></td>
                                    </tr>
                                    <tr style="background: rgba(255, 182, 3, 0.1);">
                                        <th style="color: #071658; font-size: 1.1rem;">Total Sewa</th>
                                        <td style="font-weight: 700; color: #28a745; font-size: 1.2rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Petunjuk Pembayaran Card -->
                    <div class="card custom-card">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Petunjuk Pembayaran
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 25px;">
                            <div class="alert alert-custom alert-info-custom">
                                <h6><i class="fas fa-credit-card custom-icon"></i><strong>Pembayaran Penuh (Full Payment)</strong></h6>
                                <p class="mb-2">Anda harus membayar <strong>seluruh biaya sewa</strong> sekaligus sebesar:</p>
                                <h4 style="color: #28a745; font-weight: 700; margin: 10px 0;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</h4>
                                <p class="mb-0"><small style="font-style: italic;">Pembayaran tidak dapat dilakukan secara bertahap/cicilan.</small></p>
                            </div>

                            <div class="alert alert-custom alert-warning-custom">
                                <h6><strong><i class="fas fa-university me-2"></i>Untuk Transfer Bank:</strong></h6>
                                <ol style="margin-bottom: 0; padding-left: 20px;">
                                    <li>Pilih rekening tujuan dari daftar</li>
                                    <li>Transfer jumlah yang tepat: <strong>Rp {{ number_format($fixedAmount, 0, ',', '.') }}</strong></li>
                                    <li>Unggah bukti pembayaran (screenshot/foto)</li>
                                    <li>Lengkapi detail rekening pengirim</li>
                                    <li>Kirim formulir</li>
                                </ol>
                            </div>

                            <div class="alert alert-custom alert-warning-custom">
                                <h6><strong><i class="fas fa-money-bill me-2"></i>Untuk Pembayaran Tunai:</strong></h6>
                                <ol style="margin-bottom: 0; padding-left: 20px;">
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
                    <div class="card custom-card">
                        <div class="custom-card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-edit me-2"></i>Form Pembayaran Penuh
                            </h5>
                        </div>
                        <div class="card-body" style="padding: 30px; background: #fafbfc;">
                            <form action="{{ route('user.payments.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Payment Info Alert -->
                                <div class="alert alert-custom alert-primary-custom mb-4">
                                    <h6 class="mb-3" style="color: #ffb603;">
                                        <i class="fas fa-credit-card me-2"></i>Pembayaran: {{ $paymentTypes[array_key_first($paymentTypes)] }}
                                    </h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="mb-1" style="opacity: 0.9;"><strong>Jumlah yang Harus Dibayar:</strong></p>
                                            <h4 style="color: #ffb603; font-weight: 700;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</h4>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-1" style="opacity: 0.9;"><strong>Jenis Pembayaran:</strong></p>
                                            <span class="badge badge-custom" style="background: #ffb603; color: #071658; font-size: 0.9rem;">Pembayaran Penuh</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden Fields -->
                                <input type="hidden" name="amount" value="{{ $fixedAmount }}">
                                <input type="hidden" name="payment_type" value="{{ array_key_first($paymentTypes) }}">

                                <!-- Payment Method -->
                                <div class="form-group mb-4">
                                    <label for="payment_method" class="custom-label">
                                        <i class="fas fa-wallet custom-icon"></i>Metode Pembayaran
                                    </label>
                                    <select class="form-control custom-form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                        <option value="">Pilih Metode Pembayaran</option>
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method }}" {{ old('payment_method') == $method ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $method)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Bank Transfer Fields -->
                                <div id="bank_transfer_fields" style="{{ old('payment_method') == 'cash' ? 'display: none;' : '' }}">
                                    <div style="background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; border: 1px solid #e8ecf0;">
                                        <h6 style="color: #071658; font-weight: 600; margin-bottom: 20px; border-bottom: 2px solid #ffb603; padding-bottom: 10px;">
                                            <i class="fas fa-university custom-icon"></i>Detail Transfer Bank
                                        </h6>

                                        <!-- Payment Account Selection -->
                                        <div class="form-group mb-4">
                                            <label for="payment_account_id" class="custom-label">Rekening Tujuan</label>
                                            <select class="form-control custom-form-control @error('payment_account_id') is-invalid @enderror" id="payment_account_id" name="payment_account_id">
                                                <option value="">Pilih Rekening Tujuan</option>
                                                @foreach ($paymentAccounts as $account)
                                                    <option value="{{ $account->id }}" {{ old('payment_account_id') == $account->id ? 'selected' : '' }}
                                                        data-bank="{{ $account->bank_name }}" data-number="{{ $account->account_number }}" data-name="{{ $account->account_name }}">
                                                        {{ $account->bank_name }} - {{ $account->account_number }} ({{ $account->account_name }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Pilih rekening tujuan untuk transfer</small>
                                            @error('payment_account_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Destination Account Info -->
                                        <div id="destination_account_info" class="mb-4" style="display: none;">
                                            <div class="destination-info-card">
                                                <h6 style="color: #071658; font-weight: 600; margin-bottom: 15px;">
                                                    <i class="fas fa-info-circle custom-icon"></i>Detail Rekening Tujuan:
                                                </h6>
                                                <table class="table table-borderless table-sm">
                                                    <tr>
                                                        <th style="color: #071658; width: 40%;">Bank</th>
                                                        <td id="dest_bank_name" style="font-weight: 600;">-</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="color: #071658;">No. Rekening</th>
                                                        <td id="dest_account_number" style="font-weight: 600;">-</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="color: #071658;">Atas Nama</th>
                                                        <td id="dest_account_name" style="font-weight: 600;">-</td>
                                                    </tr>
                                                    <tr style="background: rgba(255, 182, 3, 0.1);">
                                                        <th style="color: #071658;">Jumlah Transfer</th>
                                                        <td style="font-weight: 700; color: #28a745; font-size: 1.1rem;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                        <h6 style="color: #071658; font-weight: 600; margin: 25px 0 15px 0; border-bottom: 1px solid #e8ecf0; padding-bottom: 8px;">
                                            <i class="fas fa-user custom-icon"></i>Detail Rekening Pengirim:
                                        </h6>

                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label for="bank_name" class="custom-label">Nama Bank Pengirim</label>
                                                <input type="text" class="form-control custom-form-control @error('bank_name') is-invalid @enderror" 
                                                       id="bank_name" name="bank_name" value="{{ old('bank_name') }}" placeholder="Contoh: BCA, BNI, Mandiri">
                                                <small class="form-text text-muted">Bank yang digunakan untuk transfer</small>
                                                @error('bank_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="account_number" class="custom-label">Nomor Rekening Pengirim</label>
                                                <input type="text" class="form-control custom-form-control @error('account_number') is-invalid @enderror" 
                                                       id="account_number" name="account_number" value="{{ old('account_number') }}" placeholder="Masukkan nomor rekening Anda">
                                                @error('account_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="account_name" class="custom-label">Nama Pemilik Rekening</label>
                                                <input type="text" class="form-control custom-form-control @error('account_name') is-invalid @enderror" 
                                                       id="account_name" name="account_name" value="{{ old('account_name') }}" placeholder="Nama lengkap sesuai rekening">
                                                @error('account_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- File Upload -->
                                        <div class="form-group mb-3">
                                            <label for="proof_of_payment" class="custom-label">
                                                <i class="fas fa-file-upload custom-icon"></i>Bukti Pembayaran
                                            </label>
                                            <div class="file-upload-area">
                                                <input type="file" class="form-control-file @error('proof_of_payment') is-invalid @enderror" 
                                                       id="proof_of_payment" name="proof_of_payment" accept="image/*" style="display: none;">
                                                <div onclick="document.getElementById('proof_of_payment').click();">
                                                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #ffb603; margin-bottom: 10px;"></i>
                                                    <p style="margin: 0; color: #071658; font-weight: 600;">Klik untuk memilih file</p>
                                                    <small style="color: #6c757d;">Format: JPG, PNG. Maks: 2MB</small>
                                                </div>
                                            </div>
                                            <div id="file-name" style="margin-top: 10px; font-weight: 600; color: #28a745; display: none;"></div>
                                            @error('proof_of_payment')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Date -->
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="payment_date" class="custom-label">
                                            <i class="fas fa-calendar-alt custom-icon"></i>Tanggal Pembayaran
                                        </label>
                                        <input type="date" class="form-control custom-form-control @error('payment_date') is-invalid @enderror" 
                                               id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                                        @error('payment_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="notes" class="custom-label">
                                            <i class="fas fa-sticky-note custom-icon"></i>Catatan (Opsional)
                                        </label>
                                        <textarea class="form-control custom-form-control @error('notes') is-invalid @enderror" 
                                                  id="notes" name="notes" rows="3" placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="form-group text-center mb-4">
                                    <button type="submit" class="btn-custom-primary" id="submit_btn" style="font-size: 1.1rem; padding: 15px 40px;">
                                        <i class="fas fa-credit-card me-2"></i>Submit Pembayaran
                                        <br><small style="opacity: 0.9;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</small>
                                    </button>
                                </div>

                                <!-- Verification Process Info -->
                                <div class="alert alert-custom alert-info-custom">
                                    <h6 style="color: #071658; font-weight: 600; margin-bottom: 15px;">
                                        <i class="fas fa-shield-alt custom-icon"></i>Proses Verifikasi Pembayaran:
                                    </h6>
                                    <div style="color: #071658; line-height: 1.6;">
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span style="background: #ffb603; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">1</span>
                                            Submit detail pembayaran Anda
                                        </div>
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span style="background: #ffb603; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">2</span>
                                            Admin akan memverifikasi pembayaran dalam 24 jam
                                        </div>
                                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                            <span style="background: #ffb603; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">3</span>
                                            Setelah terverifikasi, status booking akan diperbarui
                                        </div>
                                        <div style="display: flex; align-items: center;">
                                            <span style="background: #ffb603; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; margin-right: 12px;">!</span>
                                            <strong>Pastikan jumlah transfer sesuai dengan yang tertera</strong>
                                        </div>
                                    </div>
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
                const fixedAmount = {{ $fixedAmount }};
                const paymentMethods = @json($paymentMethods);

                // File upload handling
                $('#proof_of_payment').change(function() {
                    const file = this.files[0];
                    if (file) {
                        $('#file-name').text('File terpilih: ' + file.name).show();
                        $('.file-upload-area').css({
                            'border-color': '#28a745',
                            'background': 'rgba(40, 167, 69, 0.1)'
                        });
                    }
                });

                // Toggle bank transfer fields visibility
                $('#payment_method').change(function() {
                    const paymentMethod = $(this).val();
                    console.log('Payment method selected:', paymentMethod);

                    if (paymentMethod === 'bank_transfer') {
                        $('#bank_transfer_fields').slideDown(300);
                        // Enable required attributes for bank transfer fields
                        $('#payment_account_id').prop('required', true);
                        $('#bank_name').prop('required', true);
                        $('#account_number').prop('required', true);
                        $('#account_name').prop('required', true);
                        $('#proof_of_payment').prop('required', true);
                    } else {
                        $('#bank_transfer_fields').slideUp(300);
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
                        // Display destination account info with animation
                        $('#dest_bank_name').text(selectedOption.data('bank'));
                        $('#dest_account_number').text(selectedOption.data('number'));
                        $('#dest_account_name').text(selectedOption.data('name'));
                        $('#destination_account_info').slideDown(300);
                    } else {
                        $('#destination_account_info').slideUp(300);
                    }
                });

                // Initialize destination account info if there's a value selected
                if ($('#payment_account_id').val()) {
                    $('#payment_account_id').trigger('change');
                }

                // Trigger payment method change on load to set initial state
                $('#payment_method').trigger('change');

                // Form validation with enhanced UX
                $('form').on('submit', function(e) {
                    const paymentMethod = $('#payment_method').val();

                    console.log('Form submission - Payment method:', paymentMethod);
                    console.log('Available payment methods:', paymentMethods);

                    // Show loading state
                    $('#submit_btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');

                    // Validate payment method selection
                    if (!paymentMethod) {
                        e.preventDefault();
                        showAlert('Silakan pilih metode pembayaran!', 'warning');
                        resetSubmitBtn();
                        return false;
                    }

                    // Validasi apakah payment method valid
                    if (!paymentMethods.includes(paymentMethod)) {
                        e.preventDefault();
                        showAlert('Metode pembayaran tidak valid!', 'error');
                        console.error('Invalid payment method:', paymentMethod);
                        resetSubmitBtn();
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
                                showAlert(item.message, 'warning');
                                $(item.field).focus();
                                resetSubmitBtn();
                                return false;
                            }
                        }

                        // Check proof of payment
                        if (!$('#proof_of_payment')[0].files.length) {
                            e.preventDefault();
                            showAlert('Silakan upload bukti pembayaran!', 'warning');
                            $('#proof_of_payment').focus();
                            resetSubmitBtn();
                            return false;
                        }
                    }

                    // Final confirmation before submit
                    const confirmMessage = `Apakah Anda yakin ingin submit pembayaran sebesar Rp ${fixedAmount.toLocaleString('id-ID')}?`;
                    if (!confirm(confirmMessage)) {
                        e.preventDefault();
                        resetSubmitBtn();
                        return false;
                    }

                    console.log('Form validation passed, submitting...');
                    return true;
                });

                // Helper functions
                function resetSubmitBtn() {
                    $('#submit_btn').prop('disabled', false).html('<i class="fas fa-credit-card me-2"></i>Submit Pembayaran<br><small style="opacity: 0.9;">Rp {{ number_format($fixedAmount, 0, ',', '.') }}</small>');
                }

                function showAlert(message, type) {
                    let bgColor, borderColor, textColor, icon;
                    
                    switch(type) {
                        case 'warning':
                            bgColor = 'linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%)';
                            borderColor = '#ff9800';
                            textColor = '#e65100';
                            icon = 'fas fa-exclamation-triangle';
                            break;
                        case 'error':
                            bgColor = 'linear-gradient(135deg, #f8d7da 0%, #f1aeb5 100%)';
                            borderColor = '#dc3545';
                            textColor = '#721c24';
                            icon = 'fas fa-exclamation-circle';
                            break;
                        default:
                            bgColor = 'linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%)';
                            borderColor = '#2196f3';
                            textColor = '#071658';
                            icon = 'fas fa-info-circle';
                    }

                    const alertHtml = `
                        <div class="alert alert-custom" style="background: ${bgColor}; border-left: 4px solid ${borderColor}; color: ${textColor}; margin-bottom: 20px; animation: slideDown 0.3s ease;">
                            <i class="${icon} me-2"></i>${message}
                        </div>
                    `;
                    
                    $('.container .az-content-body').prepend(alertHtml);
                    
                    // Auto remove after 5 seconds
                    setTimeout(function() {
                        $('.alert-custom').first().fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 5000);
                }

                // Add smooth animations
                $('.custom-form-control').on('focus', function() {
                    $(this).css({
                        'transform': 'translateY(-1px)',
                        'box-shadow': '0 5px 15px rgba(7, 22, 88, 0.1)'
                    });
                }).on('blur', function() {
                    $(this).css({
                        'transform': 'translateY(0)',
                        'box-shadow': 'none'
                    });
                });

                // Add CSS animations
                $('<style>').prop('type', 'text/css').html(`
                    @keyframes slideDown {
                        from {
                            opacity: 0;
                            transform: translateY(-20px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                    
                    .custom-form-control:focus {
                        border-color: #ffb603 !important;
                        box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25) !important;
                    }
                    
                    .btn-custom-primary:active {
                        transform: translateY(1px) !important;
                    }
                    
                    .table-custom tr:hover {
                        background: rgba(255, 182, 3, 0.05);
                    }
                `).appendTo('head');
            });
        </script>
    @endpush
</x-app-layout>