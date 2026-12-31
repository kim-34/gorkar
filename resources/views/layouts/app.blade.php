<!doctype html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
    <style>
        /* [x-cloak] {
            display: none !important;
        } */
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <a class="nav-link" href="#" data-lte-toggle="sidebar"><i class="bi bi-list"></i></a>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        @auth('admin')
                            <livewire:auth.logout />
                        @endauth
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!-- Brand -->
            <div class="sidebar-brand">
                <a href="/dashboard" class="brand-link">
                    <span class="brand-text">Admin</span>
                </a>
            </div>

            <!-- Sidebar -->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        data-accordion="false">

                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="/dashboard" class="nav-link">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- MASTER DATA --}}
                        @php
                            $masterAktif = request()->routeIs(
                                'datagor',
                                'datalap',
                                'databarang',
                                'dataevent',
                                'dataklub',
                                'datamember',
                                'dataadmin',
                                'datakafe',
                            );
                        @endphp
                        <li class="nav-item {{ $masterAktif ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ $masterAktif ? 'active' : '' }}">
                                <i class="nav-icon bi bi-database"></i>
                                <p>
                                    Master Data
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                {{-- Data GOR --}}
                                <li class="nav-item">
                                    <a href="{{ route('datagor') }}"
                                        class="nav-link {{ request()->routeIs('datagor') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data GOR</p>
                                    </a>
                                </li>

                                {{-- Data Lapangan --}}
                                <li class="nav-item">
                                    <a href="{{ route('datalap') }}"
                                        class="nav-link {{ request()->routeIs('datalap') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Lapangan</p>
                                    </a>
                                </li>

                                {{-- Data Barang --}}
                                <li class="nav-item">
                                    <a href="{{ route('databarang') }}"
                                        class="nav-link {{ request()->routeIs('databarang') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Barang</p>
                                    </a>
                                </li>

                                {{-- Data Event --}}
                                <li class="nav-item">
                                    <a href="{{ route('dataevent') }}"
                                        class="nav-link {{ request()->routeIs('dataevent') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Event</p>
                                    </a>
                                </li>

                                {{-- Data Klub --}}
                                <li class="nav-item">
                                    <a href="{{ route('dataklub') }}"
                                        class="nav-link {{ request()->routeIs('dataklub') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Klub</p>
                                    </a>
                                </li>

                                {{-- Data Member --}}
                                <li class="nav-item">
                                    <a href="{{ route('datamember') }}"
                                        class="nav-link {{ request()->routeIs('datamember') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Member</p>
                                    </a>
                                </li>

                                {{-- Data Admin --}}
                                <li class="nav-item">
                                    <a href="{{ route('dataadmin') }}"
                                        class="nav-link {{ request()->routeIs('dataadmin') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Admin</p>
                                    </a>
                                </li>

                                {{-- Data Kafe --}}
                                <li class="nav-item">
                                    <a href="{{ route('datakafe') }}"
                                        class="nav-link {{ request()->routeIs('datakafe') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Data Kafe</p>
                                    </a>
                                </li>

                            </ul>
                        </li>


                        <!-- Transaksi -->
                        @php
                            $transkasiaktif = request()->routeIs('transbarang', 'transkafe', 'transaksibooking');
                        @endphp
                        <li class="nav-item {{ $transkasiaktif ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ $transkasiaktif ? 'active' : '' }}">
                                <i class="nav-icon bi bi-cart"></i>
                                <p>
                                    Transaksi
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('transaksibooking') }}"
                                        class="nav-link {{ request()->routeIs('transaksibooking') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Transaksi Booking</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('transbarang') }}"
                                        class="nav-link {{ request()->routeIs('transbarang') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Transaksi Sewa/Beli</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('transkafe') }}"
                                        class="nav-link {{ request()->routeIs('transkafe') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Transaksi Kafe</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        @php
                            $mastergudang = request()->routeIs('barangmasuk');
                        @endphp
                        <li class="nav-item {{ $mastergudang ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ $mastergudang ? 'active' : '' }}">
                                <i class="nav-icon bi bi-cart"></i>
                                <p>
                                    Gudang
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('barangmasuk') }}"
                                        class="nav-link {{ request()->routeIs('barangmasuk') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Barang Masuk</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        @php
                            $databarang = request()->routeIs('jenishargabarang');
                        @endphp
                        <li class="nav-item {{ $mastergudang ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link {{ $mastergudang ? 'active' : '' }}">
                                <i class="nav-icon bi bi-cart"></i>
                                <p>
                                    Data Barang
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('jenishargabarang') }}"
                                        class="nav-link {{ request()->routeIs('barangmasuk') ? 'active' : '' }}">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>Harga Barang</p>
                                    </a>
                                </li>

                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content pt-3">
                <div class="container-fluid">{{ $slot }}</div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
</body>

</html>
