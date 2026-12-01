
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pengajuan Pembatalan - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --panel: #121D30;
            --panel-light: #17243A;
            --line: rgba(157,178,211,.13);
            --text: #F1F5FC;
            --muted: #A1AEC3;
            --subtle: #74839C;
            --blue: #7898E8;
            --blue-dark: #5278D5;
            --green: #65B99A;
            --gold: #C9A875;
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
                radial-gradient(ellipse at 80% 0%, rgba(54,83,139,.15), transparent 35%),
                var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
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
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Manrope',sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-top: 7px;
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

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 15px;
            margin-bottom: 21px;
        }

        .summary-card {
            padding: 19px;
            background: linear-gradient(145deg,#17243A,#111C2E);
            border: 1px solid var(--line);
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }

        .summary-card::after {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            right: -25px;
            top: -28px;
            background: var(--glow,rgba(120,152,232,.08));
        }

        .summary-label {
            color: #8D9DB5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .summary-value {
            font-family: 'Manrope',sans-serif;
            font-size: 27px;
            font-weight: 800;
            margin-top: 10px;
            color: var(--value-color,#F1F5FC);
        }

        .summary-description {
            color: #7788A2;
            font-size: 10px;
            margin-top: 5px;
        }

        /* CONTENT CARD */

        .card {
            background: linear-gradient(180deg,#152238,#111C2E);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 23px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card-header h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .card-header p {
            color: var(--subtle);
            font-size: 10px;
            margin-top: 6px;
        }

        .total-label {
            color: #AFC4F0;
            font-size: 10px;
            font-weight: 700;
            background: rgba(120,152,232,.10);
            border: 1px solid rgba(120,152,232,.18);
            padding: 8px 12px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* TABLE */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th {
            padding: 14px 12px;
            text-align: left;
            color: #8FA2C0;
            background: rgba(9,14,25,.42);
            border-bottom: 1px solid var(--line);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        th:first-child {
            border-radius: 8px 0 0 8px;
        }

        th:last-child {
            border-radius: 0 8px 8px 0;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid rgba(157,178,211,.08);
            color: #C8D3E4;
            font-size: 11px;
            line-height: 1.7;
            vertical-align: middle;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: rgba(120,152,232,.045);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .number-cell {
            color: #8292AB;
            font-size: 10px;
        }

        .order-number {
            color: #DCE6F8;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .reason {
            max-width: 230px;
            color: #AAB8CD;
            line-height: 1.7;
        }

        .date {
            color: #9BAAC0;
            white-space: nowrap;
        }

        /* BADGE */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-pending {
            background: rgba(201,168,117,.12);
            border: 1px solid rgba(201,168,117,.2);
            color: #E0BE84;
        }

        .badge-approved {
            background: rgba(101,185,154,.11);
            border: 1px solid rgba(101,185,154,.2);
            color: #8FD7B7;
        }

        .badge-rejected {
            background: rgba(215,125,134,.11);
            border: 1px solid rgba(215,125,134,.2);
            color: #E69BA2;
        }

        .badge-default {
            background: rgba(148,163,184,.11);
            border: 1px solid rgba(148,163,184,.17);
            color: #AEB9C9;
        }

        /* BUTTON */

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 13px;
            border: 1px solid rgba(120,152,232,.25);
            border-radius: 7px;
            background: rgba(82,120,213,.13);
            color: #BBD0FA;
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .detail-btn:hover {
            background: var(--blue-dark);
            color: white;
        }

        /* EMPTY STATE */

        .empty {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: rgba(120,152,232,.10);
            border: 1px solid rgba(120,152,232,.17);
            color: #AFC4F0;
            font-size: 26px;
        }

        .empty h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .empty p {
            max-width: 370px;
            margin: auto;
            color: #8796AE;
            font-size: 11px;
            line-height: 1.8;
        }

        .empty-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            padding: 11px 17px;
            border-radius: 8px;
            background: linear-gradient(110deg,#6487D8,#496FC2);
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        /* PAGINATION */

        .pagination-wrapper {
            margin-top: 20px;
            padding-top: 17px;
            border-top: 1px solid var(--line);
            overflow-x: auto;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrapper svg {
            width: 15px;
            height: 15px;
        }

        .pagination-wrapper nav > div:first-child {
            color: #8292AB;
            font-size: 10px;
        }

        .pagination-wrapper nav > div:last-child span,
        .pagination-wrapper nav > div:last-child a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            min-height: 30px;
            margin-left: 4px;
            padding: 5px 9px;
            border-radius: 6px;
            background: #17243A;
            border: 1px solid var(--line);
            color: #B8C6DB;
            font-size: 10px;
        }

        .pagination-wrapper nav > div:last-child span[aria-current="page"] {
            background: var(--blue-dark);
            color: white;
        }

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .main {
                padding-left: 25px;
                padding-right: 25px;
            }

            .summary-grid {
                gap: 10px;
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 100%;
                height: auto;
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

        @media(max-width: 600px) {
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
                grid-template-columns: 1fr;
            }

            .summary-card {
                padding: 16px;
            }

            .summary-value {
                font-size: 23px;
            }

            .card {
                padding: 16px;
            }

            .card-header {
                align-items: flex-start;
            }

            .empty {
                padding: 45px 10px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $totalCancellations = $cancellations->total();

    $pendingCount = $cancellations->getCollection()
        ->where('status', 'pending')->count();

    $approvedCount = $cancellations->getCollection()
        ->where('status', 'approved')->count();

    $rejectedCount = $cancellations->getCollection()
        ->where('status', 'rejected')->count();

    $statusLabels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $statusColors = [
        'pending' => 'pending',
        'approved' => 'approved',
        'rejected' => 'rejected',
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

        <a href="{{ route('customer.history') }}">
            <span>◷</span>
            Riwayat Pesanan
        </a>
    </nav>

    <p class="menu-title">PENGELOLAAN PESANAN</p>

    <nav class="menu">
        <a href="{{ route('customer.cancellations.index') }}" class="active">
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

    <header class="topbar">
        <div>
            <h2>Pengajuan Pembatalan</h2>
            <p>Pantau status pengajuan pembatalan pesanan kamu.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        Pengelolaan Pesanan
        <span>/</span>
        Pembatalan
    </div>

    <section class="page-heading">
        <div>
            <h1>Pengajuan Pembatalan</h1>
            <p>
                Pantau perkembangan permintaan pembatalan pesanan layanan CV kamu.
            </p>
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

    <!-- SUMMARY -->

    <section class="summary-grid">

        <div class="summary-card" style="--glow:rgba(120,152,232,.10);--value-color:#BBD0FA;">
            <div class="summary-label">TOTAL PENGAJUAN</div>
            <div class="summary-value">{{ $totalCancellations }}</div>
            <div class="summary-description">Seluruh pengajuan pembatalan</div>
        </div>

        <div class="summary-card" style="--glow:rgba(201,168,117,.10);--value-color:#E0BE84;">
            <div class="summary-label">MENUNGGU</div>
            <div class="summary-value">{{ $pendingCount }}</div>
            <div class="summary-description">Menunggu keputusan Admin</div>
        </div>

        <div class="summary-card" style="--glow:rgba(101,185,154,.10);--value-color:#8FD7B7;">
            <div class="summary-label">DISETUJUI</div>
            <div class="summary-value">{{ $approvedCount }}</div>
            <div class="summary-description">Pengajuan yang telah disetujui</div>
        </div>

    </section>

    <!-- LIST PENGAJUAN -->

    <section class="card">

        <div class="card-header">
            <div>
                <h3>Daftar Pengajuan</h3>
                <p>Riwayat permintaan pembatalan pesanan kamu.</p>
            </div>

            <span class="total-label">
                {{ $totalCancellations }} Pengajuan
            </span>
        </div>

        @if($cancellations->count() > 0)

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Pesanan</th>
                            <th>Alasan Pembatalan</th>
                            <th>Status</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cancellations as $cancellation)

                            @php
                                $status = $cancellation->status;
                            @endphp

                            <tr>
                                <td class="number-cell">
                                    {{ $loop->iteration + ($cancellations->currentPage() - 1) * $cancellations->perPage() }}
                                </td>

                                <td>
                                    <div class="order-number">
                                        {{ optional($cancellation->order)->order_number ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="reason">
                                        {{ \Illuminate\Support\Str::limit($cancellation->reason, 45) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge badge-{{ $statusColors[$status] ?? 'default' }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>

                                <td class="date">
                                    {{ $cancellation->created_at ? $cancellation->created_at->format('d/m/Y') : '-' }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('customer.cancellations.show', $cancellation->id) }}"
                                        class="detail-btn"
                                    >
                                        Lihat Detail →
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

            <div class="pagination-wrapper">
                {{ $cancellations->links() }}
            </div>

        @else

            <div class="empty">

                <div class="empty-icon">↗</div>

                <h3>Belum Ada Pengajuan</h3>

                <p>
                    Kamu belum pernah mengajukan pembatalan pesanan.
                    Jika ingin mengelola pesanan, silakan buka halaman Pesanan Saya.
                </p>

                <a href="{{ route('customer.orders') }}" class="empty-link">
                    Lihat Pesanan Saya →
                </a>

            </div>

        @endif

    </section>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>

</main>

</body>
</html>
