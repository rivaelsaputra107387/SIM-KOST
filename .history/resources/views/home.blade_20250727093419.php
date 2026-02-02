{{-- STRUKTUR YANG BENAR: --}}
<x-guest-layout>
    {{-- Redirect logic for authenticated users --}}
    @auth
        @if (in_array(auth()->user()->role, [\App\Models\User::ROLES['Admin']]))
            <script>
                window.location.href = "{{ route('admin.dashboard') }}";
            </script>
        @endif
        @if (in_array(auth()->user()->role, [\App\Models\User::ROLES['User']]))
            <script>
                window.location.href = "{{ route('user.dashboard') }}";
            </script>
        @endif
    @endauth

    {{-- Custom Styles --}}
    <style>
        :root {
            --primary-gold: #ffb603;
            --primary-navy: #071658;
            --gold-hover: #e6a302;
            --navy-light: #0f2470;
            --text-dark: #2d3748;
            --text-muted: #718096;
            --border-light: #e2e8f0;
            --shadow-light: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--navy-light) 100%);
            color: white;
            padding: 80px 0;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.15"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content .lead {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .section-title {
            color: var(--primary-navy);
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), var(--gold-hover));
            border-radius: 2px;
        }

        .property-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-medium);
        }

        .property-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .property-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(7, 22, 88, 0.1) 0%, rgba(255, 182, 3, 0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .property-card:hover .property-image::before {
            opacity: 1;
        }

        .property-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-navy);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .price-badge {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: var(--primary-gold);
            color: var(--primary-navy);
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(255, 182, 3, 0.3);
        }

        .property-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .property-title {
            color: var(--primary-navy);
            font-weight: 700;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
            line-height: 1.4;
        }

        .property-location {
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .property-location i {
            color: var(--primary-gold);
        }

        .property-features {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .property-features span {
            color: var(--text-dark);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            background: #f8fafc;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid var(--border-light);
        }

        .property-features i {
            color: var(--primary-gold);
            margin-right: 4px;
        }

        .amenities-list {
            margin-bottom: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .amenity-tag {
            background: linear-gradient(135deg, var(--primary-gold), var(--gold-hover));
            color: var(--primary-navy);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stars i {
            color: var(--primary-gold);
            font-size: 0.9rem;
        }

        .stars i.text-muted {
            color: #cbd5e0 !important;
        }

        .rating-badge {
            background: #f7fafc;
            color: var(--text-dark);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid var(--border-light);
        }

        .btn-outline-warning {
            border-color: var(--primary-gold);
            color: var(--primary-gold);
            font-weight: 600;
            border-width: 2px;
            transition: all 0.3s ease;
        }

        .btn-outline-warning:hover {
            background-color: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--primary-navy) !important;
            transform: translateY(-1px);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--primary-gold), var(--gold-hover));
            border: none;
            color: var(--primary-navy) !important;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, var(--gold-hover), #cc9002);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 182, 3, 0.4);
        }

        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .no-results h4 {
            color: var(--primary-navy);
            margin-bottom: 1rem;
        }

        .no-results a {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 600;
        }

        .no-results a:hover {
            color: var(--gold-hover);
            text-decoration: underline;
        }

        /* Pagination Styling */
        .pagination {
            --bs-pagination-color: var(--primary-navy);
            --bs-pagination-bg: white;
            --bs-pagination-border-color: var(--border-light);
            --bs-pagination-hover-color: var(--primary-navy);
            --bs-pagination-hover-bg: var(--primary-gold);
            --bs-pagination-hover-border-color: var(--primary-gold);
            --bs-pagination-active-color: var(--primary-navy);
            --bs-pagination-active-bg: var(--primary-gold);
            --bs-pagination-active-border-color: var(--primary-gold);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content .lead {
                font-size: 1.1rem;
            }
            
            .property-features {
                font-size: 0.85rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }

        /* Animation for cards */
        .property-card {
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

        /* Stagger animation for multiple cards */
        .property-card:nth-child(1) { animation-delay: 0.1s; }
        .property-card:nth-child(2) { animation-delay: 0.2s; }
        .property-card:nth-child(3) { animation-delay: 0.3s; }
        .property-card:nth-child(4) { animation-delay: 0.4s; }
        .property-card:nth-child(5) { animation-delay: 0.5s; }
        .property-card:nth-child(6) { animation-delay: 0.6s; }
    </style>

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px;">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Temukan Kontrakan Impian Anda</h1>
                <p class="lead mb-5">Ribuan pilihan kontrakan terbaik dengan fasilitas lengkap dan harga terjangkau</p>
            </div>
        </div>
    </section>

    <!-- Properties Section -->
    <div class="container my-5">
        @if ($featuredProperties->count() > 0 && !request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']))
            <h2 class="section-title">Properti Unggulan</h2>
            <div class="row g-4 mb-5">
                @foreach ($featuredProperties as $property)
                    <div class="col-lg-4 col-md-6">
                        <div class="card property-card">
                            <div class="property-image"
                                style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                <div class="property-badge">{{ $property->type }}</div>
                                <div class="price-badge">Rp
                                    {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
                            </div>
                            <div class="property-info">
                                <h5 class="property-title">{{ $property->name }}</h5>
                                <div class="property-location">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    {{ $property->address }}, {{ $property->city }}
                                </div>

                                <div class="property-features">
                                    <span><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} Kamar</span>
                                    <span><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} Kamar Mandi</span>
                                    <span><i class="fas fa-ruler-combined me-1"></i>{{ $property->size }}m²</span>
                                </div>

                                @if ($property->amenities->count() > 0)
                                    <div class="amenities-list">
                                        @foreach ($property->amenities->take(3) as $amenity)
                                            <span class="amenity-tag">{{ $amenity->name }}</span>
                                        @endforeach
                                        @if ($property->amenities->count() > 3)
                                            <span class="amenity-tag">+{{ $property->amenities->count() - 3 }}
                                                lainnya</span>
                                        @endif
                                    </div>
                                @endif

                                @if ($property->reviews->count() > 0)
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stars me-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="fas fa-star{{ $i <= $property->reviews->avg('rating') ? '' : ' text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <span
                                            class="rating-badge">{{ number_format($property->reviews->avg('rating'), 1) }}
                                            ({{ $property->reviews->count() }} ulasan)
                                        </span>
                                    </div>
                                @endif

                                <div class="d-flex gap-2 mt-auto">
                                    <button class="btn btn-outline-warning flex-fill"
                                        onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-warning flex-fill"
                                            onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-warning flex-fill"
                                            onclick="loginFirst()">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- <h2 class="section-title">
            {{ request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']) ? 'Hasil Pencarian' : 'Semua Properti' }}
        </h2> --}}
{{-- 
        @if ($properties->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($properties as $property)
                    <div class="col-lg-4 col-md-6">
                        <div class="card property-card">
                            <div class="property-image"
                                style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                <div class="property-badge">{{ $property->type }}</div>
                                <div class="price-badge">Rp
                                    {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
                            </div>
                            <div class="property-info">
                                <h5 class="property-title">{{ $property->name }}</h5>
                                <div class="property-location">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    {{ $property->address }}, {{ $property->city }}
                                </div>

                                <div class="property-features">
                                    <span><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} Kamar</span>
                                    <span><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} Kamar
                                        Mandi</span>
                                    <span><i class="fas fa-ruler-combined me-1"></i>{{ $property->size }}m²</span>
                                </div>

                                @if ($property->amenities->count() > 0)
                                    <div class="amenities-list">
                                        @foreach ($property->amenities->take(3) as $amenity)
                                            <span class="amenity-tag">{{ $amenity->name }}</span>
                                        @endforeach
                                        @if ($property->amenities->count() > 3)
                                            <span class="amenity-tag">+{{ $property->amenities->count() - 3 }}
                                                lainnya</span>
                                        @endif
                                    </div>
                                @endif

                                @if ($property->reviews->count() > 0)
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stars me-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="fas fa-star{{ $i <= $property->reviews->avg('rating') ? '' : ' text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <span
                                            class="rating-badge">{{ number_format($property->reviews->avg('rating'), 1) }}
                                            ({{ $property->reviews->count() }} ulasan)
                                        </span>
                                    </div>
                                @endif

                                <div class="d-flex gap-2 mt-auto">
                                    <button class="btn btn-outline-warning flex-fill"
                                        onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-warning flex-fill"
                                            onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-warning flex-fill"
                                            onclick="loginFirst()">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div> --}}

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $properties->appends(request()->query())->links() }}
            </div>
        @else
            <div class="no-results">
                <i class="fas fa-search fa-3x mb-3" style="color: var(--primary-gold);"></i>
                <h4>Tidak ada properti yang ditemukan</h4>
                <p>Coba ubah kriteria pencarian Anda atau <a href="{{ route('home') }}">lihat semua properti</a></p>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            function loginFirst() {
                const modal = new bootstrap.Modal(document.getElementById('loginModal'));
                modal.show();
            }

            function showPropertyDetail(propertyId) {
                window.location.href = `/detail-properties/${propertyId}`;
            }

            function bookProperty(propertyId) {
                alert('Fitur booking akan segera hadir!');
            }
        </script>
    @endpush
</x-guest-layout>