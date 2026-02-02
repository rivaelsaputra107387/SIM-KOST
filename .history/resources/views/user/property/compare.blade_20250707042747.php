<x-app-layout title="Bandingkan Properti">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Bandingkan Properti</h2>
                    <p class="az-dashboard-text">Bandingkan properti yang berbeda untuk membuat pilihan terbaik</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.properties.index') }}" class="btn btn-purple">Kembali ke Properti</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            @if (count($properties) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach ($properties as $property)
                                                    <th class="text-center">
                                                        <h5>{{ $property->name }}</h5>
                                                        <div style="height: 150px; overflow: hidden;">
                                                            @if ($property->images->count() > 0)
                                                                <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                                                    alt="{{ $property->name }}"
                                                                    style="object-fit: cover; height: 100%; width: 100%;">
                                                            @else
                                                                <div class="bg-gray-200 d-flex align-items-center justify-content-center"
                                                                    style="height: 100%;">
                                                                    <span class="tx-color-03">Tidak Ada Gambar</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="mt-2">
                                                            <a href="{{ route('user.properties.show', $property->id) }}"
                                                                class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                                                            {{-- <form method="POST" action="{{ route('user.properties.removeCompare', $property->id) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                                            </form> --}}
                                                        </div>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Informasi Dasar -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Informasi Dasar</th>
                                            </tr>
                                            <tr>
                                                <td>Tipe</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->type }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Harga</td>
                                                @foreach ($properties as $property)
                                                    <td>Rp
                                                        {{ number_format($property->monthly_price, 0, ',', '.') }}/bulan
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Ukuran</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->size }} m²</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Lokasi</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->city }}, {{ $property->province }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Status</td>
                                                @foreach ($properties as $property)
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $property->status == 'available' ? 'success' : ($property->status == 'booked' ? 'warning' : 'danger') }}">
                                                            {{ ucfirst($property->status) }}
                                                        </span>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Tersedia Mulai</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->available_from ? date('d M Y', strtotime($property->available_from)) : 'Segera' }}
                                                    </td>
                                                @endforeach
                                            </tr>

                                            <!-- Detail -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Detail</th>
                                            </tr>
                                            <tr>
                                                <td>Kamar Tidur</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->bedrooms }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Kamar Mandi</td>
                                                @foreach ($properties as $property)
                                                    <td>{{ $property->bathrooms }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Deposito</td>
                                                @foreach ($properties as $property)
                                                    <td>Rp {{ number_format($property->deposit ?? 0, 0, ',', '.') }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Biaya Tambahan</td>
                                                @foreach ($properties as $property)
                                                    <td>Rp
                                                        {{ number_format($property->additional_fees ?? 0, 0, ',', '.') }}
                                                    </td>
                                                @endforeach
                                            </tr>

                                            <!-- Fitur -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Fitur</th>
                                            </tr>
                                            <tr>
                                                <td>Berperabot</td>
                                                @foreach ($properties as $property)
                                                    <td>{!! $property->is_furnished
                                                        ? '<i class="typcn typcn-tick text-success"></i> Ya'
                                                        : '<i class="typcn typcn-times text-danger"></i> Tidak' !!}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>AC</td>
                                                @foreach ($properties as $property)
                                                    <td>{!! $property->has_ac
                                                        ? '<i class="typcn typcn-tick text-success"></i> Ya'
                                                        : '<i class="typcn typcn-times text-danger"></i> Tidak' !!}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Pemanas Air</td>
                                                @foreach ($properties as $property)
                                                    <td>{!! $property->has_water_heater
                                                        ? '<i class="typcn typcn-tick text-success"></i> Ya'
                                                        : '<i class="typcn typcn-times text-danger"></i> Tidak' !!}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>WiFi</td>
                                                @foreach ($properties as $property)
                                                    <td>{!! $property->has_wifi
                                                        ? '<i class="typcn typcn-tick text-success"></i> Ya'
                                                        : '<i class="typcn typcn-times text-danger"></i> Tidak' !!}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Parkir</td>
                                                @foreach ($properties as $property)
                                                    <td>{!! $property->has_parking
                                                        ? '<i class="typcn typcn-tick text-success"></i> Ya'
                                                        : '<i class="typcn typcn-times text-danger"></i> Tidak' !!}</td>
                                                @endforeach
                                            </tr>

                                            <!-- Fasilitas -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Fasilitas</th>
                                            </tr>
                                            <tr>
                                                <td>Fasilitas Tersedia</td>
                                                @foreach ($properties as $property)
                                                    <td>
                                                        @if ($property->amenities->count() > 0)
                                                            <ul class="list-unstyled">
                                                                @foreach ($property->amenities as $amenity)
                                                                    <li><i class="typcn typcn-tick text-success"></i>
                                                                        {{ $amenity->name }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <span class="tx-color-03">Tidak ada fasilitas tambahan</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>

                                            <!-- Penilaian & Ulasan -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Penilaian & Ulasan</th>
                                            </tr>
                                            <tr>
                                                <td>Penilaian Rata-rata</td>
                                                @foreach ($properties as $property)
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="tx-18 mr-2">
                                                                {{ number_format($property->average_rating, 1) }}</div>
                                                            <div>
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    @if ($i <= round($property->average_rating))
                                                                        <i
                                                                            class="typcn typcn-star-full-outline text-warning"></i>
                                                                    @else
                                                                        <i
                                                                            class="typcn typcn-star-outline text-muted"></i>
                                                                    @endif
                                                                @endfor
                                                            </div>
                                                        </div>
                                                        <div class="tx-12 text-muted">{{ $property->reviews_count }}
                                                            {{ Str::plural('ulasan', $property->reviews_count) }}</div>
                                                    </td>
                                                @endforeach
                                            </tr>

                                            <!-- Informasi Tambahan -->
                                            <tr>
                                                <th colspan="{{ count($properties) + 1 }}" class="bg-light">Informasi Tambahan</th>
                                            </tr>
                                            <tr>
                                                <td>Deskripsi</td>
                                                @foreach ($properties as $property)
                                                    <td>
                                                        <div class="tx-13"
                                                            style="max-height: 150px; overflow-y: auto;">
                                                            {{ Str::limit($property->description, 200) }}
                                                            @if (strlen($property->description) > 200)
                                                                <a href="{{ route('user.properties.show', $property->id) }}"
                                                                    class="tx-primary">Baca selengkapnya</a>
                                                            @endif
                                                        </div>
                                                    </td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td>Peraturan</td>
                                                @foreach ($properties as $property)
                                                    <td>
                                                        <div class="tx-13"
                                                            style="max-height: 150px; overflow-y: auto;">
                                                            {{ $property->rules ?? 'Tidak ada peraturan khusus yang disebutkan' }}
                                                        </div>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td></td>
                                                @foreach ($properties as $property)
                                                    <td class="text-center">
                                                        <a href="{{ route('user.bookings.create', $property->id) }}"
                                                            class="btn btn-primary btn-block">Pesan Sekarang</a>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="text-center p-5">
                                    <i class="typcn typcn-warning-outline tx-60 tx-warning"></i>
                                    <h4 class="mg-t-20">Tidak Ada Properti yang Dipilih</h4>
                                    <p class="tx-color-03 mg-b-20">Silakan pilih properti untuk dibandingkan.</p>
                                    <a href="{{ route('user.properties.index') }}" class="btn btn-primary">Telusuri Properti</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
