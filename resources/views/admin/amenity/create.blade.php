{{-- <x-admin-layout title="Tambah Fasilitas Baru">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Fasilitas Baru</h1>
        <a href="{{ route('admin.amenities.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Fasilitas</h6>
        </div>
        <div class="card-body">
            @if ($error = session()->get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {!! $error !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('admin.amenities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Fasilitas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="icon">Icon Fasilitas</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input @error('icon') is-invalid @enderror"
                            id="icon" name="icon" accept="image/*">
                        <label class="custom-file-label" for="icon">Pilih file...</label>
                        @error('icon')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <small class="form-text text-muted">Format yang diterima: jpeg, png, jpg, svg. Ukuran maksimal:
                        1MB</small>
                </div>

                <div class="mt-4">
                    <div id="icon-preview" class="mb-3 d-none">
                        <div class="border p-3 text-center" style="max-width: 200px;">
                            <img id="preview-image" src="#" alt="Icon Preview" class="img-fluid">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.amenities.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File input preview
            const iconInput = document.getElementById('icon');
            const iconPreview = document.getElementById('icon-preview');
            const previewImage = document.getElementById('preview-image');
            const fileLabel = document.querySelector('.custom-file-label');

            iconInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    fileLabel.textContent = file.name;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        iconPreview.classList.remove('d-none');
                    }
                    reader.readAsDataURL(file);
                } else {
                    fileLabel.textContent = 'Pilih file...';
                    iconPreview.classList.add('d-none');
                }
            });
        });
    </script>
</x-admin-layout> --}}
