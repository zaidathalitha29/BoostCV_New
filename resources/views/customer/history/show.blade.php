
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Riwayat Pesanan - BoostCV</title>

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
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-family: 'Manrope',sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.3;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.7;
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

        /* ORDER SUMMARY */

        .order-summary {
            padding: 23px 25px;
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
            font-family: 'Manrope',sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: #F3F6FD;
            overflow-wrap: anywhere;
        }

        .summary-date {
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

        .badge-warning {
            color: #E0BE84;
            background: rgba(201,168,117,.12);
            border: 1px solid rgba(201,168,117,.18);
        }

        .badge-danger {
            color: #E69BA2;
            background: rgba(215,125,134,.11);
            border: 1px solid rgba(215,125,134,.18);
        }

        .badge-primary {
            color: #AFC4F7;
            background: rgba(120,152,232,.13);
            border: 1px solid rgba(120,152,232,.18);
        }

        .badge-info {
            color: #8BD0D2;
            background: rgba(101,185,190,.11);
            border: 1px solid rgba(101,185,190,.18);
        }

        .badge-success {
            color: #8FD7B7;
            background: rgba(101,185,154,.11);
            border: 1px solid rgba(101,185,154,.18);
        }

        .badge-secondary {
            color: #AEB9C9;
            background: rgba(148,163,184,.11);
            border: 1px solid rgba(148,163,184,.17);
        }

        /* CONTENT GRID */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0,1.6fr) minmax(260px,.9fr);
            gap: 20px;
            align-items: start;
        }

        .content-left,
        .content-right {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        /* CARD */

        .card {
            background: linear-gradient(180deg,#152238,#111C2E);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 22px;
        }

        .card-header {
            margin-bottom: 17px;
        }

        .card-header h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: #F1F5FC;
        }

        .card-header p {
            color: var(--subtle);
            font-size: 10px;
            margin-top: 6px;
            line-height: 1.7;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--line);
            margin: 17px 0;
        }

        /* DETAIL TABLE */

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table td {
            padding: 13px 7px;
            font-size: 11px;
            line-height: 1.7;
            vertical-align: top;
            border-bottom: 1px solid rgba(157,178,211,.08);
        }

        .detail-table tr:last-child td {
            border-bottom: none;
        }

        .detail-table td:first-child {
            width: 36%;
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

        /* INFO BOX */

        .info-box {
            padding: 15px 16px;
            border-radius: 9px;
            background: rgba(9,14,25,.45);
            border: 1px solid var(--line);
            color: #C3CFE1;
            font-size: 11px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .info-box.empty {
            color: #8292AB;
            font-style: italic;
        }

        /* REVIEW */

        .review-form {
            margin-top: 16px;
        }

        .review-form label {
            display: block;
            color: #C6D4EB;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .rating-select,
        .review-form textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid rgba(157,178,211,.20);
            border-radius: 8px;
            background: #0D1729;
            color: #EAF0FB;
            font-family: 'DM Sans',sans-serif;
            font-size: 12px;
            margin-bottom: 17px;
            transition: .2s;
        }

        .rating-select {
            max-width: 280px;
        }

        .rating-select option {
            background: #121D30;
            color: #F1F5FC;
        }

        .review-form textarea {
            min-height: 115px;
            resize: vertical;
            line-height: 1.7;
        }

        .review-form textarea::placeholder {
            color: #71819A;
        }

        .review-form textarea:focus,
        .rating-select:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(120,152,232,.09);
        }

        .error-text {
            color: #E69BA2;
            font-size: 10px;
            margin-top: -11px;
            margin-bottom: 15px;
        }

        .stars {
            color: #D8AE62;
            font-size: 23px;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .review-comment {
            color: #C3CFE1;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .review-date {
            color: #8292AB;
            font-size: 10px;
            margin-top: 13px;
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
            font-family: 'DM Sans',sans-serif;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: linear-gradient(110deg,#7898E8,#5278D5);
            transform: translateY(-1px);
        }

        /* SIDE INFORMATION */

        .side-information {
            padding: 17px;
            border-radius: 10px;
            background: rgba(9,14,25,.43);
            border: 1px solid var(--line);
        }

        .side-information-label {
            color: #8194B1;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .side-information-value {
            color: #E4EBF7;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .side-information-value.price {
            font-size: 20px !important;
        }

        .side-note {
            color: #8798B2;
            font-size: 10px;
            line-height: 1.8;
            margin-top: 10px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .content-grid {
                grid-template-columns: minmax(0,1.3fr) minmax(230px,.8fr);
            }

            .main {
                padding-left: 25px;
                padding-right: 25px;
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

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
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

            .order-summary {
                padding: 19px;
            }

            .summary-number {
                font-size: 16px;
            }

            .card {
                padding: 17px;
            }

            .detail-table td {
                padding: 11px 5px;
                font-size: 10px;
            }

            .detail-table td:first-child {
                width: 39%;
            }

            .summary-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .back-btn {
                width: 100%;
            }

            .rating-select {
                max-width: 100%;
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

    $status = $order->status;

    $statusLabel = $statusLabels[$status]
        ?? ucfirst(str_replace('_', ' ', $status));

    $statusColor = $statusColors[$status] ?? 'secondary';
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
            <h2>Detail Riwayat</h2>
            <p>Informasi lengkap transaksi layanan CV kamu.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <!-- BREADCRUMB -->

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
        <span>/</span>
        Detail Riwayat
    </div>

    <!-- PAGE HEADER -->

    <section class="page-heading">
        <div>
            <h1>Detail Riwayat Pesanan</h1>
            <p>Informasi lengkap transaksi dan ulasan layanan kamu.</p>
        </div>

        <a href="{{ route('customer.history') }}" class="back-btn">
            ← Kembali ke Riwayat
        </a>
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

    <!-- ORDER SUMMARY -->

    <section class="order-summary">

        <div class="summary-top">

            <div>
                <div class="summary-label">NOMOR TRANSAKSI</div>

                <div class="summary-number">
                    #{{ $order->order_number }}
                </div>

                <div class="summary-date">
                    Tanggal pesanan:
                    {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }}
                </div>
            </div>

            <span class="badge badge-{{ $statusColor }}">
                {{ $statusLabel }}
            </span>

        </div>

    </section>

    <!-- CONTENT GRID -->

    <div class="content-grid">

        <!-- LEFT CONTENT -->

        <div class="content-left">

            <!-- INFORMASI LAYANAN -->

            <section class="card">

                <div class="card-header">
                    <h3>Informasi Layanan</h3>
                    <p>Rincian layanan yang pernah kamu pesan.</p>
                </div>

                <table class="detail-table">

                    <tr>
                        <td>Nama Layanan</td>
                        <td>{{ $order->service_title ?? optional($order->service)->title ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Creator</td>
                        <td>
                            {{ optional(optional($order->creator)->user)->name ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <td>Nama Pemesan</td>
                        <td>{{ $order->customer_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Harga</td>
                        <td class="price">
                            Rp{{ number_format($order->price, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <td>Tanggal Pesanan</td>
                        <td>
                            {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }}
                        </td>
                    </tr>

                </table>

                <hr class="divider">

                <div class="card-header">
                    <h3>Catatan Pesanan</h3>
                    <p>Catatan atau informasi tambahan dari pemesan.</p>
                </div>

                <div class="info-box {{ !$order->customer_notes ? 'empty' : '' }}">
                    {{ $order->customer_notes ?: 'Tidak ada catatan tambahan pada pesanan ini.' }}
                </div>

            </section>

            <!-- CATATAN CREATOR -->

            <section class="card">

                <div class="card-header">
                    <h3>Catatan Creator</h3>
                    <p>Informasi atau pesan yang diberikan oleh Creator.</p>
                </div>

                <div class="info-box {{ !$order->creator_note ? 'empty' : '' }}">
                    {{ $order->creator_note ?: 'Belum ada catatan dari Creator.' }}
                </div>

            </section>

            <!-- ULASAN -->

            <section class="card">

                <div class="card-header">
                    <h3>Ulasan Layanan</h3>
                    <p>Penilaian dan pengalaman kamu terhadap layanan yang dipesan.</p>
                </div>

                @if($order->review)

                    <div class="info-box">

                        <div class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $order->review->rating ? '★' : '☆' }}
                            @endfor
                        </div>

                        <p class="review-comment">
                            {{ $order->review->comment ?: 'Tidak ada komentar.' }}
                        </p>

                        <p class="review-date">
                            Dikirim pada:
                            {{ $order->review->created_at ? $order->review->created_at->format('d F Y, H:i') : '-' }}
                        </p>

                    </div>

                @elseif($order->status === 'completed')

                    <p class="side-note" style="margin-top:0;">
                        Pesanan sudah selesai. Berikan penilaian untuk layanan Creator agar pengalaman kamu dapat menjadi masukan.
                    </p>

                    <form
                        action="{{ route('customer.history.review.store', $order->id) }}"
                        method="POST"
                        class="review-form"
                    >
                        @csrf

                        <label for="rating">Rating Layanan</label>

                        <select name="rating" id="rating" class="rating-select" required>
                            <option value="">Pilih rating</option>
                            <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 - Sangat Baik</option>
                            <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 - Baik</option>
                            <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 - Cukup</option>
                            <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 - Kurang</option>
                            <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 - Sangat Kurang</option>
                        </select>

                        @error('rating')
                            <p class="error-text">{{ $message }}</p>
                        @enderror

                        <label for="comment">Komentar</label>

                        <textarea
                            name="comment"
                            id="comment"
                            placeholder="Bagikan pengalaman kamu menggunakan layanan ini..."
                        >{{ old('comment') }}</textarea>

                        @error('comment')
                            <p class="error-text">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn">
                            Kirim Ulasan →
                        </button>

                    </form>

                @else

                    <div class="info-box empty">
                        Ulasan baru dapat diberikan setelah pesanan berstatus selesai.
                    </div>

                @endif

            </section>

        </div>

        <!-- RIGHT CONTENT -->

        <div class="content-right">

            <!-- RINGKASAN PESANAN -->

            <section class="card">

                <div class="card-header">
                    <h3>Ringkasan Transaksi</h3>
                    <p>Informasi singkat pesanan kamu.</p>
                </div>

                <div class="side-information">
                    <div class="side-information-label">TOTAL PEMBAYARAN</div>

                    <div class="side-information-value price">
                        Rp{{ number_format($order->price, 0, ',', '.') }}
                    </div>

                    <div class="side-note">
                        Total harga berdasarkan pesanan yang tercatat.
                    </div>
                </div>

                <div class="side-information" style="margin-top:12px;">
                    <div class="side-information-label">STATUS PESANAN</div>

                    <div style="margin-top:8px;">
                        <span class="badge badge-{{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

            </section>

            <!-- PEMBAYARAN -->

            <section class="card">

                <div class="card-header">
                    <h3>Informasi Pembayaran</h3>
                    <p>Status pencatatan pembayaran pesanan.</p>
                </div>

                @if($order->payment)

                    <div class="info-box">
                        ✓ Data pembayaran sudah tercatat.
                    </div>

                @else

                    <div class="info-box empty">
                        Belum ada data pembayaran.
                    </div>

                @endif

            </section>

            <!-- BANTUAN -->

            <section class="card">

                <div class="card-header">
                    <h3>Informasi Riwayat</h3>
                </div>

                <p class="side-note" style="margin-top:0;">
                    Halaman ini menampilkan informasi transaksi yang tersimpan dalam riwayat pesanan Customer.
                </p>

                <hr class="divider">

                <a href="{{ route('customer.history') }}" class="btn" style="width:100%;">
                    ← Kembali ke Riwayat
                </a>

            </section>

        </div>

    </div>

    <!-- FOOTER -->

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>

</main>
</body>
</html>
