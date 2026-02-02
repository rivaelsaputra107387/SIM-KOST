<x-app-layout title="Buat Ulasan">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Buat Ulasan</h2>
                    <p class="az-dashboard-text">Bagikan pengalaman Anda tentang properti ini</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.reviews.index') }}" class="btn btn-secondary btn-sm">Kembali ke Ulasan</a>
                </div>
            </div><!-- az-dashboard-one-title -->

            <div class="row row-sm mg-b-20">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('user.reviews.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                                <div class="form-group">
                                    <label class="form-label">Properti</label>
                                    <input type="text" class="form-control" value="{{ $property->name }}" readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Periode Booking</label>
                                    <input type="text" class="form-control"
                                        value="{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Rating <span class="text-danger">*</span></label>
                                    <div class="rating-container">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating1" value="1" required>
                                            <label class="form-check-label" for="rating1">
                                                <i class="fa fa-star"></i> 1
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating2" value="2">
                                            <label class="form-check-label" for="rating2">
                                                <i class="fa fa-star"></i> 2
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating3" value="3">
                                            <label class="form-check-label" for="rating3">
                                                <i class="fa fa-star"></i> 3
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating4" value="4">
                                            <label class="form-check-label" for="rating4">
                                                <i class="fa fa-star"></i> 4
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating5" value="5">
                                            <label class="form-check-label" for="rating5">
                                                <i class="fa fa-star"></i> 5
                                            </label>
                                        </div>
                                    </div>
                                    @error('rating')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="review_text" class="form-label">Ulasan Anda <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('review_text') is-invalid @enderror" id="review_text"
                                        name="review_text" rows="5" placeholder="Silakan bagikan pengalaman Anda dengan properti ini..."
                                        required minlength="10" maxlength="1000">{{ old('review_text') }}</textarea>
                                    <small class="text-muted">Min 10 karakter, maks 1000 karakter</small>
                                    @error('review_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                    <a href="{{ route('user.bookings.index') }}" class="btn btn-light">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-transparent">
                            <h6 class="card-title mb-0">Detail Properti</h6>
                        </div>
                        <div class="card-body">
                            @if($property->getPrimaryImage())
                                <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                    alt="{{ $property->name }}" class="img-fluid rounded mb-3">
                            @endif
                            <h5>{{ $property->name }}</h5>
                            <p class="text-muted"><i class="fa fa-map-marker-alt"></i> {{ $property->address }}, {{ $property->city }}</p>

                            <div class="property-features mt-3">
                                <div><i class="fa fa-bed"></i> {{ $property->bedrooms }} Kamar Tidur</div>
                                <div><i class="fa fa-bath"></i> {{ $property->bathrooms }} Kamar Mandi</div>
                                <div><i class="fa fa-expand"></i> {{ $property->size }} m²</div>
                                <div><i class="fa fa-building"></i> {{ $property->type }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- az-content-body -->
    </div>
</x-app-layout>
