    {{-- <x-admin-layout title="Daftar Fasilitas">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Daftar Fasilitas</h1>
            <a href="{{ route('admin.amenities.create') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Fasilitas Baru
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Fasilitas Tersedia</h6>
                <div>
                    <button type="button" class="btn btn-danger btn-sm" id="bulkDeleteButton" disabled>
                        <i class="fas fa-trash"></i> Hapus yang Dipilih
                    </button>
                </div>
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

                <form id="bulkDeleteForm" action="{{ route('admin.amenities.bulk-destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="table-responsive">
                        <table class="table table-bordered" id="amenityTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>ID</th>
                                    <th>Icon</th>
                                    <th>Nama Fasilitas</th>
                                    <th>Jumlah Property</th>
                                    <th>Dibuat Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($amenities as $amenity)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}"
                                                class="amenity-checkbox">
                                        </td>
                                        <td>{{ $amenity->id }}</td>
                                        <td>
                                            @if ($amenity->icon)
                                                <img src="{{ asset('storage/' . $amenity->icon) }}"
                                                    alt="{{ $amenity->name }}" class="img-thumbnail" width="50">
                                            @else
                                                <span class="text-muted">No Icon</span>
                                            @endif
                                        </td>
                                        <td>{{ $amenity->name }}</td>
                                        <td>{{ $amenity->properties->count() }}</td>
                                        <td>{{ $amenity->created_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.amenities.show', $amenity->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.amenities.edit', $amenity->id) }}"
                                                    class="btn btn-primary btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.amenities.destroy', $amenity->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')"
                                                        title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data fasilitas yang tersedia</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>

                <div class="mt-4">
                    {{ $amenities->links() }}
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectAll = document.getElementById('selectAll');
                const checkboxes = document.querySelectorAll('.amenity-checkbox');
                const bulkDeleteButton = document.getElementById('bulkDeleteButton');
                const bulkDeleteForm = document.getElementById('bulkDeleteForm');

                // Select all checkboxes
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateBulkDeleteButton();
                });

                // Update select all checkbox
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        updateSelectAllCheckbox();
                        updateBulkDeleteButton();
                    });
                });

                // Update select all checkbox status
                function updateSelectAllCheckbox() {
                    let allChecked = true;
                    let anyChecked = false;

                    checkboxes.forEach(checkbox => {
                        if (!checkbox.checked) {
                            allChecked = false;
                        } else {
                            anyChecked = true;
                        }
                    });

                    selectAll.checked = allChecked;
                    selectAll.indeterminate = !allChecked && anyChecked;
                }

                // Update bulk delete button status
                function updateBulkDeleteButton() {
                    let anyChecked = false;
                    checkboxes.forEach(checkbox => {
                        if (checkbox.checked) {
                            anyChecked = true;
                        }
                    });

                    bulkDeleteButton.disabled = !anyChecked;
                }

                // Bulk delete action
                bulkDeleteButton.addEventListener('click', function() {
                    if (confirm('Apakah Anda yakin ingin menghapus semua fasilitas yang dipilih?')) {
                        bulkDeleteForm.submit();
                    }
                });
            });
        </script>
    </x-admin-layout> --}}
