<x-guest-layout>
    {{-- Redirect if already logged in --}}
    @auth
        @if (in_array(auth()->user()->role, [\App\Models\User::ROLES['Admin']]))
            <script>window.location.href = "{{ route('admin.dashboard') }}";</script>
        @endif
        @if (in_array(auth()->user()->role, [\App\Models\User::ROLES['User']]))
            <script>window.location.href = "{{ route('user.dashboard') }}";</script>
        @endif
    @endauth

    {{-- Hero Section --}}
    <section id="home" class="hero-section" style="background-color: #ffb603; color: #071658;">
        <div class="container">
            <div class="hero-content text-center animate-on-scroll">
                <h1 class="hero-title">Selamat Datang di<br>Kontrakan Bu Neneng</h1>
                <p class="hero-subtitle">
                    Hunian nyaman, aman, dan terjangkau di lokasi strategis.<br>
                    Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="#properties" class="btn btn-gold btn-lg px-4">
                        <i class="fas fa-search me-2"></i>Cari Properti
                    </a>
                    <a href="#kontak" class="btn btn-outline-dark btn-lg px-4">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter Section --}}
    <section class="py-4" style="background-color: #f8f9fa;">
        <div class="container">
            <form method="GET" action="{{ route('home') }}" class="row g-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="search" placeholder="Cari properti..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="city" class="form-select">
                        <option value="">Semua Kota</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="min_price" placeholder="Harga Min" value="{{ request('min_price') }}">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="max_price" placeholder="Harga Max" value="{{ request('max_price') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Featured Properties Section --}}
    @if($featuredProperties->count() > 0)
    <section id="featured" class="py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <div class="badge px-3 py-2 rounded-pill mb-3" style="background-color: #ffb603; color: #071658;">
                    <i class="fas fa-star me-2"></i>Properti Unggulan
                </div>
                <h2 class="section-title">Pilihan Terbaik Untuk Anda</h2>
                <p class="text-muted">Temukan hunian impian dengan fasilitas terlengkap</p>
            </div>

            <div class="row g-4">
                @foreach($featuredProperties as $property)
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card property-card">
                        <div class="property-image" style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80' }}')">
                            <div class="property-badge">{{ ucfirst($property->type) }}</div>
                            <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
                        </div>
                        <div class="property-info">
                            <h5 class="property-title">{{ $property->name }}</h5>
                            <div class="property-location">
                                <i class="fas fa-map-marker-alt me-2"></i>{{ $property->address }}, {{ $property->city }}
                            </div>
                            <div class="property-features">
                                <span><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} Kamar</span>
                                <span><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} Kamar Mandi</span>
                                <span><i class="fas fa-ruler-combined me-1"></i>{{ $property->size }}m²</span>
                            </div>
                            <div class="amenities-list mb-3">
                                @if($property->has_ac)
                                    <span class="amenity-tag">AC</span>
                                @endif
                                @if($property->has_wifi)
                                    <span class="amenity-tag">WiFi</span>
                                @endif
                                @if($property->is_furnished)
                                    <span class="amenity-tag">Furnished</span>
                                @endif
                                @if($property->has_parking)
                                    <span class="amenity-tag">Parkir</span>
                                @endif
                                @if($property->amenities->count() > 0)
                                    @foreach($property->amenities->take(2) as $amenity)
                                        <span class="amenity-tag">{{ $amenity->name }}</span>
                                    @endforeach
                                    @if($property->amenities->count() > 2)
                                        <span class="amenity-tag">+{{ $property->amenities->count() - 2 }} lainnya</span>
                                    @endif
                                @endif
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="stars me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($property->average_rating ?? 0))
                                            <i class="fas fa-star"></i>
                                        @elseif($i <= ceil($property->average_rating ?? 0))
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="rating-badge">
                                    {{ number_format($property->average_rating ?? 0, 1) }} 
                                    ({{ $property->reviews_count ?? 0 }} ulasan)
                                </span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail({{ $property->id }})">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </button>
                                <button class="btn btn-primary flex-fill" onclick="loginFirst()">
                                    <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- All Properties Section --}}
    <section id="properties" class="py-5">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <h2 class="section-title">Semua Properti</h2>
                <p class="text-muted">Jelajahi semua pilihan hunian yang tersedia</p>
            </div>

            @if($properties->count() > 0)
                <div class="row g-4">
                    @foreach($properties as $property)
                    <div class="col-lg-4 col-md-6 animate-on-scroll">
                        <div class="card property-card">
                            <div class="property-image" style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80' }}')">
                                <div class="property-badge">{{ ucfirst($property->type) }}</div>
                                <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
                                @if($property->status !== 'available')
                                    <div class="status-badge bg-danger">{{ ucfirst($property->status) }}</div>
                                @endif
                            </div>
                            <div class="property-info">
                                <h5 class="property-title">{{ $property->name }}</h5>
                                <div class="property-location">
                                    <i class="fas fa-map-marker-alt me-2"></i>{{ $property->address }}, {{ $property->city }}
                                </div>
                                <div class="property-features">
                                    <span><i class="fas fa-bed me-1"></i>{{ $property->bedrooms }} Kamar</span>
                                    <span><i class="fas fa-bath me-1"></i>{{ $property->bathrooms }} Kamar Mandi</span>
                                    <span><i class="fas fa-ruler-combined me-1"></i>{{ $property->size }}m²</span>
                                </div>
                                
                                @if($property->description)
                                <p class="property-description">{{ Str::limit($property->description, 100) }}</p>
                                @endif

                                <div class="amenities-list mb-3">
                                    @if($property->has_ac)
                                        <span class="amenity-tag">AC</span>
                                    @endif
                                    @if($property->has_wifi)
                                        <span class="amenity-tag">WiFi</span>
                                    @endif
                                    @if($property->is_furnished)
                                        <span class="amenity-tag">Furnished</span>
                                    @endif
                                    @if($property->has_parking)
                                        <span class="amenity-tag">Parkir</span>
                                    @endif
                                    @if($property->has_water_heater)
                                        <span class="amenity-tag">Water Heater</span>
                                    @endif
                                    @if($property->amenities->count() > 0)
                                        @foreach($property->amenities->take(2) as $amenity)
                                            <span class="amenity-tag">{{ $amenity->name }}</span>
                                        @endforeach
                                        @if($property->amenities->count() > 2)
                                            <span class="amenity-tag">+{{ $property->amenities->count() - 2 }} lainnya</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="stars me-2">
                                        @php
                                            $avgRating = $property->reviews->avg('rating') ?? 0;
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($avgRating))
                                                <i class="fas fa-star"></i>
                                            @elseif($i <= ceil($avgRating))
                                                <i class="fas fa-star-half-alt"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="rating-badge">
                                        {{ number_format($avgRating, 1) }} 
                                        ({{ $property->reviews->count() }} ulasan)
                                    </span>
                                </div>

                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail({{ $property->id }})">
                                        <i class="fas fa-eye me-2"></i>Detail
                                    </button>
                                    @if($property->status === 'available')
                                        <button class="btn btn-primary flex-fill" onclick="loginFirst()">
                                            <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                        </button>
                                    @else
                                        <button class="btn btn-secondary flex-fill" disabled>
                                            <i class="fas fa-ban me-2"></i>Tidak Tersedia
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $properties->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada properti yang ditemukan</h5>
                    <p class="text-muted">Coba ubah filter pencarian Anda</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-refresh me-2"></i>Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Fasilitas Section --}}
    <section id="fasilitas" class="facilities-section" style="background-color: #ffffff; color: #585407;">
        <div class="container">
            <div class="section-header text-center mb-5 animate-on-scroll">
                <div class="badge px-3 py-2 rounded-pill mb-3">
                    <i class="fas fa-star me-2"></i>Fasilitas Lengkap
                </div>
                <h2 class="section-title">Kenapa Pilih Kontrakan Bu Neneng?</h2>
                <p class="text-muted">Fasilitas lengkap dan pelayanan terbaik untuk kenyamanan Anda</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-shield-alt facility-icon"></i>
                            <h5 class="facility-title">Keamanan 24 Jam</h5>
                            <p class="text-muted">CCTV, pagar tinggi, dan sistem keamanan terjamin untuk melindungi penghuni</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-wifi facility-icon"></i>
                            <h5 class="facility-title">Internet Cepat</h5>
                            <p class="text-muted">WiFi berkecepatan tinggi tersedia di seluruh area untuk kebutuhan kerja dan belajar</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-car facility-icon"></i>
                            <h5 class="facility-title">Area Parkir</h5>
                            <p class="text-muted">Tempat parkir yang aman dan luas untuk kendaraan roda dua dan empat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-5" style="background-color: #ffb603; color: #071658;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Kontrakan Bu Neneng</h5>
                    <p>Penyedia hunian terpercaya dengan pengalaman lebih dari 10 tahun.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <p><i class="fas fa-phone me-2 text-warning"></i>+62 821-xxxx-xxxx</p>
                    <p><i class="fas fa-envelope me-2 text-warning"></i>info@kontrakanbuneng.com</p>
                    <p><i class="fas fa-map-marker-alt me-2 text-warning"></i>Jl. Contoh Alamat, Bandung</p>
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

    @push('scripts')
        <script>
            function loginFirst() {
                alert('Silakan login terlebih dahulu untuk melanjutkan.');
            }

            function showPropertyDetail(id) {
                window.location.href = `/detail-properties/${id}`;
            }

            window.addEventListener('scroll', () => {
                document.querySelectorAll('.animate-on-scroll').forEach(el => {
                    if (el.getBoundingClientRect().top < window.innerHeight - 100) {
                        el.classList.add('animated');
                    }
                });
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .property-description {
                font-size: 0.9rem;
                color: #6c757d;
                margin-bottom: 1rem;
            }
            
            .status-badge {
                position: absolute;
                top: 10px;
                left: 10px;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.8rem;
                font-weight: bold;
                color: white;
            }
            
            .property-card {
                transition: transform 0.2s;
                border: none;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            
            .property-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            }
            
            .property-image {
                height: 200px;
                background-size: cover;
                background-position: center;
                position: relative;
                border-radius: 8px 8px 0 0;
            }
            
            .property-badge, .price-badge {
                position: absolute;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.8rem;
                font-weight: bold;
            }
            
            .property-badge {
                top: 10px;
                right: 10px;
                background-color: #ffb603;
                color: #071658;
            }
            
            .price-badge {
                bottom: 10px;
                right: 10px;
                background-color: rgba(0,0,0,0.7);
                color: white;
            }
            
            .amenity-tag {
                display: inline-block;
                background-color: #f8f9fa;
                color: #495057;
                padding: 2px 8px;
                border-radius: 12px;
                font-size: 0.8rem;
                margin: 2px;
                border: 1px solid #dee2e6;
            }
            
            .facility-icon {
                font-size: 3rem;
                color: #ffb603;
                margin-bottom: 1rem;
            }
            
            .stars i {
                color: #ffc107;
                font-size: 0.9rem;
            }
            
            .rating-badge {
                font-size: 0.85rem;
                color: #6c757d;
            }
        </style>
    @endpush
</x-guest-layout>