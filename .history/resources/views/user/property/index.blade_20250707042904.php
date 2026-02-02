<x-app-layout title="Jelajahi Properti">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Jelajahi Properti</h2>
                    <p class="az-dashboard-text">Temukan properti sewa yang sempurna untuk Anda</p>
                </div>
            </div>

            <div class="row">
                <!-- Filter Sidebar -->
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Filter Properti</h5>
                            <form action="{{ route('user.properties.index') }}" method="GET">
                                <!-- Search -->
                                <div class="form-group">
                                    <label for="search">Cari</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                        value="{{ request('search') }}" placeholder="Cari properti...">
                                </div>

                                <!-- City -->
                                <div class="form-group">
                                    <label for="city">Kota</label>
                                    <select class="form-control" id="city" name="city">
                                        <option value="">Semua Kota</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city }}"
                                                {{ request('city') == $city ? 'selected' : '' }}>
                                                {{ $city }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Property Type -->
                                <div class="form-group">
                                    <label for="type">Jenis Properti</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="">Semua Jenis</option>
                                        @foreach($propertyTypes as $type)
                                            <option value="{{ $type }}"
                                                {{ request('type') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Price Range -->
                                <div class="form-group">
                                    <label>Rentang Harga (Bulanan)</label>
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="number" class="form-control" name="min_price"
                                                placeholder="Min" value="{{ request('min_price') }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control" name="max_price"
                                                placeholder="Maks" value="{{ request('max_price') }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Bedrooms & Bathrooms -->
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="bedrooms">Kamar Tidur</label>
                                            <select class="form-control" id="bedrooms" name="bedrooms">
                                                <option value="">Semua</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}"
                                                        {{ request('bedrooms') == $i ? 'selected' : '' }}>
                                                        {{ $i }}+
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="bathrooms">Kamar Mandi</label>
                                            <select class="form-control" id="bathrooms" name="bathrooms">
                                                <option value="">Semua</option>
                                                @for($i = 1; $i <= 3; $i++)
                                                    <option value="{{ $i }}"
                                                        {{ request('bathrooms') == $i ? 'selected' : '' }}>
                                                        {{ $i }}+
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Amenities -->
                                <div class="form-group">
                                    <label>Fasilitas</label>
                                    <div class="amenities-container" style="max-height: 200px; overflow-y: auto;">
                                        @foreach($amenities as $amenity)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="amenity{{ $amenity->id }}" name="amenities[]"
                                                    value="{{ $amenity->id }}"
                                                    {{ in_array($amenity->id, request('amenities', [])) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="amenity{{ $amenity->id }}">
                                                    {{ $amenity->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Features -->
                                <div class="form-group">
                                    <label>Fitur</label>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="furnished"
                                            name="is_furnished" {{ request()->has('is_furnished') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="furnished">Berperabot</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="ac"
                                            name="has_ac" {{ request()->has('has_ac') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="ac">AC</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="wifi"
                                            name="has_wifi" {{ request()->has('has_wifi') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="wifi">WiFi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="parking"
                                            name="has_parking" {{ request()->has('has_parking') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="parking">Parkir</label>
                                    </div>
                                </div>

                                <!-- Sort -->
                                <div class="form-group">
                                    <label for="sort_by">Urutkan Berdasarkan</label>
                                    <select class="form-control" id="sort_by" name="sort_by">
                                        <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>
                                            Terbaru
                                        </option>
                                        <option value="monthly_price" {{ request('sort_by') == 'monthly_price' ? 'selected' : '' }}>
                                            Harga
                                        </option>
                                        <option value="size" {{ request('sort_by') == 'size' ? 'selected' : '' }}>
                                            Ukuran
                                        </option>
                                        <option value="bedrooms" {{ request('sort_by') == 'bedrooms' ? 'selected' : '' }}>
                                            Kamar Tidur
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="sort_dir">Arah Urutan</label>
                                    <select class="form-control" id="sort_dir" name="sort_dir">
                                        <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>
                                            Menurun
                                        </option>
                                        <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>
                                            Menaik
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Terapkan Filter</button>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-outline-secondary btn-block mt-2">
                                    Reset Filter
                                </a>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Property Listing -->
                <div class="col-md-9">
                    @if($properties->count() > 0)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>{{ $properties->total() }} properti ditemukan</span>
                            <div>
                                <form id="compareForm" action="{{ route('user.properties.compare') }}" method="GET">
                                    <div class="d-none" id="compareItems"></div>
                                    <button type="submit" class="btn btn-sm btn-secondary" id="compareBtn" disabled>
                                        Bandingkan yang Dipilih (<span id="compareCount">0</span>)
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($properties as $property)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        <div class="position-relative">
                                            @if($property->images->isNotEmpty())
                                                <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                                    class="card-img-top" alt="{{ $property->name }}"
                                                    style="height: 180px; object-fit: cover;">
                                            @else
                                                <div class="bg-light text-center py-5" style="height: 180px;">
                                                    <i class="typcn typcn-image-outline" style="font-size: 48px;"></i>
                                                    <p class="mb-0">Tidak Ada Gambar</p>
                                                </div>
                                            @endif
                                            <div class="position-absolute" style="top: 10px; right: 10px;">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input compare-property"
                                                        id="compare{{ $property->id }}" data-id="{{ $property->id }}">
                                                    <label class="custom-control-label bg-white px-2 py-1 rounded"
                                                        for="compare{{ $property->id }}">Bandingkan</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <a href="{{ route('user.properties.show', $property->id) }}" class="text-dark">
                                                    {{ $property->name }}
                                                </a>
                                            </h5>
                                            <p class="card-text text-muted mb-1">
                                                <i class="typcn typcn-location"></i> {{ $property->city }}
                                            </p>
                                            <p class="card-text mb-1">
                                                <strong>{{ number_format($property->monthly_price) }} / bulan</strong>
                                            </p>
                                            <div class="d-flex justify-content-between text-muted small mb-2">
                                                <span><i class="typcn typcn-home"></i> {{ $property->type }}</span>
                                                <span><i class="typcn typcn-chart-area"></i> {{ $property->size }} m²</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-muted small mb-3">
                                                <span><i class="typcn typcn-user"></i> {{ $property->bedrooms }} kamar</span>
                                                <span><i class="typcn typcn-weather-shower"></i> {{ $property->bathrooms }} kamar mandi</span>
                                            </div>

                                            <!-- Rating -->
                                            <div class="d-flex align-items-center">
                                                <div class="star-rating mr-2">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= round($property->average_rating))
                                                            <i class="typcn typcn-star-full-outline text-warning"></i>
                                                        @else
                                                            <i class="typcn typcn-star-outline text-muted"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <small class="text-muted">
                                                    {{ number_format($property->average_rating, 1) }}
                                                    ({{ $property->reviews_count }})
                                                </small>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-top-0">
                                            <div class="d-flex justify-content-between">
                                                <a href="{{ route('user.properties.show', $property->id) }}"
                                                    class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                                @if($property->status === 'available')
                                                    <a href="{{ route('user.properties.availability', $property->id) }}"
                                                        class="btn btn-sm btn-primary">Cek Ketersediaan</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $properties->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="typcn typcn-home-outline" style="font-size: 64px;"></i>
                                <h4 class="mt-3">Tidak ada properti ditemukan</h4>
                                <p class="text-muted">Coba sesuaikan pencarian atau kriteria filter Anda</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-outline-primary mt-3">
                                    Reset Filter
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

            compareCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const propertyId = parseInt(this.dataset.id);

                    if (this.checked) {
                        // Check if we've reached the limit
                        if (compareItems.length >= compareLimit) {
                            alert(`Anda dapat membandingkan maksimal ${compareLimit} properti sekaligus.`);
                            this.checked = false;
                            return;
                        }

                        // Add to compare list
                        compareItems.push(propertyId);
                    } else {
                        // Remove from compare list
                        const index = compareItems.indexOf(propertyId);
                        if (index > -1) {
                            compareItems.splice(index, 1);
                        }
                    }

                    // Update counter and button state
                    compareCount.textContent = compareItems.length;
                    compareBtn.disabled = compareItems.length < 2;

                    // Update form inputs
                    compareItemsContainer.innerHTML = '';
                    compareItems.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'properties[]';
                        input.value = id;
                        compareItemsContainer.appendChild(input);
                    });
                });
            });
        });
    </script>
</x-app-layout>
