<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrakan Bu Neneng</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #071658;
            --primary-gold: #ffb603;
            --light-blue: #0a1d6b;
            --light-gold: #ffd700;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header/Navigation */
        .navbar {
            background: rgba(7, 22, 88, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-gold) !important;
            text-shadow: 0 2px 10px rgba(255, 182, 3, 0.3);
        }

        .navbar-nav .nav-link {
            color: white !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            background: var(--primary-gold);
            color: var(--primary-blue) !important;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            margin-top: 76px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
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
            background: radial-gradient(circle at 30% 50%, rgba(255, 182, 3, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--primary-gold), var(--light-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                filter: drop-shadow(0 0 5px rgba(255, 182, 3, 0.5));
            }
            to {
                filter: drop-shadow(0 0 20px rgba(255, 182, 3, 0.8));
            }
        }

        .hero-section .lead {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto 2rem;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(45deg, var(--primary-gold), var(--light-gold));
            color: var(--primary-blue);
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(255, 182, 3, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 182, 3, 0.4);
            color: var(--primary-blue);
        }

        /* Search Card */
        .search-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 3;
            border: 2px solid rgba(255, 182, 3, 0.2);
        }

        .search-card .form-label {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .search-card .form-control,
        .search-card .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .search-card .form-control:focus,
        .search-card .form-select:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(255, 182, 3, 0.25);
        }

        .search-card .btn-primary {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            padding: 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .search-card .btn-primary:hover {
            background: var(--light-blue);
            transform: translateY(-2px);
        }

        /* Property Cards */
        .property-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .property-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .property-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--primary-blue);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .price-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--primary-gold);
            color: var(--primary-blue);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .property-info {
            padding: 1.5rem;
        }

        .property-title {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .property-location {
            color: #666;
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
            font-size: 0.9rem;
            color: #666;
        }

        .property-features i {
            color: var(--primary-blue);
        }

        .amenities-list {
            margin-bottom: 1rem;
        }

        .amenity-tag {
            display: inline-block;
            background: rgba(255, 182, 3, 0.1);
            color: var(--primary-blue);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin: 0.2rem 0.2rem 0.2rem 0;
            border: 1px solid rgba(255, 182, 3, 0.3);
        }

        .stars i {
            color: var(--primary-gold);
            font-size: 0.9rem;
        }

        .stars i.text-muted {
            color: #ddd !important;
        }

        .rating-badge {
            background: rgba(255, 182, 3, 0.1);
            color: var(--primary-blue);
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-outline-primary {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .btn-primary {
            background: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--primary-blue);
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--light-gold);
            border-color: var(--light-gold);
            color: var(--primary-blue);
            transform: translateY(-2px);
        }

        /* Section Titles */
        .section-title {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 2rem;
            font-size: 2.5rem;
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
            background: var(--primary-gold);
            border-radius: 2px;
        }

        /* Fasilitas Section */
        .fasilitas-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 5rem 0;
        }

        .section-header .badge {
            background-color: var(--primary-gold);
            color: var(--primary-blue);
            font-size: 1rem;
            padding: 0.75rem 1.5rem;
        }

        .section-header h2 {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .fasilitas-card {
            border: none;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .fasilitas-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .fasilitas-card i {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .fasilitas-card h5 {
            color: var(--primary-blue);
            font-weight: bold;
            margin-bottom: 1rem;
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }

        .no-results i {
            color: #d1d5db;
            margin-bottom: 1rem;
        }

        .no-results a {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .no-results a:hover {
            color: var(--primary-gold);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-section .lead {
                font-size: 1.1rem;
            }
            
            .search-card {
                margin: 1rem;
                padding: 1.5rem;
            }
            
            .property-features {
                font-size: 0.8rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        /* Animation untuk loading */
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scroll smooth behavior */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-home me-2"></i>Kontrakan Bu Neneng</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#properties">Properti</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fasilitas">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light px-3" href="#login" style="margin-left: 1rem;">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section fade-in">
        <div class="container">
            <div class="hero-content">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Kontrakan Bu Neneng</h1>
                <p class="lead mb-5">
                    Hunian nyaman, aman, dan terjangkau di lokasi strategis. 
                    Sudah berpengalaman melayani mahasiswa dan keluarga muda selama lebih dari 10 tahun.
                </p>
                <a href="#properties" class="cta-button">
                    <i class="fas fa-search me-2"></i>Cari Properti Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <div class="container">
        <div class="search-card fade-in">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Cari Properti</label>
                    <input type="text" class="form-control" placeholder="Nama atau alamat...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Tipe</label>
                    <select class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="kost">Kost</option>
                        <option value="kontrakan">Kontrakan</option>
                        <option value="apartemen">Apartemen</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kota</label>
                    <select class="form-select">
                        <option value="">Semua Kota</option>
                        <option value="bandung">Bandung</option>
                        <option value="jakarta">Jakarta</option>
                        <option value="surabaya">Surabaya</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Harga Min</label>
                    <input type="number" class="form-control" placeholder="500,000">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Harga Max</label>
                    <input type="number" class="form-control" placeholder="2,000,000">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Properties Section -->
    <div id="properties" class="container my-5">
        <h2 class="section-title">Properti Unggulan</h2>
        <div class="row g-4 mb-5">
            <!-- Property Card 1 -->
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1555636222-cae831e670b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                        <div class="property-badge">Kontrakan</div>
                        <div class="price-badge">Rp 1.500.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kontrakan Nyaman Dekat Kampus</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Sudirman No. 123, Bandung
                        </div>

                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>2 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>45m²</span>
                        </div>

                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">AC</span>
                            <span class="amenity-tag">Parkir Motor</span>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="stars me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="rating-badge">4.8 (12 ulasan)</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill" onclick="showDetail()">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill" onclick="bookNow()">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Card 2 -->
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                        <div class="property-badge">Kost</div>
                        <div class="price-badge">Rp 800.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kost Putra Strategis</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Dago Pojok No. 45, Bandung
                        </div>

                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>1 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>20m²</span>
                        </div>

                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">Laundry</span>
                            <span class="amenity-tag">Dapur Bersama</span>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="stars me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-muted"></i>
                            </div>
                            <span class="rating-badge">4.2 (8 ulasan)</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill" onclick="showDetail()">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill" onclick="bookNow()">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Card 3 -->
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80')">
                        <div class="property-badge">Kontrakan</div>
                        <div class="price-badge">Rp 2.200.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kontrakan Keluarga Modern</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Setiabudi No. 78, Bandung
                        </div>

                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>3 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>2 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>70m²</span>
                        </div>

                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">AC</span>
                            <span class="amenity-tag">Parkir Mobil</span>
                            <span class="amenity-tag">+2 lainnya</span>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="stars me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="rating-badge">4.9 (15 ulasan)</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill" onclick="showDetail()">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill" onclick="bookNow()">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="fasilitas-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="badge px-3 py-2 rounded-pill mb-3">
                    <i class="fas fa-star me-2"></i>Fasilitas Lengkap
                </div>
                <h2 class="display-6 fw-bold">Kenapa Pilih Kontrakan Bu Neneng?</h2>
                <p class="text-muted">Fasilitas lengkap dan pelayanan terbaik untuk kenyamanan Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-shield-alt fa-3x"></i>
                        <h5>Keamanan 24 Jam</h5>
                        <p class="text-muted">CCTV, pagar tinggi, dan sistem keamanan terjamin untuk kenyamanan Anda</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-wifi fa-3x"></i>
                        <h5>WiFi Gratis</h5>
                        <p class="text-muted">Internet cepat dan stabil untuk kebutuhan online dan streaming</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-motorcycle fa-3x"></i>
                        <h5>Area Parkir Luas</h5>
                        <p class="text-muted">Parkir motor dan mobil tersedia dengan aman dan terorganisir</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-tools fa-3x"></i>
                        <h5>Maintenance 24/7</h5>
                        <p class="text-muted">Tim maintenance siap membantu kapan saja jika ada kerusakan</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-water fa-3x"></i>
                        <h5>Air Bersih</h5>
                        <p class="text-muted">Suplai air bersih 24 jam dengan kualitas terjamin</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="fasilitas-card">
                        <i class="fas fa-heart fa-3x"></i>
                        <h5>Lingkungan Ramah</h5>
                        <p class="text-muted">Komunitas penghuni yang ramah dan saling mendukung</p>