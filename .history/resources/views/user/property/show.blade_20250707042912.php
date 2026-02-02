<x-app-layout title="Detail Properti">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Detail Properti</h2>
                    <p class="az-dashboard-text">Informasi lengkap tentang properti ini</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.properties.index') }}" class="btn btn-purple">Kembali ke Properti</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div id="propertyCarousel" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    @foreach ($property->images as $key => $image)
                                        <li data-target="#propertyCarousel" data-slide-to="{{ $key }}"
                                            class="{{ $key == 0 ? 'active' : '' }}"></li>
                                    @endforeach
                                </ol>
                                <div class="carousel-inner">
                                    @foreach ($property->images as $key => $image)
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                class="d-block w-100" alt="Gambar Properti">
                                        </div>
                                    @endforeach
                                </div>
                                <a class="carousel-control-prev" href="#propertyCarousel" role="button"
                                    data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Sebelumnya</span>
                                </a>
                                <a class="carousel-control-next" href="#propertyCarousel" role="button"
                                    data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Selanjutnya</span>
                                </a>
                            </div>

                            <h3 class="mg-t-20">{{ $property->name }}</h3>
                            <p class="tx-gray-600">{{ $property->address }}, {{ $property->city }},
                                {{ $property->province }} {{ $property->postal_code }}</p>

                            <div class="row mg-t-20">
                                <div class="col-md-6">
                                    <p><strong>Jenis:</strong> {{ $property->type }}</p>
                                    <p><strong>Ukuran:</strong> {{ $property->size }} m²</p>
                                    <p><strong>Kamar Tidur:</strong> {{ $property->bedrooms }}</p>
                                    <p><strong>Kamar Mandi:</strong> {{ $property->bathrooms }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Harga:</strong> Rp
                                        {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan</p>
                                    <p><strong>Status:</strong> <span
                                            class="badge badge-{{ $property->status == 'available' ? 'success' : ($property->status == 'booked' ? 'warning' : 'danger') }}">{{ ucfirst($property->status) }}</span>
                                    </p>
                                </div>
                            </div>

                            <h5 class="mg-t-20">Deskripsi</h5>
                            {!! $property->description ?? '<p class="text-muted">Tidak ada deskripsi untuk properti ini.</p>' !!}
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Fitur Properti</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Berperabot
                                    <span>{!! $property->is_furnished
                                        ? '<i class="typcn typcn-tick text-success"></i>'
                                        : '<i class="typcn typcn-times text-danger"></i>' !!}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    AC
                                    <span>{!! $property->has_ac
                                        ? '<i class="typcn typcn-tick text-success"></i>'
                                        : '<i class="typcn typcn-times text-danger"></i>' !!}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Pemanas Air
                                    <span>{!! $property->has_water_heater
                                        ? '<i class="typcn typcn-tick text-success"></i>'
                                        : '<i class="typcn typcn-times text-danger"></i>' !!}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    WiFi
                                    <span>{!! $property->has_wifi
                                        ? '<i class="typcn typcn-tick text-success"></i>'
                                        : '<i class="typcn typcn-times text-danger"></i>' !!}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Parkir
                                    <span>{!! $property->has_parking
                                        ? '<i class="typcn typcn-tick text-success"></i>'
                                        : '<i class="typcn typcn-times text-danger"></i>' !!}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-header">
                            <h5 class="card-title">Fasilitas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($property->amenities as $amenity)
                                    <div class="col-6 mg-b-10">
                                        <span class="d-flex align-items-center">
                                            @if ($amenity->icon)
                                                <i class="{{ $amenity->icon }} mg-r-5"></i>
                                            @else
                                                <i class="typcn typcn-tick-outline mg-r-5"></i>
                                            @endif
                                            {{ $amenity->name }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="card mg-t-20">
                        <div class="card-body">
                            <h5 class="card-title">Tertarik dengan properti ini?</h5>
                            <p>Tersedia mulai:
                                {{ $property->available_from ? date('d M Y', strtotime($property->available_from)) : 'Segera' }}
                            </p>

                            @if ($property->status == 'available')
                                <a href="{{ route('user.bookings.create', ['property_id' => $property->id]) }}"
                                    class="btn btn-primary btn-block">Booking Sekarang</a>
                            @else
                                <button class="btn btn-secondary btn-block" disabled>Saat Ini Tidak Tersedia</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="row row-sm mg-b-20">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title">Ulasan</h5>
                            <span class="tx-18">
                                @php
                                    $averageRating =
                                        $property->reviews->count() > 0 ? $property->reviews->avg('rating') : 0;
                                @endphp
                                {{ number_format($averageRating, 1) }} / 5
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="typcn typcn-star{{ $i <= round($averageRating) ? '-full' : '-outline' }} tx-warning"></i>
                                @endfor
                                ({{ $property->reviews->count() }} ulasan)
                            </span>
                        </div>
                        <div class="card-body">
                            @if ($property->reviews->count() > 0)

                                @foreach ($property->reviews as $review)
                                    <div class="media mg-b-20">
                                        <div class="az-img-user mg-r-20">
                                            <img src="{{ $review->user->profile && $review->user->profile->profile_picture ? asset('storage/' . $review->user->profile->profile_picture) : asset('dashboard/img/faces/face1.jpg') }}"
                                                alt="Gambar Pengguna">
                                        </div>
                                        <div class="media-body">
                                            <h5 class="mg-b-5">{{ $review->user->name }}</h5>
                                            <p class="tx-gray-500 mg-b-5">{{ $review->created_at->format('d M Y') }}
                                            </p>
                                            <div class="tx-18 mg-b-5">
                                                 @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= round($review->rating))
                                                            <i class="typcn typcn-star-full-outline text-warning"></i>
                                                        @else
                                                            <i class="typcn typcn-star-outline text-muted"></i>
                                                        @endif
                                                    @endfor
                                            </div>
                                            <p>{{ $review->review_text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="tx-gray-500">Belum ada ulasan untuk properti ini.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
