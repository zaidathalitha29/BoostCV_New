
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Revisi | BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #090E19;
            --sidebar: #0D1525;
            --panel: #121D30;
            --panel-soft: #17243A;
            --border: rgba(151, 171, 207, .13);
            --text: #F1F5FC;
            --muted: #8290A8;
            --blue: #7898E8;
            --blue-soft: rgba(120, 152, 232, .11);
            --green: #65B99A;
            --gold: #C9A875;
            --red: #D77D86;
            --purple: #A494D5;
        }

        body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
        }

        a {
            text-decoration: none;
        }

        .app {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 45px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #7898E8, #5278D5);
            color: white;
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .brand-name {
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .brand-name span {
            color: var(--blue);
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 13px;
            color: #63718A;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-link {
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 13px;
            border: 1px solid transparent;
            border-radius: 9px;
            color: #9BA9BF;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(120, 152, 232, .07);
            color: var(--text);
        }

        .nav-link.active {
            background: rgba(120, 152, 232, .12);
            border-color: rgba(120, 152, 232, .18);
            color: #A9BDF2;
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 10px 0;
            border-top: 1px solid var(--border);
        }

        .sidebar-note {
            color: #718099;
            font-size: 11px;
            line-height: 1.8;
        }

        /* MAIN AREA */

        .main-area {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            height: 76px;
            padding: 0 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: rgba(13, 21, 37, .72);
        }

        .topbar-label {
            color: #9BA9BF;
            font-size: 12px;
        }

        .topbar-label strong {
            color: var(--text);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #263958;
            color: #B7C8F4;
            font-size: 13px;
            font-weight: 800;
        }

        .profile-name {
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .content {
            width: 100%;
            max-width: 1350px;
            margin: 0 auto;
            padding: 38px 42px 55px;
        }

        /* PAGE HEADING */

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 24px;
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb a {
            color: #91A7D9;
        }

        .breadcrumb span {
            color: #53617A;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 25px;
            margin-bottom: 27px;
        }

        .eyebrow {
            margin-bottom: 10px;
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        h1 {
            margin-bottom: 10px;
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 34px;
            font-weight: 600;
            letter-spacing: -.7px;
        }

        .subtitle {
            max-width: 600px;
            color: #98A6BC;
            font-size: 13px;
            line-height: 1.8;
        }

        .heading-note {
            flex-shrink: 0;
            padding: 11px 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--panel);
            color: #AAB8CE;
            font-size: 10px;
            font-weight: 600;
        }

        .heading-note span {
            color: var(--blue);
            margin-right: 5px;
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            min-width: 0;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--panel);
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .summary-label {
            color: #9BA9BF;
            font-size: 11px;
            font-weight: 600;
        }

        .summary-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 14px;
        }

        .icon-blue {
            background: rgba(120, 152, 232, .12);
            color: #9DB4F2;
        }

        .icon-gold {
            background: rgba(201, 168, 117, .12);
            color: #D9BC8B;
        }

        .icon-green {
            background: rgba(101, 185, 154, .12);
            color: #83D0B1;
        }

        .icon-red {
            background: rgba(215, 125, 134, .12);
            color: #E59AA1;
        }

        .summary-number {
            color: var(--text);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .summary-description {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        /* TABLE CARD */

        .table-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--panel);
            box-shadow: 0 14px 40px rgba(0, 0, 0, .12);
        }

        .table-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .table-card-header h2 {
            margin-bottom: 5px;
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .table-card-header p {
            color: var(--muted);
            font-size: 11px;
        }

        .total-label {
            padding: 7px 11px;
            border: 1px solid rgba(120, 152, 232, .18);
            border-radius: 20px;
            background: var(--blue-soft);
            color: #A9BDF2;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        thead {
            background: #17243A;
        }

        th {
            padding: 15px 17px;
            color: #AAB8CE;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 17px;
            border-bottom: 1px solid rgba(151, 171, 207, .09);
            color: #C5D0E0;
            font-size: 11px;
            line-height: 1.7;
            vertical-align: middle;
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: rgba(120, 152, 232, .035);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .number-cell {
            color: #7F8DA5;
            font-size: 11px;
            font-weight: 700;
        }

        .order-number {
            color: #A9BDF2;
            font-size: 11px;
            font-weight: 700;
        }

        .service-name {
            max-width: 180px;
            color: #E5EBF5;
            font-size: 11px;
            font-weight: 700;
        }

        .description {
            max-width: 210px;
            color: #A0ADC1;
            line-height: 1.7;
        }

        .date-text {
            color: #A0ADC1;
            white-space: nowrap;
        }

        /* STATUS BADGES */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid transparent;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-requested {
            border-color: rgba(201, 168, 117, .18);
            background: rgba(201, 168, 117, .10);
            color: #D9BC8B;
        }

        .badge-approved {
            border-color: rgba(101, 185, 154, .18);
            background: rgba(101, 185, 154, .10);
            color: #83D0B1;
        }

        .badge-rejected {
            border-color: rgba(215, 125, 134, .18);
            background: rgba(215, 125, 134, .10);
            color: #E59AA1;
        }

        .badge-completed {
            border-color: rgba(120, 152, 232, .18);
            background: rgba(120, 152, 232, .10);
            color: #A9BDF2;
        }

        .badge-default {
            border-color: rgba(151, 171, 207, .15);
            background: rgba(151, 171, 207, .08);
            color: #AAB5C7;
        }

        /* DETAIL BUTTON */

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 34px;
            padding: 0 13px;
            border: 1px solid rgba(120, 152, 232, .2);
            border-radius: 7px;
            background: rgba(120, 152, 232, .10);
            color: #A9BDF2;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-detail:hover {
            border-color: rgba(120, 152, 232, .4);
            background: rgba(120, 152, 232, .18);
            color: white;
        }

        /* PAGINATION */

        .pagination-wrapper {
            padding: 18px 24px;
            border-top: 1px solid var(--border);
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrapper nav > div:first-child {
            display: none;
        }

        .pagination-wrapper nav > div:last-child {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination-wrapper span,
        .pagination-wrapper a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 0 9px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #17243A;
            color: #AAB8CE;
            font-size: 10px;
            text-decoration: none;
        }

        .pagination-wrapper span[aria-current="page"] {
            border-color: rgba(120, 152, 232, .3);
            background: rgba(120, 152, 232, .16);
            color: #B7C8F4;
        }

        .pagination-wrapper a:hover {
            border-color: rgba(120, 152, 232, .3);
            color: white;
        }

        /* EMPTY STATE */

        .empty {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 19px;
            border: 1px solid rgba(120, 152, 232, .16);
            border-radius: 19px;
            background: rgba(120, 152, 232, .08);
            color: #9DB4F2;
            font-size: 25px;
        }

        .empty h3 {
            margin-bottom: 9px;
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 600;
        }

        .empty p {
            max-width: 390px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
            }

            .content {
                padding: 30px 25px 45px;
            }

            .topbar {
                padding: 0 25px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .app {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            .brand {
                margin-bottom: 18px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu {
                flex-direction: row;
                gap: 5px;
                overflow-x: auto;
                padding-bottom: 3px;
            }

            .nav-link {
                min-height: 38px;
                flex-shrink: 0;
                padding: 0 10px;
                font-size: 10px;
            }

            .nav-icon {
                font-size: 13px;
            }

            .topbar {
                height: 62px;
                padding: 0 18px;
            }

            .content {
                padding: 25px 17px 40px;
            }

            h1 {
                font-size: 29px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .heading-note {
                align-self: flex-start;
            }
        }

        @media (max-width: 480px) {
            .profile-name,
            .profile-role {
                display: none;
            }

            .summary-grid {
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-number {
                font-size: 22px;
            }

            .table-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
            }

            .breadcrumb {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('customer.dashboard') }}" class="brand">
            <div class="brand-icon">B</div>
            <div class="brand-name">Boost<span>CV</span></div>
        </a>

        <div class="menu-label">Menu Customer</div>

        <nav class="nav-menu">

            <a href="{{ route('customer.dashboard') }}" class="nav-link">
                <span class="nav-icon">⌂</span>
                Beranda
            </a>

            <a href="{{ route('customer.services') }}" class="nav-link">
                <span class="nav-icon">▤</span>
                Cari Layanan
            </a>

            <a href="{{ route('customer.orders') }}" class="nav-link">
                <span class="nav-icon">▣</span>
                Pesanan Saya
            </a>

            <a href="{{ route('customer.history') }}" class="nav-link">
                <span class="nav-icon">◷</span>
                Riwayat Pesanan
            </a>

            <a href="{{ route('customer.cancellations.index') }}" class="nav-link">
                <span class="nav-icon">↶</span>
                Pembatalan
            </a>

            <a href="{{ route('customer.revisions.index') }}" class="nav-link active">
                <span class="nav-icon">✎</span>
                Revisi
            </a>

        </nav>

        <div class="sidebar-bottom">
            <p class="sidebar-note">
                BoostCV membantu kamu membangun CV dan portofolio profesional.
            </p>
        </div>

    </aside>

    <!-- MAIN AREA -->
    <div class="main-area">

        <header class="topbar">

            <div class="topbar-label">
                Customer Area <strong>/ Pengajuan Revisi</strong>
            </div>

            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'C', 0, 1)) }}
                </div>

                <div>
                    <div class="profile-name">
                        {{ auth()->user()->name ?? 'Customer' }}
                    </div>
                    <div class="profile-role">Customer</div>
                </div>
            </div>

        </header>

        <main class="content">

            <!-- BREADCRUMB -->
            <div class="breadcrumb">
                <a href="{{ route('customer.dashboard') }}">Beranda</a>
                <span>/</span>
                <span>Pengajuan Revisi</span>
            </div>

            <!-- PAGE HEADING -->
            <section class="page-heading">

                <div>
                    <div class="eyebrow">Pengelolaan Revisi</div>

                    <h1>Pengajuan Revisi</h1>

                    <p class="subtitle">
                        Pantau seluruh permintaan revisi hasil CV yang pernah
                        kamu ajukan. Lihat perkembangan dan status setiap
                        pengajuan melalui halaman ini.
                    </p>
                </div>

                <div class="heading-note">
                    <span>●</span> Riwayat permintaan revisi
                </div>

            </section>

            <!-- SUMMARY -->
            @php
                $totalRevisions = $revisions->total();

                $requestedCount = $revisions->getCollection()->where('status', 'requested')->count();
                $approvedCount = $revisions->getCollection()->where('status', 'approved')->count();
                $completedCount = $revisions->getCollection()->where('status', 'completed')->count();
            @endphp

            <section class="summary-grid">

                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Total Pengajuan</span>
                        <div class="summary-icon icon-blue">▤</div>
                    </div>
                    <div class="summary-number">{{ $totalRevisions }}</div>
                    <div class="summary-description">Seluruh pengajuan revisi</div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Menunggu</span>
                        <div class="summary-icon icon-gold">◷</div>
                    </div>
                    <div class="summary-number">{{ $requestedCount }}</div>
                    <div class="summary-description">Menunggu peninjauan</div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Disetujui</span>
                        <div class="summary-icon icon-green">✓</div>
                    </div>
                    <div class="summary-number">{{ $approvedCount }}</div>
                    <div class="summary-description">Pengajuan telah disetujui</div>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span class="summary-label">Selesai</span>
                        <div class="summary-icon icon-purple">✦</div>
                    </div>
                    <div class="summary-number">{{ $completedCount }}</div>
                    <div class="summary-description">Revisi telah diselesaikan</div>
                </div>

            </section>

            <!-- REVISION TABLE -->
            <section class="table-card">

                <div class="table-card-header">

                    <div>
                        <h2>Daftar Pengajuan Revisi</h2>
                        <p>Informasi permintaan revisi berdasarkan pesanan kamu.</p>
                    </div>

                    <div class="total-label">
                        {{ $totalRevisions }} Pengajuan
                    </div>

                </div>

                @if($revisions->count() > 0)

                    <div class="table-responsive">

                        <table>

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Pesanan</th>
                                    <th>Layanan</th>
                                    <th>Deskripsi Revisi</th>
                                    <th>Status</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($revisions as $revision)

                                    @php
                                        $statusLabels = [
                                            'requested' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            'completed' => 'Selesai'
                                        ];

                                        $statusColors = [
                                            'requested' => 'requested',
                                            'approved' => 'approved',
                                            'rejected' => 'rejected',
                                            'completed' => 'completed'
                                        ];
                                    @endphp

                                    <tr>

                                        <td>
                                            <span class="number-cell">
                                                {{ $loop->iteration + ($revisions->currentPage() - 1) * $revisions->perPage() }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="order-number">
                                                {{ optional($revision->order)->order_number ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="service-name">
                                                {{ optional($revision->order)->service_title ?? '-' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="description">
                                                {{ \Illuminate\Support\Str::limit($revision->request_description, 45) }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge badge-{{ $statusColors[$revision->status] ?? 'default' }}">
                                                {{ $statusLabels[$revision->status] ?? ucfirst($revision->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="date-text">
                                                {{ $revision->created_at->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('customer.revisions.show', $revision->id) }}"
                                               class="btn-detail">
                                                Detail <span>→</span>
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="pagination-wrapper">
                        {{ $revisions->links() }}
                    </div>

                @else

                    <div class="empty">

                        <div class="empty-icon">✎</div>

                        <h3>Belum Ada Pengajuan Revisi</h3>

                        <p>
                            Permintaan revisi yang kamu ajukan nantinya akan
                            muncul di halaman ini. Kamu dapat memantau status
                            dan perkembangannya melalui daftar pengajuan.
                        </p>

                    </div>

                @endif

            </section>

        </main>

    </div>

</div>

</body>
</html>
