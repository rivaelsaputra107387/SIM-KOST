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
    <section id="home" class="hero-section"  style="background-color: #ffb603; color: #071658;">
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
    <section id="fasilitas" class="facilities-section" style="background-color: #ffb603; color: #071658;">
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
    <footer class="py-5" style="background: var(--primary-blue); color: rgb(0, 0, 0);">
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
</x-guest-layout>
