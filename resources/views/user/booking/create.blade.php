<x-app-layout title="Pesan Properti">
    @section('css')
        <!-- Daterangepicker CSS -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <style>
            :root {
                --navy-blue: #071658;
                --gold: #ffb603;
                --light-navy: #1a237e;
                --light-gold: #fff3c4;
                --gradient-primary: linear-gradient(135deg, #071658 0%, #1a237e 100%);
                --gradient-gold: linear-gradient(135deg, #ffb603 0%, #ffc107 100%);
            }

            .hero-header {
                background: var(--gradient-primary);
                padding: 2rem 0;
                color: white;
                position: relative;
                overflow: hidden;
            }

            .hero-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,182,3,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
                opacity: 0.3;
            }

            .hero-content {
                position: relative;
                z-index: 2;
            }

            .breadcrumb-custom {
                background: rgba(255, 255, 255, 0.1);
                border-radius: 25px;
                padding: 8px 16px;
                margin-bottom: 1rem;
                display: inline-block;
            }

            .breadcrumb-custom a {
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
            }

            .breadcrumb-custom a:hover {
                color: var(--gold);
            }

            .property-summary-card {
                border: none;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 30px rgba(7, 22, 88, 0.1);
                background: white;
                position: sticky;
                top: 2rem;
            }

            .property-image-container {
                position: relative;
                height: 200px;
                overflow: hidden;
            }

            .property-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.3s ease;
            }

            .property-image-container:hover .property-image {
                transform: scale(1.05);
            }

            .property-badge {
                position: absolute;
                top: 15px;
                right: 15px;
                background: var(--gradient-gold);
                color: var(--navy-blue);
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 600;
            }

            .property-title {
                color: var(--navy-blue);
                font-weight: 700;
                font-size: 1.3rem;
                margin-bottom: 0.5rem;
            }

            .property-address {
                color: #6c757d;
                font-size: 0.95rem;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
            }

            .property-address i {
                color: var(--gold);
                margin-right: 8px;
            }

            .property-stats {
                background: #f8f9ff;
                border-radius: 12px;
                padding: 1rem;
                margin-bottom: 1.5rem;
            }

            .stat-item {
                text-align: center;
                padding: 0 0.5rem;
                border-right: 1px solid #dee2e6;
            }

            .stat-item:last-child {
                border-right: none;
            }

            .stat-value {
                font-size: 1.1rem;
                font-weight: 700;
                color: var(--navy-blue);
                margin-bottom: 0.2rem;
            }

            .stat-label {
                color: #6c757d;
                font-size: 0.8rem;
                margin: 0;
            }

            .pricing-table {
                background: white;
                border-radius: 12px;
                overflow: hidden;
                margin-bottom: 1.5rem;
            }

            .pricing-header {
                background: var(--gradient-primary);
                color: white;
                padding: 1rem;
                font-weight: 600;
                font-size: 1rem;
            }

            .pricing-row {
                padding: 0.8rem 1rem;
                border-bottom: 1px solid #f1f3f4;
                display: flex;
                justify-content: between;
                align-items: center;
            }

            .pricing-row:last-child {
                border-bottom: none;
            }

            .pricing-label {
                color: var(--navy-blue);
                font-weight: 500;
            }

            .pricing-value {
                font-weight: 600;
                color: var(--navy-blue);
            }

            .amenities-section {
                margin-bottom: 1.5rem;
            }

            .amenities-title {
                color: var(--navy-blue);
                font-weight: 600;
                font-size: 1rem;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
            }

            .amenities-title i {
                color: var(--gold);
                margin-right: 0.5rem;
            }

            .amenity-badge {
                background: var(--light-gold);
                color: var(--navy-blue);
                border: none;
                padding: 6px 12px;
                border-radius: 20px;
                font-size: 0.8rem;
                font-weight: 500;
                margin: 0.2rem;
                display: inline-flex;
                align-items: center;
            }

            .amenity-badge i {
                margin-right: 0.3rem;
                color: var(--gold);
            }

            .booking-form-card {
                border: none;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 30px rgba(7, 22, 88, 0.1);
                background: white;
            }

            .booking-form-header {
                background: var(--gradient-primary);
                color: white;
                padding: 1.5rem 2rem;
                border: none;
            }

            .booking-form-title {
                margin: 0;
                font-weight: 600;
                font-size: 1.3rem;
                display: flex;
                align-items: center;
            }

            .booking-form-title i {
                margin-right: 0.5rem;
                color: var(--gold);
            }

            .form-section {
                padding: 2rem;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-label {
                color: var(--navy-blue);
                font-weight: 600;
                margin-bottom: 0.5rem;
                font-size: 0.95rem;
            }

            .form-control {
                border: 2px solid #e9ecef;
                border-radius: 10px;
                padding: 12px 16px;
                font-size: 0.95rem;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                border-color: var(--gold);
                box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25);
                outline: none;
            }

            .input-group-text {
                background: var(--light-gold);
                border: 2px solid #e9ecef;
                border-right: none;
                color: var(--navy-blue);
                font-weight: 600;
            }

            .input-group .form-control {
                border-left: none;
            }

            .input-group:focus-within .input-group-text {
                border-color: var(--gold);
                background: var(--gold);
                color: var(--navy-blue);
            }

            .calculated-end-date {
                background: #f8f9ff;
                border: 2px solid var(--light-gold);
                color: var(--navy-blue);
                font-weight: 500;
            }

            .price-calculation-card {
                background: var(--gradient-gold);
                border-radius: 15px;
                padding: 1.5rem;
                margin-bottom: 2rem;
                color: var(--navy-blue);
            }

            .calculation-header {
                font-weight: 700;
                font-size: 1.1rem;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
            }

            .calculation-header i {
                margin-right: 0.5rem;
                color: var(--navy-blue);
            }

            .calculation-row {
                display: flex;
                justify-content: between;
                align-items: center;
                padding: 0.5rem 0;
                border-bottom: 1px solid rgba(7, 22, 88, 0.1);
            }

            .calculation-row:last-child {
                border-bottom: 2px solid var(--navy-blue);
                padding-top: 1rem;
                margin-top: 0.5rem;
                font-weight: 700;
                font-size: 1.1rem;
            }

            .calculation-label {
                font-weight: 500;
            }

            .calculation-value {
                font-weight: 600;
            }

            .price-note {
                background: rgba(255, 255, 255, 0.8);
                border-radius: 8px;
                padding: 0.8rem;
                margin-top: 1rem;
                font-size: 0.85rem;
                display: flex;
                align-items: flex-start;
            }

            .price-note i {
                margin-right: 0.5rem;
                margin-top: 0.1rem;
                color: var(--navy-blue);
            }

            .btn-book-now {
                background: var(--gradient-primary);
                border: none;
                color: white;
                padding: 15px 30px;
                border-radius: 25px;
                font-weight: 700;
                font-size: 1.1rem;
                width: 100%;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .btn-book-now:hover {
                background: var(--light-navy);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(7, 22, 88, 0.3);
            }

            .btn-book-now:active {
                transform: translateY(0);
            }

            .btn-book-now i {
                margin-right: 0.5rem;
            }

            .booking-note {
                text-align: center;
                margin-top: 1rem;
                color: #6c757d;
                font-size: 0.9rem;
            }

            .btn-back {
                background: var(--gradient-gold);
                border: none;
                color: var(--navy-blue);
                padding: 10px 20px;
                border-radius: 25px;
                font-weight: 600;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
            }

            .btn-back:hover {
                background: var(--gold);
                color: var(--navy-blue);
                transform: translateY(-2px);
                text-decoration: none;
            }

            .btn-back i {
                margin-right: 0.5rem;
            }

            .alert-custom {
                border: none;
                border-radius: 15px;
                padding: 1rem 1.5rem;
                margin-bottom: 2rem;
                display: flex;
                align-items: center;
            }

            .alert-success-custom {
                background: linear-gradient(135deg, #d4edda, #c3e6cb);
                color: #155724;
            }

            .alert-danger-custom {
                background: linear-gradient(135deg, #f8d7da, #f5c6cb);
                color: #721c24;
            }

            .alert-custom i {
                margin-right: 0.8rem;
                font-size: 1.2rem;
            }

            .alert-custom .close {
                margin-left: auto;
                background: none;
                border: none;
                font-size: 1.5rem;
                color: inherit;
                opacity: 0.7;
            }

            .alert-custom .close:hover {
                opacity: 1;
            }

            /* Custom styles for booked dates */
            .booked-date {
                background-color: #ffcccb !important;
                color: #721c24 !important;
                text-decoration: line-through;
            }

            /* Date picker customization */
            .daterangepicker {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(7, 22, 88, 0.15);
            }

            .daterangepicker .calendar-table th {
                background: var(--gradient-primary);
                color: white;
                border: none;
            }

            .daterangepicker td.active {
                background: var(--gradient-gold) !important;
                color: var(--navy-blue) !important;
                border-radius: 8px;
            }

            .daterangepicker td.today {
                background: var(--light-gold);
                color: var(--navy-blue);
                border-radius: 8px;
            }

            @media (max-width: 768px) {
                .hero-header {
                    padding: 1.5rem 0;
                }

                .hero-content .d-flex {
                    flex-direction: column;
                    align-items: flex-start !important;
                }

                .btn-back {
                    margin-top: 1rem;
                }

                .property-summary-card {
                    position: relative;
                    margin-bottom: 2rem;
                }

                .form-section {
                    padding: 1.5rem;
                }

                .price-calculation-card {
                    padding: 1rem;
                }

                .booking-form-header {
                    padding: 1rem 1.5rem;
                }
            }

            /* Loading animation */
            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            .btn-loading i {
                animation: spin 1s linear infinite;
            }

            /* Smooth transitions */
            .property-summary-card,
            .booking-form-card {
                animation: fadeInUp 0.6s ease-out;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>
    @endsection
    <!-- Hero Header -->
    <div class="hero-header">
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb-custom">
                    <a href="{{ route('user.properties.index') }}">
                        <i class="typcn typcn-home"></i> Properti
                    </a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('user.properties.show', $property->id) }}">
                        Detail Properti
                    </a>
                    <span class="mx-2">/</span>
                    <span>Pemesanan</span>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h2 mb-2">Pesan Properti</h1>
                        <p class="mb-0 opacity-75">Lengkapi formulir di bawah ini untuk memesan properti ini</p>
                    </div>
                    <a href="{{ route('user.properties.show', $property->id) }}" class="btn btn-back">
                        <i class="typcn typcn-arrow-left"></i> Kembali ke Properti
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="az-content-body">
            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-custom alert-success-custom" role="alert">
                    <i class="typcn typcn-tick"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-custom alert-danger-custom" role="alert">
                    <i class="typcn typcn-warning"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Main Content -->
            <div class="row">
                <!-- Property Summary Card -->
                <div class="col-lg-4">
                    <div class="property-summary-card">
                        <div class="property-image-container">
                            @if ($property->images->isNotEmpty())
                                <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path ?? $property->images->first()->image_path) }}"
                                    alt="{{ $property->name }}" class="property-image">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light property-image">
                                    <div class="text-center">
                                        <i class="typcn typcn-image-outline"
                                            style="font-size: 3rem; color: var(--gold);"></i>
                                        <p class="mt-2 text-muted">Tidak ada gambar</p>
                                    </div>
                                </div>
                            @endif
                            <div class="property-badge">
                                Tersedia
                            </div>
                        </div>

                        <div class="p-3">
                            <h2 class="property-title">{{ $property->name }}</h2>
                            <p class="property-address">
                                <i class="typcn typcn-location"></i>
                                {{ $property->address }}, {{ $property->city }}, {{ $property->province }}
                            </p>

                            <!-- Property Stats -->
                            <div class="property-stats">
                                <div class="row">
                                    <div class="col-4 stat-item">
                                        <div class="stat-value">{{ $property->size }} m²</div>
                                        <p class="stat-label">Ukuran</p>
                                    </div>
                                    <div class="col-4 stat-item">
                                        <div class="stat-value">{{ $property->bedrooms }}</div>
                                        <p class="stat-label">Kamar Tidur</p>
                                    </div>
                                    <div class="col-4 stat-item">
                                        <div class="stat-value">{{ $property->bathrooms ?? $property->bathroom }}</div>
                                        <p class="stat-label">Kamar Mandi</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="pricing-table">
                                <div class="pricing-header">
                                    <i class="typcn typcn-calculator"></i> Rincian Harga
                                </div>
                                <div class="pricing-row">
                                    <span class="pricing-label">Sewa Bulanan</span>
                                    <span class="pricing-value">Rp
                                        {{ number_format($property->monthly_price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Amenities -->
                            @if ($property->amenities && $property->amenities->count() > 0)
                                <div class="amenities-section">
                                    <h3 class="amenities-title">
                                        <i class="typcn typcn-star-outline"></i>
                                        Fasilitas
                                    </h3>
                                    <div class="amenities-grid">
                                        @foreach ($property->amenities as $amenity)
                                            <span class="amenity-badge">
                                                @if ($amenity->icon)
                                                    <i class="{{ $amenity->icon }}"></i>
                                                @else
                                                    <i class="typcn typcn-tick"></i>
                                                @endif
                                                {{ $amenity->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Booking Form Card -->
                <div class="col-lg-8">
                    <div class="booking-form-card">
                        <div class="booking-form-header">
                            <h2 class="booking-form-title">
                                <i class="typcn typcn-calendar"></i>
                                Detail Pemesanan
                            </h2>
                        </div>

                        <div class="form-section">
                            <form action="{{ route('user.bookings.store') }}" method="POST" id="bookingForm">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ $property->id }}">

                                <!-- Start Date Selection -->
                                <div class="form-group">
                                    <label for="booking-period" class="form-label">
                                        <i class="typcn typcn-calendar"
                                            style="color: var(--gold); margin-right: 0.3rem;"></i>
                                        Pilih Tanggal Mulai
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="typcn typcn-calendar"></i>
                                            </span>
                                        </div>
                                        <input type="text"
                                            class="form-control @error('start_date') is-invalid @enderror"
                                            id="booking-period" placeholder="Klik untuk memilih tanggal mulai" readonly
                                            required>
                                        <input type="hidden" name="start_date" id="start_date"
                                            value="{{ old('start_date') }}" required>
                                    </div>
                                    @error('start_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="typcn typcn-info-large"></i>
                                        Tanggal yang dicoret tidak tersedia untuk pemesanan
                                    </small>
                                </div>

                                <!-- Duration Section - Keep using duration_months but calculate as 30-day periods -->
                                <div class="form-group">
                                    <label for="duration_months" class="form-label">
                                        <i class="typcn typcn-time"
                                            style="color: var(--gold); margin-right: 0.3rem;"></i>
                                        Durasi Sewa (30 Hari per bulan)
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="typcn typcn-time"></i>
                                            </span>
                                        </div>
                                        <input type="number"
                                            class="form-control @error('duration_months') is-invalid @enderror"
                                            id="duration_months" name="duration_months"
                                            min="{{ setting('min_booking_duration', 1) }}"
                                            max="{{ setting('max_booking_duration', 12) }}"
                                            value="{{ old('duration_months', setting('min_booking_duration', 1)) }}"
                                            required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">bulan (30 hari)</span>
                                        </div>
                                    </div>
                                    @error('duration_months')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="typcn typcn-info-large"></i>
                                        1 bulan = 30 hari tetap. Contoh: pilih tanggal 1 Februari akan berakhir 2 Maret.
                                    </small>
                                </div>

                                <!-- Calculated End Date -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="typcn typcn-calendar-outline"
                                            style="color: var(--gold); margin-right: 0.3rem;"></i>
                                        Tanggal Berakhir (Otomatis)
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="typcn typcn-calendar-outline"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control calculated-end-date"
                                            id="end_date_display" readonly
                                            placeholder="Pilih tanggal mulai terlebih dahulu">
                                    </div>
                                </div>


                                <!-- Notes -->
                                <div class="form-group">
                                    <label for="notes" class="form-label">
                                        <i class="typcn typcn-document-text"
                                            style="color: var(--gold); margin-right: 0.3rem;"></i>
                                        Catatan Tambahan
                                    </label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes"
                                        name="notes" rows="4"
                                        placeholder="Permintaan khusus atau informasi tambahan...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>


                                <!-- Updated Price Calculation Card -->
                                <div class="price-calculation-card">
                                    <div class="calculation-header">
                                        <i class="typcn typcn-calculator"></i>
                                        Ringkasan Pembayaran
                                    </div>

                                    <div class="calculation-row">
                                        <span class="calculation-label">Harga per Bulan (30 hari)</span>
                                        <span class="calculation-value">Rp
                                            {{ number_format($property->monthly_price, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="calculation-row">
                                        <span class="calculation-label">Jumlah Bulan</span>
                                        <span class="calculation-value">
                                            <span id="duration-display">1</span> bulan
                                            (<span id="total-days-display">30</span> hari)
                                        </span>
                                    </div>

                                    <div class="calculation-row">
                                        <span class="calculation-label">Total Pembayaran</span>
                                        <span class="calculation-value" id="total-price">
                                            Rp {{ number_format($property->monthly_price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="price-note">
                                        <i class="typcn typcn-info-large"></i>
                                        <span>
                                            Pembayaran berdasarkan periode 30 hari. Tidak ada deposit atau biaya
                                            tambahan yang diperlukan.
                                        </span>
                                    </div>
                                </div>


                                <!-- Submit Button -->
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-book-now" id="submitBtn">
                                        <i class="typcn typcn-credit-card"></i>
                                        Lanjutkan ke Pembayaran
                                    </button>
                                    <div class="booking-note">
                                        <i class="typcn typcn-lock-closed"></i>
                                        Anda akan diarahkan ke halaman pembayaran yang aman untuk menyelesaikan
                                        pemesanan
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
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        <!-- Updated JavaScript Section -->
        <script>
            $(document).ready(function () {
                // Convert the PHP array of booked dates to JS array
                const bookedDates = @json($bookedDates ?? []);
                const monthlyPrice = {{ $property->monthly_price }};

                // Initialize the date range picker as a single date picker
                $('#booking-period').daterangepicker({
                    singleDatePicker: true,
                    opens: 'left',
                    minDate: moment(),
                    autoApply: true,
                    showDropdowns: true,
                    locale: {
                        format: 'DD MMMM YYYY',
                        monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
                            'September', 'Oktober', 'November', 'Desember'
                        ],
                        daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']
                    },
                    isInvalidDate: function (date) {
                        return bookedDates.indexOf(date.format('YYYY-MM-DD')) !== -1;
                    },
                    isCustomDate: function (date) {
                        if (bookedDates.indexOf(date.format('YYYY-MM-DD')) !== -1) {
                            return 'booked-date';
                        }
                        return false;
                    }
                }, function (start) {
                    // Set the start date hidden input value
                    $('#start_date').val(start.format('YYYY-MM-DD'));
                    // Update the display
                    $('#booking-period').val(start.format('DD MMMM YYYY'));
                    // Calculate the end date based on duration
                    updatePriceCalculation();
                });

                // Duration change handler - Keep using duration_months
                $('#duration_months').on('change input', function () {
                    updatePriceCalculation();
                });

                // Initial price update
                updatePriceCalculation();

                // Updated function to calculate based on 30-day fixed periods
                function updatePriceCalculation() {
                    const duration = parseInt($('#duration_months').val()) || 1;
                    const totalDays = duration * 30; // Always 30 days per "month"

                    // Update duration display
                    $('#duration-display').text(duration);
                    $('#total-days-display').text(totalDays);

                    // Calculate total price
                    const totalPrice = monthlyPrice * duration;

                    // Format the total price with thousand separators
                    const formattedPrice = 'Rp ' + totalPrice.toLocaleString('id-ID');

                    // Update the total price display
                    $('#total-price').text(formattedPrice);

                    // Calculate end date if start date is selected - FIXED TO USE EXACT 30 DAYS
                    const startDateVal = $('#start_date').val();
                    if (startDateVal && startDateVal !== '') {
                        const startDate = moment(startDateVal);
                        // Add exactly (duration * 30) days, then subtract 1 day for end date
                        const endDate = moment(startDateVal).add(totalDays, 'days').subtract(1, 'day');
                        $('#end_date_display').val(endDate.format('DD MMMM YYYY'));

                        // Add helpful text showing exact days
                        const daysDiff = endDate.diff(startDate, 'days') + 1; // +1 to include start date
                        $('#end_date_display').attr('title', 'Total: ' + daysDiff + ' hari sewa');
                    } else {
                        $('#end_date_display').val('Pilih tanggal mulai terlebih dahulu');
                        $('#end_date_display').removeAttr('title');
                    }
                }

                // If there's a previous value from form validation error, restore it
                const existingStartDate = $('#start_date').val();
                if (existingStartDate && existingStartDate !== '') {
                    const startMoment = moment(existingStartDate);
                    $('#booking-period').data('daterangepicker').setStartDate(startMoment);
                    $('#booking-period').val(startMoment.format('DD MMMV YYYY'));
                    updatePriceCalculation();
                }

                // Enhanced form validation and submission
                $('#bookingForm').on('submit', function (e) {
                    const startDate = $('#start_date').val();
                    const submitBtn = $('#submitBtn');

                    if (!startDate || startDate === '') {
                        e.preventDefault();
                        showNotification('Silakan pilih tanggal mulai untuk pemesanan Anda.', 'error');
                        $('#booking-period').focus();
                        return false;
                    }

                    // Add loading state to button
                    submitBtn.addClass('btn-loading');
                    submitBtn.prop('disabled', true);
                    submitBtn.html('<i class="typcn typcn-refresh"></i> Memproses Pemesanan...');

                    // Reset button after 10 seconds (fallback)
                    setTimeout(function () {
                        submitBtn.removeClass('btn-loading');
                        submitBtn.prop('disabled', false);
                        submitBtn.html('<i class="typcn typcn-credit-card"></i> Lanjutkan ke Pembayaran');
                    }, 10000);
                });

                // Duration input validation - Keep using duration_months
                $('#duration_months').on('input', function () {
                    const value = parseInt($(this).val());
                    if (value < 1) {
                        $(this).val(1);
                        updatePriceCalculation();
                    } else if (value > 12) {
                        $(this).val(12);
                        updatePriceCalculation();
                        showNotification('Durasi maksimal adalah 12 bulan (360 hari).', 'warning');
                    }
                });

                // Auto-dismiss alerts after 5 seconds
                setTimeout(function () {
                    $('.alert-custom').fadeOut('slow');
                }, 5000);

                // Smooth scroll to form if there are validation errors
                if ($('.is-invalid').length > 0) {
                    $('html, body').animate({
                        scrollTop: $('.is-invalid').first().offset().top - 100
                    }, 500);
                }

                // Add hover effects to calculation rows
                $('.calculation-row').hover(
                    function () {
                        $(this).css('background-color', 'rgba(255, 255, 255, 0.2)');
                    },
                    function () {
                        $(this).css('background-color', 'transparent');
                    }
                );

                // Enhanced date picker styling
                $(document).on('DOMNodeInserted', '.daterangepicker', function () {
                    $(this).find('.calendar-table').addClass('custom-calendar');
                });

                // Notification function
                function showNotification(message, type) {
                    type = type || 'info';

                    const alertClass = type === 'error' ? 'alert-danger-custom' :
                        type === 'warning' ? 'alert-warning-custom' :
                            'alert-info-custom';

                    const icon = type === 'error' ? 'typcn-warning' :
                        type === 'warning' ? 'typcn-info-large' :
                            'typcn-tick';

                    const notification = $(
                        '<div class="alert alert-custom ' + alertClass + '" role="alert" style="display: none;">' +
                        '<i class="typcn ' + icon + '"></i>' +
                        '<span>' + message + '</span>' +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span>' +
                        '</button>' +
                        '</div>'
                    );

                    $('.az-content-body').prepend(notification);
                    notification.slideDown();

                    // Auto dismiss after 4 seconds
                    setTimeout(function () {
                        notification.slideUp();
                    }, 4000);
                }

                // Add loading animation to property image
                $('.property-image').on('load', function () {
                    $(this).addClass('loaded');
                });

                // Animate elements on scroll
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                }, observerOptions);

                // Observe form groups
                $('.form-group').each(function (index) {
                    $(this).css({
                        'opacity': '0',
                        'transform': 'translateY(20px)',
                        'transition': 'opacity 0.6s ease ' + (index * 0.1) + 's, transform 0.6s ease ' + (index * 0.1) + 's'
                    });
                    observer.observe(this);
                });

                // Add pulse effect to submit button on hover
                $('.btn-book-now').hover(
                    function () {
                        $(this).addClass('pulse-effect');
                    },
                    function () {
                        $(this).removeClass('pulse-effect');
                    }
                );

                // Enhanced keyboard navigation
                $(document).on('keydown', function (e) {
                    if (e.key === 'Enter' && $('#booking-period').is(':focus')) {
                        $('#booking-period').click();
                    }
                    if (e.key === 'Escape') {
                        $('.daterangepicker').hide();
                    }
                });

                // Copy address functionality
                $('.property-address').on('click', function () {
                    const address = $(this).text().trim();
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(address).then(function () {
                            showNotification('Alamat berhasil disalin!', 'success');
                        });
                    }
                });

                $('.property-address').attr('title', 'Klik untuk menyalin alamat');
                $('.property-address').css('cursor', 'pointer');
            });

            // Add CSS for additional animations and styling
            const additionalStyles =
                '<style>' +
                '.pulse-effect {' +
                'animation: pulse 1.5s infinite;' +
                '}' +

                '@keyframes pulse {' +
                '0% { transform: scale(1); }' +
                '50% { transform: scale(1.02); }' +
                '100% { transform: scale(1); }' +
                '}' +


                '.custom-calendar td {' +
                'transition: all 0.2s ease;' +
                '}' +

                '.custom-calendar td:hover {' +
                'background-color: var(--light-gold) !important;' +
                'color: var(--navy-blue) !important;' +
                'border-radius: 6px;' +
                'transform: scale(1.05);' +
                '}' +

                '.alert-warning-custom {' +
                'background: linear-gradient(135deg, #fff3cd, #ffeaa7);' +
                'color: #856404;' +
                '}' +

                '.alert-info-custom {' +
                'background: linear-gradient(135deg, #d1ecf1, #bee5eb);' +
                'color: #0c5460;' +
                '}' +

                '.calculation-row {' +
                'transition: background-color 0.3s ease;' +
                'border-radius: 8px;' +
                'margin: 2px 0;' +
                'padding: 0.8rem !important;' +
                '}' +

                '.form-control:hover {' +
                'border-color: var(--light-gold);' +
                '}' +

                '.amenity-badge:hover {' +
                'transform: translateY(-1px);' +
                'box-shadow: 0 4px 8px rgba(7, 22, 88, 0.1);' +
                '}' +

                '.form-text.text-muted {' +
                'background: rgba(255, 193, 7, 0.1);' +
                'padding: 0.5rem;' +
                'border-radius: 6px;' +
                'border-left: 3px solid var(--gold);' +
                '}' +

                '#total-days-display {' +
                'font-weight: bold;' +
                'color: var(--gold);' +
                '}' +

                '@media (max-width: 768px) {' +
                '.calculation-row {' +
                'font-size: 0.9rem;' +
                '}' +

                '.property-title {' +
                'font-size: 1.1rem;' +
                '}' +

                '.booking-form-title {' +
                'font-size: 1.1rem;' +
                '}' +

                '.input-group-append span {' +
                'font-size: 0.8rem;' +
                '}' +
                '}' +
                '</style>';

            $('head').append(additionalStyles);
        </script>
    @endpush
</x-app-layout>