<x-app-layout title="Properti Unggulan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Properti Unggulan</h2>
                    <p class="az-dashboard-text">Temukan properti dengan rating terbaik dan rekomendasi kami</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.properties.index') }}" class="btn btn-primary">Lihat Semua Properti</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Mengapa Memilih Properti Unggulan Kami</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 text-center mb-4">
                                    <div class="p-3">
                                        <i class="typcn typcn-star-outline tx-40 text-primary"></i>
                                        <h5 class="mt-3">Rating Tinggi</h5>
                                        <p>Properti dengan ulasan luar biasa dari penyewa sebelumnya</p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center mb-4">
                                    <div class="p-3">
                                        <i class="typcn typcn-location-outline tx-40 text-primary"></i>
                                        <h5 class="mt-3">Lokasi Strategis</h5>
                                        <p>Berlokasi strategis untuk akses mudah ke berbagai fasilitas</p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center mb-4">
                                    <div class="p-3">
                                        <i class="typcn typcn-heart-outline tx-40 text-primary"></i>
                                        <h5 class="mt-3">Favorit Penyewa</h5>
                                        <p>Properti yang konsisten menerima umpan balik positif</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-sm">
                @forelse($featuredProperties as $property)
                    <div class="col-md-6 col-lg-4 mg-t-20">
                        <div class="card card-property">
                            <div class="card-img-top-wrapper" style="height: 200px; overflow: hidden;">
                                @if ($property->getPrimaryImage())
                                    <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                        class="card-img-top" alt="{{ $property->name }}"
                                        style="object-fit: cover; width: 100%; height: 100%;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="height: 100%;">
                                        <span class="text-muted">Gambar tidak tersedia</span>
                                    </div>
                                @endif
                                <div class="property-price">
                                    <span>Rp {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $property->name }}</h5>
                                <p class="card-text mb-2"><i class="fa fa-map-marker-alt"></i> {{ $property->address }},
                                    {{ $property->city }}</p>
                                <div class="property-features d-flex justify-content-between mb-3">
                                    <span><i class="typcn typcn-home"></i> {{ $property->size }} m²</span>
                                    <span><i class="typcn typcn-user"></i> {{ $property->bedrooms }} kamar</span>
                                    <span><i class="typcn typcn-weather-shower"></i> {{ $property->bathrooms }}
                                        kamar mandi</span>
                                </div>
                                <div class="property-rating mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rating-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= round($property->average_rating))
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-warning"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="ml-2">{{ number_format($property->average_rating, 1) }}
                                            ({{ $property->reviews_count }} ulasan)</span>
                                    </div>
                                </div>
                                <div class="property-amenities mb-3">
                                    <div class="d-flex flex-wrap">
                                        @if ($property->is_furnished)
                                            <span class="badge badge-light mr-1 mb-1">Berperabot</span>
                                        @endif
                                        @if ($property->has_ac)
                                            <span class="badge badge-light mr-1 mb-1">AC</span>
                                        @endif
                                        @if ($property->has_wifi)
                                            <span class="badge badge-light mr-1 mb-1">WiFi</span>
                                        @endif
                                        @if ($property->has_parking)
                                            <span class="badge badge-light mr-1 mb-1">Parkir</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('user.properties.show', $property->id) }}"
                                    class="btn btn-outline-primary btn-block">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="typcn typcn-info-large-outline tx-60 text-muted"></i>
                                <h5 class="mt-3">Tidak Ada Properti Unggulan</h5>
                                <p>Saat ini tidak ada properti unggulan yang tersedia.</p>
                                <a href="{{ route('user.properties.index') }}" class="btn btn-primary">Lihat Semua Properti</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($featuredProperties->count() > 0)
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="{{ route('user.properties.index') }}" class="btn btn-lg btn-primary">Lihat Semua Properti yang Tersedia</a>
                    </div>
                </div>
            @endif
        </div><!-- az-content-body -->
    </div>


    <style>
        .card-property {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            overflow: hidden;
            height: 100%;
        }

        .card-property:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .property-price {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: rgba(0, 123, 255, 0.9);
            color: #fff;
            padding: 5px 10px;
            border-top-left-radius: 5px;
            font-weight: bold;
        }

        .property-features span {
            font-size: 14px;
            color: #666;
        }

        .property-rating {
            font-size: 14px;
        }

        .badge {
            padding: 5px 10px;
            font-weight: normal;
        }
    </style>
</x-app-layout>
