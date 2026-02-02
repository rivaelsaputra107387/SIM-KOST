<x-app-layout title="Edit Ulasan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Edit Ulasan</h2>
                    <p class="az-dashboard-text">Perbarui ulasan untuk properti "{{ $review->property->name }}"</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.reviews.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            @if ($review->property->getPrimaryImage())
                                <img src="{{ asset('storage/' . $review->property->getPrimaryImage()->image_path) }}"
                                    class="img-fluid rounded" alt="{{ $review->property->name }}">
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
                            <p>Kode Booking: <span class="font-weight-bold">{{ $review->booking->booking_code }}</span>
                            </p>
                            <p>Periode Sewa:
                                <span class="font-weight-bold">
                                    {{ \Carbon\Carbon::parse($review->booking->start_date)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($review->booking->end_date)->format('d M Y') }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('user.reviews.update', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="rating">Rating (1-5)</label>
                            <div class="rating-input d-flex align-items-center">
                                <div class="rating-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" id="star{{ $i }}" name="rating"
                                            value="{{ $i }}"
                                            {{ old('rating', $review->rating) == $i ? 'checked' : '' }} />
                                        <label for="star{{ $i }}" class="fa fa-star"></label>
                                    @endfor
                                </div>
                                <span class="ml-3" id="rating-value">{{ old('rating', $review->rating) }}/5</span>
                            </div>
                            @error('rating')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="review_text">Ulasan</label>
                            <textarea name="review_text" id="review_text" rows="5" class="form-control"
                                placeholder="Bagikan pengalaman Anda tinggal di properti ini...">{{ old('review_text', $review->review_text) }}</textarea>
                            @error('review_text')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimal 10 karakter dan maksimal 1000 karakter.</small>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('user.reviews.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @section('css')
        <style>
            .rating-stars {
                display: inline-block;
                direction: rtl;
            }

            .rating-stars input {
                display: none;
            }

            .rating-stars label {
                color: #ddd;
                font-size: 24px;
                padding: 0 2px;
                cursor: pointer;
            }

            .rating-stars label:hover,
            .rating-stars label:hover~label,
            .rating-stars input:checked~label {
                color: #ffc107;
            }

            .rating-stars label.active {
                color: #ffc107;
            }
        </style>
    @endsection

    @section('js')
        <script>
            // Script untuk update tampilan rating
            $(document).ready(function() {
                // Set bintang aktif awal
                updateStars({{ old('rating', $review->rating) }});

                // Handle klik bintang
                $('.rating-stars input').change(function() {
                    let rating = $(this).val();
                    updateStars(rating);
                    $('#rating-value').text(rating + '/5');
                });

                function updateStars(rating) {
                    $('.rating-stars label').removeClass('active');
                    $('.rating-stars input').each(function() {
                        if ($(this).val() <= rating) {
                            $(this).next('label').addClass('active');
                        }
                    });
                }
            });
        </script>
    @endsection
</x-app-layout>
