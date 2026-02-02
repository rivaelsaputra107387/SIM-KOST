{{-- resources/views/layouts/components/sidebar.blade.php --}}
<ul class="navbar-nav sidebar sidebar-dark accordion" style="background-color: #0D6EFD" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center py-3" href="{{ route('home') }}">
        <img src="{{ asset('logo.png') }}" alt="Logo" class="img-fluid" style="max-height: 60px;">
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dasbor</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    @if (auth()->user()->role === \App\Models\User::ROLES['Admin'])
        <!-- Heading -->
        <div class="sidebar-heading">
            Manajemen Properti
        </div>

        <!-- Nav Item - Properties -->
        <li class="nav-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.properties.index') }}">
                <i class="fas fa-fw fa-building"></i>
                <span>Properti</span>
            </a>
        </li>

        <!-- Nav Item - Amenities -->
        <li class="nav-item {{ request()->routeIs('admin.amenities.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.amenities.index') }}">
                <i class="fas fa-fw fa-concierge-bell"></i>
                <span>Fasilitas</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Manajemen Pemesanan
        </div>

        <!-- Nav Item - Bookings -->
        <li class="nav-item {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.bookings.index') }}">
                <i class="fas fa-fw fa-calendar-check"></i>
                <span>Pemesanan</span>
                @php
                    $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
                @endphp
                @if ($pendingBookings > 0)
                    <span class="badge badge-danger badge-counter">{{ $pendingBookings }}</span>
                @endif
            </a>
        </li>

        <li
            class="nav-item {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.payment-accounts.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.payments.index') }}">
                <i class="fas fa-fw fa-money-bill-wave"></i>
                <span>Pembayaran</span>
                @php
                    $pendingPayments = \App\Models\Payment::where('status', 'pending')->count();
                @endphp
                @if ($pendingPayments > 0)
                    <span class="badge badge-danger badge-counter">{{ $pendingPayments }}</span>
                @endif
            </a>
        </li>


        <!-- Nav Item - Payments -->
        {{-- <li
            class="nav-item {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.payment-accounts.*') ? 'active' : '' }}">
            <a class="nav-link {{ !request()->routeIs('admin.payments.*') && !request()->routeIs('admin.payment-accounts.*') ? 'collapsed' : '' }}"
                href="#" data-toggle="collapse" data-target="#collapsePayments"
                aria-expanded="{{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.payment-accounts.*') ? 'true' : 'false' }}"
                aria-controls="collapsePayments">
                <i class="fas fa-fw fa-money-bill-wave"></i>
                <span>Pembayaran</span>
                @php
                $pendingPayments = \App\Models\Payment::where('status', 'pending')->count();
                @endphp
                @if ($pendingPayments > 0)
                <span class="badge badge-danger badge-counter">{{ $pendingPayments }}</span>
                @endif
            </a>
            <div id="collapsePayments"
                class="collapse {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.payment-accounts.*') ? 'show' : '' }}"
                aria-labelledby="headingPayments" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Opsi Pembayaran:</h6>
                    <a class="collapse-item {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}"
                        href="{{ route('admin.payments.index') }}">
                        <i class="fas fa-fw fa-list"></i> Semua Pembayaran
                    </a>
                    <h6 class="collapse-header">Akun Pembayaran:</h6>
                    <a class="collapse-item {{ request()->routeIs('admin.payment-accounts.index') && !request()->routeIs('admin.payment-accounts.create') ? 'active' : '' }}"
                        href="{{ route('admin.payment-accounts.index') }}">
                        <i class="fas fa-fw fa-credit-card"></i> Semua Akun
                    </a>
                    <div class="collapse-divider"></div>
                </div>
            </div>
        </li> --}}

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Manajemen Pengguna
        </div>

        <!-- Nav Item - Users -->
        <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.users.index') }}">
                <i class="fas fa-fw fa-users"></i>
                <span>Pengguna</span>
            </a>
        </li>

        <!-- Nav Item - Reviews -->
        <li class="nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.reviews.index') }}">
                <i class="fas fa-fw fa-star"></i>
                <span>Ulasan</span>
                @php
                    $unmoderatedReviews = \App\Models\Review::where('is_published', false)->count();
                @endphp
                @if ($unmoderatedReviews > 0)
                    <span class="badge badge-warning badge-counter">{{ $unmoderatedReviews }}</span>
                @endif
            </a>
        </li>

        <!-- Nav Item - Maintenance -->
        {{-- <li class="nav-item {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.maintenance.index') }}">
                <i class="fas fa-fw fa-tools"></i>
                <span>Pemeliharaan</span>
                @php
                $pendingMaintenance = \App\Models\MaintenanceRequest::where('status', 'pending')->count();
                @endphp
                @if ($pendingMaintenance > 0)
                <span class="badge badge-danger badge-counter">{{ $pendingMaintenance }}</span>
                @endif
            </a>
        </li> --}}

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            Sistem
        </div>

        <!-- Nav Item - Notifications -->
        <li class="nav-item {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.notifications.index') }}">
                <i class="fas fa-fw fa-bell"></i>
                <span>Notifikasi</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('admin.chatbot.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.chatbot.index') }}">
                <i class="fas fa-fw fa-bell"></i>
                <span>Chatbot</span>
            </a>
        </li>

        <li class="nav-item {{ request()->routeIs('admin.reports.financial') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.reports.financial') }}">
                <i class="fas fa-fw fa-chart-line"></i>
                <span>Laporan</span>
            </a>
        </li>

        <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.settings.index') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>