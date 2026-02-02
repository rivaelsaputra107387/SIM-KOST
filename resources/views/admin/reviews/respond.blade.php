<x-admin-layout title="Tanggapi Ulasan">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tanggapi Ulasan</h1>
        <a href="{{ route('admin.reviews.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Ulasan</h6>
        </div>
        <div class="card-body">
            {{-- Success message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="mb-4">
                <p><strong>User:</strong> {{ $review->user->name ?? 'N/A' }}</p>
                <p><strong>Properti:</strong> {{ $review->property->name ?? 'N/A' }}</p>
                <p><strong>Rating:</strong> {{ $review->rating }} / 5</p>
                <p><strong>Ulasan:</strong> {{ $review->review_text ?? '-' }}</p>
            </div>

            <form action="{{ route('admin.reviews.respond', $review->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="response">Tanggapan <span class="text-danger">*</span></label>
                    <textarea name="response" id="response" rows="5"
                        class="form-control @error('response') is-invalid @enderror"
                        placeholder="Tulis tanggapan Anda di sini..." required>{{ old('response') }}</textarea>
                    @error('response')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Minimal 10 karakter, maksimal 1000 karakter.</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-reply"></i> Kirim Tanggapan
                </button>
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </form>
        </div>
    </div>
</x-admin-layout>

