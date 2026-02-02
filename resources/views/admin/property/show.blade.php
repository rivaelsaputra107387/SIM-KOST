<x-admin-layout title="Detail Property">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Property</h1>
        <div>
            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-primary btn-sm mr-2">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Property
            </a>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Property Images -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Foto Property</h6>
                </div>
                <div class="card-body">
                    @if ($property->images->count() > 0)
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
                                        <img src="{{ asset('storage/' . $image->image_path) }}" class="d-block w-100"
                                            style="height: 400px; object-fit: cover;" alt="{{ $property->name }}"
                                            onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')">
                                        @if ($image->is_primary)
                                            <div class="carousel-caption d-none d-md-block">
                                                <span class="badge badge-success">Foto Utama</span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <a class="carousel-control-prev" href="#propertyCarousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#propertyCarousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <div class="row mt-3">
                            @foreach ($property->images as $image)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="img-thumbnail"
                                        alt="Property Image" style="height: 100px; width: 100%; object-fit: cover;">
                                    @if ($image->is_primary)
                                        <div class="text-center mt-1">
                                            <span class="badge badge-success">Foto Utama</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-image fa-4x text-gray-300 mb-3"></i>
                            <p class="text-muted">Tidak ada foto untuk property ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Property Details -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Property</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h4 class="mb-2">{{ $property->name }}</h4>
                        <div class="mb-2">
    <span class="badge badge-primary">{{ $property->type }}</span>

    @if($property->class_type == 'kelas_1')
        <span class="badge badge-warning">Kelas 1 (Premium)</span>
    @elseif($property->class_type == 'kelas_2')
        <span class="badge badge-info">Kelas 2 (Menengah)</span>
    @else
        <span class="badge badge-secondary">Kelas 3 (Ekonomis)</span>
    @endif

    @if ($property->status == 'available')
        <span class="badge badge-success">Tersedia</span>
    @elseif($property->status == 'booked')
        <span class="badge badge-warning">Disewa</span>
    @elseif($property->status == 'maintenance')
        <span class="badge badge-danger">Maintenance</span>
    @endif
</div>
                        <h5 class="font-weight-bold text-primary mb-0">Rp
                            {{ number_format($property->monthly_price, 0, ',', '.') }} / bulan</h5>
                        @if ($property->deposit)
                            <small class="text-muted">Deposit: Rp
                                {{ number_format($property->deposit, 0, ',', '.') }}</small>
                        @endif
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><i class="fas fa-map-marker-alt text-primary mr-2"></i>Lokasi</td>
                            <td>{{ $property->address }}, {{ $property->city }}, {{ $property->province }}
                                @if ($property->postal_code)
                                    {{ $property->postal_code }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-ruler-combined text-primary mr-2"></i>Luas</td>
                            <td>{{ $property->size }} m²</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-bed text-primary mr-2"></i>Kamar Tidur</td>
                            <td>{{ $property->bedrooms }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-bath text-primary mr-2"></i>Kamar Mandi</td>
                            <td>{{ $property->bathrooms }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-calendar-alt text-primary mr-2"></i>Tersedia Mulai</td>
                            <td>{{ $property->available_from ? date('d F Y', strtotime($property->available_from)) : 'Sekarang' }}
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user text-primary mr-2"></i>Dibuat Oleh</td>
                            <td>{{ $property->creator->name ?? 'Unknown' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Description -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Deskripsi</h6>
                </div>
                <div class="card-body">
                    {!! $property->description ?? '<p class="text-muted">Tidak ada deskripsi untuk property ini.</p>' !!}
                </div>
            </div>
        </div>

        <!-- Price Details -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rincian Harga</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>Harga Sewa Bulanan</td>
                            <td class="text-right">Rp {{ number_format($property->monthly_price, 0, ',', '.') }}</td>
                        </tr>
                        @if ($property->deposit)
                            <tr>
                                <td>Deposit</td>
                                <td class="text-right">Rp {{ number_format($property->deposit, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if ($property->additional_fees)
                            <tr>
                                <td>Biaya Tambahan</td>
                                <td class="text-right">Rp {{ number_format($property->additional_fees, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                        <tr class="font-weight-bold">
                            <td>Total Biaya Awal</td>
                            <td class="text-right">Rp
                                {{ number_format($property->monthly_price + ($property->deposit ?? 0) + ($property->additional_fees ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Facilities -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Fasilitas Utama</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-couch fa-fw text-primary mr-2"></i>
                                <span>Furnished: {{ $property->is_furnished ? 'Ya' : 'Tidak' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-snowflake fa-fw text-primary mr-2"></i>
                                <span>AC: {{ $property->has_ac ? 'Ya' : 'Tidak' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-hot-tub fa-fw text-primary mr-2"></i>
                                <span>Water Heater: {{ $property->has_water_heater ? 'Ya' : 'Tidak' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-wifi fa-fw text-primary mr-2"></i>
                                <span>WiFi: {{ $property->has_wifi ? 'Ya' : 'Tidak' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-parking fa-fw text-primary mr-2"></i>
                                <span>Parkir: {{ $property->has_parking ? 'Ya' : 'Tidak' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Amenities -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Fasilitas Tambahan</h6>
                </div>
                <div class="card-body">
                    @if ($property->amenities->count() > 0)
                        <div class="row">
                            @foreach ($property->amenities as $amenity)
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center">
                                        @if ($amenity->icon)
                                            <i class="{{ $amenity->icon }} fa-fw text-primary mr-2"></i>
                                        @else
                                            <i class="fas fa-check-circle fa-fw text-primary mr-2"></i>
                                        @endif
                                        <span>{{ $amenity->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Tidak ada fasilitas tambahan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row row-sm mg-b-20">
        <div class="col-lg-12">
            <div class="card card-dashboard-five">
                <div class="card-header">
                    <h6 class="card-title">Availability Calendar</h6>
                    <span class="tx-12 tx-uppercase">Green: Available | yellow: Pending Booked | Red: Booked</span>
                </div>
                <div class="card-body">
                    <div id="availability-calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Bookings -->
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Booking</h6>
                    <a href="#" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if ($property->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Penyewa</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($property->bookings->take(5) as $booking)
                                        <tr>
                                            <td>{{ $booking->booking_code }}</td>
                                            <td>{{ $booking->user->name }}</td>
                                            <td>{{ date('d M Y', strtotime($booking->start_date)) }} -
                                                {{ date('d M Y', strtotime($booking->end_date)) }}</td>
                                            <td>
                                                @if ($booking->status == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($booking->status == 'confirmed')
                                                    <span class="badge badge-success">Confirmed</span>
                                                @elseif($booking->status == 'cancelled')
                                                    <span class="badge badge-danger">Cancelled</span>
                                                @elseif($booking->status == 'completed')
                                                    <span class="badge badge-info">Completed</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada riwayat booking untuk property ini</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Maintenance Requests -->
        {{-- <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Maintenance</h6>
                    <a href="#" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if ($property->maintenanceRequests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Judul</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($property->maintenanceRequests->take(5) as $maintenance)
                                        <tr>
                                            <td>{{ date('d M Y', strtotime($maintenance->reported_date)) }}</td>
                                            <td>{{ $maintenance->title }}</td>
                                            <td>
                                                @if ($maintenance->status == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($maintenance->status == 'in_progress')
                                                    <span class="badge badge-primary">In Progress</span>
                                                @elseif($maintenance->status == 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @elseif($maintenance->status == 'rejected')
                                                    <span class="badge badge-danger">Rejected</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada riwayat maintenance untuk property ini</p>
                    @endif
                </div>
            </div>
        </div> --}}
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('availability-calendar');

            const confirmedDates = @json($confirmedDates); // merah (booked)
            const pendingDates = @json($pendingDates); // kuning (pending)

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 650,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                // Bisa ditambahkan event background untuk kedua status agar muncul di legend / hover
                dayCellClassNames: function(arg) {
                    const dateStr = arg.date.toISOString().split('T')[0];
                    if (confirmedDates.includes(dateStr)) {
                        return ['fc-day-booked']; // booked = confirmed (merah)
                    } else if (pendingDates.includes(dateStr)) {
                        return ['fc-day-pending']; // pending = kuning
                    } else {
                        return ['fc-day-available']; // available = hijau/polos
                    }
                }
            });

            calendar.render();

            function changeMainImage(src) {
                document.querySelector('.main-image img').src = src;
            }
        });
    </script>

    <style>
        .fc-day-available {
            background-color: #e8f5e9 !important;
            /* hijau muda: available */
        }

        .fc-day-booked {
            background-color: #f8d7da !important;
            /* merah muda: confirmed/booked */
            color: #721c24;
        }

        .fc-day-pending {
            background-color: #fff3cd !important;
            /* kuning: pending */
            color: #856404;
        }


        #availability-calendar {
            margin: 0 auto;
            max-width: 100%;
        }
    </style>
</x-admin-layout>
