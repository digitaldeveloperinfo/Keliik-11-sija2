<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="keywords"
        content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, Matrix lite admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, Matrix admin lite design, Matrix admin lite dashboard bootstrap 5 dashboard template" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom-tooltip.css') }}" />
    <meta name="description"
        content="Matrix Admin Lite Free Version is powerful and clean admin dashboard template, inpired from Bootstrap Framework" />
    <meta name="robots" content="noindex,nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Kelinik 11 SIJA 2</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('be/assets/images/favicon.png') }}" />
    <link href="{{ asset('be/assets/libs/flot/css/float-chart.css') }}" rel="stylesheet" />
    <link href="{{ asset('be/assets/extra-libs/DataTables/datatables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('be/assets/css/style.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/7.3.67/css/materialdesignicons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    {{-- Fix foto profil tidak sejajar --}}
    <style>
        .topbar .navbar .pro-pic img.rounded-circle {
            vertical-align: middle;
            margin-top: 6px;
        }

        .topbar .navbar .dropdown-menu.user-dd {
            top: 50px !important;
        }
    </style>

    @stack('scripts')
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">

        {{-- HEADER --}}
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <a class="navbar-brand" href="{{ route('admin.index') }}">
                        <b class="logo-icon ps-2">
                            <img src="{{ asset('be/assets/images/logo-icon.png') }}" alt="homepage" class="light-logo"
                                width="25" />
                        </b>
                        <span class="logo-text ms-2">
                            <img src="{{ asset('be/assets/images/logo-text.png') }}" alt="homepage" class="light-logo" />
                        </span>
                    </a>
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                </div>

                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <ul class="navbar-nav float-start me-auto">
                        <li class="nav-item d-none d-lg-block">
                            <a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)"
                                data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="d-none d-md-block">Create New <i class="fa fa-angle-down"></i></span>
                                <span class="d-block d-md-none"><i class="fa fa-plus"></i></span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li>
                        <li class="nav-item search-box">
                            <a class="nav-link waves-effect waves-dark" href="javascript:void(0)">
                                <i class="mdi mdi-magnify fs-4"></i>
                            </a>
                            <form class="app-search position-absolute">
                                <input type="text" class="form-control" placeholder="Search & enter" />
                                <a class="srh-btn"><i class="mdi mdi-window-close"></i></a>
                            </form>
                        </li>
                    </ul>

                    <ul class="navbar-nav float-end">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="mdi mdi-bell font-24"></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark" href="#" id="2" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="font-24 mdi mdi-comment-processing"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mailbox animated bounceInDown" aria-labelledby="2">
                                <ul class="list-style-none">
                                    <li>
                                        <div class="">
                                            <a href="javascript:void(0)" class="link border-top">
                                                <div class="d-flex no-block align-items-center p-10">
                                                    <span class="btn btn-success btn-circle d-flex align-items-center justify-content-center">
                                                        <i class="mdi mdi-calendar text-white fs-4"></i>
                                                    </span>
                                                    <div class="ms-2">
                                                        <h5 class="mb-0">Event today</h5>
                                                        <span class="mail-desc">Just a reminder that event</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </ul>
                        </li>

                        {{-- User Profile --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#"
                                id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('be/assets/images/users/1.jpg') }}" alt="user"
                                    class="rounded-circle d-inline-block align-middle" width="31" />
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end user-dd animated" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <i class="mdi mdi-account me-1 ms-1"></i> My Profile
                                </a>
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <i class="mdi mdi-wallet me-1 ms-1"></i> My Balance
                                </a>
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <i class="mdi mdi-email me-1 ms-1"></i> Inbox
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <i class="mdi mdi-settings me-1 ms-1"></i> Account Setting
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0)">
                                    <i class="fa fa-power-off me-1 ms-1"></i> Logout
                                </a>
                                <div class="dropdown-divider"></div>
                                <div class="ps-4 p-10">
                                    <a href="javascript:void(0)" class="btn btn-sm btn-success btn-rounded text-white">
                                        View Profile
                                    </a>
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        {{-- SIDEBAR --}}

        


        <aside class="left-sidebar" data-sidebarbg="skin5">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="pt-4">
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('admin.index') }}" aria-expanded="false">
                                <i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('hero.index') }}" aria-expanded="false">
                                <i class="mdi mdi-account-star"></i><span class="hide-menu">Hero</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('dokter.index') }}" aria-expanded="false">
                                <i class="mdi mdi-doctor"></i><span class="hide-menu">Dokter</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('client.index') }}" aria-expanded="false">
                                <i class="mdi mdi-account-group"></i><span class="hide-menu">Client</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('service.index') }}" aria-expanded="false">
                                <i class="mdi mdi-wrench"></i><span class="hide-menu">Service</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('schedules.index') }}" aria-expanded="false">
                                <i class="mdi mdi-calendar-clock"></i><span class="hide-menu">Schedules</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('distributor.index') }}" aria-expanded="false">
                                <i class="mdi mdi-package-variant"></i><span class="hide-menu">Distributor</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('medicines.index') }}" aria-expanded="false">
                                <i class="mdi mdi-package-variant"></i><span class="hide-menu">Medicines</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('purchasing.index') }}" aria-expanded="false">
                                <i class="mdi mdi-cart-plus"></i><span class="hide-menu">Pembelian Obat</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                <a
                  class="sidebar-link has-arrow waves-effect waves-dark"
                  href="javascript:void(0)"
                  aria-expanded="false"
                  ><i class="mdi mdi-move-resize-variant"></i
                  ><span class="hide-menu">Reports </span></a
                >
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="index2.html" class="sidebar-link"
                      ><i class="mdi mdi-view-dashboard"></i
                      ><span class="hide-menu"> Dashboard-2 </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="pages-gallery.html" class="sidebar-link"
                      ><i class="mdi mdi-multiplication-box"></i
                      ><span class="hide-menu"> Gallery </span></a
                    >
                  </li>
                  <li class="sidebar-item">
                    <a href="pages-calendar.html" class="sidebar-link"
                      ><i class="mdi mdi-calendar-check"></i
                      ><span class="hide-menu"> Calendar </span></a
                    >
                  </li>
                  <li  class="sidebar-item">
                    <a href="pages-invoice.html" class="sidebar-link"
                      ><i class="mdi mdi-bulletin-board"></i
                      ><span class="hide-menu"> Service </span></a
                    >
                  </li>
<li class="sidebar-item" >
    <a href="{{ route('service-schedule-report') }}" class="sidebar-link" >
        <i class="mdi mdi-message-outline" ></i>
        <span class="hide-menu" > Service Schedule Reports</span>
    </a>
</li>
                </ul>
              </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="index.html"
                                aria-expanded="false">
                                <i class="mdi mdi-image-multiple"></i><span class="hide-menu">Swiper Slider</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="page-wrapper">
            @if ($title == 'Dashboard')
                @yield('dashboard')
            @elseif ($title == 'Hero')
                @yield('hero')
            @elseif ($title == 'Dokter')
                @yield('dokter')
            @elseif ($title == 'Client')
                @yield('client')
            @elseif ($title == 'Service')
                @yield('Service')
            @elseif ($title == 'Schedules')
                @yield('schedules')
            @elseif ($title == 'Distributor')
                @yield('distributor')
            @elseif ($title == 'Data Obat')
                @yield('medicines')
            @elseif ($title == 'Edit Obat')
                @yield('medicines')
            @elseif ($title == 'Tambah Obat')
                @yield('medicines')
            @elseif ($title == 'Data Pembelian Obat')
                @yield('purchasing')
            @elseif ($title == 'Tambah Pembelian Obat')
                @yield('purchasing')
            @elseif ($title == 'Edit Pembelian Obat')
                @yield('purchasing')
            @elseif ($title == 'Detail Pembelian')
                @yield('purchasing')
            @elseif ($title == 'Laporan Service Schedule')
                @yield('Laporan Service Schedule')
            @elseif ($title == 'Profile')
                @yield('profile')
            @stack('scripts')
            @endif

            <footer class="footer text-center">
                All Rights Reserved by Matrix-admin. Designed and Developed by
                <a href="https://www.wrappixel.com">WrapPixel</a>.
            </footer>
        </div>
    </div>

    {{-- JS --}}
    <script src="{{ asset('be/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('be/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('be/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('be/assets/extra-libs/sparkline/sparkline.js') }}"></script>
    <script src="{{ asset('be/assets/js/waves.js') }}"></script>
    <script src="{{ asset('be/assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('be/assets/js/custom.min.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/excanvas.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('be/assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('be/assets/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/pages/chart/chart-page-init.js') }}"></script>

    {{-- SweetAlert for Session Messages --}}
    <script>
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Gagal!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        @endif

        @if($errors->any())
            let errorMsg = '<ul style="text-align:left;">';
            @foreach($errors->all() as $error)
                errorMsg += '<li>{{ $error }}</li>';
            @endforeach
            errorMsg += '</ul>';
            Swal.fire({
                title: 'Validasi Gagal!',
                html: errorMsg,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        @endif
    </script>
</body>

</html>
