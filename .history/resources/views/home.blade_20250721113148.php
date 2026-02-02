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

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px; background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); color: white; padding: 80px 0;">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Kontrakan Bu Neneng</h1>
                <p class="lead mb-5">Hunian nyaman, aman, dan terjangkau di lokasi strategis. 
                            Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.</p>
            </div>
        </div>
    </section>


    <!-- Search Card -->
    {{-- <div class="container">
        <div class="search-card">
            <form method="GET" action="{{ route('home') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Cari Properti</label>
                        <input type="text" class="form-control" name="search" placeholder="Nama atau alamat..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Tipe</label>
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
                        <label class="form-label fw-semibold">Kota</label>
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
                        <label class="form-label fw-semibold">Harga Min</label>
                        <input type="number" class="form-control" name="min_price" placeholder="0"
                            value="{{ request('min_price') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Harga Max</label>
                        <input type="number" class="form-control" name="max_price" placeholder="999999999"
                            value="{{ request('max_price') }}">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}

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

                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary flex-fill"
                                        onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-primary flex-fill"
                                            onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-primary flex-fill" onclick="loginFirst()">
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

        <h2 class="section-title">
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

                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary flex-fill"
                                        onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @auth
                                        <button class="btn btn-primary flex-fill"
                                            onclick="bookProperty({{ $property->id }})">
                                            <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-primary flex-fill" onclick="loginFirst()">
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

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px; background: linear-gradient(135deg, #071658 0%, #0a1d6b 100%); color: white; padding: 80px 0;">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Kontrakan Bu Neneng</h1>
                <p class="lead mb-5">Hunian nyaman, aman, dan terjangkau di lokasi strategis. 
                            Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.</p>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="badge px-3 py-2 rounded-pill mb-3" style="background-color: #ffb603; color: #071658;">
                    <i class="fas fa-star me-2"></i>Fasilitas Lengkap
                </div>
                <h2 class="display-6 fw-bold" style="color: #071658;">Kenapa Pilih Kontrakan Bu Neneng?</h2>
                <p class="text-muted">Fasilitas lengkap dan pelayanan terbaik untuk kenyamanan Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm text-center h-100" style="transition: transform 0.3s ease; border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-shield-alt fa-3x" style="color: #ffb603;"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #071658;">Keamanan 24 Jam</h5>
                            <p class="text-muted">CCTV, pagar tinggi, dan sistem keamanan terjamin</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm text-center h-100" style="transition: transform 0.3s ease; border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-wifi fa-3x" style="color: #ffb603;"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #071658;">WiFi Gratis</h5>
                            <p class="text-muted">Internet cepat dan stabil untuk kebutuhan online</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm text-center h-100" style="transition: transform 0.3s ease; border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-motorcycle fa-3x" style="color: #ffb603;"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #071658;">Area Parkir Luas</h5>
                            <p class="text-muted">Parkir motor dan mobil tersedia dengan aman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .card:hover {
                transform: translateY(-5px);
            }
            
            .hero-section {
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
        </style>
    @endpush
    
    @push('scripts')
        <script>
            function loginFirst() {
                const modal = new bootstrap.Modal(document.getElementById('loginModal'));
                modal.show();
            }

            function showPropertyDetail(propertyId) {
                // Redirect to property detail page or show modal
                window.location.href = `/detail-properties/${propertyId}`;
                // alert('Fitur detail properti akan segera hadir!');
            }

            function bookProperty(propertyId) {
                // Redirect to booking page
                // window.location.href = `/properties/${propertyId}/book`;
                alert('Fitur booking akan segera hadir!');
            }
        </script>
    @endpush
</x-guest-layout>
