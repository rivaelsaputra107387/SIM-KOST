<x-app-layout title="Make Payment">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Make Payment</h2>
                    <p class="az-dashboard-text">Booking Code: {{ $booking->booking_code }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-secondary btn-sm">Back to
                        Booking Details</a>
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
                            <h5 class="card-title mb-0">Payment Form</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('user.bookings.payment.process', $booking->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="amount">Payment Amount (Rp)</label>
                                    <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                        id="amount" name="amount"
                                        value="{{ old('amount', $booking->invoice->remaining_amount) }}" required>
                                    <small class="form-text text-muted">
                                        Maximum amount: Rp
                                        {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}
                                    </small>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="payment_method">Payment Method</label>
                                    <select class="form-control @error('payment_method') is-invalid @enderror"
                                        id="payment_method" name="payment_method" required>
                                        <option value="bank_transfer"
                                            {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank
                                            Transfer</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                            Cash</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div id="bank_details" class="bank-transfer-details">
                                    <div class="form-group">
                                        <label for="bank_name">Bank Name</label>
                                        <select class="form-control @error('bank_name') is-invalid @enderror"
                                            id="bank_name" name="bank_name">
                                            <option value="">Select Bank</option>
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
                                        <label for="account_number">Account Number</label>
                                        <input type="text"
                                            class="form-control @error('account_number') is-invalid @enderror"
                                            id="account_number" name="account_number"
                                            value="{{ old('account_number') }}" readonly>
                                        @error('account_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="account_name">Account Name</label>
                                        <input type="text"
                                            class="form-control @error('account_name') is-invalid @enderror"
                                            id="account_name" name="account_name" value="{{ old('account_name') }}"
                                            readonly>
                                        @error('account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="proof_of_payment">Proof of Payment</label>
                                        <div class="custom-file">
                                            <input type="file"
                                                class="custom-file-input @error('proof_of_payment') is-invalid @enderror"
                                                id="proof_of_payment" name="proof_of_payment">
                                            <label class="custom-file-label" for="proof_of_payment">Choose file</label>
                                            @error('proof_of_payment')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">
                                            Accepted formats: JPG, PNG, PDF. Max size: 2MB
                                        </small>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="payment_date">Payment Date</label>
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
                                    <label for="notes">Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="alert alert-info">
                                        <p><strong>Payment Verification Process:</strong></p>
                                        <ol>
                                            <li>Submit your payment details</li>
                                            <li>Our admin will verify your payment within 24 hours</li>
                                            <li>Once verified, your booking will be confirmed</li>
                                        </ol>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Submit Payment</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Booking Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered mg-b-0">
                                    <tbody>
                                        <tr>
                                            <th>Property</th>
                                            <td>{{ $booking->property->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Start Date</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>End Date</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Duration</th>
                                            <td>{{ $booking->duration_months }} month(s)</td>
                                        </tr>
                                        <tr>
                                            <th>Total Price</th>
                                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Deposit</th>
                                            <td>Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Invoice Number</th>
                                            <td>{{ $booking->invoice->invoice_number }}</td>
                                        </tr>
                                        <tr>
                                            <th>Paid Amount</th>
                                            <td>Rp {{ number_format($booking->invoice->paid_amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Remaining Amount</th>
                                            <td>Rp
                                                {{ number_format($booking->invoice->remaining_amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Due Date</th>
                                            <td>{{ \Carbon\Carbon::parse($booking->invoice->due_date)->format('d M Y') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Payment Instructions</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning mb-3">
                                <p><strong>For Bank Transfer:</strong></p>
                                <ol>
                                    <li>Select the bank from the dropdown</li>
                                    <li>Transfer the exact amount</li>
                                    <li>Upload proof of payment (screenshot/photo)</li>
                                    <li>Submit the form</li>
                                </ol>
                            </div>

                            <div class="alert alert-warning">
                                <p><strong>For Cash Payment:</strong></p>
                                <ol>
                                    <li>Visit our office at business hours</li>
                                    <li>Mention your booking code</li>
                                    <li>Pay the amount</li>
                                    <li>Get your receipt</li>
                                    <li>Submit this form after payment</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>

    @section('css')
        <link rel="stylesheet" href="{{ asset('dashboard/lib/select2/css/select2.min.css') }}">
    @endsection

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
            });
        </script>
    @endsection
</x-app-layout>
