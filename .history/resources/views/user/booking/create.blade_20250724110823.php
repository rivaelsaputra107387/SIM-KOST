<x-app-layout title="Pesan Properti">
    @section('css')
        <!-- Daterangepicker CSS -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <style>
            /* Custom styles for booked dates */
            .booked-date {
                background-color: #ffcccb !important;
                color: #721c24 !important;
                text-decoration: line-through;
            }
        </style>
    @endsection
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Pesan Properti</h2>
                    <p class="az-dashboard-text">Lengkapi formulir di bawah ini untuk memesan properti ini</p>
                </div>
                <div>
                    <a href="{{ route('user.properties.show', $property->id) }}"
                        class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali ke Properti
                    </a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mg-b-20" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Main Content -->
            <div class="row row-sm">
                <!-- Property Details Card -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                @if ($property->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path ?? $property->images->first()->image_path) }}"
                                        alt="{{ $property->name }}" class="img-fluid rounded">
                                @else
                                    <img src="{{ asset('assets/img/property-placeholder.jpg') }}" alt="Property Image"
                                        class="img-fluid rounded">
                                @endif
                            </div>

                            <h4 class="card-title">{{ $property->name }}</h4>
                            <p class="card-subtitle mb-3 text-muted">
                                <i class="fa fa-map-marker-alt"></i>
                                {{ $property->address }}, {{ $property->city }}, {{ $property->province }}
                            </p>

                            <div class="property-details mb-3">
                                <div class="row text-center">
                                    <div class="col-4 border-right">
                                        <h6 class="tx-14">{{ $property->size }} m²</h6>
                                        <p class="tx-11 text-muted mb-0">Ukuran</p>
                                    </div>
                                    <div class="col-4 border-right">
                                        <h6 class="tx-14">{{ $property->bedrooms }}</h6>
                                        <p class="tx-11 text-muted mb-0">Kamar tidur</p>
                                    </div>
                                    <div class="col-4">
                                        <h6 class="tx-14">{{ $property->bathroom }}</h6>
                                        <p class="tx-11 text-muted mb-0">Kamar mandi</p>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="tx-14 tx-semibold mb-3">Rincian Harga</h5>
                            <div class="table-responsive">
                                <table class="table table-pricing mg-b-0">
                                    <tbody>
                                        <tr>
                                            <td>Sewa Bulanan</td>
                                            <td class="text-right">Rp
                                                {{ number_format($property->monthly_price, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            <h5 class="tx-14 tx-semibold mb-3">Fasilitas</h5>
                            <div class="amenities-list">
                                <div class="row">
                                    @foreach ($property->amenities as $amenity)
                                        <div class="col-6 mb-2">
                                            <span class="badge badge-light">
                                                @if ($amenity->icon)
                                                    <i class="{{ $amenity->icon }}"></i>
                                                @endif
                                                {{ $amenity->name }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form Card -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title">Detail Pemesanan</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('user.bookings.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ $property->id }}">

                                <div class="form-group">
                                    <label for="booking-period">Select Start Date <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                        </div>
                                        <input type="text"
                                            class="form-control @error('start_date') is-invalid @enderror"
                                            id="booking-period" placeholder="Click to select start date" readonly
                                            required>
                                        <input type="hidden" name="start_date" id="start_date"
                                            value="{{ old('start_date') }}" required>
                                    </div>
                                    @error('start_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Klik pada kolom di atas untuk memilih tanggal
                                        mulai yang Anda inginkan</small>
                                </div>

                                <div class="form-group">
                                    <label for="duration_months">Durasi (Bulan)</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-clock"></i></span>
                                        </div>
                                        <input type="number"
                                            class="form-control @error('duration_months') is-invalid @enderror"
                                            id="duration_months" name="duration_months" min="1"
                                            value="{{ old('duration_months', 1) }}" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">bulan</span>
                                        </div>
                                    </div>
                                    @error('duration_months')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Tanggal akhir akan dihitung secara otomatis
                                        berdasarkan durasinya.</small>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Akhir yang Dihitung</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-calendar-check"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="end_date_display" readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Catatan Tambahan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"
                                        placeholder="Any special requests or information">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                <div class="card bg-light mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mg-b-0">Perhitungan Harga</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8">Sewa Bulanan</div>
                                            <div class="col-md-4 text-right">Rp
                                                {{ number_format($property->monthly_price, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8">Durasi</div>
                                            <div class="col-md-4 text-right"><span id="duration-display">1</span>
                                                months</div>
                                        </div>
                                        <hr>
                                        <div class="row font-weight-bold">
                                            <div class="col-md-8">Total</div>
                                            <div class="col-md-4 text-right" id="total-price">
                                                Rp {{ number_format($property->monthly_price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fa fa-info-circle"></i>
                                            Pembayaran hanya berlaku untuk Sewa Bulanan. Tidak diperlukan deposit atau
                                            biaya tambahan.
                                        </small>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-block">Continue to
                                        Pembayaran</button>
                                    <small class="form-text text-muted text-center mt-2">
                                        Anda akan diarahkan ke halaman pembayaran untuk menyelesaikan pemesanan Anda.
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div><!-- row -->
        </div><!-- az-content-body -->
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        <script>
            $(document).ready(function() {
                // Convert the PHP array of booked dates to JS array
                const bookedDates = @json($bookedDates);

                // Initialize the date range picker as a single date picker
                $('#booking-period').daterangepicker({
                    singleDatePicker: true,
                    opens: 'left',
                    minDate: moment(),
                    autoApply: true, // Automatically apply the selected date
                    showDropdowns: true, // Show month/year dropdowns
                    isInvalidDate: function(date) {
                        // Check if the date is in the bookedDates array
                        return bookedDates.indexOf(date.format('YYYY-MM-DD')) !== -1;
                    },
                    isCustomDate: function(date) {
                        if (bookedDates.indexOf(date.format('YYYY-MM-DD')) !== -1) {
                            return 'booked-date';
                        }
                        return false;
                    }
                }, function(start) {
                    // Set the start date hidden input value
                    $('#start_date').val(start.format('YYYY-MM-DD'));
                    // Update the display
                    $('#booking-period').val(start.format('YYYY-MM-DD'));
                    // Calculate the end date based on duration
                    updatePriceCalculation();
                });

                // Duration change handler
                $('#duration_months').on('change input', function() {
                    updatePriceCalculation();
                });

                // Initial price update
                updatePriceCalculation();

                function updatePriceCalculation() {
                    const duration = parseInt($('#duration_months').val()) || 1;
                    const monthlyPrice = {{ $property->monthly_price }};

                    // Update duration display
                    $('#duration-display').text(duration);

                    // Calculate total price (hanya Sewa Bulanan * duration)
                    const totalPrice = monthlyPrice * duration;

                    // Format the total price with thousand separators
                    const formattedPrice = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(totalPrice).replace('IDR', 'Rp');

                    // Update the total price display
                    $('#total-price').text(formattedPrice);

                    // Calculate end date if start date is selected
                    const startDateVal = $('#start_date').val();
                    if (startDateVal && startDateVal !== '') {
                        const startDate = moment(startDateVal);
                        const endDate = moment(startDateVal).add(duration, 'months').subtract(1, 'day');
                        $('#end_date_display').val(endDate.format('DD MMMM YYYY'));
                    } else {
                        $('#end_date_display').val('Please select start date first');
                    }
                }

                // If there's a previous value from form validation error, restore it
                const existingStartDate = $('#start_date').val();
                if (existingStartDate && existingStartDate !== '') {
                    const startMoment = moment(existingStartDate);
                    $('#booking-period').data('daterangepicker').setStartDate(startMoment);
                    $('#booking-period').val(startMoment.format('YYYY-MM-DD'));
                    updatePriceCalculation();
                }

                // Form validation before submit
                $('form').on('submit', function(e) {
                    const startDate = $('#start_date').val();
                    if (!startDate || startDate === '') {
                        e.preventDefault();
                        alert('Please select a start date for your booking.');
                        $('#booking-period').focus();
                        return false;
                    }
                });
            });
        </script>
    @endpush

</x-app-layout>
