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
    <section id="home" class="hero-section">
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
                    <a href="#kontak" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Properti Section --}}
    <section id="properties" class="py-5">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <div class="badge px-3 py-2 rounded-pill mb-3" style="background-color: #ffb603; color: #071658;">
                    <i class="fas fa-star me-2"></i>Properti Unggulan
                </div>
                <h2 class="section-title">Pilihan Terbaik Untuk Anda</h2>
                <p class="text-muted">Temukan hunian impian dengan fasilitas terlengkap</p>
            </div>

            {{-- Ganti ini dengan loop dynamic seperti @foreach ($properties as $property) --}}
            <div class="row g-4">
                {{-- Contoh 1 properti --}}
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card property-card">
                        <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80')">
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
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                                <span class="rating-badge">4.8 (15 ulasan)</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill" onclick="showPropertyDetail(1)">
                                    <i class="fas fa-eye me-2"></i>Detail
                                </button>
                                <button class="btn btn-primary flex-fill" onclick="loginFirst()">
                                    <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Akhir dari contoh --}}
            </div>
        </div>
    </section>

    {{-- Fasilitas Section --}}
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
                {{-- Tambahkan lebih banyak fasilitas di sini --}}
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-5" style="background: var(--primary-blue); color: white;">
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
        alert('Silakan login terlebih dahulu untuk melanjutkan.');
    }

    function showPropertyDetail(propertyId) {
        alert(`Menampilkan detail properti ID: ${propertyId}`);
    }

    function bookProperty(propertyId) {
        alert(`Booking properti ID: ${propertyId} akan segera tersedia!`);
    }

    // Smooth scroll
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
</script>
@endpush

</x-guest-layout>
