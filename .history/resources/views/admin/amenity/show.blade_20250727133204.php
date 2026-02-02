{{-- <x-admin-layout title="Detail Fasilitas">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Fasilitas</h1>
        <div>
            <a href="{{ route('admin.amenities.edit', $amenity->id) }}"
                class="d-none d-sm-inline-block btn btn-primary shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Fasilitas
            </a>
            <a href="{{ route('admin.amenities.index') }}"
                class="d-none d-sm-inline-block btn btn-secondary shadow-sm ml-2">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Fasilitas</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if ($amenity->icon)
                            <img src="{{ asset('storage/' . $amenity->icon) }}" alt="{{ $amenity->name }}"
                                class="img-fluid" style="max-height: 150px;">
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-image fa-5x"></i>
                                <p class="mt-3">Tidak ada icon tersedia</p>
                            </div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 30%;">ID</th>
                                    <td>{{ $amenity->id }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Fasilitas</th>
                                    <td>{{ $amenity->name }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>{{ $amenity->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>{{ $amenity->updated_at->format('d M Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Property</th>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $amenity->properties->count() }} Properties
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <form action="{{ route('admin.amenities.destroy', $amenity->id) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')">
                                <i class="fas fa-trash"></i> Hapus Fasilitas
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Property Terkait</h6>
                </div>
                <div class="card-body">
                    @if ($amenity->properties->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="propertiesTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Nama Property</th>
                                        <th>Lokasi</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($amenity->properties as $property)
                                        <tr>
                                            <td>{{ $property->id }}</td>
                                            <td>
                                                @if ($property->images->where('is_primary', true)->first())
                                                    <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                                        alt="{{ $property->name }}" class="img-thumbnail"
                                                        width="70">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </td>
                                            <td>{{ $property->name }}</td>
                                            <td>{{ $property->city }}, {{ $property->province }}</td>
                                            <td>{{ $property->type }}</td>
                                            <td>
                                                @if ($property->status == 'available')
                                                    <span class="badge badge-success">Tersedia</span>
                                                @elseif($property->status == 'booked')
                                                    <span class="badge badge-warning">Disewa</span>
                                                @elseif($property->status == 'maintenance')
                                                    <span class="badge badge-danger">Maintenance</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.properties.show', $property->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-home fa-3x text-gray-300 mb-3"></i>
                            <p class="mb-0">Belum ada property yang menggunakan fasilitas ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize DataTable for properties if there are any
            if (document.getElementById('propertiesTable')) {
                $('#propertiesTable').DataTable({
                    order: [
                        [0, 'desc']
                    ],
                    pageLength: 10,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
                    }
                });
            }
        });
    </script>
</x-admin-layout> --}}
