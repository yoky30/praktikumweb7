@php($isAdmin = auth()->user()->role === 'admin')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard') — Inventaris</title>

    {{-- CSS notify dimuat lebih dulu agar reset Tailwind-nya tidak menimpa Bootstrap --}}
    @notifyCss
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/inventaris.css') }}" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">

        <ul class="navbar-nav sidebar sidebar-light sidebar-app accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url($isAdmin ? '/admin' : '/kasir') }}">
                <div class="sidebar-brand-icon"><img src="{{ asset('sbadmin/logo.svg') }}" alt="Logo"></div>
                <div class="sidebar-brand-text mx-2">Inventaris</div>
            </a>

            <li class="nav-item {{ request()->is('admin', 'kasir') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url($isAdmin ? '/admin' : '/kasir') }}">
                    <i class="fas fa-fw fa-th-large"></i> <span>Dashboard</span>
                </a>
            </li>

            @if ($isAdmin)
                <li class="nav-item {{ request()->is('admin/barang*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/admin/barang') }}">
                        <i class="fas fa-fw fa-box"></i> <span>Data Barang</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ url('/admin/laporan') }}">
                        <i class="fas fa-fw fa-file-alt"></i> <span>Laporan</span>
                    </a>
                </li>
            @endif

            <div class="text-center d-none d-md-inline mt-3">
                <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Ciutkan menu"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar topbar-app mb-4 static-top">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" aria-label="Menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-sm-inline text-gray-700 small font-weight-bold">{{ auth()->user()->username }}</span>
                                <span class="avatar">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow-sm animated--grow-in" aria-labelledby="userDropdown">
                                <form action="{{ url('/logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </div>

            <footer class="sticky-footer">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto"><span>&copy; {{ date('Y') }} Inventaris</span></div>
                </div>
            </footer>
        </div>
    </div>

    <x-notify::notify />

    <script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>
    @notifyJs
</body>
</html>
