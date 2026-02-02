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

    
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-home me-2"></i>Kontrakan Bu Neneng</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#properties">Properti</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fasilitas">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item ms-2">
                        <button class="btn btn-gold" onclick="loginFirst()">Masuk</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="hero-content text-center animate-on-scroll">
                <h1 class="hero-title">Selamat Datang di<br>Kontrakan Bu Neneng</h1>
                <p class="hero-subtitle">Hunian nyaman, aman, dan terjangkau di lokasi strategis.<br>Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <button class="btn btn-gold btn-lg px-4">
                        <i class="fas fa-search me-2"></i>Cari Properti
                    </button>
                    <button class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Properties Section -->
    <section id="properties" class="py-5">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <div class="badge px-3 py-2 rounded-pill mb-3" style="background-color: #ffb603; color: #071658;">
                    <i class="fas fa-star me-2"></i>Properti Unggulan
                </div>
                <h2 class="section-title">Pilihan Terbaik Untuk Anda</h2>
                <p class="text-muted">Temukan hunian impian dengan fasilitas terlengkap</p>
            </div>

            <div class="row g-4">
                <!-- Property Card 1 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card property-card">
                        <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80')">
                            <div class="property-badge">Kamar Kost</div>
                            <div class="price-badge">Rp 1.200.000/bulan</div>
                        </div>
                        <div class="property-info">
                            <h5 class="property-title">Kamar Deluxe A1</h5>
                            <div class="property-location">
                                <i class="fas fa-map-marker-alt me-2"></i>Jl. Sudirman No. 123, Bandung
                            </div>
                            
                            <div class="property-features">
                                <span><i class="fas fa-bed me-1"></i>1 Kamar</span>
                                <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                                <span><i class="fas fa-ruler-combined me-1"></i>20m²</span>
                            </div>

                            <div class="amenities-list mb-3">
                                <span class="amenity-tag">AC</span>
                                <span class="amenity-tag">WiFi</span>
                                <span class="amenity-tag">Lemari</span>
                                <span class="amenity-tag">+3 lainnya</span>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="stars me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-badge">4.8 (15 ulasan)</span>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail(1)">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </button>
                                <button class="btn btn-primary flex-fill" onclick="bookProperty(1)">
                                    <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Property Card 2 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card property-card">
                        <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80')">
                            <div class="property-badge">Apartment</div>
                            <div class="price-badge">Rp 2.500.000/bulan</div>
                        </div>
                        <div class="property-info">
                            <h5 class="property-title">Studio Premium B2</h5>
                            <div class="property-location">
                                <i class="fas fa-map-marker-alt me-2"></i>Jl. Dago Raya No. 45, Bandung
                            </div>
                            
                            <div class="property-features">
                                <span><i class="fas fa-bed me-1"></i>1 Kamar</span>
                                <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                                <span><i class="fas fa-ruler-combined me-1"></i>35m²</span>
                            </div>

                            <div class="amenities-list mb-3">
                                <span class="amenity-tag">AC</span>
                                <span class="amenity-tag">Kitchen Set</span>
                                <span class="amenity-tag">Balkon</span>
                                <span class="amenity-tag">+4 lainnya</span>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="stars me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star text-muted"></i>
                                </div>
                                <span class="rating-badge">4.5 (23 ulasan)</span>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail(2)">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </button>
                                <button class="btn btn-primary flex-fill" onclick="bookProperty(2)">
                                    <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Property Card 3 -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card property-card">
                        <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80')">
                            <div class="property-badge">Rumah</div>
                            <div class="price-badge">Rp 4.000.000/bulan</div>
                        </div>
                        <div class="property-info">
                            <h5 class="property-title">Rumah Keluarga C3</h5>
                            <div class="property-location">
                                <i class="fas fa-map-marker-alt me-2"></i>Jl. Setiabudhi No. 78, Bandung
                            </div>
                            
                            <div class="property-features">
                                <span><i class="fas fa-bed me-1"></i>2 Kamar</span>
                                <span><i class="fas fa-bath me-1"></i>2 Kamar Mandi</span>
                                <span><i class="fas fa-ruler-combined me-1"></i>60m²</span>
                            </div>

                            <div class="amenities-list mb-3">
                                <span class="amenity-tag">Dapur</span>
                                <span class="amenity-tag">Teras</span>
                                <span class="amenity-tag">Parkir</span>
                                <span class="amenity-tag">+5 lainnya</span>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div class="stars me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-badge">5.0 (8 ulasan)</span>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail(3)">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </button>
                                <button class="btn btn-primary flex-fill" onclick="bookProperty(3)">
                                    <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="fasilitas" class="facilities-section">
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
                            <h5 class="facility-title">WiFi Gratis</h5>
                            <p class="text-muted">Internet cepat dan stabil untuk kebutuhan online, streaming, dan bekerja</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-motorcycle facility-icon"></i>
                            <h5 class="facility-title">Area Parkir Luas</h5>
                            <p class="text-muted">Parkir motor dan mobil tersedia dengan aman dan mudah diakses</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-tint facility-icon"></i>
                            <h5 class="facility-title">Air Bersih</h5>
                            <p class="text-muted">Pasokan air bersih 24 jam dengan tekanan yang stabil</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-bolt facility-icon"></i>
                            <h5 class="facility-title">Listrik Stabil</h5>
                            <p class="text-muted">Listrik PLN dengan daya mencukupi dan jarang mengalami pemadaman</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card facility-card text-center">
                        <div class="card-body">
                            <i class="fas fa-map-marker-alt facility-icon"></i>
                            <h5 class="facility-title">Lokasi Strategis</h5>
                            <p class="text-muted">Dekat dengan kampus, mall, rumah sakit, dan transportasi umum</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
