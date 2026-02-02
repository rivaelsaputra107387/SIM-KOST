{{-- STRUKTUR YANG DIPERBAIKI --}}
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

    {{-- Custom CSS --}}
    @push('styles')
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            margin-top: 76px;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><polygon fill="rgba(255,255,255,0.1)" points="1000,100 1000,0 0,100"/></svg>') no-repeat;
            background-size: cover;
            opacity: 0.1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-section .lead {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto 2rem;
        }
        
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-top: -50px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #ffc107, #ff8c00);
            border-radius: 2px;
        }
        
        .property-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            background: white;
        }
        
        .property-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }
        
        .property-image {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
            background-color: #f8f9fa;
        }
        
        .property-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255,255,255,0.95);
            color: #667eea;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .price-badge {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(255,193,7,0.95);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(255,193,7,0.4);
        }
        
        .property-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: calc(100% - 220px);
        }
        
        .property-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.8rem;
            line-height: 1.3;
        }
        
        .property-location {
            color: #718096;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        
        .property-location i {
            color: #ffc107;
        }
        
        .property-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .property-features span {
            color: #4a5568;
            display: flex;
            align-items: center;
            background: #f7fafc;
            padding: 6px 12px;
            border-radius: 12px;
            font-weight: 500;
        }
        
        .property-features i {
            color: #667eea;
            margin-right: 6px;
        }
        
        .amenities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .amenity-tag {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .stars {
            color: #ffc107;
        }
        
        .stars .text-muted {
            color: #e2e8f0 !important;
        }
        
        .rating-badge {
            background: #f7fafc;
            color: #4a5568;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .btn-outline-warning {
            border: 2px solid #ffc107;
            color: #ffc107;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-warning:hover {
            background: #ffc107;
            border-color: #ffc107;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,193,7,0.3);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #ff8c00);
            border: none;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #ff8c00, #ffc107);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,193,7,0.4);
        }
        
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }
        
        .no-results h4 {
            color: #4a5568;
            margin-bottom: 1rem;
        }
        
        .no-results a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .no-results a:hover {
            color: #764ba2;
        }
        
        /* Form Styling */
        .form-label {
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-section .lead {
                font-size: 1.1rem;
            }
            
            .search-card {
                margin: 1rem;
                margin-top: -30px;
                padding: 1.5rem;
            }
            
            .property-features {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
        
        /* Loading Animation */
        .property-card {
            animation: fadeInUp 0.6s ease forwards;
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
        
        /* Stagger animation for cards */
        .property-card:nth-child(1) { animation-delay: 0.1s; }
        .property-card:nth-child(2) { animation-delay: 0.2s; }
        .property-card:nth-child(3) { animation-delay: 0.3s; }
        .property-card:nth-child(4) { animation-delay: 0.4s; }
        .property-card:nth-child(5) { animation-delay: 0.5s; }
        .property-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
    @endpush

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Temukan Kontrakan Impian Anda</h1>
                <p class="lead mb-5">Ribuan pilihan kontrakan terbaik dengan fasilitas lengkap dan harga terjangkau di seluruh Indonesia</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <div class="d-flex align-items-center text-white">
                        <i class="fas fa-home me-2"></i>
                        <span>1000+ Properti</span>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <i class="fas fa-star me-2"></i>
                        <span>Rating Terpercaya</span>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <i class="fas fa-shield-alt me-2"></i>
                        <span>Aman & Terjamin</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Card -->
    <div class="container">
        <div class="search-card">
            <h3 class="text-center mb-4" style="color: #2d3748; font-weight: 700;">
                <i class="fas fa-search me-2" style="color: #ffc107;"></i>
                Cari Properti Ideal Anda
            </h3>
            <form method="GET" action="{{ route('home') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-search me-1"></i>Cari Properti
                        </label>
                        <input type="text" class="form-control" name="search" placeholder="Nama atau alamat..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-building me-1"></i>Tipe
                        </label>
                        <select class="form-select" name="type">
                            <option value="">Semua Tipe</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt me-1"></i>Kota
                        </label>
                        <select class="form-select" name="city">
                            <option value="">Semua Kota</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-money-bill-wave me-1"></i>Harga Min
                        </label>
                        <input type="number" class="form-control" name="min_price" placeholder="0"
                            value="{{ request('min_price') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-money-bill-wave me-1"></i>Harga Max
                        </label>
                        <input type="number" class="form-control" name="max_price" placeholder="999999999"
                            value="{{ request('max_price') }}">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-warning w-100" style="color: white; font-weight: 600;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Properties Section -->
    <div class="container my-5">
        @if ($featuredProperties->count() > 0 && !request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']))
            <div class="mb-5">
                <h2 class="section-title">
                    <i class="fas fa-crown me-2" style="color: #ffc107;"></i>
                    Properti Unggulan
                </h2>
                <div class="row g-4">
                    @foreach ($featuredProperties as $property)
                        <div class="col-lg-4 col-md-6">
                            <div class="card property-card">
                                <div class="property-image"
                                    style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                    <div class="property-badge">{{ $property->type }}</div>
                                    <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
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
                                                <span class="amenity-tag">+{{ $property->amenities->count() - 3 }} lainnya</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($property->reviews->count() > 0)
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="stars me-2">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $property->reviews->avg('rating') ? '' : ' text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="rating-badge">
                                                {{ number_format($property->reviews->avg('rating'), 1) }}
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
                                            <button class="btn btn-warning flex-fill" style="color: white"
                                                onclick="bookProperty({{ $property->id }})">
                                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                            </button>
                                        @else
                                            <button class="btn btn-warning flex-fill" style="color: white"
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
            </div>
        @endif

        <div>
            <h2 class="section-title">
                <i class="fas fa-home me-2" style="color: #667eea;"></i>
                {{ request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']) ? 'Hasil Pencarian' : 'Semua Properti' }}
            </h2>

            @if ($properties->count() > 0)
                <div class="row g-4 mb-5">
                    @foreach ($properties as $property)
                        <div class="col-lg-4 col-md-6">
                            <div class="card property-card">
                                <div class="property-image"
                                    style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                    <div class="property-badge">{{ $property->type }}</div>
                                    <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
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
                                                <span class="amenity-tag">+{{ $property->amenities->count() - 3 }} lainnya</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($property->reviews->count() > 0)
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="stars me-2">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $property->reviews->avg('rating') ? '' : ' text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="rating-badge">
                                                {{ number_format($property->reviews->avg('rating'), 1) }}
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
                                            <button class="btn btn-warning flex-fill" style="color: white"
                                                onclick="bookProperty({{ $property->id }})">
                                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                            </button>
                                        @else
                                            <button class="btn btn-warning flex-fill" style="color: white"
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

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $properties->appends(request()->query())->links() }}
                </div>
            @else
                <div class="no-results">
                    <i class="fas fa-search fa-3x mb-3" style="color: #d1d5db;"></i>
                    <h4>Tidak ada properti yang ditemukan</h4>
                    <p>Coba ubah kriteria pencarian Anda atau <a href="{{ route('home') }}">lihat semua properti</a></p>
                </div>
            @endif
        </div>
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
                // Show loading state
                event.target.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
                event.target.disabled = true;
                
                // Simulate booking process
                setTimeout(() => {
                    alert('Fitur booking akan segera hadir!');
                    event.target.innerHTML = '<i class="fas fa-calendar-check me-2"></i>Book Sekarang';
                    event.target.disabled = false;
                }, 1000);
            }

            // Add smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // Add loading animation for property cards
            window.addEventListener('load', function() {
                const cards = document.querySelectorAll('.property-card');
                cards.forEach((card, index) => {
                    card.style.animationDelay = `${index * 0.1}s`;
                });
            });
        </script>
    @endpush
</x-guest-layout>