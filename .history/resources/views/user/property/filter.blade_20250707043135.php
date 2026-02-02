<x-app-layout title="Cari Properti">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Cari Properti</h2>
                    <p class="az-dashboard-text">Temukan properti sewa yang sempurna untuk Anda</p>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('user.properties.filter') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="city">Kota</label>
                                            <input type="text" class="form-control" id="city" name="city" value="{{ request('city') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="property_type">Jenis Properti</label>
                                            <select class="form-control" id="property_type" name="type">
                                                <option value="">Semua Jenis</option>
                                                <option value="Room" {{ request('type') == 'Room' ? 'selected' : '' }}>Kamar</option>
                                                <option value="House" {{ request('type') == 'House' ? 'selected' : '' }}>Rumah</option>
                                                <option value="Studio" {{ request('type') == 'Studio' ? 'selected' : '' }}>Studio</option>
                                                <option value="Apartment" {{ request('type') == 'Apartment' ? 'selected' : '' }}>Apartemen</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="min_price">Harga Minimum</label>
                                            <input type="number" class="form-control" id="min_price" name="min_price" value="{{ request('min_price') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="max_price">Harga Maksimum</label>
                                            <input type="number" class="form-control" id="max_price" name="max_price" value="{{ request('max_price') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="bedrooms">Kamar Tidur</label>
                                            <select class="form-control" id="bedrooms" name="bedrooms">
                                                <option value="">Berapa Saja</option>
                                                <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1</option>
                                                <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2</option>
                                                <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3</option>
                                                <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="bathrooms">Kamar Mandi</label>
                                            <select class="form-control" id="bathrooms" name="bathrooms">
                                                <option value="">Berapa Saja</option>
                                                <option value="1" {{ request('bathrooms') == '1' ? 'selected' : '' }}>1</option>
                                                <option value="2" {{ request('bathrooms') == '2' ? 'selected' : '' }}>2</option>
                                                <option value="3" {{ request('bathrooms') == '3' ? 'selected' : '' }}>3+</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Fasilitas</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="furnished" name="is_furnished" value="1" {{ request('is_furnished') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="furnished">Berperabot</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="ac" name="has_ac" value="1" {{ request('has_ac') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="ac">AC</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="wifi" name="has_wifi" value="1" {{ request('has_wifi') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="wifi">WiFi</label>
                                                    </div>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="parking" name="has_parking" value="1" {{ request('has_parking') ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="parking">Parkir</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-az-primary">Cari</button>
                                        <a href="{{ route('user.properties.filter') }}" class="btn btn-outline-secondary">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Results -->
            <div class="row row-sm mg-b-20">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title">Hasil Pencarian</h5>
                            <span>{{ $properties->total() }} properti ditemukan</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse($properties as $property)
                                    <div class="col-md-4 mg-b-20">
                                        <div class="card">
                                            <div style="height: 200px; overflow: hidden;">
                                                @if($property->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                                         class="card-img-top" alt="{{ $property->name }}"
                                                         style="object-fit: cover; height: 100%; width: 100%;">
                                                @else
                                                    <div class="bg-gray-200 d-flex align-items-center justify-content-center" style="height: 100%;">
                                                        <span class="tx-color-03">Tidak Ada Gambar</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $property->name }}</h5>
                                                <p class="card-text tx-gray-600 mb-2">{{ $property->city }}, {{ $property->province }}</p>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span><i class="typcn typcn-home-outline"></i> {{ $property->type }}</span>
                                                    <span><i class="typcn typcn-chart-area-outline"></i> {{ $property->size }} m²</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3">
                                                    <span><i class="typcn typcn-user-outline"></i> {{ $property->bedrooms }} Kamar Tidur</span>
                                                    <span><i class="typcn typcn-waves-outline"></i> {{ $property->bathrooms }} Kamar Mandi</span>
                                                </div>
                                                <h6 class="tx-semibold">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</h6>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <span class="badge badge-{{ $property->status == 'available' ? 'success' : ($property->status == 'booked' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst($property->status) }}
                                                    </span>
                                                    <a href="{{ route('user.properties.show', $property->id) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            Tidak ada properti yang sesuai dengan kriteria pencarian Anda. Coba sesuaikan filter Anda.
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $properties->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
