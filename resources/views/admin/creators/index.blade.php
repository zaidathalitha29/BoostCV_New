<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Creator - BoostCV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #223A66;
            --gold: #C98A2C;
            --gold-light: #F8EBD5;
            --background: #F7F8FC;
            --text: #1C2434;
            --muted: #788196;
            --border: #EAEDF3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--text);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px;
            padding: 28px 18px;
            background: var(--navy);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 29px;
            font-weight: 700;
            padding: 0 10px;
            margin-bottom: 38px;
            color: white;
        }

        .menu-label {
            color: #AAB9D3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin: 22px 0 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #DCE5F3;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a i {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.15);
            color: white;
        }

        .sidebar a.active {
            border-left: 3px solid var(--gold);
        }

        .sidebar .menu-parent {
            cursor: pointer;
        }

        .sidebar .menu-parent .menu-arrow {
            margin-left: auto;
            width: auto;
            font-size: 12px;
            transition: transform .2s;
        }

        .sidebar .menu-parent[aria-expanded="true"] .menu-arrow {
            transform: rotate(180deg);
        }

        .sidebar .submenu {
            margin: -1px 0 7px;
        }

        .sidebar .submenu a {
            padding: 9px 14px 9px 47px;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .sidebar .submenu a i {
            font-size: 14px;
        }

        .sidebar .submenu a.active {
            border-left: 3px solid var(--gold);
            background: rgba(255,255,255,.12);
        }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 10px 0;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 9px;
            background: transparent;
            color: white;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.12);
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            padding: 35px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #6B7280;
            font-size: 14px;
        }

        .section-card {
            background: #fff;
            border: 1px solid #ECE9E2;
            border-radius: 15px;
            padding: 24px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #E3E5EA;
            padding: 10px 12px;
        }

        .btn-gold {
            background: #C98A2C;
            border-color: #C98A2C;
            color: #fff;
        }

        .btn-gold:hover {
            background: #B57920;
            border-color: #B57920;
            color: #fff;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            color: #6B7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #ECE9E2;
        }

        .table tbody td {
            vertical-align: middle;
            font-size: 14px;
            border-color: #F0F0F0;
        }

        .creator-name {
            font-weight: 600;
            color: #1C2434;
        }

        .creator-email {
            font-size: 12px;
            color: #6B7280;
        }

        .badge-profession {
            background: #EEF1F7;
            color: #223A66;
            font-weight: 500;
        }

        .btn-detail {
            background: #223A66;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-detail:hover {
            background: #1C2434;
            color: #fff;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #6B7280;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@php
    $currentRoute = request()->route()->getName();

    $userMenuActive = in_array($currentRoute, [
        'admin.users.index',
        'admin.users.show',
        'admin.creators.index',
        'admin.creators.show'
    ]);

    $customerActive = in_array($currentRoute, [
        'admin.users.index',
        'admin.users.show'
    ]) && request('role') == 'customer';

    $creatorActive = in_array($currentRoute, [
        'admin.creators.index',
        'admin.creators.show'
    ]);
@endphp

<aside class="sidebar">

    <div class="brand">
        BoostCV.
    </div>

    <div class="menu-label">
        MENU UTAMA
    </div>

    <a href="{{ route('admin') }}"
       class="{{ $currentRoute == 'admin' ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        Dashboard
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="{{ in_array($currentRoute, ['admin.orders.index', 'admin.orders.show']) ? 'active' : '' }}">
        <i class="bi bi-receipt"></i>
        Kelola Pesanan
    </a>

    <a href="{{ route('admin.payments.index') }}"
       class="{{ in_array($currentRoute, ['admin.payments.index', 'admin.payments.show']) ? 'active' : '' }}">
        <i class="bi bi-credit-card"></i>
        Kelola Pembayaran
    </a>

    <div class="menu-label">
        MANAJEMEN
    </div>

    <div class="sidebar">

        <div class="menu-parent {{ $userMenuActive ? 'active' : '' }}"
             data-bs-toggle="collapse"
             data-bs-target="#userMenu"
             role="button"
             aria-expanded="{{ $userMenuActive ? 'true' : 'false' }}">

            <i class="bi bi-people"></i>
            <span>Kelola Pengguna</span>

            <i class="bi bi-chevron-down menu-arrow"></i>

        </div>

        <div class="collapse submenu {{ $userMenuActive ? 'show' : '' }}" id="userMenu">

            <a href="{{ route('admin.users.index', ['role' => 'customer']) }}"
               class="{{ $customerActive ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                Kelola Customer
            </a>

            <a href="{{ route('admin.creators.index') }}"
               class="{{ $creatorActive ? 'active' : '' }}">
                <i class="bi bi-person-workspace"></i>
                Kelola Creator
            </a>

        </div>

    </div>

    <a href="{{ route('admin.services.index') }}"
       class="{{ in_array($currentRoute, ['admin.services.index', 'admin.services.show']) ? 'active' : '' }}">
        <i class="bi bi-briefcase"></i>
        Kelola Layanan
    </a>

    <a href="{{ route('admin.categories.index') }}"
       class="{{ $currentRoute == 'admin.categories.index' ? 'active' : '' }}">
        <i class="bi bi-tags"></i>
        Kelola Kategori
    </a>

    <a href="{{ route('admin.reviews.index') }}"
       class="{{ $currentRoute == 'admin.reviews.index' ? 'active' : '' }}">
        <i class="bi bi-star"></i>
        Kelola Review
    </a>

    <a href="{{ route('admin.cancellations.index') }}"
       class="{{ in_array($currentRoute, ['admin.cancellations.index', 'admin.cancellations.show']) ? 'active' : '' }}">
        <i class="bi bi-x-circle"></i>
        Pembatalan
    </a>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>

<div class="main-content">

    <div class="mb-4">
        <div class="page-title">
            Kelola Creator
        </div>

        <div class="page-subtitle">
            Lihat dan kelola data Creator yang terdaftar di BoostCV.
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="section-card mb-4">

        <form action="{{ route('admin.creators.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-8">

                    <label class="form-label fw-semibold">
                        Cari Creator
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama, email, atau profesi..."
                        value="{{ request('search') }}"
                    >

                </div>

                <div class="col-md-4 d-flex gap-2">

                    <button type="submit" class="btn btn-gold flex-grow-1">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.creators.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>

    <div class="section-card">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h5 class="mb-1">
                    Daftar Creator
                </h5>

                <div class="text-muted small">
                    Total data: {{ $creators->total() }}
                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Creator</th>
                        <th>Profesi</th>
                        <th>Lokasi</th>
                        <th>Website</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($creators as $creator)

                        <tr>

                            <td>
                                {{ $loop->iteration + ($creators->firstItem() ?? 0) - 1 }}
                            </td>

                            <td>

                                <div class="creator-name">
                                    {{ $creator->display_name ?: ($creator->user->name ?? '-') }}
                                </div>

                                <div class="creator-email">
                                    {{ $creator->user->email ?? '-' }}
                                </div>

                            </td>

                            <td>

                                @if($creator->profession)

                                    <span class="badge badge-profession">
                                        {{ $creator->profession }}
                                    </span>

                                @else
                                    -
                                @endif

                            </td>

                            <td>
                                {{ $creator->location ?: '-' }}
                            </td>

                            <td>

                                @if($creator->website)

                                    <a href="{{ $creator->website }}"
                                       target="_blank"
                                       class="text-decoration-none">
                                        Website
                                    </a>

                                @else
                                    -
                                @endif

                            </td>

                            <td>
                                {{ $creator->created_at ? $creator->created_at->format('d/m/Y') : '-' }}
                            </td>

                            <td>

                                <a href="{{ route('admin.creators.show', $creator->id) }}"
                                   class="btn-detail">

                                    <i class="bi bi-eye me-1"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7">

                                <div class="empty-state">

                                    <i class="bi bi-person-x fs-2 d-block mb-2"></i>

                                    <div>
                                        Belum ada Creator yang terdaftar.
                                    </div>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($creators->hasPages())

            <div class="mt-4">
                {{ $creators->links() }}
            </div>

        @endif

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>