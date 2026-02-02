<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Palette Demo - Kontrakan Bu Neneng</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #071658;
            --primary-gold: #ffb603;
            --light-blue: #0a1d6b;
            --hover-gold: #e6a503;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .color-swatch {
            height: 100px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }

        .color-swatch:hover {
            transform: scale(1.05);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffb603" opacity="0.1"><polygon points="0,0 1000,0 1000,100 0,80"/></svg>') no-repeat bottom;
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .property-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(7, 22, 88, 0.15);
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
            background: var(--primary-gold);
            color: var(--primary-blue);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.85rem;
        }

        .price-badge {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(7, 22, 88, 0.9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .property-info {
            padding: 20px;
        }

        .property-title {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 10px;
        }

        .property-location {
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .property-features span {
            background: var(--bg-light);
            color: var(--text-dark);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85rem;
            margin-right: 8px;
            margin-bottom: 8px;
            display: inline-block;
        }

        .amenity-tag {
            background: var(--primary-gold);
            color: var(--primary-blue);
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--light-blue);
            border-color: var(--light-blue);
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .facility-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .facility-card:hover {
            transform: translateY(-5px);
        }

        .section-badge {
            background-color: var(--primary-gold);
            color: var(--primary-blue);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        .stars .fa-star {
            color: var(--primary-gold);
        }

        .stars .fa-star.text-muted {
            color: #ddd !important;
        }

        .rating-badge {
            background: var(--bg-light);
            color: var(--text-dark);
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <!-- Color Palette Section -->
    <div class="container my-5">
        <h2 class="text-center mb-5" style="color: var(--primary-blue);">Color Palette - Kontrakan Bu Neneng</h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="color-swatch" style="background-color: #071658;">
                    #071658
                    <br><small>Primary Blue</small>
                </div>
                <p class="text-center"><strong>Primary Blue</strong><br>Main brand color, headers, buttons</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="color-swatch" style="background-color: #ffb603;">
                    #ffb603
                    <br><small>Primary Gold</small>
                </div>
                <p class="text-center"><strong>Primary Gold</strong><br>Accent color, badges, highlights</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="color-swatch" style="background-color: #0a1d6b;">
                    #0a1d6b
                    <br><small>Light Blue</small>
                </div>
                <p class="text-center"><strong>Light Blue</strong><br>Gradient, hover states</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="color-swatch" style="background-color: #f8f9fa; color: #071658;">
                    #f8f9fa
                    <br><small>Background</small>
                </div>
                <p class="text-center"><strong>Light Background</strong><br>Section backgrounds</p>
            </div>
        </div>
    </div>

    <!-- Hero Section Demo -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Kontrakan Bu Neneng</h1>
                <p class="lead mb-5">Hunian nyaman, aman, dan terjangkau di lokasi strategis. Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.</p>
                <button class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-search me-2"></i>Cari Properti
                </button>
                <button class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone me-2"></i>Hubungi Kami
                </button>
            </div>
        </div>
    </section>

    <!-- Property Card Demo -->
    <div class="container my-5">
        <h2 class="text-center mb-5" style="color: var(--primary-blue);">Contoh Kartu Properti</h2>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=400&h=250&fit=crop');">
                        <div class="property-badge">Kos Putra</div>
                        <div class="price-badge">Rp 800.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kos Bu Neneng Blok A</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>Jl. Sudirman No. 123, Banjar
                        </div>

                        <div class="property-features mb-3">
                            <span><i class="fas fa-bed me-1"></i>1 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>12m²</span>
                        </div>

                        <div class="amenities-list mb-3">
                            <span class="amenity-tag">WiFi Gratis</span>
                            <span class="amenity-tag">AC</span>
                            <span class="amenity-tag">Parkir</span>
                            <span class="amenity-tag">+2 lainnya</span>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="stars me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-muted"></i>
                            </div>
                            <span class="rating-badge">4.2 (15 ulasan)</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill">
                                <i class="fas fa-calendar-check me-2"></i>Sewa Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Facilities Section Demo -->
    <section class="py-5" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge">
                    <i class="fas fa-star me-2"></i>Fasilitas Lengkap
                </div>
                <h2 class="display-6 fw-bold" style="color: var(--primary-blue);">Kenapa Pilih Kontrakan Bu Neneng?</h2>
                <p class="text-muted">Fasilitas lengkap dan pelayanan terbaik untuk kenyamanan Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card facility-card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-shield-alt fa-3x" style="color: var(--primary-gold);"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: var(--primary-blue);">Keamanan 24 Jam</h5>
                            <p class="text-muted">CCTV, pagar tinggi, dan sistem keamanan terjamin</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card facility-card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-wifi fa-3x" style="color: var(--primary-gold);"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: var(--primary-blue);">WiFi Gratis</h5>
                            <p class="text-muted">Internet cepat dan stabil untuk kebutuhan online</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card facility-card shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-motorcycle fa-3x" style="color: var(--primary-gold);"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: var(--primary-blue);">Area Parkir Luas</h5>
                            <p class="text-muted">Parkir motor dan mobil tersedia dengan aman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>