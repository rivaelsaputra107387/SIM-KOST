
<x-app-layout title="Ulasan Properti">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Ulasan Properti</h2>
                    <p class="az-dashboard-text">Semua ulasan untuk "{{ $property->name }}"</p>
                </div>
                <div class="az-content-header-right">
                    <a href="{{ route('user.properties.show', $property->id) }}" class="btn btn-secondary btn-sm">
                        Kembali ke Detail Properti
                    </a>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($property->getPrimaryImage())
                                <img src="{{ asset('storage/' . $property->getPrimaryImage()->image_path) }}"
                                    class="img-fluid rounded" alt="{{ $property->name }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                    style="height: 200px; width: 100%;">
                                    <span class="text-muted">Tidak ada gambar</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h4>{{ $property->name }}</h4>
                            <p class="text-muted">
                                <i class="fa fa-map-marker-alt"></i>
                                {{ $property->address }}, {{ $property->city }}
                            </p>

                            <div class="property-info">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rating">
                                        @php
                                            $avgRating = $property->reviews()->avg('rating') ?: 0;
                                            $fullStars = floor($avgRating);
                                            $halfStar = ceil($avgRating - $fullStars);
                                            $emptyStars = 5 - $fullStars - $halfStar;
                                        @endphp

                                        @for($i = 1; $i <= $fullStars; $i++)
                                            <i class="fa fa-star text-warning"></i>
                                        @endfor

                                        @if($halfStar)
                                            <i class="fa fa-star-half-alt text-warning"></i>
                                        @endif

                                        @for($i = 1; $i <= $emptyStars; $i++)
                                            <i class="fa fa-star text-muted"></i>
                                        @endfor
                                    </div>
                                    <span class="ml-2">{{ number_format($avgRating, 1) }}/5</span>
                                    <span class="ml-2 text-muted">({{ $property->reviews()->count() }} ulasan)</span>
                                </div>
                            </div>

                            <div class="property-features">
                                <div class="row">
                                    <div class="col-6 col-md-4">
                                        <p><i class="fa fa-bed"></i> {{ $property->bedrooms }} Kamar Tidur</p>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <p><i class="fa fa-bath"></i> {{ $property->bathrooms }} Kamar Mandi</p>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <p><i class="fa fa-vector-square"></i> {{ $property->size }} m²</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="mb-4">Semua Ulasan ({{ $reviews->total() }})</h5>

                    @if($reviews->count() > 0)
                        <div class="review-filters mb-4">
                            <div class="d-flex align-items-center">
                                <span class="mr-2">Filter berdasarkan:</span>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ request()->fullUrlWithQuery(['rating' => '']) }}"
                                        class="btn {{ !request('rating') ? 'btn-primary' : 'btn-outline-primary' }}">
                                        Semua
                                    </a>
                                    @for($i = 5; $i >= 1; $i--)
                                        <a href="{{ request()->fullUrlWithQuery(['rating' => $i]) }}"
                                            class="btn {{ request('rating') == $i ? 'btn-primary' : 'btn-outline-primary' }}">
                                            {{ $i }} <i class="fa fa-star"></i>
                                        </a>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="review-list">
                            @foreach($reviews as $review)
                                <div class="review-item card mb-3 {{ $loop->last ? '' : 'border-bottom pb-3' }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar mr-3">
                                                    @if($review->user->profile && $review->user->profile->profile_picture)
                                                        <img src="{{ asset('storage/' . $review->user->profile->profile_picture) }}"
                                                            class="rounded-circle" width="40" height="40" alt="User Profile">
                                                    @else
                                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                                            style="width: 40px; height: 40px;">
                                                            {{ substr($review->user->name, 0, 1) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $review->user->name }}</h6>
                                                    <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                                                </div>
                                            </div>
                                            <div class="rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="fa fa-star text-warning"></i>
                                                    @else
                                                        <i class="fa fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="mb-0">{{ $review->review_text }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $reviews->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            Belum ada ulasan untuk properti ini.
                        </div>
                    @endif

                    @auth
                        @php
                            $userHasBooking = \App\Models\Booking::where('user_id', auth()->id())
                                ->where('property_id', $property->id)
                                ->where('status', 'completed')
                                ->exists();

                            $userHasReview = \App\Models\Review::where('user_id', auth()->id())
                                ->where('property_id', $property->id)
                                ->exists();
                        @endphp

                        @if($userHasBooking && !$userHasReview)
                            <div class="mt-4 text-center">
                                <a href="{{ route('user.reviews.create', ['property_id' => $property->id]) }}"
                                    class="btn btn-primary">
                                    Tulis Ulasan
                                </a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
