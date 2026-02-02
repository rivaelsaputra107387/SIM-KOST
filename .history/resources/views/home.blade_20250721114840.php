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
        @if ($featuredProperties->count() > 0 && !request()->hasAny(['search', 'type', 'city', 'min_price', 'max_price']))
            <h2 class="section-title">Properti Unggulan</h2>
            <div class="row g-4 mb-5">
                @foreach ($featuredProperties as $property)
                    <div class="col-lg-4 col-md-6">
                        <div class="card property-card">
                            <div class="property-image" style="background-image: url('{{ $property->getPrimaryImage() ? asset('storage/' . $property->getPrimaryImage()->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}')">
                                <div class="property-badge">{{ $property->type }}</div>
                                <div class="price-badge">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</div>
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
        @endif

        <!-- All Properties Section... (sama struktur seperti atas, bisa dilanjutkan sesuai kebutuhan) -->
    </div>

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

            .property-image {
                height: 250px;
                background-size: cover;
                background-position: center;
                border-top-left-radius: .5rem;
                border-top-right-radius: .5rem;
                position: relative;
            }

            .property-badge,
            .price-badge {
                position: absolute;
                top: 10px;
                background-color: #ffb603;
                color: #071658;
                padding: 4px 10px;
                border-radius: 20px;
                font-weight: bold;
            }

            .property-badge {
                left: 10px;
            }

            .price-badge {
                right: 10px;
            }

            .property-features span {
                margin-right: 10px;
                font-size: 14px;
            }

            .amenities-list {
                margin: 10px 0;
            }

            .amenity-tag {
                display: inline-block;
                background-color: #f1f1f1;
                padding: 4px 8px;
                margin: 2px;
                border-radius: 5px;
                font-size: 13px;
            }

            .stars i {
                color: #ffb603;
            }

            .rating-badge {
                font-size: 14px;
                color: #071658;
                font-weight: bold;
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
