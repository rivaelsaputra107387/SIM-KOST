<x-app-layout title="Jelajahi Properti">
    <style>
        :root {
            --navy-blue: #071658;
            --gold: #ffb603;
            --light-navy: #1a237e;
            --light-gold: #fff3c4;
            --gradient-primary: linear-gradient(135deg, #071658 0%, #1a237e 100%);
            --gradient-gold: linear-gradient(135deg, #ffb603 0%, #ffc107 100%);
        }

        .hero-section {
            background: var(--gradient-primary);
            padding: 3rem 0;
            color: white;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,182,3,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .property-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(7, 22, 88, 0.1);
            background: white;
        }

        .property-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(7, 22, 88, 0.2);
        }

        .property-image {
            position: relative;
            overflow: hidden;
        }

        .property-image img {
            transition: transform 0.3s ease;
        }

        .property-card:hover .property-image img {
            transform: scale(1.05);
        }

        .price-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--gradient-gold);
            color: var(--navy-blue);
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(255, 182, 3, 0.3);
        }

        .property-type-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(7, 22, 88, 0.9);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .property-title {
            color: var(--navy-blue);
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .property-title:hover {
            color: var(--gold);
            text-decoration: none;
        }

        .property-location {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .property-features {
            background: #f8f9ff;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            color: var(--navy-blue);
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }

        .feature-item:last-child {
            margin-bottom: 0;
        }

        .feature-item i {
            color: var(--gold);
            margin-right: 8px;
            width: 16px;
        }

        .rating-section {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .star-rating {
            margin-right: 8px;
        }

        .star-rating i {
            color: var(--gold);
            font-size: 1.1rem;
        }

        .rating-text {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .btn-primary-custom {
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: var(--light-navy);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(7, 22, 88, 0.3);
        }

        .btn-outline-custom {
            border: 2px solid var(--gold);
            color: var(--gold);
            background: transparent;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: var(--gold);
            color: var(--navy-blue);
            transform: translateY(-2px);
        }

        .no-properties {
            background: linear-gradient(135deg, #f8f9ff 0%, #fff3c4 100%);
            border: none;
            border-radius: 20px;
            padding: 4rem 2rem;
        }

        .no-properties i {
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .no-properties h4 {
            color: var(--navy-blue);
            margin-bottom: 1rem;
        }

        .pagination .page-link {
            color: var(--navy-blue);
            border: 1px solid #dee2e6;
            padding: 12px 16px;
        }

        .pagination .page-item.active .page-link {
            background: var(--gradient-primary);
            border-color: var(--navy-blue);
        }

        .pagination .page-link:hover {
            color: var(--gold);
            background-color: var(--light-gold);
            border-color: var(--gold);
        }

        .search-highlight {
            background: var(--light-gold);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid var(--gold);
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 2rem 0;
            }
            
            .property-card {
                margin-bottom: 1.5rem;
            }
        }
    </style>

    <div class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 font-weight-bold mb-3">Jelajahi Properti</h1>
                <p class="lead mb-0">Temukan properti sewa yang sempurna untuk Anda</p>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="az-content-body">
            <!-- Search Results Info -->
            @if(request()->has('search') || request()->has('city') || request()->has('type'))
                <div class="search-highlight">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1" style="color: var(--navy-blue);">
                                <i class="typcn typcn-info-large" style="color: var(--gold);"></i>
                                Hasil Pencarian
                            </h6>
                            <small class="text-muted">
                                Ditemukan {{ $properties->total() ?? $properties->count() }} properti
                                @if(request()->search) untuk "{{ request()->search }}" @endif
                            </small>
                        </div>
                        <a href="{{ route('user.properties.index') }}" class="btn btn-outline-custom btn-sm">
                            <i class="typcn typcn-refresh"></i> Reset Filter
                        </a>
                    </div>
                </div>
            @endif

            <div class="row">
                <!-- Property Listing -->
                <div class="col-md-12">
                    @if($properties->count() > 0)
                        <div class="row">
                            @foreach($properties as $property)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card property-card h-100">
                                        <div class="property-image">
                                            @if($property->images->isNotEmpty())
                                                <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                                    class="card-img-top" alt="{{ $property->name }}"
                                                    style="height: 220px; object-fit: cover;">
                                            @else
                                                <div class="bg-light text-center d-flex align-items-center justify-content-center" style="height: 220px;">
                                                    <div>
                                                        <i class="typcn typcn-image-outline" style="font-size: 48px; color: var(--gold);"></i>
                                                        <p class="mb-0 mt-2 text-muted">Tidak Ada Gambar</p>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Price Badge -->
                                            <div class="price-badge">
                                                Rp {{ number_format($property->monthly_price) }}
                                            </div>
                                            
                                            <!-- Type Badge -->
                                            <div class="property-type-badge">
                                                {{ $property->type }}
                                            </div>
                                        </div>
                                        
                                        <div class="card-body p-3">
                                            <h5 class="property-title">
                                                <a href="{{ route('user.properties.show', $property->id) }}" class="property-title">
                                                    {{ $property->name }}
                                                </a>
                                            </h5>
                                            
                                            <p class="property-location">
                                                <i class="typcn typcn-location"></i> {{ $property->city }}
                                            </p>

                                            <!-- Property Features -->
                                            <div class="property-features">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="feature-item">
                                                            <i class="typcn typcn-chart-area"></i>
                                                            {{ $property->size }} m²
                                                        </div>
                                                        <div class="feature-item">
                                                            <i class="typcn typcn-user"></i>
                                                            {{ $property->bedrooms }} kamar
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="feature-item">
                                                            <i class="typcn typcn-weather-shower"></i>
                                                            {{ $property->bathrooms }} kamar mandi
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Rating -->
                                            <div class="rating-section">
                                                <div class="star-rating">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= round($property->average_rating))
                                                            <i class="typcn typcn-star-full-outline"></i>
                                                        @else
                                                            <i class="typcn typcn-star-outline text-muted"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span class="rating-text">
                                                    {{ number_format($property->average_rating, 1) }}
                                                    ({{ $property->reviews_count }} review{{ $property->reviews_count != 1 ? 's' : '' }})
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="card-footer bg-white border-0 p-3 pt-0">
                                            <div class="d-grid">
                                                <a href="{{ route('user.properties.show', $property->id) }}"
                                                    class="btn btn-primary-custom">
                                                    <i class="typcn typcn-eye"></i> Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if(method_exists($properties, 'links'))
                            <div class="d-flex justify-content-center mt-5">
                                <div class="pagination-wrapper">
                                    {{ $properties->appends(request()->query())->links() }}
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="card no-properties">
                            <div class="card-body text-center">
                                <i class="typcn typcn-home-outline" style="font-size: 80px;"></i>
                                <h4 class="mt-3 mb-3">Tidak ada properti ditemukan</h4>
                                <p class="text-muted mb-4">Coba sesuaikan pencarian atau kriteria filter Anda untuk hasil yang lebih baik</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary-custom">
                                    <i class="typcn typcn-refresh"></i> Reset Filter & Lihat Semua
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Property comparison functionality
            const compareItems = [];
            const compareLimit = 3;
            const compareCheckboxes = document.querySelectorAll('.compare-property');
            const compareBtn = document.getElementById('compareBtn');
            const compareCount = document.getElementById('compareCount');
            const compareForm = document.getElementById('compareForm');
            const compareItemsContainer = document.getElementById('compareItems');

            // Smooth scroll for anchor links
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

            // Add loading states to buttons
            document.querySelectorAll('.btn-primary-custom').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!this.classList.contains('loading')) {
                        this.classList.add('loading');
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="typcn typcn-refresh" style="animation: spin 1s linear infinite;"></i> Loading...';
                        
                        // Reset after 3 seconds (fallback)
                        setTimeout(() => {
                            this.classList.remove('loading');
                            this.innerHTML = originalText;
                        }, 3000);
                    }
                });
            });

            // Property comparison functionality (if needed later)
            if (compareCheckboxes.length > 0) {
                compareCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const propertyId = parseInt(this.dataset.id);

                        if (this.checked) {
                            if (compareItems.length >= compareLimit) {
                                alert(`Anda dapat membandingkan maksimal ${compareLimit} properti sekaligus.`);
                                this.checked = false;
                                return;
                            }
                            compareItems.push(propertyId);
                        } else {
                            const index = compareItems.indexOf(propertyId);
                            if (index > -1) {
                                compareItems.splice(index, 1);
                            }
                        }

                        if (compareCount) compareCount.textContent = compareItems.length;
                        if (compareBtn) compareBtn.disabled = compareItems.length < 2;

                        if (compareItemsContainer) {
                            compareItemsContainer.innerHTML = '';
                            compareItems.forEach(id => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'properties[]';
                                input.value = id;
                                compareItemsContainer.appendChild(input);
                            });
                        }
                    });
                });
            }
        });

        // Add CSS animation for spin
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>
</x-app-layout>