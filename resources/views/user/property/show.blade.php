<x-app-layout title="Detail Properti">
    @section('css')
    <style>
            :root {
            --navy-blue: #071658;
            --gold: #ffb603;
            --light-navy: #1a237e;
            --light-gold: #fff3c4;
            --gradient-primary: linear-gradient(135deg, #071658 0%, #1a237e 100%);
            --gradient-gold: linear-gradient(135deg, #ffb603 0%, #ffc107 100%);
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-light: #e2e8f0;
        }

        :root {
            --primary-dark: #ffb603;
            --primary-gold: #ffb603;
            --gold-hover: #e6a302;
            --light-bg: #f8f9fc;
            --text-dark: #071658;
            --text-muted: #6c757d;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-light: #e2e8f0;
            --border-light: #e2e8f0;
            --shadow-light: rgba(7, 22, 88, 0.08);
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
            color: white;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .breadcrumb-custom {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 8px 16px;
            margin-bottom: 1rem;
        }

        .breadcrumb-custom a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-custom a:hover {
            color: var(--gold);
        }

        .property-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(7, 22, 88, 0.1);
            margin-bottom: 2rem;
        }

        .carousel-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: #f8f9fa;
        }

        .carousel-inner img {
            height: 400px;
            object-fit: cover;
            border-radius: 20px;
        }

        .carousel-control-prev, .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(7, 22, 88, 0.8);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .carousel-container:hover .carousel-control-prev,
        .carousel-container:hover .carousel-control-next {
            opacity: 1;
        }

        .carousel-control-prev {
            left: 20px;
        }

        .carousel-control-next {
            right: 20px;
        }

        .carousel-indicators {
            bottom: 20px;
        }

        .carousel-indicators li {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: 2px solid var(--gold);
        }

        .carousel-indicators .active {
            background: var(--gold);
        }

        .property-title {
            color: var(--navy-blue);
            font-weight: 700;
            font-size: 2.2rem;
            margin: 1.5rem 0 0.5rem 0;
        }

        .property-address {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
        }

        .property-address i {
            color: var(--gold);
            margin-right: 8px;
            font-size: 1.2rem;
        }

        .property-details {
            background: #f8f9ff;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--navy-blue);
            font-size: 1.2rem;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-weight: 600;
            color: var(--navy-blue);
            margin-bottom: 0.2rem;
        }

        .detail-value {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .price-highlight {
            background: var(--gradient-primary);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 1rem;
        }

        .price-amount {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .price-period {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .status-badge-available {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .status-badge-booked {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: var(--navy-blue);
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .status-badge-unavailable {
            background: linear-gradient(135deg, #dc3545, #e83e8c);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .sidebar-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(7, 22, 88, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .sidebar-card-header {
            background: var(--gradient-primary);
            color: white;
            padding: 1.2rem 1.5rem;
            border: none;
        }

        .sidebar-card-title {
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .features-list {
            padding: 0;
            margin: 0;
        }

        .feature-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f3f4;
            transition: background 0.3s ease;
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        .feature-item:hover {
            background: #f8f9ff;
        }

        .feature-name {
            font-weight: 500;
            color: var(--navy-blue);
        }

        .feature-status-yes {
            color: #28a745;
            font-size: 1.2rem;
        }

        .feature-status-no {
            color: #dc3545;
            font-size: 1.2rem;
        }

        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
        }

        .amenity-item {
            display: flex;
            align-items: center;
            padding: 0.8rem;
            background: #f8f9ff;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .amenity-item:hover {
            background: var(--light-gold);
            transform: translateY(-2px);
        }

        .amenity-icon {
            color: var(--gold);
            margin-right: 0.8rem;
            font-size: 1.1rem;
        }

        .amenity-name {
            color: var(--navy-blue);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .booking-card {
            background: var(--gradient-gold);
            color: var(--navy-blue);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
        }

        .booking-title {
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .availability-date {
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .btn-book-now {
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-book-now:hover {
            background: var(--light-navy);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(7, 22, 88, 0.3);
        }

        .btn-unavailable {
            background: #6c757d;
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            cursor: not-allowed;
        }

        .description-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-top: 2rem;
        }

        .description-title {
            color: var(--navy-blue);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .reviews-section {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(7, 22, 88, 0.1);
        }

        .reviews-header {
            background: var(--gradient-primary);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .reviews-title {
            margin: 0;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            font-size: 1.1rem;
        }

        .rating-stars {
            margin: 0 0.5rem;
        }

        .rating-stars i {
            color: var(--gold);
            font-size: 1.2rem;
        }

        .review-item {
            padding: 2rem;
            border-bottom: 1px solid #f1f3f4;
            transition: background 0.3s ease;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-item:hover {
            background: #f8f9ff;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .reviewer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
            border: 3px solid var(--light-gold);
        }

        .reviewer-details h6 {
            margin: 0;
            color: var(--navy-blue);
            font-weight: 600;
        }

        .review-date {
            color: #6c757d;
            font-size: 0.9rem;
            margin: 0;
        }

        .review-rating {
            margin-bottom: 1rem;
        }

        .review-rating i {
            color: var(--gold);
            font-size: 1.1rem;
        }

        .review-text {
            color: #495057;
            line-height: 1.6;
            margin: 0;
        }

        .no-reviews {
            padding: 3rem 2rem;
            text-align: center;
            color: #6c757d;
        }

        .no-reviews i {
            font-size: 3rem;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .btn-back {
            background: var(--gradient-gold);
            border: none;
            color: var(--navy-blue);
            padding: 10px 24px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-back:hover {
            background: var(--gold);
            color: var(--navy-blue);
            transform: translateY(-2px);
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .hero-header {
                padding: 1.5rem 0;
            }
            
            .property-title {
                font-size: 1.8rem;
            }
            
            .carousel-inner img {
                height: 250px;
            }
            
            .amenities-grid {
                grid-template-columns: 1fr;
            }
        }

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
    </style>
    @endsection

    <div class="container mt-4">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <div>
                        <h2 class="az-dashboard-title">Detail Properti</h2>
                        <p class="az-dashboard-text"> Informasi lengkap tentang properti ini</p>
                    </div>
                    <div>
                        <a href="{{ route('user.properties.index') }}" class="btn btn-back">
                            <i class="typcn typcn-arrow-left"></i> Kembali ke Properti
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="property-card">
                        <div class="card-body p-0">
                            <!-- Image Carousel -->
                            <div class="carousel-container">
                                <div id="propertyCarousel" class="carousel slide" data-ride="carousel">
                                    @if($property->images->count() > 1)
                                    <ol class="carousel-indicators">
                                        @foreach ($property->images as $key => $image)
                                            <li data-target="#propertyCarousel" data-slide-to="{{ $key }}"
                                                class="{{ $key == 0 ? 'active' : '' }}"></li>
                                        @endforeach
                                    </ol>
                                    @endif
                                    
                                    <div class="carousel-inner">
                                        @if($property->images->count() > 0)
                                            @foreach ($property->images as $key => $image)
                                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                    <img src="{{ asset('storage/' . $image->image_path) }}"
                                                        class="d-block w-100" alt="Gambar Properti">
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="carousel-item active">
                                                <div class="d-flex align-items-center justify-content-center bg-light" style="height: 400px;">
                                                    <div class="text-center">
                                                        <i class="typcn typcn-image-outline" style="font-size: 4rem; color: var(--gold);"></i>
                                                        <p class="mt-3 text-muted">Tidak ada gambar tersedia</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($property->images->count() > 1)
                                    <a class="carousel-control-prev" href="#propertyCarousel" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Sebelumnya</span>
                                    </a>
                                    <a class="carousel-control-next" href="#propertyCarousel" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Selanjutnya</span>
                                    </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Property Info -->
                            <div class="p-4">
                                <h1 class="property-title">{{ $property->name }}</h1>
                                <p class="property-address">
                                    <i class="typcn typcn-location"></i>
                                    {{ $property->address }}, {{ $property->city }}, {{ $property->province }} {{ $property->postal_code }}
                                </p>

                                <!-- Property Details Grid -->
                                <div class="row property-details">
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="typcn typcn-home"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Jenis Properti</div>
                                                <div class="detail-value">{{ $property->type }}</div>
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="typcn typcn-chart-area"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Ukuran</div>
                                                <div class="detail-value">{{ $property->size }} m²</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="typcn typcn-user"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Kamar Tidur</div>
                                                <div class="detail-value">{{ $property->bedrooms }} kamar</div>
                                            </div>
                                        </div>
                                        
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="typcn typcn-weather-shower"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Kamar Mandi</div>
                                                <div class="detail-value">{{ $property->bathrooms }} kamar mandi</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="description-section">
                                    <h3 class="description-title">
                                        <i class="typcn typcn-document-text" style="color: var(--gold); margin-right: 0.5rem;"></i>
                                        Deskripsi Properti
                                    </h3>
                                    <div class="description-content">
                                        {!! $property->description ?? '<p class="text-muted">Tidak ada deskripsi untuk properti ini.</p>' !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Pricing & Status -->
                    <div class="sidebar-card">
                        <div class="price-highlight">
                            <div class="price-amount">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}</div>
                            <div class="price-period">per bulan</div>
                        </div>
                        <div class="p-3 text-center">
                            <div class="mb-3">
                                <strong>Status: </strong>
                                @if($property->status == 'available')
                                    <span class="status-badge-available">
                                        <i class="typcn typcn-tick"></i> Tersedia
                                    </span>
                                @elseif($property->status == 'booked')
                                    <span class="status-badge-booked">
                                        <i class="typcn typcn-time"></i> Dibooking
                                    </span>
                                @else
                                    <span class="status-badge-unavailable">
                                        <i class="typcn typcn-times"></i> Tidak Tersedia
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Property Features -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <h5 class="sidebar-card-title">
                                <i class="typcn typcn-key"></i> Fitur Properti
                            </h5>
                        </div>
                        <div class="features-list">
                            <div class="feature-item">
                                <span class="feature-name">Berperabot</span>
                                <span class="feature-status-{{ $property->is_furnished ? 'yes' : 'no' }}">
                                    <i class="typcn typcn-{{ $property->is_furnished ? 'tick' : 'times' }}"></i>
                                </span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">AC</span>
                                <span class="feature-status-{{ $property->has_ac ? 'yes' : 'no' }}">
                                    <i class="typcn typcn-{{ $property->has_ac ? 'tick' : 'times' }}"></i>
                                </span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Pemanas Air</span>
                                <span class="feature-status-{{ $property->has_water_heater ? 'yes' : 'no' }}">
                                    <i class="typcn typcn-{{ $property->has_water_heater ? 'tick' : 'times' }}"></i>
                                </span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">WiFi</span>
                                <span class="feature-status-{{ $property->has_wifi ? 'yes' : 'no' }}">
                                    <i class="typcn typcn-{{ $property->has_wifi ? 'tick' : 'times' }}"></i>
                                </span>
                            </div>
                            <div class="feature-item">
                                <span class="feature-name">Parkir</span>
                                <span class="feature-status-{{ $property->has_parking ? 'yes' : 'no' }}">
                                    <i class="typcn typcn-{{ $property->has_parking ? 'tick' : 'times' }}"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    @if($property->amenities && $property->amenities->count() > 0)
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <h5 class="sidebar-card-title">
                                <i class="typcn typcn-star-outline"></i> Fasilitas
                            </h5>
                        </div>
                        <div class="amenities-grid">
                            @foreach ($property->amenities as $amenity)
                                <div class="amenity-item">
                                    <i class="{{ $amenity->icon ?? 'typcn typcn-tick-outline' }} amenity-icon"></i>
                                    <span class="amenity-name">{{ $amenity->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Booking Card -->
                    <div class="booking-card">
                        <h5 class="booking-title">
                            <i class="typcn typcn-heart"></i>
                            Tertarik dengan properti ini?
                        </h5>
                        <p class="availability-date">
                            <i class="typcn typcn-calendar"></i>
                            Tersedia mulai: {{ $property->available_from ? date('d M Y', strtotime($property->available_from)) : 'Segera' }}
                        </p>

                        @if ($property->status == 'available')
                            <a href="{{ route('user.bookings.create', ['property_id' => $property->id]) }}"
                                class="btn btn-book-now">
                                <i class="typcn typcn-tick"></i> Booking Sekarang
                            </a>
                        @else
                            <button class="btn btn-unavailable" disabled>
                                <i class="typcn typcn-times"></i> Saat Ini Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="reviews-section">
                        <div class="reviews-header">
                            <h3 class="reviews-title">
                                <i class="typcn typcn-star-outline"></i> Ulasan Properti
                            </h3>
                            <div class="rating-summary">
                                @php
                                    $averageRating = $property->reviews->count() > 0 ? $property->reviews->avg('rating') : 0;
                                @endphp
                                <span class="h5 mb-0">{{ number_format($averageRating, 1) }} / 5</span>
                                <div class="rating-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="typcn typcn-star{{ $i <= round($averageRating) ? '-full' : '-outline' }}"></i>
                                    @endfor
                                </div>
                                <span>({{ $property->reviews->count() }} ulasan)</span>
                            </div>
                        </div>
                        
                        <div class="reviews-content">
                            @if ($property->reviews->count() > 0)
                                @foreach ($property->reviews as $review)
                                    <div class="review-item">
                                        <div class="reviewer-info">
                                            <img src="{{ $review->user->profile && $review->user->profile->profile_picture ? asset('storage/' . $review->user->profile->profile_picture) : asset('dashboard/img/faces/face1.jpg') }}"
                                                alt="Gambar Pengguna" class="reviewer-avatar">
                                            <div class="reviewer-details">
                                                <h6>{{ $review->user->name }}</h6>
                                                <p class="review-date">{{ $review->created_at->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="review-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="typcn typcn-star{{ $i <= round($review->rating) ? '' : '-outline' }} {{ $i <= round($review->rating) ? '' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="review-text">{{ $review->review_text }}</p>
                                    </div>
                                @endforeach
                            @else
                                <div class="no-reviews">
                                    <i class="typcn typcn-message"></i>
                                    <h5>Belum ada ulasan</h5>
                                    <p>Jadilah yang pertama memberikan ulasan untuk properti ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Image carousel enhancement
            const carousel = document.querySelector('#propertyCarousel');
            if (carousel) {
                // Auto-pause carousel on hover
                carousel.addEventListener('mouseenter', function() {
                    $(this).carousel('pause');
                });
                
                carousel.addEventListener('mouseleave', function() {
                    $(this).carousel('cycle');
                });

                // Keyboard navigation
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'ArrowLeft') {
                        $(carousel).carousel('prev');
                    } else if (e.key === 'ArrowRight') {
                        $(carousel).carousel('next');
                    }
                });
            }

            // Enhanced booking button interaction
            const bookingBtn = document.querySelector('.btn-book-now');
            if (bookingBtn) {
                bookingBtn.addEventListener('click', function(e) {
                    // Add loading state
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="typcn typcn-refresh" style="animation: spin 1s linear infinite;"></i> Memproses...';
                    this.disabled = true;

                    // Reset after navigation (fallback)
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 3000);
                });
            }

            // Animate feature items on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe feature items and amenities
            document.querySelectorAll('.feature-item, .amenity-item, .review-item').forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(item);
            });

            // Add stagger effect to feature items
            document.querySelectorAll('.feature-item').forEach((item, index) => {
                item.style.transitionDelay = `${index * 0.1}s`;
            });

            // Add stagger effect to amenity items
            document.querySelectorAll('.amenity-item').forEach((item, index) => {
                item.style.transitionDelay = `${index * 0.05}s`;
            });

            // Add stagger effect to review items
            document.querySelectorAll('.review-item').forEach((item, index) => {
                item.style.transitionDelay = `${index * 0.2}s`;
            });

            // Price highlight animation
            const priceHighlight = document.querySelector('.price-highlight');
            if (priceHighlight) {
                priceHighlight.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.02)';
                });
                
                priceHighlight.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            }

            // Back button with smooth transition
            const backBtn = document.querySelector('.btn-back');
            if (backBtn) {
                backBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Add fade out effect
                    document.body.style.opacity = '0.8';
                    document.body.style.transition = 'opacity 0.3s ease';
                    
                    // Navigate after animation
                    setTimeout(() => {
                        window.location.href = this.href;
                    }, 300);
                });
            }

            // Enhanced carousel indicators
            const indicators = document.querySelectorAll('.carousel-indicators li');
            indicators.forEach(indicator => {
                indicator.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'scale(1.2)';
                    }
                });
                
                indicator.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'scale(1)';
                    }
                });
            });

            // Lazy loading for images (if needed)
            const images = document.querySelectorAll('img[data-src]');
            if (images.length > 0) {
                const imageObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                images.forEach(img => imageObserver.observe(img));
            }

            // Add copy address functionality
            const addressElement = document.querySelector('.property-address');
            if (addressElement) {
                addressElement.style.cursor = 'pointer';
                addressElement.title = 'Klik untuk menyalin alamat';
                
                addressElement.addEventListener('click', function() {
                    const addressText = this.textContent.trim();
                    navigator.clipboard.writeText(addressText).then(() => {
                        // Show temporary tooltip
                        const tooltip = document.createElement('div');
                        tooltip.textContent = 'Alamat disalin!';
                        tooltip.style.cssText = `
                            position: absolute;
                            background: var(--navy-blue);
                            color: white;
                            padding: 8px 12px;
                            border-radius: 6px;
                            font-size: 0.8rem;
                            z-index: 1000;
                            pointer-events: none;
                            opacity: 0;
                            transition: opacity 0.3s ease;
                        `;
                        
                        document.body.appendChild(tooltip);
                        
                        const rect = this.getBoundingClientRect();
                        tooltip.style.left = rect.left + 'px';
                        tooltip.style.top = (rect.bottom + 10) + 'px';
                        
                        setTimeout(() => {
                            tooltip.style.opacity = '1';
                        }, 10);
                        
                        setTimeout(() => {
                            tooltip.style.opacity = '0';
                            setTimeout(() => {
                                document.body.removeChild(tooltip);
                            }, 300);
                        }, 2000);
                    });
                });
            }
        });

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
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

            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.05); }
                100% { transform: scale(1); }
            }

            .price-highlight {
                transition: transform 0.3s ease;
            }

            .carousel-indicators li {
                transition: transform 0.2s ease;
            }

            .property-card {
                animation: fadeInUp 0.6s ease-out;
            }

            .sidebar-card {
                animation: fadeInUp 0.8s ease-out;
            }

            .reviews-section {
                animation: fadeInUp 1s ease-out;
            }

            /* Hover effects for interactive elements */
            .detail-item:hover .detail-icon {
                animation: pulse 0.6s ease-in-out;
            }

            .feature-item:hover {
                transform: translateX(5px);
            }

            .amenity-item:hover .amenity-icon {
                transform: scale(1.2);
            }

            /* Loading states */
            .btn-book-now:disabled {
                opacity: 0.7;
                cursor: not-allowed;
            }

            /* Responsive enhancements */
            @media (max-width: 768px) {
                .hero-content .d-flex {
                    flex-direction: column;
                    align-items: flex-start !important;
                }
                
                .btn-back {
                    margin-top: 1rem;
                    align-self: flex-start;
                }
                
                .reviews-header {
                    flex-direction: column;
                    align-items: flex-start !important;
                }
                
                .rating-summary {
                    margin-top: 0.5rem;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</x-app-layout>