
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Pesanan - BoostCV</title>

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
                radial-gradient(ellipse at 75% 0%, rgba(54,83,139,.15), transparent 35%),
                var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        .main {
            width: 100%;
            max-width: 1250px;
            margin: auto;
            padding: 30px 35px 50px;
        }

        /* TOPBAR */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            background: rgba(18,29,48,.85);
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--blue);
        }

        .topbar-caption {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-label {
            color: #B5C2D8;
            font-size: 11px;
            font-weight: 600;
        }

        .profile-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(145deg,#304A78,#1B2B48);
            border: 1px solid rgba(137,165,224,.4);
            font-family: 'Manrope',sans-serif;
            font-weight: 800;
        }

        /* BREADCRUMB */

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            color: var(--subtle);
            font-size: 11px;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: #AFC4F0;
            font-weight: 600;
        }

        /* PAGE HEADER */

        .page-heading {
            margin-bottom: 23px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #AFC4F0;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 19px;
            transition: .2s;
        }

        .back-link:hover {
            color: white;
            transform: translateX(-3px);
        }

        .eyebrow {
            color: var(--gold);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            margin-bottom: 8px;
        }

        .page-heading h1 {
            font-family: 'Manrope',sans-serif;
            font-size: 28px;
            letter-spacing: -.8px;
            margin-bottom: 7px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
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

        /* ORDER HERO */

        .order-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 27px 29px;
            margin-bottom: 20px;
            border: 1px solid rgba(120,152,232,.20);
            border-radius: 15px;
            background:
                radial-gradient(circle at 85% 15%,rgba(105,139,213,.23),transparent 31%),
                linear-gradient(110deg,#172A48,#202D4A);
        }

        .hero-content {
            min-width: 0;
        }

        .hero-label {
            color: #AFC4F0;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .hero-number {
            font-family: 'Manrope',sans-serif;
            font-size: 22px;
            font-weight: 800;
            overflow-wrap: anywhere;
            margin-bottom: 8px;
        }

        .hero-description {
            color: #BDCADF;
            font-size: 11px;
            line-height: 1.7;
        }

        .hero-status {
            flex-shrink: 0;
            text-align: right;
        }

        .status-label {
            color: #A9B9D2;
            font-size: 9px;
            margin-bottom: 9px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 13px;
            border-radius: 30px;
            font-size: 10px;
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
            background: rgba(201,168,117,.13);
            border: 1px solid rgba(201,168,117,.2);
        }

        .status-danger {
            color: #E69BA2;
            background: rgba(215,125,134,.12);
            border: 1px solid rgba(215,125,134,.2);
        }

        .status-primary {
            color: #AFC4F7;
            background: rgba(120,152,232,.13);
            border: 1px solid rgba(120,152,232,.2);
        }

        .status-info {
            color: #8BD0D2;
            background: rgba(101,185,190,.12);
            border: 1px solid rgba(101,185,190,.2);
        }

        .status-success {
            color: #8FD7B7;
            background: rgba(101,185,154,.12);
            border: 1px solid rgba(101,185,154,.2);
        }

        .status-secondary {
            color: #AEB9C9;
            background: rgba(148,163,184,.11);
            border: 1px solid rgba(148,163,184,.18);
        }

        /* LAYOUT */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0,1.55fr) minmax(280px,.85fr);
            gap: 19px;
            align-items: start;
        }

        .left-column,
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        /* PANEL */

        .panel {
            background: linear-gradient(160deg,#152238,#111C2E);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 22px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 19px;
        }

        .panel-title {
            font-family: 'Manrope',sans-serif;
            font-size: 14px;
            font-weight: 800;
        }

        .panel-description {
            color: var(--subtle);
            font-size: 10px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .panel-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: rgba(120,152,232,.12);
            color: #AFC4F0;
            font-size: 16px;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--line);
            margin: 18px 0;
        }

        /* SERVICE INFORMATION */

        .service-highlight {
            padding: 17px;
            background: rgba(9,14,25,.45);
            border: 1px solid var(--line);
            border-radius: 10px;
        }

        .service-label {
            color: #8193AF;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .service-name {
            font-family: 'Manrope',sans-serif;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .service-price {
            margin-top: 12px;
            color: #D8C09A;
            font-family: 'Manrope',sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .service-price small {
            color: #8999B1;
            font-family: 'DM Sans',sans-serif;
            font-size: 9px;
            font-weight: 500;
        }

        /* DETAIL ROWS */

        .detail-list {
            display: flex;
            flex-direction: column;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 13px 0;
            border-bottom: 1px solid rgba(157,178,211,.09);
        }

        .detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .detail-row:first-child {
            padding-top: 0;
        }

        .detail-label {
            color: #8798B2;
            font-size: 10px;
            flex-shrink: 0;
        }

        .detail-value {
            color: #DCE5F3;
            font-size: 11px;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .notes-box {
            margin-top: 17px;
            padding: 14px;
            border-radius: 9px;
            background: rgba(120,152,232,.06);
            border: 1px solid rgba(120,152,232,.13);
        }

        .notes-title {
            color: #AFC4F0;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .notes-content {
            color: #B7C5DA;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        /* PAYMENT */

        .payment-box {
            padding: 16px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.8;
        }

        .payment-box strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .payment-box.success {
            background: rgba(101,185,154,.10);
            border: 1px solid rgba(101,185,154,.23);
            color: #8FD7B7;
        }

        .payment-box.warning {
            background: rgba(201,168,117,.10);
            border: 1px solid rgba(201,168,117,.23);
            color: #E0BE84;
        }

        .payment-box.danger {
            background: rgba(215,125,134,.10);
            border: 1px solid rgba(215,125,134,.23);
            color: #E69BA2;
        }

        .payment-box.neutral {
            background: rgba(120,152,232,.08);
            border: 1px solid rgba(120,152,232,.18);
            color: #B9C9E6;
        }

        .payment-note {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid currentColor;
            opacity: .9;
        }

        /* PAYMENT SUMMARY */

        .payment-summary {
            margin-top: 16px;
            padding: 15px;
            border-radius: 9px;
            background: rgba(9,14,25,.43);
            border: 1px solid var(--line);
        }

        .payment-summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 0;
            color: #A2B0C4;
            font-size: 10px;
        }

        .payment-summary-row strong {
            color: #E2EAF6;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .payment-total {
            border-top: 1px solid var(--line);
            margin-top: 8px;
            padding-top: 13px;
        }

        .payment-total span {
            color: #D8C09A;
            font-size: 11px;
            font-weight: 700;
        }

        .payment-total strong {
            color: #D8C09A;
            font-family: 'Manrope',sans-serif;
            font-size: 16px;
            font-weight: 800;
        }

        /* ACTIONS */

        .action-panel {
            border-color: rgba(120,152,232,.20);
            background:
                radial-gradient(circle at 100% 0%,rgba(85,120,190,.10),transparent 38%),
                linear-gradient(160deg,#17243A,#111C2E);
        }

        .action-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            width: 100%;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            border: 1px solid transparent;
            transition: .2s;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(110deg,#6487D8,#496FC2);
            color: white;
            box-shadow: 0 6px 16px rgba(65,100,180,.16);
        }

        .btn-primary:hover {
            box-shadow: 0 8px 20px rgba(65,100,180,.28);
        }

        .btn-danger {
            background: rgba(215,125,134,.08);
            border-color: rgba(215,125,134,.32);
            color: #E69BA2;
        }

        .btn-danger:hover {
            background: #A84F5B;
            color: white;
        }

        .btn-success {
            background: rgba(101,185,154,.13);
            border-color: rgba(101,185,154,.30);
            color: #8FD7B7;
        }

        .btn-success:hover {
            background: #367D63;
            color: white;
        }

        .btn-secondary {
            background: rgba(148,163,184,.08);
            border-color: var(--line);
            color: #C3CDDD;
        }

        .btn-secondary:hover {
            background: rgba(148,163,184,.17);
        }

        .action-hint {
            color: #8190A7;
            font-size: 9px;
            line-height: 1.8;
            margin-top: 13px;
        }

        /* HELP PANEL */

        .help-panel {
            background: rgba(201,168,117,.055);
            border: 1px solid rgba(201,168,117,.17);
        }

        .help-panel h4 {
            color: #D9BC8F;
            font-family: 'Manrope',sans-serif;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .help-panel p {
            color: #AFA58F;
            font-size: 10px;
            line-height: 1.8;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 30px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .main {
                padding: 22px 20px 35px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .right-column {
                display: grid;
                grid-template-columns: repeat(2,minmax(0,1fr));
                align-items: start;
            }

            .action-panel {
                grid-row: span 2;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 14px 13px 28px;
            }

            .topbar {
                padding: 13px;
            }

            .brand {
                font-size: 19px;
            }

            .topbar-label {
                display: none;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .order-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 21px;
            }

            .hero-number {
                font-size: 18px;
            }

            .hero-status {
                text-align: left;
            }

            .panel {
                padding: 17px;
            }

            .right-column {
                display: flex;
            }

            .detail-row {
                gap: 12px;
            }

            .detail-label {
                max-width: 42%;
            }

            .detail-value {
                max-width: 58%;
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

    $currentStatus = $order->status;

    $statusLabel = $statusLabels[$currentStatus] ?? ucfirst(str_replace('_', ' ', $currentStatus));

    $statusClass = $statusClasses[$currentStatus] ?? 'secondary';

    $creatorName = optional(optional($order->creator)->user)->name ?? '-';

    $serviceName = $order->service_title
        ?? optional($order->service)->title
        ?? 'Layanan CV';

    $paymentStatus = optional($order->payment)->status;
@endphp

<main class="main">

    <!-- TOPBAR -->

    <header class="topbar">

        <div>
            <div class="brand">Boost<span>CV</span></div>
            <p class="topbar-caption">Layanan CV Profesional</p>
        </div>

        <div class="topbar-right">
            <span class="topbar-label">
                Halo, {{ $user->name ?? 'Customer' }}
            </span>

            <div class="profile-icon">
                {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
            </div>
        </div>

    </header>

    <!-- BREADCRUMB -->

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customer.orders') }}">Pesanan Saya</a>
        <span>/</span>
        Detail Pesanan
    </div>

    <!-- PAGE HEADER -->

    <section class="page-heading">

        <a href="{{ route('customer.orders') }}" class="back-link">
            ← Kembali ke Pesanan
        </a>

        <div class="eyebrow">PENGELOLAAN PESANAN</div>

        <h1>Detail Pesanan</h1>

        <p class="page-subtitle">
            Periksa informasi layanan, pembayaran, dan tindakan yang tersedia
            untuk pesanan kamu.
        </p>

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

    <!-- ORDER HERO -->

    <section class="order-hero">

        <div class="hero-content">

            <div class="hero-label">NOMOR PESANAN</div>

            <div class="hero-number">
                {{ $order->order_number }}
            </div>

            <p class="hero-description">
                Pesanan dibuat pada
                {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }}
            </p>

        </div>

        <div class="hero-status">

            <div class="status-label">STATUS PESANAN</div>

            <span class="status-badge status-{{ $statusClass }}">
                {{ $statusLabel }}
            </span>

        </div>

    </section>

    <!-- MAIN CONTENT -->

    <div class="content-grid">

        <div class="left-column">

            <!-- INFORMASI LAYANAN -->

            <section class="panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">Informasi Layanan</h3>
                        <p class="panel-description">
                            Rincian layanan yang kamu pesan.
                        </p>
                    </div>

                    <div class="panel-icon">▣</div>

                </div>

                <div class="service-highlight">

                    <div class="service-label">LAYANAN YANG DIPESAN</div>

                    <div class="service-name">
                        {{ $serviceName }}
                    </div>

                    <div class="service-price">
                        Rp{{ number_format($order->price, 0, ',', '.') }}
                        <small> / total harga layanan</small>
                    </div>

                </div>

                <hr class="divider">

                <div class="detail-list">

                    <div class="detail-row">
                        <span class="detail-label">Nomor Pesanan</span>
                        <span class="detail-value">
                            {{ $order->order_number }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Nama Creator</span>
                        <span class="detail-value">
                            {{ $creatorName }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Nama Pemesan</span>
                        <span class="detail-value">
                            {{ $order->customer_name }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Tanggal Pemesanan</span>
                        <span class="detail-value">
                            {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>

                </div>

                <div class="notes-box">

                    <div class="notes-title">CATATAN PESANAN</div>

                    <div class="notes-content">
                        {{ $order->customer_notes ?: 'Tidak ada catatan tambahan untuk pesanan ini.' }}
                    </div>

                </div>

            </section>

            <!-- INFORMASI PEMBAYARAN -->

            <section class="panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">Informasi Pembayaran</h3>
                        <p class="panel-description">
                            Informasi status pembayaran pesanan kamu.
                        </p>
                    </div>

                    <div class="panel-icon">◈</div>

                </div>

                @if($order->payment)

                    @if($paymentStatus == 'verified')

                        <div class="payment-box success">
                            <strong>✓ Pembayaran berhasil diverifikasi</strong>

                            Pembayaran pesanan kamu telah dikonfirmasi oleh Admin.
                            Pesanan dapat dilanjutkan sesuai proses layanan.
                        </div>

                    @elseif($paymentStatus == 'pending_verification')

                        <div class="payment-box warning">
                            <strong>◷ Pembayaran sedang diperiksa</strong>

                            Bukti pembayaran sudah dikirim. Silakan tunggu
                            proses verifikasi dari Admin.
                        </div>

                    @elseif($paymentStatus == 'rejected')

                        <div class="payment-box danger">
                            <strong>! Pembayaran ditolak</strong>

                            Silakan periksa kembali pembayaran dan kirim ulang
                            bukti pembayaran sesuai instruksi.

                            @if($order->payment->verification_note)
                                <div class="payment-note">
                                    <strong>Catatan Admin</strong>
                                    {{ $order->payment->verification_note }}
                                </div>
                            @endif
                        </div>

                    @else

                        <div class="payment-box neutral">
                            <strong>Status Pembayaran</strong>

                            {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                        </div>

                    @endif

                @else

                    <div class="payment-box neutral">
                        <strong>Belum ada data pembayaran</strong>

                        Belum terdapat data pembayaran untuk pesanan ini.
                        Silakan gunakan tombol pembayaran apabila tersedia.
                    </div>

                @endif

                <div class="payment-summary">

                    <div class="payment-summary-row">
                        <span>Nama Layanan</span>
                        <strong>{{ $serviceName }}</strong>
                    </div>

                    <div class="payment-summary-row">
                        <span>Status Pembayaran</span>
                        <strong>
                            {{ $paymentStatus ? ucfirst(str_replace('_', ' ', $paymentStatus)) : 'Belum Dibayar' }}
                        </strong>
                    </div>

                    <div class="payment-summary-row payment-total">
                        <span>Total Pembayaran</span>

                        <strong>
                            Rp{{ number_format($order->price, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

            </section>

        </div>

        <!-- RIGHT COLUMN -->

        <aside class="right-column">

            <!-- AKSI PESANAN -->

            <section class="panel action-panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">Aksi Pesanan</h3>
                        <p class="panel-description">
                            Pilih tindakan sesuai status pesanan.
                        </p>
                    </div>

                    <div class="panel-icon">↗</div>

                </div>

                <div class="action-list">

                    {{-- TOMBOL PEMBAYARAN --}}

                    @if(
                        $order->status == 'pending_payment' &&
                        (
                            !$order->payment ||
                            in_array($order->payment->status, ['unpaid', 'rejected'])
                        )
                    )
                        <a href="{{ route('customer.payments.create', $order->id) }}"
                           class="btn btn-primary">
                            ◈ Bayar Sekarang
                        </a>
                    @endif

                    {{-- PEMBATALAN --}}

                    @if(!in_array($order->status, ['completed', 'cancelled']))
                        <a href="{{ route('customer.cancellations.create', $order->id) }}"
                           class="btn btn-danger">
                            × Ajukan Pembatalan
                        </a>
                    @endif

                    {{-- REVISI --}}

                    @if(in_array($order->status, ['revision', 'completed']))
                        <a href="{{ route('customer.revisions.create', $order->id) }}"
                           class="btn btn-primary">
                            ↻ Ajukan Revisi
                        </a>
                    @endif

                    {{-- DOWNLOAD HASIL --}}

                    @if($order->status == 'completed' && $order->result_file)
                        <a href="{{ route('customer.download', $order->id) }}"
                           class="btn btn-success">
                            ↓ Download Hasil CV
                        </a>
                    @endif

                    {{-- KEMBALI --}}

                    <a href="{{ route('customer.orders') }}"
                       class="btn btn-secondary">
                        ← Kembali ke Daftar Pesanan
                    </a>

                </div>

                <p class="action-hint">
                    Ketersediaan tindakan mengikuti status pesanan dan
                    ketentuan layanan BoostCV.
                </p>

            </section>

            <!-- BANTUAN -->

            <section class="panel help-panel">

                <h4>Butuh Informasi?</h4>

                <p>
                    Periksa status pesanan dan informasi pembayaran sebelum
                    melakukan tindakan. Jika ada kendala, hubungi Admin
                    melalui saluran bantuan yang tersedia.
                </p>

            </section>

        </aside>

    </div>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>

</main>

</body>
</html>
