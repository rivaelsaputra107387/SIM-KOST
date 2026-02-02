<x-app-layout title="Hasil Pencarian">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Hasil Pencarian</h2>
                    <p class="az-dashboard-text">Hasil untuk: "{{ $query }}"</p>
                </div>
            </div>

            <!-- Main search results -->
            <div class="row row-sm mg-b-20">
                <!-- Properties -->
                <div class="col-lg-12 mg-t-20 mg-lg-t-0">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Properti</h6>
                            @if ($properties->count() > 0)
                                <span class="card-text">{{ $properties->count() }} hasil ditemukan</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($properties->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mg-b-0">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Jenis</th>
                                                <th>Alamat</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($properties as $property)
                                                <tr>
                                                    <td>{{ $property->name }}</td>
                                                    <td>{{ $property->type }}</td>
                                                    <td>{{ $property->address }}, {{ $property->city }}</td>
                                                    <td>Rp {{ number_format($property->monthly_price, 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $property->status === 'available' ? 'success' : ($property->status === 'warning' ? 'warning' : 'info') }}">
                                                            {{ ucfirst($property->status) }}
                                                        </span>

                                                    </td>
                                                    <td>
                                                        <a href="{{ route('user.properties.show', $property->id) }}"
                                                            class="btn btn-sm btn-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada properti yang ditemukan untuk "{{ $query }}"</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Bookings -->
                <div class="col-lg-12 mg-t-20">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Pemesanan Anda</h6>
                            @if ($bookings->count() > 0)
                                <span class="card-text">{{ $bookings->count() }} hasil ditemukan</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($bookings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mg-b-0">
                                        <thead>
                                            <tr>
                                                <th>Kode Pemesanan</th>
                                                <th>Properti</th>
                                                <th>Periode</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bookings as $booking)
                                                <tr>
                                                    <td>{{ $booking->booking_code }}</td>
                                                    <td>{{ $booking->property->name }}</td>
                                                    <td>{{ $booking->start_date->format('d M Y') }} -
                                                        {{ $booking->end_date->format('d M Y') }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'pending' ? 'warning' : ($booking->status == 'cancelled' ? 'danger' : 'info')) }}">
                                                            {{ ucfirst($booking->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('user.bookings.show', $booking->id) }}"
                                                            class="btn btn-sm btn-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada pemesanan yang ditemukan untuk "{{ $query }}"</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Payments -->
                <div class="col-lg-12 mg-t-20">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Pembayaran Anda</h6>
                            @if ($payments->count() > 0)
                                <span class="card-text">{{ $payments->count() }} hasil ditemukan</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($payments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mg-b-0">
                                        <thead>
                                            <tr>
                                                <th>Kode Pembayaran</th>
                                                <th>Pemesanan</th>
                                                <th>Jumlah</th>
                                                <th>Metode</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($payments as $payment)
                                                <tr>
                                                    <td>{{ $payment->payment_code }}</td>
                                                    <td>{{ $payment->booking->booking_code }}</td>
                                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                                    <td>{{ $payment->payment_method }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $payment->status == 'verified' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                                            {{ ucfirst($payment->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('user.payments.show', $payment->id) }}"
                                                            class="btn btn-sm btn-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada pembayaran yang ditemukan untuk "{{ $query }}"</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="col-lg-12 mg-t-20">
                    <div class="card card-dashboard-five">
                        <div class="card-header">
                            <h6 class="card-title">Ulasan Anda</h6>
                            @if ($reviews->count() > 0)
                                <span class="card-text">{{ $reviews->count() }} hasil ditemukan</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($reviews->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mg-b-0">
                                        <thead>
                                            <tr>
                                                <th>Properti</th>
                                                <th>Rating</th>
                                                <th>Ulasan</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reviews as $review)
                                                <tr>
                                                    <td>{{ $review->property->name }}</td>
                                                    <td>
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $review->rating)
                                                                <i class="fas fa-star text-warning"></i>
                                                            @else
                                                                <i class="far fa-star text-warning"></i>
                                                            @endif
                                                        @endfor
                                                    </td>
                                                    <td>{{ \Illuminate\Support\Str::limit($review->review_text, 50) }}
                                                    </td>
                                                    <td>{{ $review->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('user.reviews.show', $review->id) }}"
                                                            class="btn btn-sm btn-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Tidak ada ulasan yang ditemukan untuk "{{ $query }}"</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
