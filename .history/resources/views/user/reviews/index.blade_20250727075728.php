<x-app-layout title="Ulasan Saya">
    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Ulasan Saya</h2>
                    <p class="az-dashboard-text">Kelola ulasan properti Anda</p>
                </div>
                <div>
                    <a href="{{ route('user.bookings.index') }}" class="btn rounded btn-primary">Kembali ke Pemesanan</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                @forelse($reviews as $review)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                @if ($review->property->getPrimaryImage())
                                    <img src="{{ asset('storage/' . $review->property->getPrimaryImage()->image_path) }}"
                                        class="img-fluid rounded mb-3" alt="{{ $review->property->name }}">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="height: 200px; width: 100%;">
                                        <span class="text-muted">Tidak ada gambar</span>
                                    </div>
                                @endif
                                <h5 class="card-title">{{ $review->property->name }}</h5>
                                <div class="mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fa fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                                <p class="card-text text-muted">{{ $review->created_at->format('d M Y') }}</p>
                                <p>
                                    @if ($review->is_published)
                                        <span class="badge badge-success">Dipublikasikan</span>
                                    @else
                                        <span class="badge badge-warning">Dalam Peninjauan</span>
                                    @endif
                                </p>
                                {!! \Illuminate\Support\Str::limit($review->review_text, 30) !!}
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a href="{{ route('user.reviews.property', $review->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa fa-home"></i>
                                    </a>
                                    <a href="{{ route('user.reviews.show', $review->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route('user.reviews.edit', $review->id) }}"
                                        class="btn btn-sm btn-outline-info">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDelete('{{ $review->id }}')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $review->id }}"
                                        action="{{ route('user.reviews.destroy', $review->id) }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="text-center p-5 col-12 mb-5">
                        <div class="d-flex justify-content-center p-5 col-12 mb-5 ">
                            <div
                                class="wd-100 ht-100 d-flex align-items-center justify-content-center rounded-circle bg-light">
                                <i class="fa fa-comment fa-5x text-muted mb-5"></i>
                            </div>
                        </div>
                        <h5 class="mg-t-20 mg-b-10">Anda belum menulis ulasan apapun.</h5>
                        <p class="tx-color-03 mg-b-20">Setelah menyelesaikan masa tinggal Anda, Anda dapat mengulas pengalaman Anda untuk membantu orang lain.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('user.properties.index') }}" class="btn rounded btn-primary mr-2">Jelajahi
                                Kontrakan</a>
                            <a href="{{ route('user.bookings.index') }}" class="btn rounded btn-outline-primary">Lihat
                                Booking</a>
                        </div>
                    </div>

                @endforelse
            </div>

            <!-- Pagination -->
            <div class="row">
                <div class="col-12">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(reviewId) {
            if (confirm('Apakah Anda yakin ingin menghapus ulasan ini? Tindakan ini tidak dapat dibatalkan.')) {
                document.getElementById('delete-form-' + reviewId).submit();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            fetch('{{ route('user.reviews.eligible-bookings') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const reviewReminder = document.createElement('div');
                        reviewReminder.className = 'alert alert-info mt-4';
                        reviewReminder.innerHTML = `
                            <h5><i class="fa fa-info-circle"></i> Anda memiliki ${data.length} ${data.length > 1 ? 'pemesanan' : 'pemesanan'} yang telah selesai dan dapat diulas!</h5>
                            <p>Bagikan pengalaman Anda dan bantu orang lain dengan keputusan pemesanan mereka.</p>
                            <a href="{{ route('user.bookings.index') }}" class="btn btn-sm btn-outline-primary">
                                Ulas Masa Tinggal Anda
                            </a>
                        `;
                        document.querySelector('.az-dashboard-one-title').after(reviewReminder);
                    }
                })
                .catch(error => console.error('Error checking eligible bookings:', error));
        });
    </script>
</x-app-layout>
