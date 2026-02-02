<x-admin-layout title="Manajemen Review">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Review</h1>
        <a href="{{ route('admin.reviews.statistics') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm">
            <i class="fas fa-chart-bar fa-sm text-white-50"></i> Lihat Statistik
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Review</h6>
        </div>
        <div class="card-body">
            <!-- Filter dan Pencarian -->
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <select name="property_id" class="form-control">
                            <option value="">Semua Properti</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}" {{ request('property_id') == $property->id ? 'selected' : '' }}>
                                    {{ $property->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="rating" class="form-control">
                            <option value="">Semua Rating</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                    {{ $i }} Bintang
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                                Dipublikasikan
                            </option>
                            <option value="unpublished" {{ request('status') == 'unpublished' ? 'selected' : '' }}>
                                Tidak Dipublikasikan
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <input type="text" name="search" class="form-control" placeholder="Cari review..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search fa-sm"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            @if ($message = session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ $message }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if ($message = session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Info!</strong> {{ $message }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Tabel Review -->
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Properti</th>
                            <th>User</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td>{{ $review->id }}</td>
                                <td>{{ $review->property->name }}</td>
                                <td>{{ $review->user->name }}</td>
                                <td>
                                    <div class="text-warning">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="typcn typcn-star{{ $i <= $review->rating ? '-full' : '-outline' }} tx-warning"></i>
                                        @endfor
                                        <span class="ml-1">{{ $review->rating }}.0/5</span>
                                    </div>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($review->review_text, 50) }}</td>
                                <td>
                                    @if($review->is_published)
                                        <span class="badge badge-success">Dipublikasikan</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Dipublikasikan</span>
                                    @endif
                                </td>
                                <td>{{ $review->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.reviews.show', $review->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.reviews.toggle-publish', $review->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $review->is_published ? 'btn-secondary' : 'btn-success' }}" title="{{ $review->is_published ? 'Batalkan Publikasi' : 'Publikasikan' }}">
                                                <i class="fas {{ $review->is_published ? 'fa-times' : 'fa-check' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reviews.flag', $review->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-warning" title="Tandai Review">
                                                <i class="fas fa-flag"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data review</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $reviews->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Konfirmasi hapus
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Anda yakin ingin menghapus review ini?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</x-admin-layout>
