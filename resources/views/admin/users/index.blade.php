<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ request('role') == 'customer' ? 'Kelola Customer' : 'Kelola Pengguna' }} - BoostCV
    </title>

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
            font-family: 'Inter', sans-serif;
            background: var(--background);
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
            padding: 35px 38px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-label {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 7px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text);
        }

        .page-description {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
            margin: 0;
        }

        .profile-role {
            color: var(--muted);
            font-size: 10px;
            margin: 3px 0 0;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .section-heading {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 22px;
        }

        .filter-card {
            background: #F7F8FC;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .form-control,
        .form-select {
            border: 1px solid #E1E5EC;
            border-radius: 9px;
            font-size: 12px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #B9C5D8;
            box-shadow: none;
        }

        .btn-search {
            background: var(--navy);
            border: none;
            color: white;
            border-radius: 9px;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-search:hover {
            background: #1B3158;
            color: white;
        }

        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 14px 20px;
            background: #FAFBFD;
            color: #8D97A8;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            white-space: nowrap;
        }

        td {
            padding: 16px 20px;
            border-top: 1px solid #EDF0F5;
            font-size: 12px;
            color: #555F6F;
            vertical-align: middle;
        }

        .user-name {
            color: var(--text);
            font-weight: 600;
        }

        .user-email {
            color: #8A94A5;
            font-size: 11px;
            margin-top: 3px;
        }

        .role-badge {
            display: inline-flex;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .role-admin {
            background: #EEEAE3;
            color: #57514A;
        }

        .role-creator {
            background: #E9F0F7;
            color: #4D6578;
        }

        .role-customer {
            background: #EDF4EB;
            color: #52704D;
        }

        .action-btn {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid #E0E5EC;
            border-radius: 7px;
            color: #5E6877;
            background: white;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
        }

        .action-btn:hover {
            color: var(--navy);
            background: #F5F7FB;
        }

        .pagination-wrapper {
            padding: 18px 20px;
            border-top: 1px solid #EDF0F5;
        }

        .pagination {
            margin: 0;
        }

        .page-link {
            border-color: #E0E5EC;
            color: #5F6876;
            font-size: 11px;
        }

        .page-link:hover {
            color: var(--navy);
            background: #F5F7FB;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #9AA3B2;
            font-size: 12px;
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 28px 22px;
            }
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 15px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 24px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .page-title {
                font-size: 28px;
            }

            .admin-profile {
                width: 100%;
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

    <a href="#userMenu"
       class="menu-parent {{ $userMenuActive ? 'active' : '' }}"
       data-bs-toggle="collapse"
       aria-expanded="{{ $userMenuActive ? 'true' : 'false' }}">

        <i class="bi bi-people"></i>

        <span>
            Kelola Pengguna
        </span>

        <i class="bi bi-chevron-down menu-arrow"></i>

    </a>

    <div class="collapse submenu {{ $userMenuActive ? 'show' : '' }}"
         id="userMenu">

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

<main class="main-content">

    <div class="topbar">

        <div>

            <p class="page-label">
                Panel Administrator
            </p>

            <h1 class="page-title">
                {{ request('role') == 'customer' ? 'Kelola Customer' : 'Kelola Pengguna' }}
            </h1>

            <p class="page-description">

                @if(request('role') == 'customer')
                    Kelola data Customer yang terdaftar pada BoostCV.
                @else
                    Kelola data pengguna yang terdaftar pada BoostCV.
                @endif

            </p>

        </div>

        <div class="admin-profile">

            <div class="profile-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>

                <p class="profile-name">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </p>

                <p class="profile-role">
                    Administrator
                </p>

            </div>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="content-card">

        <div class="section-heading">

            {{ request('role') == 'customer' ? 'Kelola Customer' : 'Kelola Pengguna' }}

        </div>

        <p class="section-description">

            @if(request('role') == 'customer')
                Kelola data Customer yang terdaftar pada BoostCV.
            @else
                Kelola data pengguna yang terdaftar pada BoostCV.
            @endif

        </p>

        <div class="filter-card">

            <form method="GET"
                  action="{{ route('admin.users.index') }}">

                <div class="row g-2">

                    <div class="col-md-5">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau email..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="col-md-3">

                        <select name="role"
                                class="form-select">

                            <option value="">
                                Semua Role
                            </option>

                            <option value="admin"
                                {{ request('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="creator"
                                {{ request('role') == 'creator' ? 'selected' : '' }}>
                                Creator
                            </option>

                            <option value="customer"
                                {{ request('role') == 'customer' ? 'selected' : '' }}>
                                Customer
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn-search w-100">
                            Cari
                        </button>

                    </div>

                </div>

            </form>

        </div>

        <div class="table-card">

            <div class="table-wrapper">

                @if($users->count() > 0)

                    <table>

                        <thead>

                            <tr>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($users as $user)

                                <tr>

                                    <td>

                                        <div class="user-name">
                                            {{ $user->name }}
                                        </div>

                                        <div class="user-email">
                                            {{ $user->email }}
                                        </div>

                                    </td>

                                    <td>

                                        @if($user->role == 'admin')

                                            <span class="role-badge role-admin">
                                                Admin
                                            </span>

                                        @elseif($user->role == 'creator')

                                            <span class="role-badge role-creator">
                                                Creator
                                            </span>

                                        @else

                                            <span class="role-badge role-customer">
                                                Customer
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                           class="action-btn">
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @else

                    <div class="empty-state">
                        Tidak ada pengguna yang ditemukan.
                    </div>

                @endif

            </div>

            @if($users->hasPages())

                <div class="pagination-wrapper">

                    {{ $users->appends(request()->query())->links() }}

                </div>

            @endif

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>