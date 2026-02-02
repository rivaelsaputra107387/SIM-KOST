{{-- resources/views/layouts/topbar.blade.php --}}
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>
    
    <!-- Search Form -->
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
        action="{{ route('search') }}" method="GET">
        <div class="input-group">
            <input type="text" class="form-control bg-light border-0 small" name="query" placeholder="Search for..."
                aria-label="Search" aria-describedby="basic-addon2" value="{{ request('query') }}">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        
    
        <!-- Nav Item - Notifications -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                @php
                    // Get unread notifications count for current user
                    $unreadNotificationsCount = auth()->user()->notifications()->where('is_read', false)->count();
                @endphp
                <!-- Counter - Notifications -->
                @if ($unreadNotificationsCount > 0)
                    <span class="badge badge-danger badge-counter">{{ $unreadNotificationsCount }}</span>
                @endif
            </a>
            <!-- Dropdown - Notifications -->
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="notificationsDropdown">
                <h6 class="dropdown-header bg-warning text-white border-0">
                    <i class="fas fa-bell mr-2"></i>Notification Center
                </h6>
                @php
                    // Get latest notifications limited to 5
                    $notifications = auth()->user()->notifications()->latest()->limit(5)->get();
                @endphp

                @forelse($notifications as $notification)
                    <a class="dropdown-item d-flex align-items-center {{ $notification->is_read ? 'bg-gray-100' : '' }}"
                        href="{{ $notification->link ?? route('admin.notifications.index') }}">
                        <div class="mr-3">
                            @switch($notification->type)
                                @case('info')
                                    <div class="icon-circle bg-primary">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                @break

                                @case('warning')
                                    <div class="icon-circle bg-warning">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                    </div>
                                @break

                                @case('success')
                                    <div class="icon-circle bg-success">
                                        <i class="fas fa-check text-white"></i>
                                    </div>
                                @break

                                @case('danger')
                                    <div class="icon-circle bg-danger">
                                        <i class="fas fa-exclamation-circle text-white"></i>
                                    </div>
                                @break

                                @default
                                    <div class="icon-circle bg-secondary">
                                        <i class="fas fa-bell text-white"></i>
                                    </div>
                            @endswitch
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ $notification->created_at->diffForHumans() }}</div>
                            <span class="font-weight-bold">{{ $notification->title }}</span>
                        </div>
                    </a>
                @empty
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="mr-3">
                            <div class="icon-circle bg-secondary">
                                <i class="fas fa-comment-slash text-white"></i>
                            </div>
                        </div>
                        <div>
                            <span class="font-weight-bold">Tidak ada notifikasi</span>
                        </div>
                    </a>
                @endforelse

                <a class="dropdown-item text-center small text-gray-500"
                    href="{{ route('admin.notifications.index') }}">
                    <i class="fas fa-eye mr-1"></i>Lihat Semua Notifikasi
                </a>
            </div>
        </li>

        <!-- Nav Item - Panduan Admin -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link" href="{{ route('admin.panduan') }}" title="Panduan Admin">
                <i class="fas fa-book fa-fw"></i>
                <span class="badge badge-info badge-counter">PANDUAN</span>
            </a>
        </li>
        <!-- Nav Item - Settings -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-cog fa-fw"></i>
            </a>
            <!-- Dropdown - Settings -->
            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="settingsDropdown">
                <h6 class="dropdown-header bg-primary text-white border-0">
                    <i class="fas fa-cogs mr-2"></i>Pengaturan Sistem
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.settings.index') }}">
                    <div class="mr-3">
                        <div class="icon-circle bg-info">
                            <i class="fas fa-globe text-white"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold">Pengaturan Umum</span>
                        <div class="small text-gray-500">Konfigurasi aplikasi</div>
                    </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.settings.index') }}#v-pills-contact">
                    <div class="mr-3">
                        <div class="icon-circle bg-success">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold">Kontak</span>
                        <div class="small text-gray-500">Informasi kontak</div>
                    </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.settings.index') }}#v-pills-booking">
                    <div class="mr-3">
                        <div class="icon-circle bg-warning">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold">Sewa & Booking</span>
                        <div class="small text-gray-500">Atur durasi & waktu</div>
                    </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.settings.index') }}#v-pills-payment">
                    <div class="mr-3">
                        <div class="icon-circle bg-danger">
                            <i class="fas fa-credit-card text-white"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold">Pembayaran</span>
                        <div class="small text-gray-500">Konfigurasi rekening</div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.settings.index') }}">
                    <i class="fas fa-external-link-alt mr-1"></i>Buka Halaman Pengaturan
                </a>
            </div>
        </li>


        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->name }}</span>
                <img class="img-profile rounded-circle"
                    src="{{ auth()->user()->profile && auth()->user()->profile->profile_picture
                        ? asset('storage/' . auth()->user()->profile->profile_picture)
                        : asset('logo.png') }}">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('admin.profile.show') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profil Saya
                </a>
                <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                    Edit Profil
                </a>
                <a class="dropdown-item" href="{{ route('backup.download') }}">
                    <i class="fas fa-database fa-sm fa-fw mr-2 text-gray-400"></i>
                    Backup SQL
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Anda yakin ingin keluar?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-primary" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>