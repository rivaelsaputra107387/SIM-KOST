<x-app-layout title="Edit Pembayaran">
    <div class="container">
        <div class="az-content-body">
            <!-- Enhanced Header with Color Scheme -->
            <div class="az-dashboard-one-title" style="background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); padding: 2rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 8px 25px rgba(7, 22, 88, 0.15);">
                <div>
                    <h2 class="az-dashboard-title" style="color: #ffffff; font-weight: 700; font-size: 2rem; margin-bottom: 0.5rem;">Edit Pembayaran</h2>
                    <p class="az-dashboard-text" style="color: #e8ecf7; font-size: 1.1rem; margin: 0;">Edit detail pembayaran Anda dengan mudah dan aman</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn" style="background: #ffb603; color: #071658; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255, 182, 3, 0.3);">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Pembayaran
                    </a>
                </div>
            </div>

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12 mg-t-20 mg-lg-t-0">
                    <!-- Enhanced Card Design -->
                    <div class="card" style="border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); overflow: hidden;">
                        <!-- Card Header with Gradient -->
                        <div class="card-header" style="background: linear-gradient(90deg, #071658 0%, #ffb603 100%); border: none; padding: 1.5rem 2rem;">
                            <h6 class="card-title" style="color: #ffffff; font-size: 1.25rem; font-weight: 600; margin: 0;">
                                <i class="fas fa-credit-card mr-2"></i>Pembayaran #{{ $payment->payment_code }}
                            </h6>
                        </div>
                        
                        <div class="card-body" style="padding: 2rem;">
                            <!-- Alert Messages with Enhanced Styling -->
                            @if(session('success'))
                                <div class="alert" style="background: linear-gradient(90deg, #d4edda, #c3e6cb); border: 1px solid #c3e6cb; border-radius: 12px; padding: 1rem 1.5rem; margin-bottom: 1.5rem; border-left: 4px solid #28a745;">
                                    <i class="fas fa-check-circle" style="color: #28a745; margin-right: 0.5rem;"></i>
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert" style="background: linear-gradient(90deg, #f8d7da, #f5c6cb); border: 1px solid #f5c6cb; border-radius: 12px; padding: 1rem 1.5rem; margin-bottom: 1.5rem; border-left: 4px solid #dc3545;">
                                    <i class="fas fa-exclamation-circle" style="color: #dc3545; margin-right: 0.5rem;"></i>
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form action="{{ route('user.payments.update', $payment->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Enhanced Form Fields -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom: 1.5rem;">
                                            <label style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                <i class="fas fa-barcode mr-1" style="color: #ffb603;"></i>Kode Pembayaran
                                            </label>
                                            <input type="text" class="form-control" value="{{ $payment->payment_code }}" readonly 
                                                   style="border: 2px solid #e8ecf7; border-radius: 10px; padding: 0.75rem 1rem; background: #f8f9ff; color: #071658; font-weight: 500;">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom: 1.5rem;">
                                            <label style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                <i class="fas fa-money-bill-wave mr-1" style="color: #ffb603;"></i>Jumlah
                                            </label>
                                            <input type="text" class="form-control" value="Rp {{ number_format($payment->amount, 0, ',', '.') }}" readonly 
                                                   style="border: 2px solid #e8ecf7; border-radius: 10px; padding: 0.75rem 1rem; background: #f8f9ff; color: #071658; font-weight: 500;">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom: 1.5rem;">
                                            <label for="payment_method" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                <i class="fas fa-credit-card mr-1" style="color: #ffb603;"></i>Metode Pembayaran <span style="color: #dc3545;">*</span>
                                            </label>
                                            <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required
                                                    style="border: 2px solid #e8ecf7; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500; transition: all 0.3s ease;">
                                                <option value="">Pilih Metode Pembayaran</option>
                                                <option value="bank_transfer" {{ old('payment_method', $payment->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                                <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Tunai</option>
                                            </select>
                                            @error('payment_method')
                                                <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom: 1.5rem;">
                                            <label for="payment_date" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                <i class="fas fa-calendar-alt mr-1" style="color: #ffb603;"></i>Tanggal Pembayaran <span style="color: #dc3545;">*</span>
                                            </label>
                                            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" 
                                                   value="{{ old('payment_date', $payment->payment_date) }}" max="{{ date('Y-m-d') }}" required
                                                   style="border: 2px solid #e8ecf7; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500; transition: all 0.3s ease;">
                                            @error('payment_date')
                                                <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Bank Transfer Details Section -->
                                <div id="bank_details" class="{{ old('payment_method', $payment->payment_method) == 'cash' ? 'd-none' : '' }}" 
                                     style="background: linear-gradient(135deg, #f8f9ff 0%, #e8ecf7 100%); padding: 2rem; border-radius: 12px; margin: 1.5rem 0; border: 1px solid #e8ecf7;">
                                    
                                    <h5 style="color: #071658; font-weight: 700; margin-bottom: 1.5rem; font-size: 1.1rem;">
                                        <i class="fas fa-university mr-2" style="color: #ffb603;"></i>Detail Transfer Bank
                                    </h5>

                                    <div class="form-group" style="margin-bottom: 1.5rem;">
                                        <label for="payment_account_id" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                            <i class="fas fa-building mr-1" style="color: #ffb603;"></i>Transfer ke Rekening Bank <span style="color: #dc3545;">*</span>
                                        </label>
                                        <select class="form-control @error('payment_account_id') is-invalid @enderror" id="payment_account_id" name="payment_account_id"
                                                style="border: 2px solid #d1d9e6; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500;">
                                            <option value="">Pilih Rekening Tujuan</option>
                                            @foreach($paymentAccounts as $account)
                                                <option value="{{ $account->id }}" {{ old('payment_account_id', $payment->payment_account_id) == $account->id ? 'selected' : '' }}>
                                                    {{ $account->bank_name }} - {{ $account->account_number }} ({{ $account->account_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('payment_account_id')
                                            <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text" style="color: #6c757d; margin-top: 0.5rem;">Pilih rekening bank tempat Anda melakukan transfer</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                                <label for="bank_name" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                    Nama Bank Anda <span style="color: #dc3545;">*</span>
                                                </label>
                                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" 
                                                       value="{{ old('bank_name', $payment->bank_name) }}" placeholder="cth: BCA, Mandiri, BRI"
                                                       style="border: 2px solid #d1d9e6; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500;">
                                                @error('bank_name')
                                                    <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                                <label for="account_number" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                    Nomor Rekening Anda <span style="color: #dc3545;">*</span>
                                                </label>
                                                <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" name="account_number" 
                                                       value="{{ old('account_number', $payment->account_number) }}" placeholder="Nomor rekening Anda"
                                                       style="border: 2px solid #d1d9e6; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500;">
                                                @error('account_number')
                                                    <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                                <label for="account_name" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                                    Nama Pemilik Rekening <span style="color: #dc3545;">*</span>
                                                </label>
                                                <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" 
                                                       value="{{ old('account_name', $payment->account_name) }}" placeholder="Nama pemilik rekening"
                                                       style="border: 2px solid #d1d9e6; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500;">
                                                @error('account_name')
                                                    <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="proof_of_payment" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                            <i class="fas fa-receipt mr-1" style="color: #ffb603;"></i>Bukti Pembayaran
                                        </label>
                                        <input type="file" class="form-control @error('proof_of_payment') is-invalid @enderror" id="proof_of_payment" name="proof_of_payment" accept="image/*"
                                               style="border: 2px solid #d1d9e6; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500;">
                                        @error('proof_of_payment')
                                            <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                        @enderror

                                        @if($payment->proof_of_payment)
                                            <div class="mt-3" style="background: #ffffff; padding: 1rem; border-radius: 10px; border: 1px solid #d1d9e6;">
                                                <p style="color: #071658; font-weight: 600; margin-bottom: 0.75rem;">Bukti pembayaran saat ini:</p>
                                                <img src="{{ Storage::url($payment->proof_of_payment) }}" alt="Bukti Pembayaran" class="img-fluid" 
                                                     style="max-height: 200px; border: 2px solid #e8ecf7; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
                                            </div>
                                        @endif
                                        <small class="form-text" style="color: #6c757d; margin-top: 0.5rem;">Unggah gambar baru hanya jika Anda ingin mengganti bukti pembayaran saat ini. Ukuran maksimal: 2MB</small>
                                    </div>
                                </div>

                                <!-- Notes Section -->
                                <div class="form-group" style="margin-bottom: 2rem;">
                                    <label for="notes" style="color: #071658; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem;">
                                        <i class="fas fa-sticky-note mr-1" style="color: #ffb603;"></i>Catatan
                                    </label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Catatan opsional..."
                                              style="border: 2px solid #e8ecf7; border-radius: 10px; padding: 0.75rem 1rem; background: #ffffff; color: #071658; font-weight: 500; resize: vertical;">{{ old('notes', $payment->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback" style="color: #dc3545; font-weight: 500;">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Action Buttons -->
                                <div class="form-group text-right" style="margin-bottom: 0; padding-top: 1rem; border-top: 1px solid #e8ecf7;">
                                    <a href="{{ route('user.payments.show', $payment->id) }}" class="btn mr-3" 
                                       style="background: #f8f9ff; color: #071658; border: 2px solid #e8ecf7; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                                        <i class="fas fa-times mr-2"></i>Batal
                                    </a>
                                    <button type="submit" class="btn" 
                                            style="background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); color: #ffffff; border: none; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(7, 22, 88, 0.3);">
                                        <i class="fas fa-save mr-2"></i>Perbarui Pembayaran
                                    </button>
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
            // Enhanced form interactions with smooth animations
            $('.form-control').on('focus', function() {
                $(this).css({
                    'border-color': '#ffb603',
                    'box-shadow': '0 0 0 0.2rem rgba(255, 182, 3, 0.25)',
                    'transform': 'translateY(-1px)'
                });
            }).on('blur', function() {
                $(this).css({
                    'border-color': '#e8ecf7',
                    'box-shadow': 'none',
                    'transform': 'translateY(0)'
                });
            });

            // Button hover effects
            $('button, .btn').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );

            // Enhanced payment method toggle
            $('#payment_method').change(function() {
                const paymentMethod = $(this).val();
                const bankDetails = $('#bank_details');
                
                if (paymentMethod === 'bank_transfer') {
                    bankDetails.removeClass('d-none').hide().slideDown(400);
                    $('#payment_account_id, #bank_name, #account_number, #account_name').attr('required', true);
                } else {
                    bankDetails.slideUp(400, function() {
                        $(this).addClass('d-none');
                    });
                    $('#payment_account_id, #bank_name, #account_number, #account_name').removeAttr('required');
                }
            });

            // File input styling
            $('#proof_of_payment').change(function() {
                const fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $(this).next('.custom-file-label').html(fileName);
                }
            });

            // Initialize on page load
            $('#payment_method').trigger('change');
        });
    </script>
    
    <style>
        /* Additional CSS for enhanced styling */
        .form-control:focus {
            transition: all 0.3s ease !important;
        }
        
        .btn {
            transition: all 0.3s ease !important;
        }
        
        .btn:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12) !important;
        }
        
        /* Custom scrollbar for textarea */
        textarea::-webkit-scrollbar {
            width: 8px;
        }
        
        textarea::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        textarea::-webkit-scrollbar-thumb {
            background: #ffb603;
            border-radius: 4px;
        }
        
        textarea::-webkit-scrollbar-thumb:hover {
            background: #e6a302;
        }
    </style>
    @endpush
</x-app-layout>