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

        /* Hero Section with Enhanced Design */
        .hero-section {
            background: linear-gradient(135deg, #0a1b5e 0%, #1e3a8a 50%, #3b5998 100%);
            color: white;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
            margin-top: 76px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 182, 3, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 182, 3, 0.1) 0%, transparent 50%);
            animation: pulse 8s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInUp 1s ease-out;
        }

        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #ffb603 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 20px rgba(255, 182, 3, 0.3);
            letter-spacing: -2px;
        }

        .hero-content .lead {
            font-size: 1.4rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto 2rem;
            line-height: 1.8;
            font-weight: 300;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 4rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-gold);
            display: block;
            line-height: 1;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        /* Floating Animation for Hero Elements */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating-icon {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-icon-1 {
            top: 10%;
            left: 10%;
            font-size: 80px;
            animation-delay: 0s;
        }

        .floating-icon-2 {
            top: 60%;
            right: 15%;
            font-size: 60px;
            animation-delay: 2s;
        }

        .floating-icon-3 {
            bottom: 20%;
            left: 15%;
            font-size: 70px;
            animation-delay: 4s;
        }

        /* Enhanced Section Title */
        .section-title {
            color: var(--primary-navy);
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 1rem;
            text-align: center;
            position: relative;
            letter-spacing: -1px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-gold), var(--gold-hover));
            border-radius: 3px;
        }

        /* Enhanced Property Cards */
        .property-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            background: white;
            animation: fadeInUp 0.6s ease-out;
        }

        .property-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 50px rgba(7, 22, 88, 0.15);
        }

        .property-image {
            height: 280px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .property-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .property-card:hover .property-image::before {
            opacity: 1;
        }

        .property-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(7, 22, 88, 0.3) 0%, rgba(255, 182, 3, 0.3) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .property-card:hover .property-image::after {
            opacity: 1;
        }

        /* Enhanced Badges */
        .property-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, var(--primary-navy), var(--navy-light));
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(7, 22, 88, 0.4);
            z-index: 2;
        }

        .price-badge {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--primary-gold), var(--gold-hover));
            color: var(--primary-navy);
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 6px 20px rgba(255, 182, 3, 0.5);
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .rating-badge {
            background: linear-gradient(135deg, #fff9e6, #fffbf0);
            color: var(--text-dark);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 2px solid var(--primary-gold);
        }

        .amenity-tag {
            background: linear-gradient(135deg, #fff9e6, #ffedd5);
            color: var(--primary-navy);
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--primary-gold);
            transition: all 0.3s ease;
        }

        .amenity-tag:hover {
            background: var(--primary-gold);
            transform: scale(1.05);
        }

        /* Property Card Content */
        .property-info {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .property-title {
            color: var(--primary-navy);
            font-weight: 800;
            margin-bottom: 1rem;
            font-size: 1.4rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .property-location {
            color: var(--text-muted);
            margin-bottom: 1.2rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
        }

        .property-location i {
            color: var(--primary-gold);
            font-size: 1.1rem;
            margin-right: 8px;
        }

        .property-features {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 1.2rem;
            flex-wrap: wrap;
        }

        .property-features span {
            color: var(--text-dark);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-light);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .property-features span:hover {
            background: var(--primary-gold);
            color: white;
            transform: translateY(-2px);
        }

        .property-features i {
            color: var(--primary-gold);
            margin-right: 6px;
            font-size: 1rem;
        }

        .property-features span:hover i {
            color: white;
        }

        .amenities-list {
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        /* Enhanced Stars Rating */
        .stars i {
            color: var(--primary-gold);
            font-size: 1rem;
            margin-right: 2px;
        }

        .stars i.text-muted {
            color: #e5e7eb !important;
        }

        /* Enhanced Buttons */
        .btn-outline-warning {
            border-color: var(--primary-gold);
            color: var(--primary-gold);
            font-weight: 700;
            border-width: 2px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 12px 24px;
            border-radius: 12px;
        }

        .btn-outline-warning:hover {
            background-color: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--primary-navy) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 182, 3, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--primary-gold), var(--gold-hover));
            border: none;
            color: var(--primary-navy) !important;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 12px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(255, 182, 3, 0.3);
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, var(--gold-hover), #cc9002);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 182, 3, 0.5);
        }

        /* No Results Enhanced */
        .no-results {
            text-align: center;
            padding: 6rem 2rem;
            color: var(--text-muted);
            animation: fadeIn 0.6s ease-out;
        }

        .no-results i {
            color: var(--primary-gold);
            margin-bottom: 2rem;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .no-results h4 {
            color: var(--primary-navy);
            margin-bottom: 1rem;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .no-results a {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .no-results a:hover {
            color: var(--gold-hover);
            text-decoration: underline;
        }

        /* Enhanced Pagination */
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

        .pagination .page-link {
            border-radius: 10px;
            margin: 0 4px;
            font-weight: 600;
            padding: 10px 16px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Stagger animation for cards */
        .property-card:nth-child(1) { animation-delay: 0.1s; }
        .property-card:nth-child(2) { animation-delay: 0.2s; }
        .property-card:nth-child(3) { animation-delay: 0.3s; }
        .property-card:nth-child(4) { animation-delay: 0.4s; }
        .property-card:nth-child(5) { animation-delay: 0.5s; }
        .property-card:nth-child(6) { animation-delay: 0.6s; }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 3.5rem;
            }
            
            .hero-stats {
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0 60px;
            }

            .hero-content h1 {
                font-size: 2.8rem;
            }
            
            .hero-content .lead {
                font-size: 1.1rem;
            }
            
            .stat-number {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }

            .property-features {
                font-size: 0.85rem;
            }

            .property-image {
                height: 220px;
            }
        }
    </style>

    {{-- Hero Section --}}
    <section class="hero-section">
        <!-- Floating Icons -->
        <i class="fas fa-home floating-icon floating-icon-1"></i>
        <i class="fas fa-key floating-icon floating-icon-2"></i>
        <i class="fas fa-building floating-icon floating-icon-3"></i>

        <div class="container">
            <div class="hero-content">
                <h1 class="display-3 fw-bold mb-4">Kontrakan</h1>
                <p class="lead mb-5">
                    Hunian nyaman, aman, dan terjangkau di lokasi strategis<br>
                    Berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun
                </p>

                <!-- Hero Stats -->
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Tahun Pengalaman</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Penghuni Puas</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Properti Tersedia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Properties Section --}}
    <div class="container my-5 py-4">
        {{-- Section Title --}}
        <h2 class="section-title">
            {{ request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']) ? 'Hasil Pencarian' : 'Properti Pilihan' }}
        </h2>
        <p class="section-subtitle">
            Temukan hunian impian Anda dengan fasilitas terbaik dan lokasi strategis
        </p>

        {{-- Properties Grid --}}
        @if ($properties->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($properties as $property)
                    <div class="col-lg-4 col-md-6">
                        <div class="card property-card">
                            {{-- Property Image --}}
                            <div class="property-image"
                                style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x280?text=No+Image' }}')">
                                <div class="property-badge">{{ $property->type }}</div>
                                <div class="price-badge">
                                    Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bln
                                </div>
                            </div>

                            {{-- Property Info --}}
                            <div class="property-info">
                                <h5 class="property-title">{{ $property->name }}</h5>
                                
                                <div class="property-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $property->address }}, {{ $property->city }}
                                </div>

                                {{-- Property Features --}}
                                <div class="property-features">
                                    <span>
                                        <i class="fas fa-bed"></i>{{ $property->bedrooms }} Kamar
                                    </span>
                                    <span>
                                        <i class="fas fa-bath"></i>{{ $property->bathrooms }} KM
                                    </span>
                                    <span>
                                        <i class="fas fa-ruler-combined"></i>{{ $property->size }}m²
                                    </span>
                                </div>

                                {{-- Amenities --}}
                                @if ($property->amenities->count() > 0)
                                    <div class="amenities-list">
                                        @foreach ($property->amenities->take(3) as $amenity)
                                            <span class="amenity-tag">{{ $amenity->name }}</span>
                                        @endforeach
                                        @if ($property->amenities->count() > 3)
                                            <span class="amenity-tag">
                                                +{{ $property->amenities->count() - 3 }} lainnya
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Reviews --}}
                                @if ($property->reviews->count() > 0)
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="stars me-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $property->reviews->avg('rating') ? '' : ' text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="rating-badge">
                                            {{ number_format($property->reviews->avg('rating'), 1) }}
                                            ({{ $property->reviews->count() }})
                                        </span>
                                    </div>
                                @endif

                                {{-- Action Buttons --}}
                                <div class="d-flex gap-2 mt-auto">
                                    <button class="btn btn-outline-warning flex-fill"
                                            onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-warning flex-fill"
                                                onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Book
                                        </button>
                                    @else
                                        <button class="btn btn-warning flex-fill" onclick="loginFirst()">
                                            <i class="fas fa-calendar-check me-2"></i>Book
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center">
                {{ $properties->appends(request()->query())->links() }}
            </div>
        @else
            {{-- No Results --}}
            <div class="no-results">
                <i class="fas fa-search fa-4x"></i>
                <h4>Tidak ada properti yang ditemukan</h4>
                <p>Coba ubah kriteria pencarian Anda atau <a href="{{ route('home') }}">lihat semua properti</a></p>
            </div>
        @endif
    </div>

    {{-- Scripts --}}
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