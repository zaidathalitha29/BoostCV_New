
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pesanan Saya - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --sidebar: #0D1525;
            --panel: #121D30;
            --panel2: #17243A;
            --line: rgba(157,178,211,.13);
            --text: #F1F5FC;
            --muted: #A1AEC3;
            --subtle: #74839C;
            --blue: #7898E8;
            --blue2: #5278D5;
            --gold: #C9A875;
            --green: #65B99A;
            --rose: #D77D86;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 78% 0%, rgba(54,83,139,.15), transparent 34%),
                var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            width: 258px;
            height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            background: linear-gradient(180deg,#101A2D,#0C1423);
            border-right: 1px solid var(--line);
            padding: 27px 19px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            font-family: 'Manrope',sans-serif;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1.5px;
            padding: 5px 10px 24px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 27px;
        }

        .logo span {
            color: var(--blue);
        }

        .menu-title {
            color: #71819C;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.25px;
            margin: 0 0 11px 11px;
        }

        .menu {
            margin-bottom: 25px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #B8C4D7;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 9px;
            font-size: 12px;
            transition: .2s;
        }

        .menu a span {
            width: 20px;
            color: #8FA3C4;
            font-size: 16px;
            text-align: center;
        }

        .menu a:hover {
            background: rgba(111,145,214,.09);
            color: white;
        }

        .menu a.active {
            background: linear-gradient(100deg,rgba(88,125,203,.22),rgba(88,125,203,.08));
            color: #F4F7FF;
            border: 1px solid rgba(120,152,232,.2);
        }

        .menu a.active span {
            color: var(--blue);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--line);
            padding-top: 17px;
        }

        .logout-btn {
            width: 100%;
            padding: 11px 14px;
            background: rgba(217,130,140,.06);
            border: 1px solid rgba(217,130,140,.28);
            color: #DFA0A7;
            border-radius: 9px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
        }

        /* MAIN */

        .main {
            margin-left: 258px;
            padding: 27px 34px 45px;
            min-height: 100vh;
            max-width: 1700px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            background: rgba(18,29,48,.82);
            border: 1px solid var(--line);
            border-radius: 13px;
            margin-bottom: 25px;
        }

        .topbar h2 {
            font-family: 'Manrope',sans-serif;
            font-size: 16px;
        }

        .topbar p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .profile {
            width: 41px;
            height: 41px;
            border-radius: 13px;
            background: linear-gradient(145deg,#304A78,#1B2B48);
            border: 1px solid rgba(137,165,224,.4);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Manrope',sans-serif;
            font-weight: 800;
        }

        .breadcrumb {
            margin-bottom: 22px;
            color: var(--subtle);
            font-size: 11px;
        }

        .breadcrumb a {
            color: #AFC4F0;
            font-weight: 600;
        }

        .breadcrumb span {
            padding: 0 8px;
        }

        /* PAGE HEADER */

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-bottom: 25px;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            margin-bottom: 9px;
        }

        .page-heading h1 {
            font-family: 'Manrope',sans-serif;
            font-size: 29px;
            letter-spacing: -.8px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .new-order-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 16px;
            background: linear-gradient(110deg,#6487D8,#496FC2);
            color: white;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 7px 20px rgba(65,100,180,.18);
            transition: .2s;
        }

        .new-order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(65,100,180,.27);
        }

        /* WELCOME BANNER */

        .welcome-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 28px;
            margin-bottom: 22px;
            border-radius: 14px;
            border: 1px solid rgba(120,152,232,.18);
            background:
                radial-gradient(circle at 85% 15%,rgba(105,139,213,.24),transparent 30%),
                linear-gradient(110deg,#172A48,#202D4A);
            overflow: hidden;
        }

        .welcome-content {
            max-width: 610px;
        }

        .welcome-label {
            color: #AFC4F0;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.6px;
            margin-bottom: 9px;
        }

        .welcome-banner h2 {
            font-family: 'Manrope',sans-serif;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .welcome-banner p {
            color: #C0CDE1;
            font-size: 11px;
            line-height: 1.8;
        }

        .welcome-symbol {
            width: 62px;
            height: 62px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.15);
            font-size: 27px;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 14px;
            margin-bottom: 25px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(150deg,#17243A,#121D30);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 17px;
            min-height: 117px;
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            border-color: rgba(120,152,232,.3);
        }

        .summary-card::after {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            right: -27px;
            top: -27px;
            background: var(--glow,rgba(120,152,232,.09));
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 13px;
        }

        .summary-label {
            color: #A1AEC3;
            font-size: 10px;
            font-weight: 600;
        }

        .summary-icon {
            width: 29px;
            height: 29px;
            border-radius: 8px;
            background: var(--icon-bg,rgba(120,152,232,.12));
            color: var(--icon-color,#AFC4F0);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
        }

        .summary-value {
            font-family: 'Manrope',sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .summary-caption {
            margin-top: 3px;
            color: #7888A1;
            font-size: 9px;
        }

        .summary-total {
            --glow: rgba(120,152,232,.12);
            --icon-bg: rgba(120,152,232,.14);
            --icon-color: #AFC4F0;
        }

        .summary-pending {
            --glow: rgba(201,168,117,.10);
            --icon-bg: rgba(201,168,117,.13);
            --icon-color: #D9BC8F;
        }

        .summary-progress {
            --glow: rgba(101,185,190,.10);
            --icon-bg: rgba(101,185,190,.13);
            --icon-color: #8BD0D2;
        }

        .summary-complete {
            --glow: rgba(101,185,154,.10);
            --icon-bg: rgba(101,185,154,.13);
            --icon-color: #8FD7B7;
        }

        /* ORDER SECTION */

        .order-section {
            background: linear-gradient(180deg,#152238,#111C2E);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .section-header h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 16px;
            font-weight: 800;
        }

        .section-header p {
            color: var(--subtle);
            font-size: 10px;
            margin-top: 5px;
        }

        /* FILTER TABS */

        .filter-tabs {
            display: flex;
            gap: 7px;
            overflow-x: auto;
            padding-bottom: 14px;
            margin-bottom: 5px;
            border-bottom: 1px solid var(--line);
        }

        .filter-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid transparent;
            border-radius: 7px;
            color: #99A9C0;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .filter-tab:hover {
            background: rgba(120,152,232,.08);
            color: #E3ECFC;
        }

        .filter-tab.active {
            background: rgba(120,152,232,.14);
            border-color: rgba(120,152,232,.25);
            color: #C4D5FA;
        }

        .filter-number {
            font-size: 9px;
            opacity: .8;
        }

        /* ORDER CARD */

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-top: 16px;
        }

        .order-item {
            background: rgba(9,14,25,.43);
            border: 1px solid var(--line);
            border-radius: 11px;
            padding: 18px;
            transition: .2s;
        }

        .order-item:hover {
            border-color: rgba(120,152,232,.30);
            background: rgba(20,34,55,.72);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--line);
        }

        .order-reference {
            color: #8EA2C2;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 7px;
        }

        .order-title {
            font-family: 'Manrope',sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #EAF0FB;
            margin-bottom: 5px;
        }

        .order-date {
            color: #8292AB;
            font-size: 10px;
        }

        /* STATUS BADGES */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-warning {
            color: #E0BE84;
            background: rgba(201,168,117,.12);
            border: 1px solid rgba(201,168,117,.18);
        }

        .status-danger {
            color: #E69BA2;
            background: rgba(215,125,134,.11);
            border: 1px solid rgba(215,125,134,.18);
        }

        .status-primary {
            color: #AFC4F7;
            background: rgba(120,152,232,.13);
            border: 1px solid rgba(120,152,232,.18);
        }

        .status-info {
            color: #8BD0D2;
            background: rgba(101,185,190,.11);
            border: 1px solid rgba(101,185,190,.18);
        }

        .status-success {
            color: #8FD7B7;
            background: rgba(101,185,154,.11);
            border: 1px solid rgba(101,185,154,.18);
        }

        .status-secondary {
            color: #AEB9C9;
            background: rgba(148,163,184,.11);
            border: 1px solid rgba(148,163,184,.17);
        }

        /* ORDER INFORMATION */

        .order-information {
            display: grid;
            grid-template-columns: 1.1fr 1fr 1fr;
            gap: 15px;
            padding: 16px 0;
        }

        .info-label {
            color: #7789A3;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .info-value {
            color: #D7E1F1;
            font-size: 11px;
            font-weight: 600;
        }

        .info-price {
            color: #D8C09A;
            font-family: 'Manrope',sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        /* PROGRESS */

        .progress-area {
            padding: 12px 13px;
            border-radius: 8px;
            background: rgba(120,152,232,.045);
            border: 1px solid rgba(120,152,232,.09);
        }

        .progress-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 9px;
        }

        .progress-heading span:first-child {
            color: #A2B2CB;
            font-size: 9px;
            font-weight: 600;
        }

        .progress-heading span:last-child {
            color: #8EA6D7;
            font-size: 9px;
        }

        .progress-track {
            height: 5px;
            background: #27354B;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg,#5278D5,#8CA8EA);
            border-radius: 20px;
        }

        .progress-cancelled .progress-fill {
            background: var(--rose);
        }

        .progress-rejected .progress-fill {
            background: var(--rose);
        }

        /* ORDER FOOTER */

        .order-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 14px;
        }

        .order-note {
            color: #7F90A9;
            font-size: 9px;
            line-height: 1.6;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 14px;
            border-radius: 7px;
            background: rgba(82,120,213,.16);
            border: 1px solid rgba(120,152,232,.29);
            color: #C3D4FA;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .detail-btn:hover {
            background: var(--blue2);
            color: white;
        }

        /* EMPTY STATE */

        .empty {
            text-align: center;
            padding: 55px 20px 40px;
        }

        .empty-icon {
            width: 84px;
            height: 84px;
            margin: 0 auto 20px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg,#243D65,#172945);
            border: 1px solid rgba(120,152,232,.24);
            font-size: 34px;
        }

        .empty h2 {
            font-family: 'Manrope',sans-serif;
            font-size: 20px;
            margin-bottom: 9px;
        }

        .empty p {
            max-width: 440px;
            margin: 0 auto 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .empty-button {
            display: inline-flex;
            padding: 11px 16px;
            border-radius: 8px;
            background: #B9925E;
            color: #171B24;
            font-size: 10px;
            font-weight: 800;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 22px;
            color: var(--muted);
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav span,
        .pagination nav a {
            background: #1A2940 !important;
            border-color: var(--line) !important;
            color: #B8C8E2 !important;
        }

        .pagination nav span[aria-current="page"] span {
            background: var(--blue2) !important;
            color: white !important;
            border-color: var(--blue2) !important;
        }

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .summary-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                padding: 18px;
            }

            .logo {
                margin-bottom: 18px;
                padding-bottom: 15px;
            }

            .menu {
                margin-bottom: 12px;
            }

            .menu a {
                display: inline-flex;
                padding: 10px;
                font-size: 11px;
            }

            .menu-title {
                margin-top: 12px;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 16px 13px 30px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .summary-grid {
                gap: 9px;
            }

            .summary-card {
                padding: 13px;
                min-height: 105px;
            }

            .summary-value {
                font-size: 22px;
            }

            .welcome-banner {
                padding: 19px;
            }

            .welcome-banner h2 {
                font-size: 16px;
            }

            .welcome-symbol {
                width: 46px;
                height: 46px;
                font-size: 20px;
            }

            .order-section {
                padding: 15px;
            }

            .order-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-information {
                grid-template-columns: 1fr 1fr;
                gap: 15px 10px;
            }

            .order-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $statusLabels = [
        'pending_payment' => 'Menunggu Pembayaran',
        'payment_rejected' => 'Pembayaran Ditolak',
        'in_progress' => 'Sedang Dikerjakan',
        'revision' => 'Dalam Revisi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusClasses = [
        'pending_payment' => 'warning',
        'payment_rejected' => 'danger',
        'in_progress' => 'primary',
        'revision' => 'info',
        'completed' => 'success',
        'cancelled' => 'secondary',
    ];

    $progressValues = [
        'pending_payment' => 20,
        'payment_rejected' => 20,
        'in_progress' => 65,
        'revision' => 85,
        'completed' => 100,
        'cancelled' => 0,
    ];

    $progressLabels = [
        'pending_payment' => 'Menunggu pembayaran',
        'payment_rejected' => 'Pembayaran perlu diperbaiki',
        'in_progress' => 'Pesanan sedang dikerjakan',
        'revision' => 'Proses revisi',
        'completed' => 'Pesanan telah selesai',
        'cancelled' => 'Pesanan dibatalkan',
    ];
@endphp

<aside class="sidebar">

    <div class="logo">Boost<span>CV</span></div>

    <p class="menu-title">MENU UTAMA</p>

    <nav class="menu">
        <a href="{{ route('customer.dashboard') }}">
            <span>⌂</span>
            Dashboard
        </a>
    </nav>

    <p class="menu-title">LAYANAN CUSTOMER</p>

    <nav class="menu">
        <a href="{{ route('customer.services') }}">
            <span>▣</span>
            Cari Layanan
        </a>

        <a href="{{ route('customer.orders') }}" class="active">
            <span>▤</span>
            Pesanan Saya
        </a>

        <a href="{{ route('customer.history') }}">
            <span>◷</span>
            Riwayat Pesanan
        </a>
    </nav>

    <p class="menu-title">PENGELOLAAN PESANAN</p>

    <nav class="menu">
        <a href="{{ route('customer.cancellations.index') }}">
            <span>×</span>
            Pembatalan
        </a>

        <a href="{{ route('customer.revisions.index') }}">
            <span>↻</span>
            Revisi
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">↪ Keluar</button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Pesanan Saya</h2>
            <p>Kelola dan pantau perkembangan layanan CV kamu.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        Pesanan Saya
    </div>

    <section class="page-heading">
        <div>
            <h1>Pesanan Saya</h1>
        </div>

        <a href="{{ route('customer.services') }}" class="new-order-btn">
            + Cari Layanan
        </a>
    </section>

    <section class="welcome-banner">
        <div class="welcome-content">
            <div class="welcome-label">PUSAT PENGELOLAAN PESANAN</div>

            <h2>Setiap Proses, Terpantau dengan Mudah.</h2>
            <p>
                Lihat status pembayaran, proses pengerjaan, dan perkembangan
                layanan CV kamu melalui halaman pengelolaan pesanan.
            </p>
        </div>

        <div class="welcome-symbol">✦</div>
    </section>

    @if(session('success'))
        <div style="padding:13px 16px;margin-bottom:16px;border-radius:9px;background:rgba(101,185,154,.11);border:1px solid rgba(101,185,154,.25);color:#8FD7B7;font-size:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:13px 16px;margin-bottom:16px;border-radius:9px;background:rgba(215,125,134,.10);border:1px solid rgba(215,125,134,.25);color:#E9A0A7;font-size:12px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- RINGKASAN PESANAN -->

    <section class="summary-grid">

        <div class="summary-card summary-total">
            <div class="summary-top">
                <span class="summary-label">Seluruh Pesanan</span>
                <span class="summary-icon">▤</span>
            </div>

            <div class="summary-value">
                {{ $orderCounts['all'] }}
            </div>

            <div class="summary-caption">Total pesanan kamu</div>
        </div>

        <div class="summary-card summary-pending">
            <div class="summary-top">
                <span class="summary-label">Menunggu Pembayaran</span>
                <span class="summary-icon">◷</span>
            </div>

            <div class="summary-value">
                {{ $orderCounts['pending_payment'] }}
            </div>

            <div class="summary-caption">Perlu tindakan pembayaran</div>
        </div>

        <div class="summary-card summary-progress">
            <div class="summary-top">
                <span class="summary-label">Sedang Diproses</span>
                <span class="summary-icon">↻</span>
            </div>

            <div class="summary-value">
                {{ $orderCounts['in_progress'] + $orderCounts['revision'] }}
            </div>

            <div class="summary-caption">Pengerjaan dan revisi</div>
        </div>

        <div class="summary-card summary-complete">
            <div class="summary-top">
                <span class="summary-label">Pesanan Selesai</span>
                <span class="summary-icon">✓</span>
            </div>

            <div class="summary-value">
                {{ $orderCounts['completed'] }}
            </div>

            <div class="summary-caption">Layanan telah diselesaikan</div>
        </div>

    </section>

    <!-- DAFTAR PESANAN -->

    <section class="order-section">

        <div class="section-header">
            <div>
                <h3>Daftar Pesanan</h3>
                <p>Pilih pesanan untuk melihat informasi lebih lengkap.</p>
            </div>
        </div>

        <!-- FILTER STATUS -->

        <div class="filter-tabs">

            <a href="{{ route('customer.orders') }}"
               class="filter-tab {{ $activeStatus === 'all' ? 'active' : '' }}">
                Semua
                <span class="filter-number">{{ $orderCounts['all'] }}</span>
            </a>

            <a href="{{ route('customer.orders', ['status' => 'pending_payment']) }}"
               class="filter-tab {{ $activeStatus === 'pending_payment' ? 'active' : '' }}">
                Menunggu Pembayaran
                <span class="filter-number">{{ $orderCounts['pending_payment'] }}</span>
            </a>

            <a href="{{ route('customer.orders', ['status' => 'in_progress']) }}"
               class="filter-tab {{ $activeStatus === 'in_progress' ? 'active' : '' }}">
                Diproses
                <span class="filter-number">{{ $orderCounts['in_progress'] }}</span>
            </a>

            <a href="{{ route('customer.orders', ['status' => 'revision']) }}"
               class="filter-tab {{ $activeStatus === 'revision' ? 'active' : '' }}">
                Revisi
                <span class="filter-number">{{ $orderCounts['revision'] }}</span>
            </a>

            <a href="{{ route('customer.orders', ['status' => 'completed']) }}"
               class="filter-tab {{ $activeStatus === 'completed' ? 'active' : '' }}">
                Selesai
                <span class="filter-number">{{ $orderCounts['completed'] }}</span>
            </a>

        </div>

        @if($orders->count() > 0)

            <div class="orders-list">

                @foreach($orders as $order)

                    @php
                        $status = $order->status;

                        $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));

                        $statusClass = $statusClasses[$status] ?? 'secondary';

                        $progress = $progressValues[$status] ?? 0;

                        $progressLabel = $progressLabels[$status] ?? 'Status pesanan';

                        $progressExtraClass = '';

                        if ($status === 'cancelled') {
                            $progressExtraClass = 'progress-cancelled';
                        } elseif ($status === 'payment_rejected') {
                            $progressExtraClass = 'progress-rejected';
                        }

                        $creatorName = optional(optional($order->creator)->user)->name ?? 'Creator BoostCV';
                    @endphp

                    <article class="order-item">

                        <div class="order-top">

                            <div>
                                <div class="order-reference">
                                    PESANAN #{{ $order->order_number }}
                                </div>

                                <h4 class="order-title">
                                    {{ $order->service_title ?? optional($order->service)->title ?? 'Layanan CV' }}
                                </h4>

                                <div class="order-date">
                                    Dibuat pada
                                    {{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}
                                </div>
                            </div>

                            <span class="status-badge status-{{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                        </div>

                        <div class="order-information">

                            <div>
                                <div class="info-label">CREATOR</div>

                                <div class="info-value">
                                    {{ $creatorName }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">NOMOR PESANAN</div>

                                <div class="info-value">
                                    {{ $order->order_number }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">TOTAL HARGA</div>

                                <div class="info-price">
                                    Rp{{ number_format($order->price, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>

                        <div class="progress-area {{ $progressExtraClass }}">

                            <div class="progress-heading">
                                <span>{{ $progressLabel }}</span>
                                <span>{{ $progress }}%</span>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ $progress }}%;"></div>
                            </div>

                        </div>

                        <div class="order-footer">

                            <div class="order-note">
                                Informasi dan perkembangan pesanan dapat dilihat
                                melalui halaman detail.
                            </div>

                            <a href="{{ route('customer.orders.show', $order->id) }}"
                               class="detail-btn">
                                Lihat Detail Pesanan →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="pagination">
                {{ $orders->links() }}
            </div>

        @else

            <div class="empty">

                <div class="empty-icon">▤</div>

                @if($activeStatus === 'all')
                    <h2>Belum Ada Pesanan</h2>

                    <p>
                        Kamu belum memiliki pesanan. Mulai perjalanan membuat CV
                        profesional dengan memilih layanan dari Creator BoostCV.
                    </p>
                @else
                    <h2>Pesanan Tidak Ditemukan</h2>

                    <p>
                        Belum ada pesanan dengan status ini. Kamu bisa melihat
                        seluruh pesanan atau memilih status lainnya.
                    </p>
                @endif

                @if($activeStatus === 'all')
                    <a href="{{ route('customer.services') }}" class="empty-button">
                        Jelajahi Layanan CV →
                    </a>
                @else
                    <a href="{{ route('customer.orders') }}" class="empty-button">
                        Lihat Semua Pesanan →
                    </a>
                @endif

            </div>

        @endif

    </section>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>
</main>
</body>
</html>
