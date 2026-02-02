<x-app-layout title="Berikan Ulasan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Berikan Ulasan</h2>
                    <p class="az-dashboard-text">Bagikan pengalaman Anda di {{ $booking->property->name }}</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-purple">Kembali ke Pemesanan</a>
                </div>
            </div>

            <div class="row row-sm mg-b-20">
                <div class="col-lg-12 ht-lg-100p">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body pd-20">
                                            <h5 class="card-title mg-b-20">Detail Penginapan Anda</h5>

                                            @if ($booking->property->images->count() > 0)
                                                <img src="{{ asset('storage/' . $booking->property->images->where('is_primary', true)->first()->image_path ?? $booking->property->images->first()->image_path) }}"
                                                    class="img-fluid rounded mb-3" alt="{{ $booking->property->name }}">
                                            @endif

                                            <div class="d-flex justify-content-between">
                                                <span>Properti:</span>
                                                <strong>{{ $booking->property->name }}</strong>
                                            </div>
                                            <hr class="mg-y-10">

                                            <div class="d-flex justify-content-between">
                                                <span>Periode Menginap:</span>
                                                <strong>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</strong>
                                            </div>
                                            <hr class="mg-y-10">

                                            <div class="d-flex justify-content-between">
                                                <span>Durasi:</span>
                                                <strong>{{ $booking->duration_months }} bulan</strong>
                                            </div>
                                            <hr class="mg-y-10">

                                            <div class="alert alert-info" role="alert">
                                                <h6 class="alert-heading">Mengapa memberikan ulasan?</h6>
                                                <p class="mb-0">Umpan balik jujur Anda membantu kami meningkatkan layanan kami dan
                                                    membantu calon penyewa lainnya membuat keputusan yang tepat.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <form action="{{ route('user.bookings.submit-review', $booking->id) }}"
                                        method="POST">
                                        @csrf

                                        <div class="form-group">
                                            <label for="rating">Rating Keseluruhan</label>
                                            <div class="rating-container">
                                                <div class="rating-stars mb-2">
                                                    @for ($i = 5; $i >= 1; $i--)
                                                        <input type="radio" name="rating"
                                                            id="rating-{{ $i }}" value="{{ $i }}"
                                                            {{ old('rating') == $i ? 'checked' : '' }}>
                                                        <label for="rating-{{ $i }}"><i
                                                                class="far fa-star fa-2x"></i></label>
                                                    @endfor
                                                </div>
                                                <div class="rating-text">
                                                    <span
                                                        id="rating-value">{{ old('rating', 0) > 0 ? old('rating') . '/5' : 'Pilih rating' }}</span>
                                                    <span
                                                        id="rating-description">{{ old('rating') == 5
                                                            ? 'Sangat Baik'
                                                            : (old('rating') == 4
                                                                ? 'Baik Sekali'
                                                                : (old('rating') == 3
                                                                    ? 'Baik'
                                                                    : (old('rating') == 2
                                                                        ? 'Cukup'
                                                                        : (old('rating') == 1
                                                                            ? 'Buruk'
                                                                            : '')))) }}</span>
                                                </div>
                                            </div>
                                            @error('rating')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="review_text">Ulasan Anda</label>
                                            <textarea name="review_text" id="review_text" rows="6"
                                                class="form-control @error('review_text') is-invalid @enderror" required>{{ old('review_text') }}</textarea>
                                            @error('review_text')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">
                                                Silakan bagikan pengalaman Anda. Apa yang Anda sukai/tidak sukai? Apakah properti sesuai dengan
                                                yang diiklankan? Bagaimana lingkungan sekitarnya? Ada tips untuk penyewa masa depan? (Minimal 10
                                                karakter)
                                            </small>
                                        </div>

                                        <div class="alert alert-secondary" role="alert">
                                            <i class="fa fa-info-circle"></i> Ulasan Anda akan ditampilkan di halaman
                                            properti dan dapat membantu calon penyewa lainnya. Nama Anda akan
                                            ditampilkan bersama ulasan Anda.
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-az-primary btn-block">Kirim
                                                Ulasan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('css')
        <style>
            /* Star rating styling */
            .rating-stars {
                display: inline-block;
                direction: rtl;
            }

            .rating-stars input[type="radio"] {
                display: none;
            }

            .rating-stars label {
                color: #ddd;
                cursor: pointer;
                padding: 0 2px;
                margin: 0;
            }

            .rating-stars label:hover,
            .rating-stars label:hover~label,
            .rating-stars input[type="radio"]:checked~label {
                color: #ffc107;
            }

            .rating-stars label i.far.fa-star {
                font-size: 30px;
            }

            .rating-text {
                margin-top: 5px;
                font-weight: bold;
            }

            .rating-text #rating-description {
                margin-left: 10px;
                color: #6c757d;
            }
        </style>
    @endsection

    @section('scripts')
        <script>
            $(document).ready(function() {
                // Rating stars functionality
                $('.rating-stars input[type="radio"]').change(function() {
                    var rating = $(this).val();
                    var descriptions = ['', 'Buruk', 'Cukup', 'Baik', 'Baik Sekali', 'Sangat Baik'];

                    $('#rating-value').text(rating + '/5');
                    $('#rating-description').text(descriptions[rating]);
                });

                // Initialize rating if there's an old value
                var oldRating = {{ old('rating', 0) }};
                if (oldRating > 0) {
                    $('#rating-' + oldRating).prop('checked', true);
                }

                // Character counter for review text
                $('#review_text').on('input', function() {
                    var text = $(this).val();
                    var charCount = text.length;
                    var minChars = 10;

                    if (charCount < minChars) {
                        $(this).addClass('is-invalid');
                        $(this).siblings('.form-text').text('Ulasan Anda terlalu pendek. Silakan tulis minimal ' +
                            minChars + ' karakter. Jumlah karakter saat ini: ' + charCount);
                    } else {
                        $(this).removeClass('is-invalid');
                        $(this).siblings('.form-text').text(
                            'Silakan bagikan pengalaman Anda. Apa yang Anda sukai/tidak sukai? Apakah properti sesuai dengan yang diiklankan? Bagaimana lingkungan sekitarnya? Ada tips untuk penyewa masa depan?'
                            );
                    }
                });
            });
        </script>
    @endsection
</x-app-layout>
