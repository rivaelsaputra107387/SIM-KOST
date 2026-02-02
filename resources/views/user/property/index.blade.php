<x-app-layout title="Jelajahi Properti">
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

        .hero-section {
            background: var(--gradient-primary);
            padding: 2rem 0;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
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

        .hero-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .property-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 12px rgba(7, 22, 88, 0.08);
            background: white;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(7, 22, 88, 0.15);
        }

        .property-image {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .property-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .property-card:hover .property-image img {
            transform: scale(1.03);
        }

        .price-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--gradient-gold);
            color: var(--navy-blue);
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
            box-shadow: 0 2px 8px rgba(255, 182, 3, 0.3);
        }

        .property-type-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(7, 22, 88, 0.9);
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .property-content {
            padding: 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .property-title {
            color: var(--navy-blue);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            text-decoration: none;
            transition: color 0.3s ease;
            line-height: 1.3;
        }

        .property-title:hover {
            color: var(--gold);
            text-decoration: none;
        }

        .property-location {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .property-location i {
            margin-right: 6px;
            font-size: 0.9rem;
        }

        .property-features {
            background: #f8f9ff;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            color: var(--text-primary);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .feature-item i {
            color: var(--gold);
            margin-right: 6px;
            width: 14px;
            font-size: 0.85rem;
        }

        .rating-section {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            margin-top: auto;
        }

        .star-rating {
            margin-right: 8px;
        }

        .star-rating i {
            color: var(--gold);
            font-size: 0.9rem;
        }

        .rating-text {
            color: var(--text-secondary);
            font-size: 0.8rem;
        }

        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary-custom:hover {
            background: var(--light-navy);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(7, 22, 88, 0.3);
            text-decoration: none;
        }

        .btn-primary-custom i {
            margin-right: 6px;
            font-size: 0.9rem;
        }

        .btn-outline-custom {
            border: 2px solid var(--gold);
            color: var(--gold);
            background: transparent;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-outline-custom:hover {
            background: var(--gold);
            color: var(--navy-blue);
            transform: translateY(-1px);
            text-decoration: none;
        }

        .no-properties {
            background: linear-gradient(135deg, #f8f9ff 0%, #fff3c4 100%);
            border: none;
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
        }

        .no-properties i {
            color: var(--gold);
            margin-bottom: 1rem;
            font-size: 4rem;
        }

        .no-properties h4 {
            color: var(--navy-blue);
            margin-bottom: 1rem;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .no-properties p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .pagination .page-link {
            color: var(--navy-blue);
            border: 1px solid var(--border-light);
            padding: 8px 12px;
            font-size: 0.85rem;
        }

        .pagination .page-item.active .page-link {
            background: var(--gradient-primary);
            border-color: var(--navy-blue);
        }

        .pagination .page-link:hover {
            color: var(--gold);
            background-color: var(--light-gold);
            border-color: var(--gold);
        }

        .search-highlight {
            background: var(--light-gold);
            padding: 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--gold);
        }

        .search-highlight h6 {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .search-highlight small {
            font-size: 0.8rem;
        }

        .card-footer-custom {
            background: white;
            border: none;
            padding: 0 1.25rem 1.25rem;
        }

        .placeholder-image {
            height: 200px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .placeholder-image i {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 0.5rem;
        }

        .placeholder-image p {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin: 0;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 1.5rem 0;
            }

            .hero-title {
                font-size: 1.5rem;
            }

            .hero-subtitle {
                font-size: 0.9rem;
            }

            .property-card {
                margin-bottom: 1.25rem;
            }

            .property-content {
                padding: 1rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 0.25rem;
            }

            .no-properties {
                padding: 2rem 1rem;
            }

            .no-properties i {
                font-size: 3rem;
            }

            .no-properties h4 {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            .search-highlight {
                padding: 1rem;
            }

            .search-highlight .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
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
                    <h2 class="az-dashboard-title">Jelajahi Properti</h2>
                    <p class="az-dashboard-text"> Temukan properti sewa yang sempurna untuk Anda</p>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card card-body shadow-sm border-0" style="border-radius: 12px; background: white;">
                        <form action="{{ route('user.properties.index') }}" method="GET">
                            <div class="row">
                                <!-- Search Keyword -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Pencarian</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-0"><i
                                                    class="typcn typcn-zoom"></i></span>
                                        </div>
                                        <input type="text" name="search" class="form-control bg-light border-0"
                                            placeholder="Cari lokasi, nama..." value="{{ request('search') }}">
                                    </div>
                                </div>

                                <!-- City -->
                                <div class="col-lg-2 col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Kota</label>
                                    <select name="city" class="form-control bg-light border-0">
                                        <option value="">Semua Kota</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city }}"
                                                {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Type -->
                                <div class="col-lg-2 col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Tipe</label>
                                    <select name="type" class="form-control bg-light border-0">
                                        <option value="">Semua Tipe</option>
                                        @foreach ($propertyTypes as $type)
                                            <option value="{{ $type }}"
                                                {{ request('type') == $type ? 'selected' : '' }}>{{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Price Range -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">Range Harga</label>
                                    <div class="d-flex align-items-center">
                                        <input type="number" name="min_price" class="form-control bg-light border-0"
                                            placeholder="Min" value="{{ request('min_price') }}">
                                        <span class="mx-2 text-muted">-</span>
                                        <input type="number" name="max_price" class="form-control bg-light border-0"
                                            placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="col-lg-2 col-md-12 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary-custom w-100 d-block"
                                        style="border-radius: 8px; height: 38px;">
                                        Terapkan
                                    </button>
                                </div>
                            </div>

                            <!-- Advanced Filters (Collapsible) -->
                            <div class="collapse {{ request()->hasAny(['bedrooms', 'bathrooms', 'amenities', 'has_ac', 'has_wifi', 'has_parking', 'is_furnished']) ? 'show' : '' }}"
                                id="advancedFilters">
                                <hr class="my-3" style="border-color: #f1f2f7;">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label text-muted small fw-bold">Kamar Tidur</label>
                                        <input type="number" name="bedrooms" class="form-control bg-light border-0"
                                            placeholder="Min. Kamar" value="{{ request('bedrooms') }}">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label text-muted small fw-bold">Kamar Mandi</label>
                                        <input type="number" name="bathrooms" class="form-control bg-light border-0"
                                            placeholder="Min. KM" value="{{ request('bathrooms') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted small fw-bold">Fasilitas</label>
                                        <div class="d-flex flex-wrap">
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input" id="checkAC"
                                                    name="has_ac" value="1"
                                                    {{ request('has_ac') ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="checkAC">AC</label>
                                            </div>
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input" id="checkWifi"
                                                    name="has_wifi" value="1"
                                                    {{ request('has_wifi') ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="checkWifi">WiFi</label>
                                            </div>
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input" id="checkParking"
                                                    name="has_parking" value="1"
                                                    {{ request('has_parking') ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="checkParking">Parkir</label>
                                            </div>
                                            <div class="custom-control custom-checkbox mr-3">
                                                <input type="checkbox" class="custom-control-input" id="checkFurnished"
                                                    name="is_furnished" value="1"
                                                    {{ request('is_furnished') ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="checkFurnished">Furnished</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-2">
                                <a class="small text-muted" data-toggle="collapse" href="#advancedFilters" role="button"
                                    aria-expanded="{{ request()->hasAny(['bedrooms', 'bathrooms', 'amenities', 'has_ac', 'has_wifi', 'has_parking', 'is_furnished']) ? 'true' : 'false' }}"
                                    aria-controls="advancedFilters">
                                    <i class="typcn typcn-arrow-sorted-down"></i> Filter Tambahan
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Search Results Info -->
            @if (request()->has('search') || request()->has('city') || request()->has('type'))
                <div class="search-highlight">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1" style="color: var(--navy-blue);">
                                <i class="typcn typcn-info-large" style="color: var(--gold);"></i>
                                Hasil Pencarian
                            </h6>
                            <small class="text-muted">
                                Ditemukan {{ $properties->total() ?? $properties->count() }} properti
                                @if (request()->search)
                                    untuk "{{ request()->search }}"
                                @endif
                            </small>
                        </div>
                        <a href="{{ route('user.properties.index') }}" class="btn btn-outline-custom btn-sm">
                            <i class="typcn typcn-refresh"></i> Reset Filter
                        </a>
                    </div>
                </div>
            @endif

            <div class="row">
                <!-- Property Listing -->
                <div class="col-md-12">
                    @if ($properties->count() > 0)
                        <div class="row">
                            @foreach ($properties as $property)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card property-card">
                                        <div class="property-image">
                                            @if ($property->images->isNotEmpty())
                                                <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                                    alt="{{ $property->name }}">
                                            @else
                                                <div class="placeholder-image">
                                                    <i class="typcn typcn-image-outline"></i>
                                                    <p>Tidak Ada Gambar</p>
                                                </div>
                                            @endif

                                            <!-- Price Badge -->
                                            <div class="price-badge">
                                                Rp {{ number_format($property->monthly_price) }}
                                            </div>

                                            <!-- Type Badge -->
                                            <div class="property-type-badge">
                                                {{ $property->type }}
                                            </div>
                                        </div>

                                        <div class="property-content">
                                            <h5 class="property-title">
                                                <a href="{{ route('user.properties.show', $property->id) }}"
                                                    class="property-title">
                                                    {{ $property->name }}
                                                </a>
                                            </h5>

                                            <p class="property-location">
                                                <i class="typcn typcn-location"></i> {{ $property->city }}
                                            </p>

                                            <!-- Property Features -->
                                            <div class="property-features">
                                                <div class="features-grid">
                                                    <div class="feature-item">
                                                        <i class="typcn typcn-chart-area"></i>
                                                        {{ $property->size }} m²
                                                    </div>
                                                    <div class="feature-item">
                                                        <i class="typcn typcn-user"></i>
                                                        {{ $property->bedrooms }} kamar
                                                    </div>
                                                    <div class="feature-item">
                                                        <i class="typcn typcn-weather-shower"></i>
                                                        {{ $property->bathrooms }} kamar mandi
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Rating -->
                                            <div class="rating-section">
                                                <div class="star-rating">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= round($property->average_rating))
                                                            <i class="typcn typcn-star-full-outline"></i>
                                                        @else
                                                            <i class="typcn typcn-star-outline text-muted"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span class="rating-text">
                                                    {{ number_format($property->average_rating, 1) }}
                                                    ({{ $property->reviews_count }}
                                                    review{{ $property->reviews_count != 1 ? 's' : '' }})
                                                </span>
                                            </div>
                                        </div>

                                        <div class="card-footer-custom">
                                            <div class="d-grid">
                                                <a href="{{ route('user.properties.show', $property->id) }}"
                                                    class="btn btn-primary-custom">
                                                    <i class="typcn typcn-eye"></i> Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if (method_exists($properties, 'links'))
                            <div class="d-flex justify-content-center mt-4">
                                <div class="pagination-wrapper">
                                    {{ $properties->appends(request()->query())->links() }}
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="card no-properties">
                            <div class="card-body">
                                <i class="typcn typcn-home-outline"></i>
                                <h4>Tidak ada properti ditemukan</h4>
                                <p>Coba sesuaikan pencarian atau kriteria filter Anda untuk hasil yang lebih baik</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary-custom">
                                    <i class="typcn typcn-refresh"></i> Reset Filter & Lihat Semua
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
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

            // Add loading states to buttons
            document.querySelectorAll('.btn-primary-custom').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    // Skip loading for anchor links
                    if (this.getAttribute('href') && this.getAttribute('href').startsWith('#')) {
                        return;
                    }

                    if (!this.classList.contains('loading')) {
                        this.classList.add('loading');
                        const originalText = this.innerHTML;
                        this.innerHTML =
                            '<i class="typcn typcn-refresh" style="animation: spin 1s linear infinite; margin-right: 6px;"></i> Loading...';

                        // Reset after 3 seconds (fallback)
                        setTimeout(() => {
                            this.classList.remove('loading');
                            this.innerHTML = originalText;
                        }, 3000);
                    }
                });
            });

            // Image lazy loading effect
            const images = document.querySelectorAll('.property-image img');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '0';
                    this.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 100);
                });
            });

            // Property card hover effects
            const propertyCards = document.querySelectorAll('.property-card');
            propertyCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Add CSS animation for spin
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .loading {
                pointer-events: none;
                opacity: 0.7;
            }
        `;
        document.head.appendChild(style);
    </script>
</x-app-layout>
