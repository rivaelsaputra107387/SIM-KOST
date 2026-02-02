<x-admin-layout title="Detail Review">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Review</h1>
        <a href="{{ route('admin.reviews.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Review</h6>
                    <div>
                        <form action="{{ route('admin.reviews.toggle-publish', $review->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $review->is_published ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $review->is_published ? 'fa-times' : 'fa-check' }}"></i>
                                {{ $review->is_published ? 'Batalkan Publikasi' : 'Publikasikan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.reviews.flag', $review->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-warning">
                                <i class="fas fa-flag"></i> Tandai Review
                            </button>
                        </form>
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if ($message = session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Berhasil!</strong> {{ $message }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <h5 class="text-dark">Review untuk Properti: <a href="{{ route('admin.properties.show', $review->property_id) }}">{{ $review->property->name }}</a></h5>
                    </div>

                    <div class="mb-3">
                        <div class="mb-2">Rating:</div>
                        <div class="text-warning h4">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="typcn typcn-star{{ $i <= $review->rating ? '-full' : '-outline' }} tx-warning"></i>
                            @endfor
                            <span class="ml-1">{{ $review->rating }}.0/5</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="mb-2">Isi Review:</div>
                        <div class="p-3 bg-light rounded">
                            {{ $review->review_text }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="mb-1 text-muted">Oleh:</div>
                                <div>{{ $review->user->name }} ({{ $review->user->email }})</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="mb-1 text-muted">Booking:</div>
                                <div>Kode: {{ $review->booking->booking_code }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="mb-1 text-muted">Tanggal Review:</div>
                                <div>{{ $review->created_at->format('d M Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="mb-1 text-muted">Status:</div>
                                <div>
                                    @if($review->is_published)
                                        <span class="badge badge-success">Dipublikasikan</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Dipublikasikan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Respon Admin</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.reviews.respond', $review->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="response">Balas Review:</label>
                            <textarea class="form-control @error('response') is-invalid @enderror" id="response" name="response" rows="5" placeholder="Masukkan respon untuk review ini..."></textarea>
                            @error('response')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane"></i> Kirim Respon
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Konfirmasi hapus
            const deleteForm = document.querySelector('.delete-form');
            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm('Anda yakin ingin menghapus review ini?')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
</x-admin-layout>
