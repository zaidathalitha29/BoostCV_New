<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Creator - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --ink: #1C2434;
            --ink-soft: #4B5468;
            --paper: #FBFAF7;
            --white: #FFFFFF;
            --line: #E4E1D8;
            --navy: #223A66;
            --navy-deep: #16264A;
            --gold: #C98A2C;
            --gold-soft: #F3E2C2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--ink);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--navy-deep);
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 31px;
            font-weight: 700;
            color: white;
            padding: 5px 10px 28px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .logo span {
            color: var(--gold);
        }

        .menu-title {
            color: #AAB7CE;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            margin: 0 0 13px 8px;
        }

        .menu {
            margin-bottom: 27px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #D8DFEC;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .menu a.active {
            background: linear-gradient(110deg, #D99A37, #C98A2C);
            color: white;
            box-shadow: 0 5px 15px rgba(201,138,44,.2);
        }

        .menu-icon {
            width: 21px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.18);
            padding-top: 20px;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid #D98B75;
            color: #F0B5A5;
            padding: 13px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #8B3C36;
            color: white;
        }

        /* MAIN */

        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 110px;
            padding: 24px 38px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--line);
            background: rgba(251,250,247,.95);
        }

        .topbar h1 {
            font-family: 'Fraunces', serif;
            font-size: 30px;
            color: var(--navy-deep);
            margin-bottom: 5px;
        }

        .topbar p {
            color: var(--ink-soft);
            font-size: 13px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 13px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 11px;
            padding: 9px 14px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--gold);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 23px;
        }

        .user-name {
            font-family: 'Fraunces', serif;
            font-size: 16px;
            font-weight: 600;
        }

        .user-role {
            display: block;
            margin-top: 3px;
            color: var(--ink-soft);
            font-family: 'Inter', sans-serif;
            font-size: 11px;
        }

        .content {
            padding: 27px 36px 35px;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #E5F3E9;
            color: #25643A;
        }

        .alert-danger {
            background: #FBE8E5;
            color: #963C32;
        }

        /* WELCOME */

        .welcome {
            background: linear-gradient(110deg, var(--navy-deep), #36598E);
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 4px 14px rgba(28,36,52,.08);
        }

        .welcome h2 {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #E1E8F3;
            font-size: 13px;
            line-height: 1.8;
            max-width: 650px;
        }

        /* SECTION TITLE */

        .section-title {
            font-family: 'Fraunces', serif;
            color: var(--navy-deep);
            font-size: 24px;
            margin-bottom: 18px;
        }

        /* STATISTICS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(28,36,52,.025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .stat-label {
            color: var(--ink-soft);
            font-size: 12px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 11px;
            background: var(--gold-soft);
            color: var(--navy);
            font-size: 18px;
        }

        .stat-value {
            font-family: 'Fraunces', serif;
            color: var(--navy-deep);
            font-size: 29px;
            font-weight: 700;
        }

        /* CONTENT GRID */

        .content-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .section-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(28,36,52,.025);
        }

        .section-card h3 {
            font-family: 'Fraunces', serif;
            color: var(--navy-deep);
            font-size: 21px;
            margin-bottom: 10px;
        }

        .section-description {
            color: var(--ink-soft);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        /* MENU CARD */

        .menu-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid var(--line);
        }

        .menu-card:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .menu-card-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--gold-soft);
            color: var(--navy);
            font-size: 17px;
        }

        .menu-card-info {
            flex: 1;
            min-width: 0;
        }

        .menu-card-info h4 {
            color: var(--ink);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .menu-card-info p {
            color: var(--ink-soft);
            font-size: 11px;
            line-height: 1.6;
        }

        .menu-card-link {
            color: var(--navy);
            font-size: 17px;
            padding: 5px;
            transition: .2s;
        }

        .menu-card-link:hover {
            color: var(--gold);
            transform: translateX(3px);
        }

        /* RECENT ORDERS */

        .recent-orders {
            background: white;
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(28,36,52,.025);
        }

        .recent-orders h3 {
            font-family: 'Fraunces', serif;
            color: var(--navy-deep);
            font-size: 22px;
            margin-bottom: 12px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid var(--line);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-info {
            min-width: 0;
        }

        .order-info strong {
            display: block;
            color: var(--ink);
            font-size: 13px;
            margin-bottom: 6px;
        }

        .order-info small {
            color: var(--ink-soft);
            font-size: 11px;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            background: var(--gold-soft);
            color: #805817;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty {
            min-height: 130px;
            border: 1px dashed #D8D2C6;
            border-radius: 11px;
            background: #FDFCF9;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 25px;
            color: var(--ink-soft);
            font-size: 12px;
        }

        .empty i {
            color: var(--gold);
            font-size: 25px;
            margin-bottom: 12px;
        }

        /* FOOTER */

        .footer {
            border-top: 1px solid var(--line);
            color: var(--ink-soft);
            font-size: 11px;
            text-align: center;
            padding: 22px;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

            .content {
                padding: 22px;
            }

            .topbar {
                padding: 22px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 17px;
            }

            .logo {
                padding-bottom: 15px;
                margin-bottom: 15px;
            }

            .menu {
                margin-bottom: 12px;
            }

            .menu a {
                display: inline-flex;
                padding: 9px 10px;
                font-size: 11px;
            }

            .menu-title {
                margin-top: 10px;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 18px;
                min-height: 85px;
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .topbar h1 {
                font-size: 24px;
            }

            .topbar-user {
                width: 100%;
            }

            .content {
                padding: 17px;
            }

            .welcome {
                padding: 23px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 24px;
            }

            .section-card,
            .recent-orders {
                padding: 18px;
            }

            .order-item {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
@endphp

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="logo">
        Boost<span>CV</span>
    </div>

    <p class="menu-title">OVERVIEW</p>

    <nav class="menu">
        <a href="{{ route('creator.dashboard') }}" class="active">
            <span class="menu-icon">
                <i class="fa-solid fa-house"></i>
            </span>
            Dashboard
        </a>
    </nav>

    <p class="menu-title">PENGELOLAAN CREATOR</p>

    <nav class="menu">
        <a href="{{ route('creator.profile') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-user"></i>
            </span>
            Profil Saya
        </a>

        <a href="{{ route('creator.services.index') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-briefcase"></i>
            </span>
            Layanan Saya
        </a>

        <a href="{{ route('creator.portofolio.index') }}">
            <span class="menu-icon">
                <i class="fa-regular fa-image"></i>
            </span>
            Portofolio
        </a>
    </nav>

    <p class="menu-title">AKTIVITAS</p>

    <nav class="menu">
        <a href="{{ route('creator.orders.index') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-bag-shopping"></i>
            </span>
            Pesanan Masuk
        </a>

        <a href="{{ route('creator.reviews.index') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-star"></i>
            </span>
            Ulasan Customer
        </a>

        <a href="{{ route('creator.notifications.index') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-bell"></i>
            </span>
            Notifikasi
        </a>
    </nav>

    <p class="menu-title">KEUANGAN</p>

    <nav class="menu">
        <a href="{{ route('creator.earnings.index') }}">
            <span class="menu-icon">Rp</span>
            Pendapatan
        </a>

        <a href="{{ route('creator.payouts.index') }}">
            <span class="menu-icon">
                <i class="fa-solid fa-arrow-up-from-bracket"></i>
            </span>
            Pencairan Dana
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                &nbsp; Keluar
            </button>
        </form>
    </div>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <!-- TOPBAR -->

    <header class="topbar">

        <div>
            <h1>Halo, {{ $user->name ?? 'Creator' }}!</h1>
            <p>Selamat datang di Dashboard Creator BoostCV.</p>
        </div>

        <div class="topbar-user">

            <div class="user-avatar">
                {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
            </div>

            <div>
                <div class="user-name">
                    {{ $user->name ?? 'Creator' }}
                </div>

                <span class="user-role">
                    Creator BoostCV
                </span>
            </div>

        </div>

    </header>

    <div class="content">

        <!-- ALERT -->

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- WELCOME -->

        <section class="welcome">

            <h2>Selamat Datang, Creator!</h2>

            <p>
                Kelola profil, portofolio, layanan, pesanan, dan pendapatan
                kamu melalui dashboard Creator BoostCV.
            </p>

        </section>

        <!-- STATISTICS -->

        <h2 class="section-title">Ringkasan Aktivitas</h2>

        <section class="stats">

            <div class="stat-card">

                <div class="stat-top">
                    <p class="stat-label">Total Layanan</p>

                    <div class="stat-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                </div>

                <h2 class="stat-value">
                    {{ $totalServices ?? 0 }}
                </h2>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <p class="stat-label">Total Portofolio</p>

                    <div class="stat-icon">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                </div>

                <h2 class="stat-value">
                    {{ $totalPortofolios ?? 0 }}
                </h2>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <p class="stat-label">Total Pesanan</p>

                    <div class="stat-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <h2 class="stat-value">
                    {{ $totalOrders ?? 0 }}
                </h2>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <p class="stat-label">Ulasan</p>

                    <div class="stat-icon">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>

                <h2 class="stat-value">
                    {{ $totalReviews ?? 0 }}
                </h2>

            </div>

        </section>

        <!-- MENU DAN INFORMASI CREATOR -->

        <div class="content-grid">

            <!-- MENU PENGELOLAAN -->

            <section class="section-card">

                <h3>Menu Pengelolaan</h3>

                <p class="section-description">
                    Kelola informasi dan aktivitas profesionalmu melalui menu berikut.
                </p>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Profil Creator</h4>
                        <p>
                            Atur informasi dan identitas profil Creator kamu.
                        </p>
                    </div>

                    <a href="{{ route('creator.profile') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-regular fa-image"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Portofolio</h4>
                        <p>
                            Tampilkan hasil karya dan pengalaman kamu.
                        </p>
                    </div>

                    <a href="{{ route('creator.portofolio.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Layanan Saya</h4>
                        <p>
                            Kelola layanan yang kamu tawarkan kepada Customer.
                        </p>
                    </div>

                    <a href="{{ route('creator.services.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Pesanan</h4>
                        <p>
                            Pantau dan kelola pesanan dari Customer.
                        </p>
                    </div>

                    <a href="{{ route('creator.orders.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

            </section>

            <!-- INFORMASI CREATOR -->

            <section class="section-card">

                <h3>Informasi Creator</h3>

                <p class="section-description">
                    Pantau informasi lain yang berkaitan dengan akun Creator kamu.
                </p>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Ulasan Customer</h4>
                        <p>
                            Lihat penilaian dan ulasan dari Customer.
                        </p>
                    </div>

                    <a href="{{ route('creator.reviews.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Pendapatan</h4>
                        <p>
                            Pantau informasi pendapatan dari pesanan.
                        </p>
                    </div>

                    <a href="{{ route('creator.earnings.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Pencairan Dana</h4>
                        <p>
                            Kelola permintaan pencairan pendapatan.
                        </p>
                    </div>

                    <a href="{{ route('creator.payouts.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

                <div class="menu-card">

                    <div class="menu-card-icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>

                    <div class="menu-card-info">
                        <h4>Notifikasi</h4>
                        <p>
                            Lihat informasi dan pemberitahuan terbaru.
                        </p>
                    </div>

                    <a href="{{ route('creator.notifications.index') }}" class="menu-card-link">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>

                </div>

            </section>

        </div>

        <!-- PESANAN TERBARU -->

        <section class="recent-orders">

            <h3>Pesanan Terbaru</h3>

            <p class="section-description">
                Lihat aktivitas pesanan terbaru dari Customer.
            </p>

            @forelse($recentOrders ?? [] as $order)

                <div class="order-item">

                    <div class="order-info">

                        <strong>
                            {{ $order->order_number ?? 'Pesanan #' . $order->id }}
                        </strong>

                        <small>
                            {{ $order->customer_name ?? optional($order->customer)->name ?? 'Customer' }}
                            · Rp{{ number_format((float) ($order->price ?? 0), 0, ',', '.') }}
                        </small>

                    </div>

                    <span class="status">
                        {{ ucfirst(str_replace('_', ' ', $order->status ?? '-')) }}
                    </span>

                </div>

            @empty

                <div class="empty">
                    <i class="fa-regular fa-clipboard"></i>

                    <p>Belum ada pesanan terbaru.</p>
                </div>

            @endforelse

        </section>

    </div>

    <!-- FOOTER -->

    <footer class="footer">
        © {{ date('Y') }} BoostCV. All rights reserved.
    </footer>

</main>

</body>
</html>