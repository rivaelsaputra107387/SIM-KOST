<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-90680653-2"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-90680653-2');
    </script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('logo-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('logo-favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('logo-favicon.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('logo-favicon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Twitter -->
    <!-- <meta name="twitter:site" content="@bootstrapdash">
    <meta name="twitter:creator" content="@bootstrapdash">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Azia">
    <meta name="twitter:description" content="Responsive Bootstrap 4 Dashboard Template">
    <meta name="twitter:image" content="https://www.bootstrapdash.com/azia/img/azia-social.png"> -->

    <!-- Facebook -->
    <!-- <meta property="og:url" content="https://www.bootstrapdash.com/azia">
    <meta property="og:title" content="Azia">
    <meta property="og:description" content="Responsive Bootstrap 4 Dashboard Template">

    <meta property="og:image" content="https://www.bootstrapdash.com/azia/img/azia-social.png">
    <meta property="og:image:secure_url" content="https://www.bootstrapdash.com/azia/img/azia-social.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="600"> -->

    <!-- Meta -->
    <meta name="description" content="Responsive Bootstrap 4 Dashboard Template">
    <meta name="author" content="BootstrapDash">

    <title>{{ $title . ' - Kontrakan' ?? 'Kontrakan' }}</title>
    <!-- vendor css -->
    <link href="{{ asset('dashboard/lib/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard/lib/ionicons/css/ionicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard/lib/typicons.font/typicons.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard/lib/flag-icon-css/css/flag-icon.min.css') }}" rel="stylesheet">

    <!-- azia CSS -->
    <link rel="stylesheet" href="{{ asset('dashboard/css/azia.css') }}">

    <!-- Custom CSS for Active Navigation Links -->
    <style>
        /* Active navigation underline/border */
        .az-header-menu .nav-item.active .nav-link::after,
        .az-header-menu .nav-item.show .nav-link::after {
            background-color: #be8f03 !important;
            border-color: #be8f03 !important;
        }

        /* Alternative selectors for active border */
        .az-header-menu .nav-item.active::after,
        .az-header-menu .nav-item.show::after {
            background-color: #be8f03 !important;
            border-color: #be8f03 !important;
        }

        /* Border bottom for active nav items */
        .az-header-menu .nav-item.active .nav-link {
            border-bottom-color: #be8f03 !important;
        }

        /* Additional possible selectors for the blue underline */
        .az-header-menu .nav-item.active {
            border-bottom: 2px solid #be8f03 !important;
        }

        .az-header-menu .nav .nav-item.active .nav-link {
            border-bottom: 2px solid #be8f03 !important;
        }

        /* If using box-shadow for underline */
        .az-header-menu .nav-item.active .nav-link {
            box-shadow: inset 0 -2px 0 #be8f03 !important;
        }

        /* Active navigation link icons with !important */
        .az-header-menu .nav-item.active .nav-link i,
        .az-header-menu .nav-item.show .nav-link i {
            color: #be8f03 !important;
        }

        /* Active submenu link icons */
        .az-menu-sub .nav-link.active i {
            color: #be8f03 !important;
        }

        /* Active dropdown item icons */
        .dropdown-item.active i {
            color: #be8f03 !important;
        }

        /* Profile dropdown active item icons */
        .az-profile-menu .dropdown-item.active i {
            color: #be8f03 !important;
        }

        /* Header message and notification active icons */
        .az-header-message a.active i {
            color: #be8f03 !important;
        }

        /* Hover state icons */
        .az-header-menu .nav-link:hover i,
        .dropdown-item:hover i {
            color: #be8f03 !important;
        }

        /* Active navigation link styles with !important */
        .az-header-menu .nav-item.active .nav-link,
        .az-header-menu .nav-item.show .nav-link {
            color: #be8f03 !important;
            background-color: rgba(190, 143, 3, 0.1) !important;
        }

        .az-header-menu .nav-item.active .nav-link:hover,
        .az-header-menu .nav-item.show .nav-link:hover {
            color: #be8f03 !important;
        }

        /* Active submenu links */
        .az-menu-sub .nav-link.active {
            color: #be8f03 !important;
            background-color: rgba(190, 143, 3, 0.1) !important;
        }

        /* Dropdown menu active items */
        .dropdown-item.active {
            color: #be8f03 !important;
            background-color: rgba(190, 143, 3, 0.1) !important;
        }

        /* Profile dropdown active items */
        .az-profile-menu .dropdown-item.active {
            color: #be8f03 !important;
            background-color: rgba(190, 143, 3, 0.1) !important;
        }

        /* Notification and message active states */
        .az-header-message a.active,
        .dropdown-footer a.active {
            color: #be8f03 !important;
        }

        /* Hover effects for consistency */
        .az-header-menu .nav-link:hover {
            color: #be8f03 !important;
        }

        .dropdown-item:hover {
            color: #be8f03 !important;
            background-color: rgba(190, 143, 3, 0.05) !important;
        }
    </style>

    @yield('css')
    @stack('styles')
</head>

<body>

    <div class="az-header">
        <div class="container">
            @if (auth()->check())
                <div class="az-header-left">
                    <a href="{{ route('user.dashboard') }}" class="az-logo"><span><i
                                class="typcn typcn-home"></i></span> KontraKan</a>
                    <a href="" id="azMenuShow" class="az-header-menu-icon d-lg-none"><span></span></a>
                </div><!-- az-header-left -->
                <div class="az-header-menu">
                    <div class="az-header-menu-header">
                        <a href="{{ route('user.dashboard') }}" class="az-logo"><span></span> Kontrakan</a>
                        <a href="" class="close">&times;</a>
                    </div><!-- az-header-menu-header -->
                    <ul class="nav">
                        <li class="nav-item {{ request()->routeIs('user.dashboard') ? 'active show' : '' }}">
                            <a href="{{ route('user.dashboard') }}" class="nav-link"><i
                                    class="typcn typcn-chart-area-outline"></i>
                                Dashboard</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('user.properties.*') ? 'active show' : '' }}">
                            <a href="" class="nav-link with-sub"><i class="typcn typcn-home-outline"></i>
                                Properti</a>
                            <nav class="az-menu-sub">
                                <a href="{{ route('user.properties.index') }}"
                                    class="nav-link {{ request()->routeIs('user.properties.index') ? 'active' : '' }}">
                                    Semua Properti
                                </a>
                                <a href="{{ route('user.properties.featured') }}"
                                    class="nav-link {{ request()->routeIs('user.properties.featured') ? 'active' : '' }}">
                                    Properti Unggulan
                                </a>
                            </nav>
                        </li>

                        <li class="nav-item {{ request()->routeIs('user.bookings.*') ? 'active show' : '' }}">
                            <a href="{{ route('user.bookings.index') }}" class="nav-link"><i
                                    class="typcn typcn-calendar-outline"></i>
                                Booking</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('user.payments.*') ? 'active show' : '' }}">
                            <a href="{{ route('user.payments.index') }}" class="nav-link"><i
                                    class="typcn typcn-credit-card"></i>
                                Pembayaran</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('user.reviews.*') ? 'active show' : '' }}">
                            <a href="{{ route('user.reviews.index') }}" class="nav-link"><i
                                    class="typcn typcn-star-outline"></i>
                                Ulasan</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('user.panduan') ? 'active show' : '' }}">
                            <a href="{{ route('user.panduan') }}" class="nav-link"><i class="typcn typcn-book"></i>
                                FAQ</a>
                        </li>

                    </ul>
                </div><!-- az-header-menu -->
                <div class="az-header-right">
                    <!-- Search Modal -->
                    <div class="modal fade" id="searchModal" tabindex="-1" role="dialog"
                        aria-labelledby="searchModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="searchModalLabel">Pencarian</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('user.search') }}" method="GET">
                                        <div class="form-group">
                                            <label for="searchQuery">Apa yang Anda cari?</label>
                                            <input type="text" class="form-control" id="searchQuery"
                                                name="query" placeholder="Cari properti, booking, pembayaran...">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Cari</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="az-header-search-link" data-toggle="modal"
                        data-target="#searchModal"><i class="fas fa-search"></i></a>
                    <div class="az-header-message">
                        <a href="{{ route('user.panduan') }}"
                            class="{{ request()->routeIs('user.panduan') ? 'active' : '' }}">
                            <i class="typcn typcn-messages"></i>
                        </a>
                    </div><!-- az-header-message -->
                    <div class="dropdown az-header-notification">
                        <a href="" class="new"><i class="typcn typcn-bell"></i></a>
                        <div class="dropdown-menu">
                            <div class="az-dropdown-header mg-b-20 d-sm-none">
                                <a href="" class="az-header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                            </div>
                            @php
                                // Ambil jumlah notifikasi belum dibaca
                                $unreadNotificationsCount = auth()
                                    ->user()
                                    ->notifications()
                                    ->where('is_read', false)
                                    ->count();
                            @endphp

                            <h6 class="az-notification-title">Notifikasi</h6>
                            <p class="az-notification-text">
                                Anda memiliki <span id="notification-count">{{ $unreadNotificationsCount }}</span>
                                notifikasi
                                yang belum dibaca{{ $unreadNotificationsCount > 1 ? '' : '' }}
                            </p>

                            <div class="az-notification-list" id="notification-container">
                                @if ($unreadNotificationsCount > 0)
                                    <span
                                        class="badge badge-danger badge-counter">{{ $unreadNotificationsCount }}</span>
                                @else
                                    <span class="text-muted">Tidak ada notifikasi baru</span>
                                @endif
                            </div>

                            <div class="dropdown-footer">
                                <a href="{{ route('user.notifications.index') }}"
                                    class="{{ request()->routeIs('user.notifications.*') ? 'active' : '' }}">
                                    Lihat Semua Notifikasi
                                </a>
                            </div>

                        </div><!-- dropdown-menu -->
                    </div><!-- az-header-notification -->
                    <div class="dropdown az-profile-menu">
                        <a href="" class="az-img-user"><img
                                src="{{ Auth::user()->profile_picture_url ?? asset('dashboard/img/faces/face1.jpg') }}"
                                alt=""></a>
                        <div class="dropdown-menu">
                            <div class="az-dropdown-header d-sm-none">
                                <a href="" class="az-header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                            </div>
                            <div class="az-header-profile">
                                <div class="az-img-user">
                                    <img src="{{ Auth::user()->profile_picture_url ?? asset('dashboard/img/faces/face1.jpg') }}"
                                        alt="">
                                </div><!-- az-img-user -->
                                <h6>{{ Auth::user()->name }}</h6>
                                <span>Anggota</span>
                            </div><!-- az-header-profile -->

                            <a href="{{ route('user.profile.index') }}"
                                class="dropdown-item {{ request()->routeIs('user.profile.index') ? 'active' : '' }}">
                                <i class="typcn typcn-user-outline"></i> Profil Saya
                            </a>
                            <a href="{{ route('user.profile.change-password') }}"
                                class="dropdown-item {{ request()->routeIs('user.profile.change-password') ? 'active' : '' }}">
                                <i class="typcn typcn-key-outline"></i> Ubah Kata Sandi
                            </a>
                            <a href="{{ route('user.bookings.index') }}"
                                class="dropdown-item {{ request()->routeIs('user.bookings.*') ? 'active' : '' }}">
                                <i class="typcn typcn-calendar-outline"></i> Riwayat Booking
                            </a>
                            <a href="{{ route('user.payments.index') }}"
                                class="dropdown-item {{ request()->routeIs('user.payments.*') ? 'active' : '' }}">
                                <i class="typcn typcn-credit-card"></i> Riwayat Pembayaran
                            </a>
                            <form action="{{ route('logout') }}" method="POST"
                                onsubmit="return confirm('Yakin ingin Logout?')">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="typcn typcn-power-outline"></i> Keluar
                                </button>
                            </form>
                        </div><!-- dropdown-menu -->
                    </div>
                </div><!-- az-header-right -->
            @else
                {{-- GUEST SECTION - For non-authenticated users --}}
                <div class="az-header-left">
                    <a href="{{ route('home') }}" class="az-logo"><span></span> Kontrakan</a>
                    <a href="" id="azMenuShow" class="az-header-menu-icon d-lg-none"><span></span></a>
                </div><!-- az-header-left -->

                <div class="az-header-menu">
                    <div class="az-header-menu-header">
                        <a href="{{ route('home') }}" class="az-logo"><span></span> Kontrakan</a>
                        <a href="" class="close">&times;</a>
                    </div><!-- az-header-menu-header -->
                    <ul class="nav">
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="typcn typcn-home-outline"></i>
                                Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="typcn typcn-compass-outline"></i>
                                Jelajahi Properti</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="typcn typcn-info-outline"></i>
                                Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link"><i class="typcn typcn-phone-outline"></i>
                                Kontak</a>
                        </li>
                    </ul>
                </div><!-- az-header-menu -->

                <div class="az-header-right">
                    <!-- Guest Search Modal -->
                    <div class="modal fade" id="guestSearchModal" tabindex="-1" role="dialog"
                        aria-labelledby="guestSearchModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="guestSearchModalLabel">Cari Properti</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="#" method="GET">
                                        <div class="form-group">
                                            <label for="guestSearchQuery">Properti apa yang Anda cari?</label>
                                            <input type="text" class="form-control" id="guestSearchQuery"
                                                name="query"
                                                placeholder="Cari properti berdasarkan lokasi, tipe, atau nama...">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Cari Properti</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="az-header-search-link" data-toggle="modal"
                        data-target="#guestSearchModal"><i class="fas fa-search"></i></a>

                    <!-- Guest Authentication Buttons -->
                    <div class="az-header-auth">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm mr-2">
                            <i class="typcn typcn-arrow-forward-outline"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            <i class="typcn typcn-user-add-outline"></i> Daftar
                        </a>
                    </div><!-- az-header-auth -->
                </div><!-- az-header-right -->
            @endif
        </div><!-- container -->
    </div><!-- az-header -->

    <div class="az-content az-content-dashboard">
        {{ $slot }}
    </div><!-- az-content -->

    <div class="az-footer ht-40">
        <div class="container ht-100p pd-t-0-f">
            <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">
                &copy; {{ date('Y') }} RumahKontrakan.id — Solusi Sewa Properti Terpercaya
            </span>
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
                Powered by <a href="https://laravel.com" target="_blank">Laravel</a> & <a
                    href="https://getbootstrap.com/" target="_blank">Bootstrap</a>
            </span>
        </div>
    </div>



    <script src="{{ asset('dashboard/lib/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('dashboard/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dashboard/lib/ionicons/ionicons.js') }}"></script>
    <script src="{{ asset('dashboard/lib/jquery.flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('dashboard/lib/jquery.flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('dashboard/lib/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('dashboard/lib/peity/jquery.peity.min.js') }}"></script>

    <script src="{{ asset('dashboard/js/azia.js') }}"></script>
    <script src="{{ asset('dashboard/js/chart.flot.sampledata.js') }}"></script>
    <script src="{{ asset('dashboard/js/dashboard.sampledata.js') }}"></script>
    <script src="{{ asset('dashboard/js/jquery.cookie.js') }}" type="text/javascript"></script>
    <script>
        $(function() {
            'use strict'

            var plot = $.plot('#flotChart', [{
                data: flotSampleData3,
                color: '#007bff',
                lines: {
                    fillColor: {
                        colors: [{
                            opacity: 0
                        }, {
                            opacity: 0.2
                        }]
                    }
                }
            }, {
                data: flotSampleData4,
                color: '#560bd0',
                lines: {
                    fillColor: {
                        colors: [{
                            opacity: 0
                        }, {
                            opacity: 0.2
                        }]
                    }
                }
            }], {
                series: {
                    shadowSize: 0,
                    lines: {
                        show: true,
                        lineWidth: 2,
                        fill: true
                    }
                },
                grid: {
                    borderWidth: 0,
                    labelMargin: 8
                },
                yaxis: {
                    show: true,
                    min: 0,
                    max: 100,
                    ticks: [
                        [0, ''],
                        [20, '20K'],
                        [40, '40K'],
                        [60, '60K'],
                        [80, '80K']
                    ],
                    tickColor: '#eee'
                },
                xaxis: {
                    show: true,
                    color: '#fff',
                    ticks: [
                        [25, 'OCT 21'],
                        [75, 'OCT 22'],
                        [100, 'OCT 23'],
                        [125, 'OCT 24']
                    ],
                }
            });

            $.plot('#flotChart1', [{
                data: dashData2,
                color: '#00cccc'
            }], {
                series: {
                    shadowSize: 0,
                    lines: {
                        show: true,
                        lineWidth: 2,
                        fill: true,
                        fillColor: {
                            colors: [{
                                opacity: 0.2
                            }, {
                                opacity: 0.2
                            }]
                        }
                    }
                },
                grid: {
                    borderWidth: 0,
                    labelMargin: 0
                },
                yaxis: {
                    show: false,
                    min: 0,
                    max: 35
                },
                xaxis: {
                    show: false,
                    max: 50
                }
            });

            $.plot('#flotChart2', [{
                data: dashData2,
                color: '#007bff'
            }], {
                series: {
                    shadowSize: 0,
                    bars: {
                        show: true,
                        lineWidth: 0,
                        fill: 1,
                        barWidth: .5
                    }
                },
                grid: {
                    borderWidth: 0,
                    labelMargin: 0
                },
                yaxis: {
                    show: false,
                    min: 0,
                    max: 35
                },
                xaxis: {
                    show: false,
                    max: 20
                }
            });


            //-------------------------------------------------------------//


            // Line chart
            $('.peity-line').peity('line');

            // Bar charts
            $('.peity-bar').peity('bar');

            // Bar charts
            $('.peity-donut').peity('donut');

            var ctx5 = document.getElementById('chartBar5').getContext('2d');
            new Chart(ctx5, {
                type: 'bar',
                data: {
                    labels: [0, 1, 2, 3, 4, 5, 6, 7],
                    datasets: [{
                        data: [2, 4, 10, 20, 45, 40, 35, 18],
                        backgroundColor: '#560bd0'
                    }, {
                        data: [3, 6, 15, 35, 50, 45, 35, 25],
                        backgroundColor: '#cad0e8'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        enabled: false
                    },
                    legend: {
                        display: false,
                        labels: {
                            display: false
                        }
                    },
                    scales: {
                        yAxes: [{
                            display: false,
                            ticks: {
                                beginAtZero: true,
                                fontSize: 11,
                                max: 80
                            }
                        }],
                        xAxes: [{
                            barPercentage: 0.6,
                            gridLines: {
                                color: 'rgba(0,0,0,0.08)'
                            },
                            ticks: {
                                beginAtZero: true,
                                fontSize: 11,
                                display: false
                            }
                        }]
                    }
                }
            });

            // Donut Chart
            var datapie = {
                labels: ['Search', 'Email', 'Referral', 'Social', 'Other'],
                datasets: [{
                    data: [25, 20, 30, 15, 10],
                    backgroundColor: ['#6f42c1', '#007bff', '#17a2b8', '#00cccc', '#adb2bd']
                }]
            };

            var optionpie = {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    display: false,
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            };

            // For a doughnut chart
            var ctxpie = document.getElementById('chartDonut');
            var myPieChart6 = new Chart(ctxpie, {
                type: 'doughnut',
                data: datapie,
                options: optionpie
            });

        });
    </script>
    <!-- Add this script before the closing body tag in your app.blade.php -->
    <script>
        $(document).ready(function() {
            // Focus on search input when modal opens
            $('#searchModal').on('shown.bs.modal', function() {
                $('#searchQuery').trigger('focus');
            });

            // Allow keyboard shortcut (Ctrl+K or Command+K) to open search modal
            $(document).on('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.keyCode === 75) { // 75 is the key code for 'K'
                    e.preventDefault();
                    $('#searchModal').modal('show');
                }
            });
        });
    </script>

    @yield('js')
    @stack('scripts')

</body>

</html>
