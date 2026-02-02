<x-admin-layout title="Statistik Review">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Statistik Review</h1>
        <div>
            <a href="{{ route('admin.reviews.index') }}"
                class="d-none d-sm-inline-block btn btn-secondary shadow-sm mr-2">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
            <form action="{{ route('admin.reviews.export') }}" method="GET" class="d-inline">
                <button type="submit" class="d-none d-sm-inline-block btn btn-success shadow-sm">
                    <i class="fas fa-download fa-sm text-white-50"></i> Export Data
                </button>
            </form>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Review</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalReviews }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Dipublikasikan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $publishedReviews }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Dipublikasikan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $unpublishedReviews }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Rata-rata Rating</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @php
                                    $totalRating = 0;
                                    $totalCount = 0;
                                    foreach ($ratingDistribution as $rating => $count) {
                                        $totalRating += $rating * $count;
                                        $totalCount += $count;
                                    }
                                    $avgRating = $totalCount > 0 ? round($totalRating / $totalCount, 1) : 0;
                                @endphp
                                {{ $avgRating }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Rating Distribution Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Rating</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="ratingDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rating Distribution Table -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Distribusi Rating</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Rating</th>
                                    <th>Jumlah</th>
                                    <th>Persentase</th>
                                    <th>Visualisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 5; $i >= 1; $i--)
                                    <tr>
                                        <td>
                                            <div class="text-warning">
                                                @for ($j = 1; $j <= 5; $j++)
                                                    <i
                                                        class="typcn typcn-star{{ $j <= $i ? '-full' : '-outline' }} tx-warning"></i>
                                                @endfor
                                            </div>
                                        </td>
                                        <td>{{ $ratingDistribution[$i] }}</td>
                                        <td>
                                            @php
                                                $percentage =
                                                    $totalReviews > 0
                                                        ? round(($ratingDistribution[$i] / $totalReviews) * 100, 1)
                                                        : 0;
                                            @endphp
                                            {{ $percentage }}%
                                        </td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" role="progressbar"
                                                    style="width: {{ $percentage }}%"
                                                    aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Property Ratings Table -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rating Properti</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Properti</th>
                                    <th>Jumlah Review</th>
                                    <th>Rating Rata-rata</th>
                                    <th>Visualisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($properties as $property)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.properties.show', $property->id) }}">
                                                {{ $property->name }}
                                            </a>
                                        </td>
                                        <td>{{ $property->reviews_count }}</td>
                                        <td>
                                            <div class="text-warning">
                                                @php
                                                    $avgRating = round($property->reviews_avg_rating, 1);
                                                    $fullStars = floor($avgRating);
                                                    $halfStar = $avgRating - $fullStars >= 0.5;
                                                @endphp

                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $fullStars)
                                                        <i class="typcn typcn-star-full tx-warning"></i>
                                                    @elseif($i == $fullStars + 1 && $halfStar)
                                                        <i class="typcn typcn-star-half tx-warning"></i>
                                                    @else
                                                        <i class="typcn typcn-star-outline tx-warning"></i>
                                                    @endif
                                                @endfor
                                                <span class="ml-1">{{ $avgRating }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" role="progressbar"
                                                    style="width: {{ ($property->reviews_avg_rating / 5) * 100 }}%"
                                                    aria-valuenow="{{ $property->reviews_avg_rating }}"
                                                    aria-valuemin="0" aria-valuemax="5"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $properties->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Review Terbaru</h6>
                </div>
                <div class="card-body">
                    @foreach ($recentReviews as $review)
                        <div class="mb-4 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <strong>{{ $review->user->name }}</strong> untuk
                                    <a href="{{ route('admin.properties.show', $review->property_id) }}">
                                        {{ $review->property->name }}
                                    </a>
                                </div>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="text-warning mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="typcn typcn-star{{ $i <= $review->rating ? '-full' : '-outline' }} tx-warning"></i>
                                @endfor
                            </div>
                            <p class="mb-1">{{ \Illuminate\Support\Str::limit($review->review_text, 100) }}</p>
                            <div>
                                <a href="{{ route('admin.reviews.show', $review->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-primary btn-sm">
                            Lihat Semua Review
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart untuk distribusi rating
            var ctx = document.getElementById('ratingDistributionChart');
            var myBarChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ["5 Bintang", "4 Bintang", "3 Bintang", "2 Bintang", "1 Bintang"],
                    datasets: [{
                        label: "Jumlah Review",
                        backgroundColor: "#f6c23e",
                        hoverBackgroundColor: "#dda20a",
                        borderColor: "#f6c23e",
                        data: [
                            {{ $ratingDistribution[5] }},
                            {{ $ratingDistribution[4] }},
                            {{ $ratingDistribution[3] }},
                            {{ $ratingDistribution[2] }},
                            {{ $ratingDistribution[1] }},
                        ],
                    }],
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</x-admin-layout>
