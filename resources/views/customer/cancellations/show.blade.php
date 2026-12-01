
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Pembatalan - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --panel: #121D30;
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

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 15px;
            border: 1px solid rgba(120,152,232,.25);
            border-radius: 8px;
            background: rgba(82,120,213,.12);
            color: #C3D4FA;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .back-btn:hover {
            background: var(--blue-dark);
            color: white;
        }

        /* CARD */

        .card {
            background: linear-gradient(180deg,#152238,#111C2E);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 19px;
        }

        .card-header {
            margin-bottom: 18px;
        }

        .card-header h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .card-header p {
            color: var(--subtle);
            font-size: 10px;
            line-height: 1.7;
            margin-top: 6px;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--line);
            margin: 20px 0;
        }

        /* SUMMARY */

        .request-summary {
            padding: 24px;
            margin-bottom: 20px;
            border-radius: 14px;
            border: 1px solid rgba(120,152,232,.20);
            background:
                radial-gradient(circle at 85% 10%,rgba(105,139,213,.20),transparent 32%),
                linear-gradient(110deg,#172A48,#202D4A);
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .summary-label {
            color: #AFC4F0;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.4px;
            margin-bottom: 8px;
        }

        .summary-number {
            color: #F3F6FD;
            font-family: 'Manrope',sans-serif;
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .summary-caption {
            color: #B9C8DF;
            font-size: 11px;
            margin-top: 8px;
        }

        /* STATUS */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 10px;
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

        /* DETAIL TABLE */

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            padding: 14px 8px;
            font-size: 11px;
            line-height: 1.7;
            vertical-align: top;
            border-bottom: 1px solid rgba(157,178,211,.08);
        }

        .detail-table tr:last-child td {
            border-bottom: none;
        }

        .detail-table td:first-child {
            width: 35%;
            color: #8292AB;
        }

        .detail-table td:last-child {
            color: #E0E8F5;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .price {
            color: #D8C09A !important;
            font-family: 'Manrope',sans-serif;
            font-size: 16px !important;
            font-weight: 800 !important;
        }

        /* REASON */

        .reason-box {
            background: rgba(9,14,25,.45);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 18px;
            color: #D1DCEC;
            font-size: 12px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .reason-label {
            color: #8194B1;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        /* STATUS EXPLANATION */

        .status-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            border-radius: 10px;
            background: rgba(9,14,25,.43);
            border: 1px solid var(--line);
        }

        .status-icon {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: rgba(120,152,232,.12);
            color: #AFC4F0;
            font-size: 14px;
        }

        .status-note h4 {
            font-family: 'Manrope',sans-serif;
            font-size: 11px;
            margin-bottom: 5px;
            color: #E5ECF8;
        }

        .status-note p {
            color: #8E9DB4;
            font-size: 10px;
            line-height: 1.8;
        }

        /* BUTTON */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: 1px solid rgba(120,152,232,.25);
            border-radius: 8px;
            background: linear-gradient(110deg,#6487D8,#496FC2);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn:hover {
            background: linear-gradient(110deg,#7898E8,#5278D5);
            transform: translateY(-1px);
        }

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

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
                gap: 14px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .back-btn {
                width: 100%;
            }

            .card {
                padding: 17px;
            }

            .request-summary {
                padding: 19px;
            }

            .summary-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .summary-number {
                font-size: 16px;
            }

            .detail-table td {
                padding: 12px 5px;
                font-size: 10px;
            }

            .detail-table td:first-child {
                width: 39%;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $statusColors = [
        'pending' => 'pending',
        'approved' => 'approved',
        'rejected' => 'rejected',
    ];

    $status = $cancellation->status;

    $statusLabel = $statusLabels[$status] ?? ucfirst($status);
    $statusColor = $statusColors[$status] ?? 'default';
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
            <h2>Detail Pembatalan</h2>
            <p>Informasi dan perkembangan pengajuan pembatalan.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customer.cancellations.index') }}">Pembatalan</a>
        <span>/</span>
        Detail Pengajuan
    </div>

    <section class="page-heading">
        <div>
            <h1>Detail Pengajuan Pembatalan</h1>
            <p>Informasi dan perkembangan permintaan pembatalan pesanan kamu.</p>
        </div>

        <a href="{{ route('customer.cancellations.index') }}" class="back-btn">
            ← Kembali ke Pengajuan
        </a>
    </section>

    <!-- SUMMARY -->

    <section class="request-summary">

        <div class="summary-top">

            <div>
                <div class="summary-label">NOMOR PESANAN</div>

                <div class="summary-number">
                    #{{ optional($cancellation->order)->order_number ?? '-' }}
                </div>

                <div class="summary-caption">
                    Diajukan pada:
                    {{ $cancellation->created_at ? $cancellation->created_at->format('d F Y, H:i') : '-' }}
                </div>
            </div>

            <span class="badge badge-{{ $statusColor }}">
                {{ $statusLabel }}
            </span>

        </div>

    </section>

    <!-- ORDER INFORMATION -->

    <section class="card">

        <div class="card-header">
            <h3>Informasi Pesanan</h3>
            <p>Rincian pesanan yang diajukan untuk pembatalan.</p>
        </div>

        <table class="detail-table">

            <tr>
                <td>Nomor Pesanan</td>
                <td>
                    {{ optional($cancellation->order)->order_number ?? '-' }}
                </td>
            </tr>

            <tr>
                <td>Nama Layanan</td>
                <td>
                    {{ optional($cancellation->order)->service_title ?? '-' }}
                </td>
            </tr>

            <tr>
                <td>Harga Pesanan</td>
                <td class="price">
                    @if($cancellation->order)
                        Rp{{ number_format($cancellation->order->price, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
            </tr>

            <tr>
                <td>Tanggal Pengajuan</td>
                <td>
                    {{ $cancellation->created_at ? $cancellation->created_at->format('d F Y, H:i') : '-' }}
                </td>
            </tr>

        </table>

    </section>

    <!-- CANCELLATION REASON -->

    <section class="card">

        <div class="card-header">
            <h3>Alasan Pembatalan</h3>
            <p>Alasan yang disampaikan ketika mengajukan pembatalan.</p>
        </div>

        <div class="reason-box">
            <div class="reason-label">ALASAN YANG DISAMPAIKAN</div>

            {{ $cancellation->reason ?: 'Tidak ada keterangan alasan pembatalan.' }}
        </div>

    </section>

    <!-- STATUS INFORMATION -->

    <section class="card">

        <div class="card-header">
            <h3>Status Pengajuan</h3>
            <p>Informasi mengenai status permintaan pembatalan kamu.</p>
        </div>

        <div class="status-note">

            <div class="status-icon">
                @if($status === 'approved')
                    ✓
                @elseif($status === 'rejected')
                    !
                @else
                    ◷
                @endif
            </div>

            <div>
                <h4>{{ $statusLabel }}</h4>

                <p>
                    @if($status === 'approved')
                        Pengajuan pembatalan kamu telah disetujui. Informasi ini menunjukkan hasil keputusan pengajuan yang tercatat.
                    @elseif($status === 'rejected')
                        Pengajuan pembatalan kamu telah ditolak. Silakan periksa informasi pesanan dan hubungi Admin jika membutuhkan penjelasan lebih lanjut.
                    @elseif($status === 'pending')
                        Pengajuan pembatalan kamu sedang menunggu keputusan Admin.
                    @else
                        Status pengajuan pembatalan tercatat sebagai {{ str_replace('_', ' ', $status) }}.
                    @endif
                </p>
            </div>

        </div>

        <hr class="divider">

        <a href="{{ route('customer.cancellations.index') }}" class="btn">
            ← Kembali ke Daftar Pengajuan
        </a>

    </section>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>

</main>

</body>
</html>
