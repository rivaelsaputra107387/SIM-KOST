{{-- <x-app-layout title="Ketersediaan Properti - {{ $property->name }}">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Kalender Ketersediaan</h2>
                    <p class="az-dashboard-text">Periksa ketersediaan untuk {{ $property->name }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.properties.show', $property->id) }}" class="btn btn-primary">Kembali ke
                        Properti</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Detail Properti</h6>
                        </div>
                        <div class="card-body row">
                            <div class="col-md-4">
                                <div class="media">
                                    @if ($property->getPrimaryImage())
                                        <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                            class="img-fluid rounded" alt="{{ $property->name }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="width: 100%; height: 200px;">
                                            <span class="text-muted">Tidak ada gambar tersedia</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h5>{{ $property->name }}</h5>
                                <p><i class="fa fa-map-marker-alt"></i> {{ $property->address }}, {{ $property->city }}
                                </p>
                                <p><strong>Harga:</strong> Rp {{ number_format($property->monthly_price, 0, ',', '.') }}
                                    / bulan</p>
                                <p><strong>Tipe:</strong> {{ $property->type }}</p>
                                <p><strong>Ukuran:</strong> {{ $property->size }} m²</p>
                                <p><strong>Kamar Tidur:</strong> {{ $property->bedrooms }} | <strong>Kamar Mandi:</strong>
                                    {{ $property->bathrooms }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Kalender Ketersediaan</h6>
                            <span class="tx-12 tx-uppercase">Hijau: Tersedia | Merah: Terpesan</span>
                        </div>
                        <div class="card-body">
                            <div id="availability-calendar"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-sm">
                <div class="col-lg-12">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Pesan Properti Ini</h6>
                        </div>
                        <div class="card-body">
                            <p>Suka dengan yang Anda lihat? Reservasi properti ini sekarang!</p>
                            <a href="{{ route('user.bookings.create', ['property_id' => $property->id]) }}"
                                class="btn btn-primary btn-lg">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('availability-calendar');

            // Convert PHP array to JavaScript array
            const bookedDates = @json($bookedDates);

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 650,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                events: bookedDates.map(date => ({
                    start: date,
                    end: date,
                    display: 'background',
                    backgroundColor: '#dc3545'
                })),
                dayCellClassNames: function(arg) {
                    // Check if the date is in bookedDates
                    const dateStr = arg.date.toISOString().split('T')[0];
                    if (bookedDates.includes(dateStr)) {
                        return ['fc-day-booked'];
                    } else {
                        return ['fc-day-available'];
                    }
                }
            });

            calendar.render();
        });
    </script>
    <style>
        .fc-day-available {
            background-color: #f8fcf8 !important;
        }

        .fc-day-booked {
            background-color: #fdf3f3 !important;
            color: #dc3545;
        }

        #availability-calendar {
            margin: 0 auto;
            max-width: 100%;
        }
    </style>
</x-app-layout> --}}
