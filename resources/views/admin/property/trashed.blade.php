<x-admin-layout title="Property Terhapus">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Property Terhapus</h1>
        <a href="{{ route('admin.properties.index') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar Property
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Property yang Telah Dihapus</h6>
        </div>
        <div class="card-body">
            @if ($success = session()->get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {!! $success !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if ($error = session()->get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {!! $error !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered" id="trashedPropertyTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Harga Bulanan</th>
                            <th>Status</th>
                            <th>Tanggal Dihapus</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties as $property)
                            <tr>
                                <td>{{ $property->id }}</td>
                                <td>
                                    @if ($property->images->where('is_primary', true)->first())
                                        <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                            alt="{{ $property->name }}" class="img-thumbnail" width="100">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $property->name }}</td>
                                <td>{{ $property->city }}, {{ $property->province }}</td>
                                <td>{{ $property->type }}</td>
                                <td>Rp {{ number_format($property->monthly_price, 0, ',', '.') }}</td>
                                <td>
                                    @if($property->status == 'available')
                                        <span class="badge badge-success">Tersedia</span>
                                    @elseif($property->status == 'booked')
                                        <span class="badge badge-warning">Disewa</span>
                                    @elseif($property->status == 'maintenance')
                                        <span class="badge badge-danger">Maintenance</span>
                                    @endif
                                </td>
                                <td>{{ $property->deleted_at ? $property->deleted_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <form action="{{ route('admin.properties.restore', $property->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Apakah Anda yakin ingin memulihkan property ini?')" title="Restore">
                                                <i class="fas fa-undo"></i> Pulihkan
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.properties.force-delete', $property->id) }}" method="POST" class="d-inline ml-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('PERINGATAN: Ini akan menghapus property secara PERMANEN dan tidak dapat dikembalikan. Apakah Anda yakin?')" title="Delete Permanently">
                                                <i class="fas fa-trash-alt"></i> Hapus Permanen
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-trash fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada property yang terhapus</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $properties->links() }}
            </div>

            @if($properties->count() > 0)
                <div class="mt-3">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Informasi:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Property yang terhapus dapat dipulihkan kembali</li>
                            <li>Gunakan "Hapus Permanen" hanya jika Anda yakin property tidak akan dibutuhkan lagi</li>
                            <li>Property yang dihapus permanen tidak dapat dikembalikan</li>
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
