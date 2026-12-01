<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Customer - BoostCV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #0B1020;
            --sidebar: #0E1526;
            --surface: #141E30;
            --surface-soft: #18263C;
            --surface-hover: #1D2D47;
            --blue: #6D8FE8;
            --blue-strong: #5278D5;
            --blue-soft: #243A61;
            --violet: #8B7BCB;
            --gold: #C9A875;
            --text: #F3F5FA;
            --text-soft: #B6C1D3;
            --muted: #8290A8;
            --line: rgba(173, 190, 220, .13);
            --green: #65B99A;
            --red: #D77D86;
            --amber: #D6B16F;
            --shadow: 0 18px 45px rgba(0, 0, 0, .18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 78% 0%, rgba(64, 91, 151, .13), transparent 34%),
                var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            width: 252px;
            padding: 27px 17px 20px;
            overflow-y: auto;
            background: linear-gradient(180deg, #10192B 0%, #0D1423 100%);
            border-right: 1px solid var(--line);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px 25px;
            margin-bottom: 27px;
            border-bottom: 1px solid var(--line);
        }

        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid rgba(133, 164, 235, .35);
            border-radius: 12px;
            background: linear-gradient(145deg, #668BE5, #435FAE);
            box-shadow: 0 7px 20px rgba(74, 111, 201, .25);
            color: #fff;
            font-size: 19px;
            font-weight: 800;
        }

        .brand-name {
            color: #F7F8FC;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.9px;
        }

        .brand-name span {
            color: #8EA9F0;
        }

        .menu-title {
            padding: 0 12px;
            margin: 0 0 10px;
            color: #75849E;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.25px;
        }

        .menu {
            margin-bottom: 25px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 10px 12px;
            margin-bottom: 5px;
            border: 1px solid transparent;
            border-radius: 9px;
            color: #AEBBD0;
            font-size: 12px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .menu a:hover {
            background: rgba(117, 147, 211, .09);
            color: #FFFFFF;
        }

        .menu a.active {
            border-color: rgba(109, 143, 232, .19);
            background: linear-gradient(100deg, rgba(82, 120, 213, .23), rgba(82, 120, 213, .08));
            color: #FFFFFF;
            box-shadow: inset 3px 0 #7EA0F1;
        }

        .menu-icon {
            display: grid;
            width: 20px;
            place-items: center;
            color: #8295B7;
            font-size: 15px;
        }

        .menu a.active .menu-icon {
            color: #9AB4FF;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 17px;
            border-top: 1px solid var(--line);
        }

        .logout-btn {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid rgba(215, 125, 134, .2);
            border-radius: 9px;
            background: rgba(215, 125, 134, .055);
            color: #DCA0A6;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout-btn:hover {
            border-color: rgba(215, 125, 134, .4);
            background: rgba(215, 125, 134, .12);
            color: #F1B5BA;
        }

        .main {
            min-height: 100vh;
            margin-left: 252px;
            padding: 30px 38px 24px;
        }

        .content {
            width: 100%;
            max-width: 1360px;
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 29px;
        }

        .page-heading h2 {
            color: var(--text);
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.65px;
        }

        .page-heading p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .notification-btn {
            position: relative;
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--surface);
            color: #B9C8E1;
            font-size: 17px;
            transition: .2s ease;
        }

        .notification-btn:hover {
            border-color: rgba(109, 143, 232, .45);
            background: var(--surface-hover);
        }

        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            display: grid;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            place-items: center;
            border: 2px solid var(--bg);
            border-radius: 20px;
            background: #D56F7C;
            color: #fff;
            font-size: 9px;
            font-weight: 700;
        }

        .profile-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid rgba(143, 168, 226, .35);
            border-radius: 13px;
            background: linear-gradient(145deg, #344D7A, #222F4C);
            color: #E8EEFF;
            font-size: 15px;
            font-weight: 700;
        }

        .profile-name {
            color: #E8ECF5;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-label {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 400;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            border-color: rgba(101, 185, 154, .2);
            background: rgba(101, 185, 154, .1);
            color: #8BD2B4;
        }

        .alert-danger {
            border-color: rgba(215, 125, 134, .22);
            background: rgba(215, 125, 134, .1);
            color: #E7A0A7;
        }

        .welcome {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            min-height: 220px;
            padding: 34px 37px;
            margin-bottom: 23px;
            overflow: hidden;
            border: 1px solid rgba(133, 164, 235, .22);
            border-radius: 18px;
            background:
                radial-gradient(circle at 82% 18%, rgba(127, 151, 232, .25), transparent 27%),
                radial-gradient(circle at 100% 100%, rgba(139, 123, 203, .18), transparent 32%),
                linear-gradient(112deg, #172844 0%, #1A2D4C 52%, #202B4A 100%);
            box-shadow: var(--shadow);
        }

        .welcome::before,
        .welcome::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(190, 205, 241, .13);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome::before {
            width: 290px;
            height: 290px;
            right: 6%;
            top: -190px;
        }

        .welcome::after {
            width: 205px;
            height: 205px;
            right: 15%;
            bottom: -160px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #AFC4F5;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.35px;
        }

        .welcome-label::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #8EA9F0;
            box-shadow: 0 0 12px rgba(142, 169, 240, .7);
        }

        .welcome h1 {
            margin-bottom: 11px;
            color: #FFFFFF;
            font-size: clamp(23px, 2.3vw, 30px);
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -.9px;
        }

        .welcome p {
            max-width: 520px;
            color: #C0CBE0;
            font-size: 12px;
            line-height: 1.85;
        }

        .welcome-action {
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }

        .btn-primary,
        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 18px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 9px;
            background: linear-gradient(135deg, #6D8FE8, #5278D5);
            box-shadow: 0 8px 20px rgba(53, 89, 171, .25);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .btn-primary:hover,
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(53, 89, 171, .32);
            filter: brightness(1.08);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 31px;
        }

        .stat-card {
            position: relative;
            min-height: 130px;
            padding: 18px 19px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: linear-gradient(145deg, rgba(24, 37, 57, .98), rgba(18, 28, 44, .98));
            transition: border-color .2s ease, transform .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(109, 143, 232, .34);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: -34px;
            right: -35px;
            width: 95px;
            height: 95px;
            border: 1px solid rgba(130, 157, 218, .11);
            border-radius: 50%;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: #A6B3C9;
            font-size: 10px;
            font-weight: 600;
        }

        .stat-icon {
            display: grid;
            width: 31px;
            height: 31px;
            place-items: center;
            border-radius: 9px;
            background: rgba(109, 143, 232, .13);
            color: #91AEF4;
            font-size: 14px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(101, 185, 154, .12);
            color: #78C7A9;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(214, 177, 111, .12);
            color: #D9B979;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(139, 123, 203, .14);
            color: #A99BDF;
        }

        .stat-value {
            margin-top: 13px;
            color: #F5F7FC;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.8px;
        }

        .stat-note {
            margin-top: 5px;
            color: #7F8DA5;
            font-size: 10px;
            line-height: 1.5;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .section-heading h3 {
            color: #F0F3FA;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.35px;
        }

        .section-heading p {
            margin-top: 5px;
            color: #8492A9;
            font-size: 11px;
            line-height: 1.6;
        }

        .text-link {
            color: #8EAAEF;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: color .2s ease;
        }

        .text-link:hover {
            color: #C1D0FF;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .service-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 205px;
            padding: 19px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: linear-gradient(150deg, #172338 0%, #141E30 100%);
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }

        .service-card:hover {
            transform: translateY(-3px);
            border-color: rgba(109, 143, 232, .4);
            background: linear-gradient(150deg, #1B2B45 0%, #162237 100%);
        }

        .service-category {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            padding: 6px 9px;
            margin-bottom: 13px;
            border: 1px solid rgba(109, 143, 232, .18);
            border-radius: 6px;
            background: rgba(109, 143, 232, .09);
            color: #9DB5F2;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .45px;
        }

        .service-card h4 {
            margin-bottom: 8px;
            color: #F0F3FA;
            font-size: 13px;
            line-height: 1.55;
            font-weight: 700;
        }

        .service-card p {
            flex: 1;
            margin-bottom: 16px;
            color: #91A0B7;
            font-size: 10px;
            line-height: 1.8;
        }

        .service-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 13px;
            border-top: 1px solid var(--line);
        }

        .service-price {
            color: #D9C08F;
            font-size: 13px;
            font-weight: 700;
        }

        .service-button {
            color: #91ACF0;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .service-button:hover {
            color: #C4D2FF;
        }

        .order-panel {
            padding: 3px 19px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: linear-gradient(145deg, #151F31, #121B2B);
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            margin-bottom: 6px;
            overflow: hidden;
            color: #E9EDF6;
            font-size: 12px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .order-info small {
            color: #8190A8;
            font-size: 10px;
            line-height: 1.6;
        }

        .status {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            padding: 7px 10px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            border-color: rgba(214, 177, 111, .18);
            background: rgba(214, 177, 111, .1);
            color: #E0BE7D;
        }

        .status-progress {
            border-color: rgba(109, 143, 232, .2);
            background: rgba(109, 143, 232, .11);
            color: #9DB8FF;
        }

        .status-completed {
            border-color: rgba(101, 185, 154, .2);
            background: rgba(101, 185, 154, .1);
            color: #82D1B0;
        }

        .status-cancelled,
        .status-rejected {
            border-color: rgba(215, 125, 134, .2);
            background: rgba(215, 125, 134, .1);
            color: #E49BA2;
        }

        .status-revision {
            border-color: rgba(139, 123, 203, .22);
            background: rgba(139, 123, 203, .12);
            color: #B6A9EA;
        }

        .empty {
            padding: 35px 15px;
            text-align: center;
        }

        .empty-mark {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            margin: 0 auto 13px;
            border: 1px solid rgba(109, 143, 232, .17);
            border-radius: 14px;
            background: rgba(109, 143, 232, .1);
            color: #9DB5F2;
            font-size: 19px;
        }

        .empty h4 {
            margin-bottom: 7px;
            color: #E9EDF6;
            font-size: 14px;
            font-weight: 700;
        }

        .empty p {
            max-width: 360px;
            margin: 0 auto 17px;
            color: #8997AD;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer {
            padding: 17px 0 5px;
            border-top: 1px solid var(--line);
            color: #697890;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 1150px) {
            .main {
                padding: 26px 25px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 17px 16px 13px;
                overflow: visible;
            }

            .brand {
                padding-bottom: 15px;
                margin-bottom: 16px;
            }

            .menu-title {
                margin-top: 12px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
                margin-bottom: 10px;
            }

            .menu a {
                min-height: 36px;
                padding: 8px 10px;
                margin: 0;
                font-size: 11px;
            }

            .menu-icon {
                display: none;
            }

            .sidebar-bottom {
                margin-top: 12px;
                padding-top: 12px;
            }

            .logout-btn {
                min-height: 37px;
            }

            .main {
                margin-left: 0;
                padding: 22px 18px;
            }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 27px 25px;
            }

            .welcome-action {
                margin-top: 2px;
            }
        }

        @media (max-width: 540px) {
            .main {
                padding: 19px 13px;
            }

            .topbar {
                align-items: flex-start;
                margin-bottom: 22px;
            }

            .page-heading h2 {
                font-size: 18px;
            }

            .page-heading p {
                font-size: 10px;
            }

            .profile-name {
                display: none;
            }

            .topbar-actions {
                gap: 10px;
            }

            .welcome {
                min-height: auto;
                padding: 23px 19px;
                border-radius: 14px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .welcome p {
                font-size: 11px;
            }

            .stats {
                gap: 9px;
            }

            .stat-card {
                min-height: 119px;
                padding: 14px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-value {
                font-size: 23px;
            }

            .stat-note {
                font-size: 9px;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                align-items: flex-start;
            }

            .order-panel {
                padding: 2px 13px;
            }

            .order-item {
                align-items: flex-start;
                gap: 9px;
            }

            .order-info strong {
                max-width: 205px;
                font-size: 11px;
            }

            .status {
                padding: 6px 7px;
                font-size: 8px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">B</div>
            <div class="brand-name">Boost<span>CV</span></div>
        </div>

        <p class="menu-title">MENU UTAMA</p>
        <nav class="menu">
            <a href="{{ route('customer.dashboard') }}" class="active">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>
        </nav>

        <p class="menu-title">LAYANAN CUSTOMER</p>
        <nav class="menu">
            <a href="{{ route('customer.services') }}">
                <span class="menu-icon">▣</span>
                Cari Jasa CV
            </a>

            <a href="{{ route('customer.orders') }}">
                <span class="menu-icon">▤</span>
                Pesanan Saya
            </a>

            <a href="{{ route('customer.history') }}">
                <span class="menu-icon">◷</span>
                Riwayat Pesanan
            </a>
        </nav>

        <p class="menu-title">PENGELOLAAN PESANAN</p>
        <nav class="menu">
            <a href="{{ route('customer.cancellations.index') }}">
                <span class="menu-icon">×</span>
                Pembatalan
            </a>

            <a href="{{ route('customer.revisions.index') }}">
                <span class="menu-icon">↻</span>
                Revisi
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    ↪ &nbsp; Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="content">

            <header class="topbar">
                <div class="page-heading">
                    <h2>Dashboard</h2>
                    <p>Ringkasan aktivitas dan layanan BoostCV Anda.</p>
                </div>

                <div class="topbar-actions">
                    <a href="#pesanan-terbaru"
                       class="notification-btn"
                       aria-label="Lihat aktivitas pesanan">
                        ♧

                        @if(isset($unreadNotifications) && $unreadNotifications > 0)
                            <span class="notification-count">
                                {{ $unreadNotifications }}
                            </span>
                        @endif
                    </a>

                    <div class="profile-wrap">
                        <div class="profile">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div class="profile-name">
                            {{ $user->name }}
                            <span class="profile-label">Pelanggan BoostCV</span>
                        </div>
                    </div>
                </div>
            </header>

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

            <section class="welcome">
                <div class="welcome-content">
                    <div class="welcome-label">RUANG PELANGGAN BOOSTCV</div>
                    <h1>Bangun Profil Profesionalmu.</h1>
                    <p>
                        Temukan layanan CV dan portofolio yang sesuai dengan kebutuhan kariermu.
                        Mulai langkah profesional bersama Creator pilihan di BoostCV.
                    </p>
                </div>

                <div class="welcome-action">
                    <a href="{{ route('customer.services') }}" class="btn-gold">
                        Jelajahi Layanan <span aria-hidden="true">→</span>
                    </a>
                </div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Pesanan Aktif</div>
                        <div class="stat-icon">▣</div>
                    </div>
                    <div class="stat-value">{{ $activeOrders }}</div>
                    <div class="stat-note">Pesanan yang sedang diproses</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Pesanan Selesai</div>
                        <div class="stat-icon">✓</div>
                    </div>
                    <div class="stat-value">{{ $completedOrders }}</div>
                    <div class="stat-note">Pesanan berhasil diselesaikan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Menunggu Pembayaran</div>
                        <div class="stat-icon">◷</div>
                    </div>
                    <div class="stat-value">{{ $pendingPaymentOrders ?? 0 }}</div>
                    <div class="stat-note">Pesanan yang perlu dibayar</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-label">Menunggu Revisi</div>
                        <div class="stat-icon">↻</div>
                    </div>
                    <div class="stat-value">{{ $revisionOrders ?? 0 }}</div>
                    <div class="stat-note">Pesanan dalam proses revisi</div>
                </div>
            </section>

            <section class="section">
                <div class="section-header">
                    <div class="section-heading">
                        <h3>Rekomendasi Layanan</h3>
                        <p>Pilih layanan yang sesuai dengan kebutuhan kariermu.</p>
                    </div>

                    <a href="{{ route('customer.services') }}" class="text-link">
                        Lihat Semua <span aria-hidden="true">→</span>
                    </a>
                </div>

                @if(isset($recommendedServices) && $recommendedServices->count() > 0)
                    <div class="service-grid">
                        @foreach($recommendedServices as $service)
                            <article class="service-card">
                                <div class="service-category">Layanan BoostCV</div>

                                <h4>{{ $service->title }}</h4>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(
                                        $service->description ?? 'Layanan pembuatan CV profesional sesuai kebutuhanmu.',
                                        100
                                    ) }}
                                </p>

                                <div class="service-bottom">
                                    <div class="service-price">
                                        Rp{{ number_format($service->price ?? 0, 0, ',', '.') }}
                                    </div>

                                    <a href="{{ route('customer.services') }}" class="service-button">
                                        Lihat Layanan <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-mark">⌕</div>
                        <h4>Belum Ada Rekomendasi</h4>
                        <p>
                            Layanan dari Creator yang telah disetujui Admin akan ditampilkan
                            di bagian ini.
                        </p>
                        <a href="{{ route('customer.services') }}" class="btn-primary">
                            Jelajahi Semua Layanan
                        </a>
                    </div>
                @endif
            </section>

            <section class="section" id="pesanan-terbaru">
                <div class="section-header">
                    <div class="section-heading">
                        <h3>Pesanan Terbaru</h3>
                        <p>Pantau perkembangan pesanan layananmu.</p>
                    </div>

                    <a href="{{ route('customer.orders') }}" class="text-link">
                        Lihat Semua <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="order-panel">
                    @forelse($latestOrders as $order)
                        @php
                            $statusLabels = [
                                'pending_payment' => 'Menunggu Pembayaran',
                                'payment_rejected' => 'Pembayaran Ditolak',
                                'in_progress' => 'Sedang Dikerjakan',
                                'revision' => 'Sedang Direvisi',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];

                            $statusClasses = [
                                'pending_payment' => 'status-pending',
                                'payment_rejected' => 'status-rejected',
                                'in_progress' => 'status-progress',
                                'revision' => 'status-revision',
                                'completed' => 'status-completed',
                                'cancelled' => 'status-cancelled'
                            ];

                            $statusLabel = $statusLabels[$order->status]
                                ?? ucfirst(str_replace('_', ' ', $order->status));

                            $statusClass = $statusClasses[$order->status]
                                ?? 'status-pending';
                        @endphp

                        <div class="order-item">
                            <div class="order-info">
                                <strong>
                                    {{ $order->service_title ?? ($order->service->title ?? '-') }}
                                </strong>

                                <small>
                                    Nomor Pesanan: {{ $order->order_number }}
                                </small>
                            </div>

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    @empty
                        <div class="empty">
                            <div class="empty-mark">▤</div>
                            <h4>Belum Ada Pesanan</h4>
                            <p>
                                Kamu belum memiliki pesanan. Jelajahi layanan dan temukan
                                Creator yang sesuai dengan kebutuhanmu.
                            </p>
                            <a href="{{ route('customer.services') }}" class="btn-primary">
                                Cari Layanan
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <footer class="footer">
                © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
            </footer>

        </div>
    </main>
</body>
</html>
