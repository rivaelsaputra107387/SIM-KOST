<x-app-layout title="Detail Ulasan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Detail Ulasan</h2>
                    <p class="az-dashboard-text">Lihat detail ulasan yang telah Anda berikan</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.reviews.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
                    <a href="{{ route('user.reviews.edit', $review->id) }}" class="btn btn-primary btn-sm">Edit Ulasan</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($review->property->getPrimaryImage())
                                <img src="{{ asset('storage/' . $review->property->getPrimaryImage()->image_path) }}"
                                    class="img-fluid rounded mb-3" alt="{{ $review->property->name }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                    style="height: 200px; width: 100%;">
                                    <span class="text-muted">Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h4>{{ $review->property->name }}</h4>
                            <p class="text-muted">
                                <i class="fa fa-map-marker-alt"></i>
                                {{ $review->property->address }}, {{ $review->property->city }}
                            </p>

                            <div class="my-3">
                                <h5>Detail Booking</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Kode Booking</th>
                                            <td>{{ $review->booking->booking_code }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Mulai</th>
                                            <td>{{ \Carbon\Carbon::parse($review->booking->start_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Selesai</th>
                                            <td>{{ \Carbon\Carbon::parse($review->booking->end_date)->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Durasi</th>
                                            <td>{{ $review->booking->duration_months }} bulan</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5>Ulasan Anda</h5>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fa fa-star text-warning"></i>
                                                @else
                                                    <i class="fa fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="ml-2">{{ $review->rating }}/5</span>
                                    </div>

                                    <p class="mb-2">{{ $review->review_text }}</p>

                                    <div class="text-muted small">
                                        <p>Ditulis pada: {{ $review->created_at->format('d M Y, H:i') }}</p>
                                        @if($review->created_at != $review->updated_at)
                                            <p>Diperbarui pada: {{ $review->updated_at->format('d M Y, H:i') }}</p>
                                        @endif

                                        <p>Status:
                                            @if($review->is_published)
                                                <span class="badge badge-success">Dipublikasikan</span>
                                            @else
                                                <span class="badge badge-warning">Tertunda Moderasi</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 text-right">
                            <form action="{{ route('user.reviews.destroy', $review->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus Ulasan</button>
                            </form>
                            <a href="{{ route('user.reviews.edit', $review->id) }}" class="btn btn-primary">Edit Ulasan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>




