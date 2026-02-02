<x-admin-layout title="Daftar Property">
    @section('css')
        <style>
            .btn-group-vertical .btn {
                min-width: 80px;
            }

            .badge {
                font-size: 0.75em;
            }

            .table td {
                vertical-align: middle;
            }

            .delete-reasons {
                background-color: #f8f9fa;
                border-radius: 5px;
                padding: 10px;
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                .btn-group-vertical .btn {
                    min-width: auto;
                    padding: 0.25rem 0.5rem;
                    font-size: 0.875rem;
                }

                .table-responsive {
                    font-size: 0.875rem;
                }
            }
        </style>
    @endsection
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Property</h1>
        <a href="{{ route('admin.properties.create') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Property Baru
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Property yang Tersedia</h6>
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
                <table class="table table-bordered" id="propertyTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                           
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Tanggal Tersedia</th>
                            <th>Harga Bulanan</th>
                            <th>Status</th>
                            <th>Booking Info</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties as $property)
                            @php
                                // Hitung booking aktif dan yang sedang berjalan
                                $activeBookings = $property
                                    ->bookings()
                                    ->whereIn('status', ['pending', 'confirmed'])
                                    ->count();

                                $ongoingBookings = $property
                                    ->bookings()
                                    ->where('status', 'confirmed')
                                    ->where('end_date', '>=', now()->toDateString())
                                    ->count();

                                $canDelete = $activeBookings == 0 && $ongoingBookings == 0;

                                // Hitung total pembayaran terkait
                                $totalPayments = $property
                                    ->bookings()
                                    ->with('payments')
                                    ->get()
                                    ->flatMap->payments->count();

                                // Hitung review terkait
                                $totalReviews = $property->reviews()->count();
                            @endphp

                            <tr>

                                <td>
                                    @if ($property->images->where('is_primary', true)->first())
                                        <img src="{{ asset('storage/' . $property->images->where('is_primary', true)->first()->image_path) }}"
                                            alt="{{ $property->name }}" class="img-thumbnail" width="100">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $property->name }}</strong>
                                    <br>
                                    <small class="text-muted">{!! Str::limit($property->description, 50) !!}</small>
                                </td>
                                <td>{{ $property->city }}, {{ $property->province }}</td>
                                <td>
                                    <span class="badge badge-secondary">{{ $property->type }}</span>
                                </td>
                                <td>
                                    @if ($property->available_from)
                                        {{ \Carbon\Carbon::parse($property->available_from)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($property->monthly_price, 0, ',', '.') }}</strong>
                                </td>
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
                                    <div class="text-sm">
                                        @if ($activeBookings > 0)
                                            <span class="badge badge-warning mb-1">
                                                <i class="fas fa-calendar-check"></i> {{ $activeBookings }} Booking
                                                Aktif
                                            </span>
                                            <br>
                                        @endif

                                        @if ($ongoingBookings > 0)
                                            <span class="badge badge-info mb-1">
                                                <i class="fas fa-clock"></i> {{ $ongoingBookings }} Sedang Berjalan
                                            </span>
                                            <br>
                                        @endif

                                        @if ($totalPayments > 0)
                                            <span class="badge badge-secondary mb-1">
                                                <i class="fas fa-money-bill"></i> {{ $totalPayments }} Pembayaran
                                            </span>
                                            <br>
                                        @endif

                                        @if ($totalReviews > 0)
                                            <span class="badge badge-primary mb-1">
                                                <i class="fas fa-star"></i> {{ $totalReviews }} Review
                                            </span>
                                            <br>
                                        @endif

                                        @if ($activeBookings == 0 && $ongoingBookings == 0 && $totalPayments == 0 && $totalReviews == 0)
                                            <span class="text-primary">
                                                <i class="fas fa-check-circle"></i> tidak ada booking yang aktif
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group-vertical" role="group">
                                        <!-- Tombol View -->
                                        <a href="{{ route('admin.properties.show', $property->id) }}"
                                            class="btn btn-info btn-sm mb-1" title="Detail Property">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>

                                        <!-- Tombol Edit -->
                                        <a href="{{ route('admin.properties.edit', $property->id) }}"
                                            class="btn btn-primary btn-sm mb-1" title="Edit Property">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <!-- Tombol Delete dengan kondisi -->
                                        @if ($canDelete)
                                            <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                                method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    title="Hapus Property"
                                                    onclick="return confirmDelete('{{ $property->name }}', false)">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-danger btn-sm"
                                                title="Tidak dapat dihapus"
                                                onclick="showCannotDeleteModal('{{ $property->name }}', {{ $activeBookings }}, {{ $ongoingBookings }}, {{ $totalPayments }}, {{ $totalReviews }})"
                                                disabled>
                                                <i class="fas fa-ban"></i> Terkunci
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-home fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Tidak ada data property yang tersedia</p>
                                        <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Tambah Property Pertama
                                        </a>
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
        </div>
    </div>

    <!-- Modal Peringatan Tidak Bisa Hapus -->
    <div class="modal fade" id="cannotDeleteModal" tabindex="-1" role="dialog"
        aria-labelledby="cannotDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="cannotDeleteModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Property Tidak Dapat Dihapus
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Peringatan!</strong> Property "<span id="propertyNameWarning"></span>" tidak dapat
                        dihapus karena:
                    </div>

                    <ul id="deleteReasons" class="list-group list-group-flush">
                        <!-- Reasons will be populated by JavaScript -->
                    </ul>

                    <div class="mt-3">
                        <h6><i class="fas fa-info-circle text-primary"></i> Yang Harus Dilakukan:</h6>
                        <ol class="text-sm">
                            <li>Batalkan atau selesaikan semua booking yang masih aktif</li>
                            <li>Tunggu hingga semua booking yang sedang berjalan selesai</li>
                            <li>Pastikan tidak ada data terkait lainnya</li>
                            <li>Setelah itu property dapat dihapus dengan aman</li>
                        </ol>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function confirmDelete(propertyName, hasRelatedData) {
                if (hasRelatedData) {
                    alert('Property tidak dapat dihapus karena masih memiliki data terkait!');
                    return false;
                }

                return confirm(
                    `Apakah Anda yakin ingin menghapus property "${propertyName}"?\n\nPeringatan: Tindakan ini akan menghapus property secara PERMANEN dan tidak dapat dibatalkan!`
                    );
            }

            function showCannotDeleteModal(propertyName, activeBookings, ongoingBookings, totalPayments, totalReviews) {
                document.getElementById('propertyNameWarning').textContent = propertyName;

                const reasonsList = document.getElementById('deleteReasons');
                reasonsList.innerHTML = '';

                if (activeBookings > 0) {
                    reasonsList.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-calendar-check text-warning"></i> Booking Aktif (Pending/Confirmed)</span>
                        <span class="badge badge-warning badge-pill">${activeBookings}</span>
                    </li>
                `;
                }

                if (ongoingBookings > 0) {
                    reasonsList.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-clock text-info"></i> Booking Sedang Berjalan</span>
                        <span class="badge badge-info badge-pill">${ongoingBookings}</span>
                    </li>
                `;
                }

                if (totalPayments > 0) {
                    reasonsList.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-money-bill text-secondary"></i> Data Pembayaran Terkait</span>
                        <span class="badge badge-secondary badge-pill">${totalPayments}</span>
                    </li>
                `;
                }

                if (totalReviews > 0) {
                    reasonsList.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-star text-primary"></i> Review/Rating</span>
                        <span class="badge badge-primary badge-pill">${totalReviews}</span>
                    </li>
                `;
                }

                $('#cannotDeleteModal').modal('show');
            }

            // Initialize DataTable if needed
            $(document).ready(function() {
                if (typeof $.fn.DataTable !== 'undefined') {
                    $('#propertyTable').DataTable({
                        "pageLength": 10,
                        "ordering": true,
                        "searching": true,
                        "columnDefs": [{
                                "orderable": false,
                                "targets": [1, 8, 9]
                            } // Disable ordering for image, booking info, and actions columns
                        ]
                    });
                }
            });
        </script>
    @endpush
</x-admin-layout>
