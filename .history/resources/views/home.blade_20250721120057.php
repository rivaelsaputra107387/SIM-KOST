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

    
  <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px; background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); color: white; padding: 80px 0;">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Kontrakan Bu Neneng</h1>
                <p class="lead mb-5">Hunian nyaman, aman, dan terjangkau di lokasi strategis. Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.</p>
            </div>
        </div>
    </section>

    <!-- Properties Section -->
    <div class="container my-5">
        @if ($featuredProperties->count() > 0)
            <h2 class="section-title mb-4">Properti Unggulan</h2>
            <div class="row g-4">
                @foreach ($featuredProperties as $property)
                    <div class="col-lg-4 col-md-6">
                        <div class="card property-card">
                            <div class="property-image" style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                <div class="property-badge">{{ $property->type }}</div>
                                <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
                            </div>
                            <div class="property-info p-3">
                                <h5 class="property-title">{{ $property->name }}</h5>
                                <div class="property-location mb-2">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    {{ $property->address }}, {{ $property->city }}
                                </div>
                                <div class="property-features mb-2">
                                    <span><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} Kamar</span>
                                    <span><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} KM</span>
                                    <span><i class="fas fa-ruler-combined me-1"></i>{{ $property->size }}m²</span>
                                </div>
                                @if ($property->amenities->count() > 0)
                                    <div class="amenities-list mb-2">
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
                                        <span class="rating-badge">{{ number_format($property->reviews->avg('rating'), 1) }} ({{ $property->reviews->count() }} ulasan)</span>
                                    </div>
                                @endif
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-primary flex-fill" onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-primary flex-fill" onclick="loginFirst()">
                                            <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning mt-5 text-center">
                Tidak ada properti unggulan yang tersedia saat ini.
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="py-5" style="background: var(--primary-blue); color: white;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Kontrakan Bu Neneng</h5>
                    <p class="mb-3">Penyedia hunian terpercaya dengan pengalaman lebih dari 10 tahun melayani mahasiswa dan keluarga muda.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <p><i class="fas fa-phone me-2" style="color: var(--accent-gold);"></i>+62 821-xxxx-xxxx</p>
                    <p><i class="fas fa-envelope me-2" style="color: var(--accent-gold);"></i>info@kontrakanbuneng.com</p>
                    <p><i class="fas fa-map-marker-alt me-2" style="color: var(--accent-gold);"></i>Jl. Contoh Alamat, Bandung</p>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Jam Operasional</h5>
                    <p>Senin - Jumat: 08:00 - 17:00</p>
                    <p>Sabtu: 08:00 - 14:00</p>
                    <p>Minggu: Tutup</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Kontrakan Bu Neneng. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @push('styles')
      <style>
        :root {
            --primary-blue: #071658;
            --accent-gold: #ffb603;
            --light-gray: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
        }

        /* Navigation */
        .navbar-custom {
            background: var(--primary-blue);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .nav-link {
            color: white !important;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent-gold) !important;
        }

        .btn-gold {
            background: var(--accent-gold);
            border: none;
            color: var(--primary-blue);
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            background: #e6a302;
            color: white;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0a1d6b 100%);
            color: white;
            padding: 100px 0;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffb603" opacity="0.1"><polygon points="0,0 1000,0 1000,100 0,80"/></svg>') no-repeat bottom;
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        /* Property Cards */
        .property-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .property-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .property-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--accent-gold);
            color: var(--primary-blue);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .price-badge {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: var(--primary-blue);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .property-info {
            padding: 1.5rem;
        }

        .property-title {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .property-location {
            color: #666;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .property-features {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .property-features span {
            background: var(--light-gray);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.9rem;
            color: var(--primary-blue);
        }

        .amenity-tag {
            background: var(--accent-gold);
            color: var(--primary-blue);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        .stars {
            color: var(--accent-gold);
        }

        .rating-badge {
            background: var(--light-gray);
            color: var(--primary-blue);
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        /* Buttons */
        .btn-outline-primary {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .btn-outline-primary:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .btn-primary {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .btn-primary:hover {
            background: #0a1d6b;
            border-color: #0a1d6b;
        }

        /* Facilities Section */
        .facilities-section {
            background: var(--light-gray);
            padding: 80px 0;
        }

        .section-header .badge {
            background: var(--accent-gold) !important;
            color: var(--primary-blue) !important;
            font-size: 1rem;
            padding: 0.75rem 1.5rem !important;
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .facility-card {
            border: none;
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
            background: white;
        }

        .facility-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .facility-icon {
            color: var(--accent-gold);
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .facility-title {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .property-features {
                justify-content: center;
            }
        }

        /* Animation */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
    </style> 
    @endpush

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
