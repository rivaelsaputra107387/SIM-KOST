<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrakan Impian - Homepage</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #071658;
            --secondary-color: #ffb603;
            --primary-light: #0f2463;
            --secondary-light: #ffc633;
            --text-dark: #2d3748;
            --text-light: #718096;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: #f8fafc;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            min-height: 80vh;
            display: flex;
            align-items: center;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,182,3,0.1)" points="0,1000 1000,800 1000,1000"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, #ffffff, var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-cta {
            background: var(--secondary-color);
            color: var(--primary-color);
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(255, 182, 3, 0.3);
        }

        .hero-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(255, 182, 3, 0.4);
            background: var(--secondary-light);
        }

        /* Search Card */
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-top: -60px;
            margin-bottom: 4rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            position: relative;
            z-index: 3;
        }

        .search-card .form-label {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .search-card .form-control,
        .search-card .form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .search-card .form-control:focus,
        .search-card .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(255, 182, 3, 0.1);
        }

        .btn-search {
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 12px;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        /* Section Titles */
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary-color);
            border-radius: 2px;
        }

        /* Property Cards */
        .property-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .property-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');
        }

        .property-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-color);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .price-badge {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: var(--secondary-color);
            color: var(--primary-color);
            padding: 8px 15px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .property-info {
            padding: 1.5rem;
        }

        .property-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .property-location {
            color: var(--text-light);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .property-location i {
            color: var(--secondary-color);
        }

        .property-features {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .property-features span {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        .property-features i {
            color: var(--secondary-color);
        }

        .amenities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 1rem;
        }

        .amenity-tag {
            background: linear-gradient(45deg, var(--secondary-color), var(--secondary-light));
            color: var(--primary-color);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stars i {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }

        .stars i.text-muted {
            color: #cbd5e0 !important;
        }

        .rating-badge {
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--secondary-color);
            border: 2px solid var(--secondary-color);
            color: var(--primary-color);
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--secondary-light);
            border-color: var(--secondary-light);
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }

        .no-results h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .no-results a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .no-results a:hover {
            text-decoration: underline;
        }

        /* Pagination */
        .pagination .page-link {
            border: none;
            color: var(--primary-color);
            padding: 10px 15px;
            margin: 0 3px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: var(--secondary-color);
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary-color);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .search-card {
                margin-top: -40px;
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        /* Animation */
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

        .property-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .property-card:nth-child(1) { animation-delay: 0.1s; }
        .property-card:nth-child(2) { animation-delay: 0.2s; }
        .property-card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="hero-title">Temukan Kontrakan Impian Anda</h1>
                <p class="hero-subtitle">Ribuan pilihan kontrakan terbaik dengan fasilitas lengkap dan harga terjangkau di seluruh Indonesia</p>
                <button class="hero-cta">
                    <i class="fas fa-search me-2"></i>Mulai Pencarian
                </button>
            </div>
        </div>
    </section>

    <!-- Search Card -->
    <div class="container">
        <div class="search-card">
            <form>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cari Properti</label>
                        <input type="text" class="form-control" placeholder="Nama atau alamat...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tipe</label>
                        <select class="form-select">
                            <option>Semua Tipe</option>
                            <option>Kos</option>
                            <option>Kontrakan</option>
                            <option>Apartemen</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kota</label>
                        <select class="form-select">
                            <option>Semua Kota</option>
                            <option>Jakarta</option>
                            <option>Bandung</option>
                            <option>Surabaya</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga Min</label>
                        <input type="number" class="form-control" placeholder="500.000">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga Max</label>
                        <input type="number" class="form-control" placeholder="5.000.000">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-search w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Properties Section -->
    <div class="container my-5">
        <h2 class="section-title">Properti Unggulan</h2>
        <div class="row g-4 mb-5">
            <!-- Property Card 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="property-badge">Kontrakan</div>
                        <div class="price-badge">Rp 2.500.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kontrakan Modern Bandung</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Cihampelas No. 123, Bandung
                        </div>
                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>2 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>45m²</span>
                        </div>
                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">AC</span>
                            <span class="amenity-tag">Parkir</span>
                            <span class="amenity-tag">+3 lainnya</span>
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
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Card 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="property-badge">Kos</div>
                        <div class="price-badge">Rp 1.200.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kos Nyaman Jakarta Selatan</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Kemang Raya, Jakarta Selatan
                        </div>
                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>1 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>20m²</span>
                        </div>
                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">Laundry</span>
                            <span class="amenity-tag">Dapur</span>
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
                            <span class="rating-badge">4.8 (32 ulasan)</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Card 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="property-badge">Apartemen</div>
                        <div class="price-badge">Rp 4.500.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Apartemen Mewah Surabaya</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Tunjungan Plaza, Surabaya
                        </div>
                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>3 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>2 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>78m²</span>
                        </div>
                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">AC</span>
                            <span class="amenity-tag">Kolam Renang</span>
                            <span class="amenity-tag">+5 lainnya</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="stars me-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-muted"></i>
                            </div>
                            <span class="rating-badge">4.5 (28 ulasan)</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Properties Section -->
        <h2 class="section-title">Semua Properti</h2>
        <div class="row g-4 mb-5">
            <!-- More property cards would go here -->
            <div class="col-lg-4 col-md-6">
                <div class="card property-card">
                    <div class="property-image" style="background-image: url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="property-badge">Kontrakan</div>
                        <div class="price-badge">Rp 1.800.000/bulan</div>
                    </div>
                    <div class="property-info">
                        <h5 class="property-title">Kontrakan Strategis Yogyakarta</h5>
                        <div class="property-location">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Malioboro, Yogyakarta
                        </div>
                        <div class="property-features">
                            <span><i class="fas fa-bed me-1"></i>2 Kamar</span>
                            <span><i class="fas fa-bath me-1"></i>1 Kamar Mandi</span>
                            <span><i class="fas fa-ruler-combined me-1"></i>35m²</span>
                        </div>
                        <div class="amenities-list">
                            <span class="amenity-tag">WiFi</span>
                            <span class="amenity-tag">Parkir Motor</span>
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
                            <span class="rating-badge">4.1 (12 ulasan)</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary flex-fill">
                                <i class="fas fa-eye me-2"></i>Detail
                            </button>
                            <button class="btn btn-primary flex-fill">
                                <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item">
                    <a class="page-link" href="#">Previous</a>
                </li>
                <li class="page-item active">
                    <a class="page-link" href="#">1</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">2</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">3</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for hero CTA
        document.querySelector('.hero-cta').addEventListener('click', function() {
            document.querySelector('.search-card').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Property card hover effects
            const propertyCards = document.querySelectorAll('.property-card');
            propertyCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Button click animations
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Create ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        background: rgba(255, 255, 255, 0.3);
                        border-radius: 50%;
                        transform: scale(0);
                        pointer-events: none;
                        animation: ripple 0.6s ease-out;
                    `;
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });

        // Add CSS animation for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>