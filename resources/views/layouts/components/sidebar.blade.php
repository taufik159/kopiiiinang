<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('img/logo_kopinang-removebg-preview.png') }}" alt="Kopi Nang Logo" style="height: 55px; border-radius: 50%;">
        </div>
        <div class="sidebar-brand-text mx-3">KopiNang Admin</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Operasional
    </div>
    
    <!-- Nav Item - Kasir -->
    <li class="nav-item {{ request()->routeIs('admin.kasir.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.kasir.index') }}">
            <i class="fas fa-fw fa-cash-register"></i>
            <span>Kasir</span></a>
    </li>

    <!-- Nav Item - Pesanan -->
    <li class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.orders.index') }}">
            <i class="fas fa-fw fa-receipt"></i>
            <span>Pesanan Masuk</span></a>
    </li>

    <!-- Heading -->
    <div class="sidebar-heading mt-3">
        Manajemen & Laporan
    </div>

    <!-- Nav Item - Menu Kopi -->
    <li class="nav-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.menu.index') }}">
            <i class="fas fa-fw fa-mug-hot"></i>
            <span>Menu Kopi</span></a>
    </li>

    <!-- Nav Item - Transaksi Penjualan -->
    <li class="nav-item {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.transaksi.index') }}">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Transaksi Penjualan</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
