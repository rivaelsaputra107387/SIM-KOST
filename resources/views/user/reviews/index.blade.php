<x-app-layout title="Ulasan Saya">
    <style>
      :root {
                --primary-dark: #ffb603;
                --primary-gold: #ffb603;
                --gold-hover: #e6a302;
                --light-bg: #f8f9fc;
                --text-dark: #071658;
                --text-muted: #6c757d;
                --border-light: rgba(7, 22, 88, 0.1);
                --shadow-light: rgba(7, 22, 88, 0.08);
            }

        .review-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0a1d70 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
        }

        .review-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .review-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .btn-custom-primary {
            background-color: var(--accent-yellow);
            border-color: var(--accent-yellow);
            color: var(--primary-blue);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-custom-primary:hover {
            background-color: #e6a302;
            border-color: #e6a302;
            color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 182, 3, 0.3);
        }

        .btn-custom-outline {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            background: transparent;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-custom-outline:hover {
            background-color: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(7, 22, 88, 0.2);
        }

        .review-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
        }

        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .review-card-img {
            height: 180px;
            object-fit: cover;
            width: 100%;
            border-radius: 10px;
        }

        .review-card-body {
            padding: 1.5rem;
        }

        .review-card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .star-rating {
            margin-bottom: 0.75rem;
        }

        .star-rating .fa-star {
            font-size: 1.1rem;
            margin-right: 2px;
        }

        .star-rating .text-warning {
            color: var(--accent-yellow) !important;
        }

        .review-date {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .status-published {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .review-text {
            color: var(--text-primary);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-action-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .btn-action-primary:hover {
            background-color: #0a1d70;
            border-color: #0a1d70;
            color: white;
        }

        .btn-action-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: white;
        }

        .btn-action-info:hover {
            background-color: #138496;
            border-color: #138496;
            color: white;
        }

        .btn-action-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .btn-action-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--light-blue);
            border-radius: 20px;
            margin: 2rem 0;
        }

        .empty-state-icon {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .empty-state-icon i {
            font-size: 3rem;
            color: var(--text-secondary);
        }

        .empty-state h5 {
            color: var(--primary-blue);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: var(--text-secondary);
            font-size: 1rem;
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .alert-custom {
            border: none;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 2rem;
        }

        .alert-success-custom {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger-custom {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-info-custom {
            background: linear-gradient(135deg, var(--light-blue) 0%, #e8ecff 100%);
            color: var(--primary-blue);
            border-left: 4px solid var(--accent-yellow);
        }

        .pagination-wrapper {
            margin-top: 3rem;
            display: flex;
            justify-content: center;
        }

        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        @media (max-width: 768px) {
            .review-header {
                padding: 1.5rem 0;
            }

            .review-title {
                font-size: 1.5rem;
            }

            .action-buttons {
                justify-content: center;
            }

            .empty-state {
                padding: 3rem 1rem;
            }
        }

        .az-dashboard-one-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #0d2470 100%);
            border-radius: 16px;
            color: white;
            box-shadow: 0 8px 32px rgba(7, 22, 88, 0.2);
        }
    </style>

    <div class="container">
        <div class="az-content-body">
            <div class="az-dashboard-one-title">
                <div>
                    <h2 class="az-dashboard-title">Ulasan Saya</h2>
                    <p class="az-dashboard-text"> Kelola ulasan properti Anda</p>
                </div>
            </div>


                @if (session('success'))
                    <div class="alert alert-custom alert-success-custom alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle mr-2"></i>{{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-custom alert-danger-custom alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-circle mr-2"></i>{{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row">
                    @forelse($reviews as $review)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card review-card h-100">
                                <div class="review-card-body">
                                    @if ($review->property->getPrimaryImage())
                                        <img src="{{ asset('storage/' . $review->property->getPrimaryImage()->image_path) }}"
                                            class="review-card-img mb-3" alt="{{ $review->property->name }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                                            style="height: 180px;">
                                            <div class="text-center">
                                                <i class="fa fa-image fa-3x text-muted mb-2"></i>
                                                <p class="text-muted mb-0">Tidak ada gambar</p>
                                            </div>
                                        </div>
                                    @endif

                                    <h5 class="review-card-title">{{ $review->property->name }}</h5>

                                    <div class="star-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fa fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>

                                    <p class="review-date">{{ $review->created_at->format('d M Y') }}</p>

                                    <div class="mb-3">
                                        @if ($review->is_published)
                                            <span class="status-badge status-published">
                                                <i class="fa fa-check-circle mr-1"></i>Dipublikasikan
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                <i class="fa fa-clock mr-1"></i>Dalam Peninjauan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="review-text">
                                        {!! \Illuminate\Support\Str::limit($review->review_text, 100) !!}
                                    </div>

                                    <div class="action-buttons">
                                        {{-- <a href="{{ route('user.reviews.property', $review->id) }}"
                                    class="btn btn-action btn-action-primary" title="Lihat Properti">
                                    <i class="fa fa-home"></i>
                                </a> --}}
                                        <a href="{{ route('user.reviews.show', $review->id) }}"
                                            class="btn btn-action btn-action-primary" title="Lihat Detail">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('user.reviews.edit', $review->id) }}"
                                            class="btn btn-action btn-action-info" title="Edit Ulasan">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-action btn-action-danger"
                                            onclick="confirmDelete('{{ $review->id }}')" title="Hapus Ulasan">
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
                        <div class="col-12">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fa fa-comment"></i>
                                </div>
                                <h5>Anda belum menulis ulasan apapun.</h5>
                                <p>Setelah menyelesaikan masa tinggal Anda, Anda dapat mengulas pengalaman Anda untuk
                                    membantu orang lain membuat keputusan yang tepat.</p>
                                <div class="d-flex justify-content-center flex-wrap">
                                    <a href="{{ route('user.properties.index') }}" class="btn btn-custom-primary mr-3">
                                        <i class="fa fa-search mr-2"></i>Jelajahi Kontrakan
                                    </a>
                                    <a href="{{ route('user.bookings.index') }}" class="btn btn-custom-outline">
                                        <i class="fa fa-calendar mr-2"></i>Lihat Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if ($reviews->hasPages())
                    <div class="pagination-wrapper">
                        {{ $reviews->links() }}
                    </div>
                @endif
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
                        reviewReminder.className = 'alert alert-custom alert-info-custom';
                        reviewReminder.innerHTML = `
                            <div class="d-flex align-items-start">
                                <i class="fa fa-info-circle fa-2x mr-3" style="color: var(--accent-yellow);"></i>
                                <div class="flex-grow-1">
                                    <h5 class="mb-2">
                                        <strong>Anda memiliki ${data.length} ${data.length > 1 ? 'pemesanan' : 'pemesanan'} yang dapat diulas!</strong>
                                    </h5>
                                    <p class="mb-3">Bagikan pengalaman Anda dan bantu orang lain dengan keputusan pemesanan mereka.</p>
                                    <a href="{{ route('user.bookings.index') }}" class="btn btn-custom-primary">
                                        <i class="fa fa-star mr-2"></i>Ulas Masa Tinggal Anda
                                    </a>
                                </div>
                            </div>
                        `;

                        const container = document.querySelector('.container-custom');
                        const firstAlert = container.querySelector('.alert');
                        if (firstAlert) {
                            firstAlert.parentNode.insertBefore(reviewReminder, firstAlert.nextSibling);
                        } else {
                            container.insertBefore(reviewReminder, container.firstChild);
                        }
                    }
                })
                .catch(error => console.error('Error checking eligible bookings:', error));
        });

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</x-app-layout>
