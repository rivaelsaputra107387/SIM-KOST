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

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $property->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Property Images -->
            <div class="col-lg-8">
                <div class="property-images mb-4">
                    @if ($property->images->count() > 0)
                        <!-- Main Image -->
                        <div class="main-image mb-3">
                            <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path ?? $property->images->first()->image_path) }}"
                                alt="{{ $property->name }}" class="img-fluid rounded shadow-sm"
                                style="width: 100%; height: 400px; object-fit: cover;">
                        </div>

                        <!-- Thumbnail Images -->
                        @if ($property->images->count() > 1)
                            <div class="row g-2">
                                @foreach ($property->images->take(4) as $image)
                                    <div class="col-3">
                                        <img src="{{ asset('storage/' . $image->image_path) }}"
                                            alt="{{ $property->name }}"
                                            class="img-fluid rounded shadow-sm thumbnail-img"
                                            style="height: 80px; width: 100%; object-fit: cover; cursor: pointer;"
                                            onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="text-center bg-light rounded p-5">
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada gambar tersedia</p>
                        </div>
                    @endif
                </div>

                <!-- Property Details -->
                <div class="property-details">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="card-title mb-3">{{ $property->name }}</h2>

                            <!-- Rating -->
                            @if ($totalReviews > 0)
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rating me-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star{{ $i <= round($averageRating) ? '' : '-o' }} text-warning"></i>
                                        @endfor
                                    </div>
                                    <span class="text-muted">({{ number_format($averageRating, 1) }} dari
                                        {{ $totalReviews }} review)</span>
                                </div>
                            @endif

                            <!-- Location -->
                            <div class="mb-3">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <span>{{ $property->address }}, {{ $property->city }},
                                    {{ $property->province }}</span>
                                @if ($property->postal_code)
                                    <span class="text-muted"> - {{ $property->postal_code }}</span>
                                @endif
                            </div>

                            <!-- Property Info -->
                            <div class="row mb-4">
                                <div class="col-md-3 col-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-home text-primary me-2"></i>
                                        <small class="text-muted">Tipe: {{ $property->type }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-expand-arrows-alt text-primary me-2"></i>
                                        <small class="text-muted">{{ $property->size }} m²</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-bed text-primary me-2"></i>
                                        <small class="text-muted">{{ $property->bedrooms }} Kamar</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-bath text-primary me-2"></i>
                                        <small class="text-muted">{{ $property->bathrooms }} Kamar Mandi</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            @if ($property->description)
                                <div class="mb-4">
                                    <h5>Deskripsi</h5>
                                    <p class="text-muted">{!! $property->description !!}</p>
                                </div>
                            @endif

                            <!-- Amenities -->
                            @if ($property->amenities->count() > 0)
                                <div class="mb-4">
                                    <h5>Fasilitas</h5>
                                    <div class="row">
                                        @foreach ($property->amenities as $amenity)
                                            <div class="col-md-6 col-12 mb-2">
                                                <div class="d-flex align-items-center">
                                                    @if ($amenity->icon)
                                                        <i class="{{ $amenity->icon }} text-success me-2"></i>
                                                    @else
                                                        <i class="fas fa-check text-success me-2"></i>
                                                    @endif
                                                    <span>{{ $amenity->name }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Built-in Features -->
                            <div class="mb-4">
                                <h5>Fitur Tambahan</h5>
                                <div class="row">
                                    <div class="col-md-6 col-12 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-couch {{ $property->is_furnished ? 'text-success' : 'text-muted' }} me-2"></i>
                                            <span class="{{ $property->is_furnished ? '' : 'text-muted' }}">
                                                {{ $property->is_furnished ? 'Furnished' : 'Tidak Furnished' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-snowflake {{ $property->has_ac ? 'text-success' : 'text-muted' }} me-2"></i>
                                            <span class="{{ $property->has_ac ? '' : 'text-muted' }}">
                                                {{ $property->has_ac ? 'AC' : 'Tanpa AC' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-hot-tub {{ $property->has_water_heater ? 'text-success' : 'text-muted' }} me-2"></i>
                                            <span class="{{ $property->has_water_heater ? '' : 'text-muted' }}">
                                                {{ $property->has_water_heater ? 'Water Heater' : 'Tanpa Water Heater' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-wifi {{ $property->has_wifi ? 'text-success' : 'text-muted' }} me-2"></i>
                                            <span class="{{ $property->has_wifi ? '' : 'text-muted' }}">
                                                {{ $property->has_wifi ? 'WiFi' : 'Tanpa WiFi' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12 mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-car {{ $property->has_parking ? 'text-success' : 'text-muted' }} me-2"></i>
                                            <span class="{{ $property->has_parking ? '' : 'text-muted' }}">
                                                {{ $property->has_parking ? 'Parkir' : 'Tanpa Parkir' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reviews Section -->
                @if ($property->reviews->count() > 0)
                    <div class="reviews-section mt-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Review ({{ $totalReviews }})</h5>

                                @foreach ($property->reviews->take(5) as $review)
                                    <div class="review-item mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                @if ($review->user->profile && $review->user->profile->profile_picture)
                                                    <img src="{{ asset('storage/' . $review->user->profile->profile_picture) }}"
                                                        alt="{{ $review->user->name }}" class="rounded-circle"
                                                        style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        {{ substr($review->user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="mb-0">{{ $review->user->name }}</h6>
                                                    <small
                                                        class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                                                </div>
                                                <div class="rating mb-2">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i
                                                            class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }} text-warning"></i>
                                                    @endfor
                                                </div>
                                                @if ($review->review_text)
                                                    <p class="text-muted mb-0">{{ $review->review_text }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                @if ($property->reviews->count() > 5)
                                    <div class="text-center mt-3">
                                        <button class="btn btn-outline-primary btn-sm">Lihat Semua Review</button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Booking Card -->
                <div class="card shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <h3 class="text-primary mb-1">Rp
                                {{ number_format($property->monthly_price, 0, ',', '.') }}</h3>
                            <small class="text-muted">per bulan</small>
                        </div>

                        @if ($property->deposit)
                            <div class="mb-3">
                                <small class="text-muted">Deposit: Rp
                                    {{ number_format($property->deposit, 0, ',', '.') }}</small>
                            </div>
                        @endif

                        @if ($property->additional_fees)
                            <div class="mb-3">
                                <small class="text-muted">Biaya Tambahan: Rp
                                    {{ number_format($property->additional_fees, 0, ',', '.') }}</small>
                            </div>
                        @endif

                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar text-primary me-1"></i>
                                Tersedia mulai:
                                {{ $property->available_from ? \Carbon\Carbon::parse($property->available_from)->format('d M Y') : 'Sekarang' }}
                            </small>
                        </div>

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login untuk Booking
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                            </a>
                        @else
                            @if (auth()->user()->role === 'User')
                                <button class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-calendar-check me-2"></i>Book Sekarang
                                </button>
                            @endif
                        @endguest

                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-heart me-1"></i>Favorit
                                </button>
                                <button class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-share me-1"></i>Bagikan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="card-title">Kontak</h6>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user text-primary me-2"></i>
                            <span>{{ $property->creator->name }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <span>{{ $property->creator->email }}</span>
                        </div>
                        @if ($property->creator->profile && $property->creator->profile->phone_number)
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <span>{{ $property->creator->profile->phone_number }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Properties -->
        @if ($relatedProperties->count() > 0)
            <div class="related-properties mt-5">
                <h4 class="mb-4">Properti Serupa di {{ $property->city }}</h4>
                <div class="row">
                    @foreach ($relatedProperties as $relatedProperty)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card property-card h-100 shadow-sm">
                                <div class="position-relative">
                                    @if ($relatedProperty->images->count() > 0)
                                        <img src="{{ asset('storage/' . ($relatedProperty->getPrimaryImage()->image_path ?? $relatedProperty->images->first()->image_path)) }}"
                                            alt="{{ $relatedProperty->name }}" class="card-img-top"
                                            style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                            style="height: 200px;">
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-primary">{{ $relatedProperty->type }}</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title">{{ Str::limit($relatedProperty->name, 30) }}</h6>
                                    <p class="card-text text-muted small mb-2">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $relatedProperty->city }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-bed me-1"></i>{{ $relatedProperty->bedrooms }}
                                            <i class="fas fa-bath ms-2 me-1"></i>{{ $relatedProperty->bathrooms }}
                                            <i
                                                class="fas fa-expand-arrows-alt ms-2 me-1"></i>{{ $relatedProperty->size }}m²
                                        </small>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold text-primary">Rp
                                                {{ number_format($relatedProperty->monthly_price, 0, ',', '.') }}</span>
                                            <small class="text-muted d-block">/bulan</small>
                                        </div>
                                        <a href="{{ route('detail-properties', $relatedProperty->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Custom Styles -->
    <style>
        .property-card {
            transition: transform 0.2s ease-in-out;
        }

        .property-card:hover {
            transform: translateY(-5px);
        }

        .thumbnail-img:hover {
            opacity: 0.8;
        }

        .rating i {
            font-size: 0.9rem;
        }
    </style>

    <!-- Custom Scripts -->
    <script>
        function changeMainImage(src) {
            document.querySelector('.main-image img').src = src;
        }
    </script>
</x-guest-layout>
