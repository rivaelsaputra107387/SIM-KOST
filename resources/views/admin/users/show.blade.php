<x-admin-layout title="Detail Pengguna">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pengguna: {{ $user->name }}</h1>
        <div>
            {{-- <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm shadow-sm mr-2">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit
            </a> --}}
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <!-- User Info Card -->
        <div class="col-xl-4 col-md-12 mb-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pengguna</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($user->profile && $user->profile->profile_picture)
                            <img class="img-profile rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;"
                                src="{{ asset('storage/' . $user->profile->profile_picture) }}" alt="{{ $user->name }}">
                        @else
                            <img class="img-profile rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;"
                                src="{{ asset('img/undraw_profile.svg') }}" alt="{{ $user->name }}">
                        @endif
                        <h5 class="font-weight-bold">{{ $user->name }}</h5>
                        <p class="text-muted">
                            <span class="badge badge-{{ $user->role == 'Admin' ? 'danger' : 'primary' }}">{{ $user->role }}</span>
                        </p>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Email:</div>
                        <div class="col-md-7">{{ $user->email }}</div>
                    </div>

                    <hr>

                    @if($user->profile)
                    <div class="row">
                        <div class="col-md-5 font-weight-bold">No. Telepon:</div>
                        <div class="col-md-7">{{ $user->profile->phone_number ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Alamat:</div>
                        <div class="col-md-7">{{ $user->profile->address ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Kota:</div>
                        <div class="col-md-7">{{ $user->profile->city ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Provinsi:</div>
                        <div class="col-md-7">{{ $user->profile->province ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Kode Pos:</div>
                        <div class="col-md-7">{{ $user->profile->postal_code ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">No. KTP:</div>
                        <div class="col-md-7">{{ $user->profile->id_card_number ?? 'Tidak diisi' }}</div>
                    </div>

                    @if($user->profile->id_card_image)
                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Foto KTP:</div>
                        <div class="col-md-7">
                            <a href="{{ asset('storage/' . $user->profile->id_card_image) }}" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-id-card mr-1"></i> Lihat KTP
                            </a>
                        </div>
                    </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Kontak Darurat:</div>
                        <div class="col-md-7">{{ $user->profile->emergency_contact_name ?? 'Tidak diisi' }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">No. Darurat:</div>
                        <div class="col-md-7">{{ $user->profile->emergency_contact_phone ?? 'Tidak diisi' }}</div>
                    </div>

                    @if($user->profile->notes)
                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Catatan:</div>
                        <div class="col-md-7">{{ $user->profile->notes }}</div>
                    </div>
                    @endif
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Bergabung:</div>
                        <div class="col-md-7">{{ $user->created_at->format('d M Y') }}</div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-5 font-weight-bold">Terakhir Diingatkan:</div>
                        <div class="col-md-7">{{ $user->reminder_date ? $user->reminder_date->format('d M Y') : 'Tidak pernah' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Statistics & Actions -->
        <div class="col-xl-8 col-md-12">
            <!-- Stats Row -->
            <div class="row">
                <!-- Total Bookings -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Booking</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_bookings'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Bookings -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Booking Aktif</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_bookings'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-home fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed Bookings -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Booking Selesai</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_bookings'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Payments -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Pembayaran</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($stats['total_payments'], 0, ',', '.') }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-money-bill fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Actions Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- <div class="col-md-6 mb-3">
                            <form action="{{ route('admin.users.send-reminder', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-block">
                                    <i class="fas fa-bell mr-1"></i> Kirim Pengingat Pembayaran
                                </button>
                            </form>
                        </div> --}}
                        <div class="col-md-6 mb-3">
                            <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#sendMessageModal">
                                <i class="fas fa-envelope mr-1"></i> Kirim Pesan
                            </button>
                        </div>
                        <div class="col-md-6 mb-3">
                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#deleteUserModal">
                                <i class="fas fa-trash mr-1"></i> Hapus Pengguna
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Booking</h6>
                </div>
                <div class="card-body">
                    @if($user->bookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Properti</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Durasi</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->bookings as $booking)
                                <tr>
                                    <td>{{ $booking->booking_code }}</td>
                                    <td>{{ $booking->property->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</td>
                                    <td>{{ $booking->duration_months }} bulan</td>
                                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge badge-{{
                                            $booking->status == 'confirmed' ? 'success' :
                                            ($booking->status == 'pending' ? 'warning' :
                                            ($booking->status == 'completed' ? 'info' : 'danger'))
                                        }}">
                                            {{
                                                $booking->status == 'confirmed' ? 'Aktif' :
                                                ($booking->status == 'pending' ? 'Menunggu' :
                                                ($booking->status == 'completed' ? 'Selesai' : 'Dibatalkan'))
                                            }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                        <p>Pengguna ini belum memiliki riwayat booking.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payments Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Pembayaran</h6>
                </div>
                <div class="card-body">
                    @php
                        $payments = $user->bookings->flatMap->payments;
                    @endphp

                    @if($payments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Kode Booking</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_code }}</td>
                                    <td>{{ $payment->booking->booking_code }}</td>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>{{ $payment->payment_method }}</td>
                                  <td>
    @php
        $status = $payment->status;
        $badgeClasses = [
            'pending' => 'warning',
            'verified' => 'success',
            'paid' => 'primary',
            'rejected' => 'danger',
            'expired' => 'secondary',
            'cancelled' => 'dark',
            'refunded' => 'info',
        ];

        $statusLabels = [
            'pending' => 'Menunggu',
            'verified' => 'Terverifikasi',
            'paid' => 'Sudah Dibayar',
            'rejected' => 'Ditolak',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
        ];
    @endphp

    <span class="badge badge-{{ $badgeClasses[$status] ?? 'light' }}">
        {{ $statusLabels[$status] ?? ucfirst($status) }}
    </span>
</td>

                                    <td>
                                        <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-money-bill-wave fa-3x text-gray-300 mb-3"></i>
                        <p>Pengguna ini belum memiliki riwayat pembayaran.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Send Message Modal -->
    <div class="modal fade" id="sendMessageModal" tabindex="-1" role="dialog" aria-labelledby="sendMessageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sendMessageModalLabel">Kirim Pesan ke {{ $user->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.users.send-message', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="title">Judul Pesan</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Isi Pesan</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" role="dialog" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteUserModalLabel">Konfirmasi Hapus Pengguna</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus pengguna <strong>{{ $user->name }}</strong>?</p>
                    <p class="text-danger">Perhatian: Semua data terkait pengguna ini akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Pengguna</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
