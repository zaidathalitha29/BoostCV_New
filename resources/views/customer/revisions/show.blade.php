
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Revisi | BoostCV</title>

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
            --green: #65B99A;
            --gold: #C9A875;
            --red: #D77D86;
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 38px 42px 55px;
        }

        /* BREADCRUMB */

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

        /* PAGE HEADING */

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
            max-width: 620px;
            color: #98A6BC;
            font-size: 13px;
            line-height: 1.8;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        /* DETAIL CARD */

        .detail-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--panel);
            box-shadow: 0 14px 40px rgba(0, 0, 0, .13);
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 25px 27px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(110deg, rgba(120, 152, 232, .07), transparent 75%);
        }

        .order-label {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .order-number {
            color: #A9BDF2;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .2px;
            overflow-wrap: anywhere;
        }

        /* STATUS */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border: 1px solid transparent;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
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

        .detail-body {
            padding: 27px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px;
            color: var(--text);
            font-size: 13px;
            font-weight: 800;
        }

        .section-title span {
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(120, 152, 232, .12);
            color: #9BB1EF;
            font-size: 13px;
        }

        /* ORDER INFORMATION */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .info-item {
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--panel-soft);
        }

        .info-label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .info-value {
            color: #E4EAF5;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .price-value {
            color: #83D0B1;
        }

        .date-value {
            color: #AFC0DE;
        }

        .divider {
            height: 1px;
            margin: 27px 0;
            border: 0;
            background: var(--border);
        }

        /* REVISION DESCRIPTION */

        .description-box {
            padding: 20px;
            border: 1px solid rgba(120, 152, 232, .15);
            border-radius: 11px;
            background: #0E192B;
        }

        .description-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #A9BDF2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .description-text {
            color: #D0D9E8;
            font-size: 12px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* STATUS EXPLANATION */

        .status-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 17px;
            margin-top: 23px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--panel-soft);
        }

        .status-note-icon {
            color: #9DB4F2;
            font-size: 15px;
        }

        .status-note p {
            color: #AAB8CE;
            font-size: 11px;
            line-height: 1.8;
        }

        /* FOOTER */

        .detail-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 19px 27px;
            border-top: 1px solid var(--border);
        }

        .btn-back {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border: 1px solid rgba(120, 152, 232, .2);
            border-radius: 8px;
            background: rgba(120, 152, 232, .10);
            color: #A9BDF2;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-back:hover {
            border-color: rgba(120, 152, 232, .4);
            background: rgba(120, 152, 232, .18);
            color: white;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .sidebar {
                width: 215px;
            }

            .topbar {
                padding: 0 25px;
            }

            .content {
                padding: 30px 25px 45px;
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
        }

        @media (max-width: 480px) {
            .profile-name,
            .profile-role {
                display: none;
            }

            .detail-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 20px;
            }

            .detail-body {
                padding: 19px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .detail-footer {
                padding: 16px 19px;
            }

            .btn-back {
                width: 100%;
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
                Customer Area <strong>/ Detail Revisi</strong>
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
                <a href="{{ route('customer.revisions.index') }}">Pengajuan Revisi</a>
                <span>/</span>
                <span>Detail Revisi</span>
            </div>

            <!-- PAGE HEADING -->
            <section class="page-heading">
                <div class="eyebrow">Informasi Pengajuan</div>

                <h1>Detail Pengajuan Revisi</h1>

                <p class="subtitle">
                    Lihat informasi pesanan, waktu pengajuan, dan deskripsi
                    perubahan yang kamu minta kepada Creator.
                </p>
            </section>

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

            <!-- DETAIL CARD -->
            <section class="detail-card">

                <!-- HEADER -->
                <div class="detail-header">

                    <div>
                        <div class="order-label">Nomor Pesanan</div>

                        <div class="order-number">
                            {{ optional($revision->order)->order_number ?? '-' }}
                        </div>
                    </div>

                    <span class="badge badge-{{ $statusColors[$revision->status] ?? 'default' }}">
                        {{ $statusLabels[$revision->status] ?? ucfirst($revision->status) }}
                    </span>

                </div>

                <!-- BODY -->
                <div class="detail-body">

                    <!-- ORDER INFORMATION -->
                    <div class="section-title">
                        <span>▣</span>
                        Informasi Pesanan
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <span class="info-label">Nama Layanan</span>
                            <div class="info-value">
                                {{ optional($revision->order)->service_title ?? '-' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Harga Pesanan</span>
                            <div class="info-value price-value">
                                @if($revision->order)
                                    Rp {{ number_format($revision->order->price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Tanggal Pengajuan</span>
                            <div class="info-value date-value">
                                {{ $revision->created_at->format('d F Y, H:i') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Status Pengajuan</span>
                            <div class="info-value">
                                {{ $statusLabels[$revision->status] ?? ucfirst($revision->status) }}
                            </div>
                        </div>

                    </div>

                    <hr class="divider">

                    <!-- REVISION DESCRIPTION -->
                    <div class="section-title">
                        <span>✎</span>
                        Deskripsi Revisi
                    </div>

                    <div class="description-box">

                        <div class="description-label">
                            <span>▤</span>
                            Permintaan Perbaikan
                        </div>

                        <div class="description-text">{{ $revision->request_description }}</div>

                    </div>

                    <!-- STATUS INFORMATION -->
                    <div class="status-note">
                        <div class="status-note-icon">ⓘ</div>

                        <p>
                            Status pengajuan saat ini adalah
                            <strong>
                                {{ $statusLabels[$revision->status] ?? ucfirst($revision->status) }}
                            </strong>.
                            Kamu dapat kembali ke daftar revisi untuk melihat
                            pengajuan lainnya.
                        </p>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="detail-footer">

                    <a href="{{ route('customer.revisions.index') }}" class="btn-back">
                        ← Kembali ke Daftar Revisi
                    </a>

                </div>

            </section>

        </main>

    </div>

</div>

</body>
</html>
