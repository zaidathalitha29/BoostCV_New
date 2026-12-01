
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Riwayat Pesanan - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --sidebar: #0D1525;
            --panel: #121D30;
            --panel-light: #17243A;
            --line: rgba(157,178,211,.13);
            --text: #F1F5FC;
            --muted: #A1AEC3;
            --subtle: #74839C;
            --blue: #7898E8;
            --blue-dark: #5278D5;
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
                radial-gradient(ellipse at 78% 0%, rgba(54,83,139,.15), transparent 35%),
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
            align-items: center;
            gap: 30px;
            width: 100%;
            margin-bottom: 26px;
        }

        .page-heading-content {
            flex: 1;
            min-width: 0;
        }

        .page-heading h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.3;
            margin: 0;
        }

        .browse-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-left: auto;
            padding: 12px 18px;
            background: linear-gradient(110deg, #6487D8, #496FC2);
            border: 1px solid rgba(150,177,238,.25);
            color: #FFFFFF;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s ease;
        }

        .browse-btn:hover {
            background: linear-gradient(110deg, #7898E8, #5278D5);
            transform: translateY(-2px);
        }

        /* ARCHIVE BANNER */

        .archive-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 24px 27px;
            margin-bottom: 22px;
            border-radius: 14px;
            border: 1px solid rgba(120,152,232,.18);
            background:
                radial-gradient(circle at 85% 15%,rgba(105,139,213,.23),transparent 30%),
                linear-gradient(110deg,#172A48,#202D4A);
        }

        .archive-content {
            max-width: 620px;
        }

        .archive-banner h2 {
            font-family: 'Manrope',sans-serif;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .archive-banner p {
            color: #C0CDE1;
            font-size: 11px;
            line-height: 1.8;
        }

        .archive-count {
            min-width: 125px;
            padding: 14px 18px;
            border-radius: 11px;
            background: rgba(255,255,255,.075);
            border: 1px solid rgba(255,255,255,.13);
            text-align: center;
        }

        .archive-count span {
            display: block;
            color: #B6C6DF;
            font-size: 9px;
            margin-bottom: 5px;
        }

        .archive-count strong {
            font-family: 'Manrope',sans-serif;
            font-size: 26px;
            font-weight: 800;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            background: rgba(101,185,154,.10);
            border: 1px solid rgba(101,185,154,.25);
            color: #8FD7B7;
        }

        .alert-danger {
            background: rgba(215,125,134,.10);
            border: 1px solid rgba(215,125,134,.25);
            color: #E9A0A7;
        }

        /* SECTION */

        .history-section {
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
            margin-bottom: 19px;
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

        .archive-label-small {
            color: #91A8D5;
            background: rgba(120,152,232,.10);
            border: 1px solid rgba(120,152,232,.17);
            border-radius: 6px;
            padding: 7px 10px;
            font-size: 9px;
            font-weight: 700;
        }

        /* HISTORY CARD */

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .history-item {
            padding: 19px;
            background: rgba(9,14,25,.43);
            border: 1px solid var(--line);
            border-radius: 11px;
            transition: .2s;
        }

        .history-item:hover {
            background: rgba(20,34,55,.72);
            border-color: rgba(120,152,232,.30);
            transform: translateY(-2px);
        }

        .history-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--line);
        }

        .history-reference {
            color: #8EA2C2;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 8px;
        }

        .history-title {
            color: #EAF0FB;
            font-family: 'Manrope',sans-serif;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .history-date {
            color: #8292AB;
            font-size: 10px;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status::before {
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

        /* INFORMATION */

        .history-information {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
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
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .price {
            color: #D8C09A;
            font-family: 'Manrope',sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        /* CARD FOOTER */

        .history-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 13px;
            border-top: 1px solid var(--line);
        }

        .archive-note {
            color: #7F90A9;
            font-size: 9px;
            line-height: 1.7;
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
            background: var(--blue-dark);
            color: white;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 55px 20px 42px;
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

        .empty-state h3 {
            color: #F1F5FC;
            font-family: 'Manrope',sans-serif;
            font-size: 19px;
            margin-bottom: 9px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            max-width: 440px;
            margin: 0 auto 20px;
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
            background: var(--blue-dark) !important;
            color: white !important;
            border-color: var(--blue-dark) !important;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .history-information {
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
                gap: 16px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .browse-btn {
                margin-left: 0;
            }

            .archive-banner {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .archive-banner h2 {
                font-size: 16px;
            }

            .archive-count {
                width: 100%;
                text-align: left;
            }

            .history-section {
                padding: 15px;
            }

            .history-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .history-information {
                grid-template-columns: 1fr 1fr;
                gap: 15px 10px;
            }

            .history-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-btn {
                width: 100%;
            }

            .section-header {
                align-items: flex-start;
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

    $statusColors = [
        'pending_payment' => 'warning',
        'payment_rejected' => 'danger',
        'in_progress' => 'primary',
        'revision' => 'info',
        'completed' => 'success',
        'cancelled' => 'secondary',
    ];
@endphp

<!-- SIDEBAR -->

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

        <a href="{{ route('customer.orders') }}">
            <span>▤</span>
            Pesanan Saya
        </a>

        <a href="{{ route('customer.history') }}" class="active">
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

<!-- MAIN CONTENT -->

<main class="main">

    <!-- TOPBAR -->

    <header class="topbar">
        <div>
            <h2>Riwayat Pesanan</h2>
            <p>Arsip transaksi layanan CV kamu.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <!-- BREADCRUMB -->

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        Riwayat Pesanan
    </div>

    <!-- PAGE HEADER -->

    <section class="page-heading">
        <div class="page-heading-content">
            <h1>Riwayat Pesanan</h1>
        </div>

        <a href="{{ route('customer.services') }}" class="browse-btn">
            + Cari Layanan
        </a>
    </section>

    <!-- ARCHIVE BANNER -->

    <section class="archive-banner">

        <div class="archive-content">
            <h2>Semua Transaksi Tersimpan dengan Rapi.</h2>
            <p>
                Halaman ini membantu kamu meninjau kembali pesanan,
                mengetahui status akhirnya, dan membuka detail transaksi
                kapan saja.
            </p>
        </div>

        <div class="archive-count">
            <span>TOTAL RIWAYAT PESANAN</span>
            <strong>{{ $orders->total() }}</strong>
        </div>

    </section>

    <!-- ALERT -->

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            ! {{ session('error') }}
        </div>
    @endif

    <!-- HISTORY LIST -->

    <section class="history-section">

        <div class="section-header">
            <div>
                <h3>Arsip Transaksi</h3>
                <p>Daftar pesanan berdasarkan data riwayat yang tersedia.</p>
            </div>

            <span class="archive-label-small">RIWAYAT CUSTOMER</span>
        </div>

        @if($orders->count() > 0)

            <div class="history-list">

                @foreach($orders as $order)

                    @php
                        $status = $order->status;

                        $statusLabel = $statusLabels[$status]
                            ?? ucfirst(str_replace('_', ' ', $status));

                        $statusColor = $statusColors[$status] ?? 'secondary';
                    @endphp

                    <article class="history-item">

                        <div class="history-top">

                            <div>
                                <div class="history-reference">
                                    NOMOR TRANSAKSI #{{ $order->order_number }}
                                </div>

                                <h4 class="history-title">
                                    {{ $order->service_title ?? optional($order->service)->title ?? 'Layanan CV' }}
                                </h4>

                                <div class="history-date">
                                    Tanggal pesanan:
                                    {{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}
                                </div>
                            </div>

                            <span class="status status-{{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>

                        </div>

                        <div class="history-information">

                            <div>
                                <div class="info-label">NOMOR PESANAN</div>

                                <div class="info-value">
                                    {{ $order->order_number }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">TANGGAL TRANSAKSI</div>

                                <div class="info-value">
                                    {{ $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">TOTAL HARGA</div>

                                <div class="price">
                                    Rp{{ number_format($order->price, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>

                        <div class="history-footer">

                            <div class="archive-note">
                                Data transaksi tersimpan dalam riwayat pesanan Customer.
                            </div>

                            <a href="{{ route('customer.history.show', $order->id) }}"
                               class="detail-btn">
                                Lihat Detail Riwayat →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            @if($orders->hasPages())
                <div class="pagination">
                    {{ $orders->links() }}
                </div>
            @endif

        @else

            <div class="empty-state">

                <div class="empty-icon">◷</div>

                <h3>Belum Ada Riwayat Pesanan</h3>

                <p>
                    Saat ini belum ada transaksi yang dapat ditampilkan
                    dalam riwayat pesanan kamu. Pesanan yang sudah tercatat
                    akan ditampilkan di halaman ini.
                </p>

                <a href="{{ route('customer.services') }}" class="empty-button">
                    Jelajahi Layanan CV →
                </a>

            </div>

        @endif

    </section>

    <!-- FOOTER -->

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>

</main>

</body>
</html>
