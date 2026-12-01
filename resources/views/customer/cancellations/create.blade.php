
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Pembatalan | BoostCV</title>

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
            --blue-dark: #5278D5;
            --red: #D77D86;
            --red-soft: rgba(215, 125, 134, .11);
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
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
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

        /* MAIN CONTENT */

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
            font-weight: 700;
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
            max-width: 1050px;
            margin: 0 auto;
            padding: 38px 42px 55px;
        }

        /* PAGE HEADING */

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 23px;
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
            margin-bottom: 27px;
        }

        .eyebrow {
            margin-bottom: 10px;
            color: var(--red);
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
            max-width: 590px;
            color: #98A6BC;
            font-size: 13px;
            line-height: 1.8;
        }

        /* WARNING NOTICE */

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 19px;
            margin-bottom: 22px;
            border: 1px solid rgba(215, 125, 134, .2);
            border-radius: 12px;
            background: var(--red-soft);
        }

        .notice-icon {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 8px;
            background: rgba(215, 125, 134, .15);
            color: #E59AA1;
            font-size: 15px;
        }

        .notice strong {
            display: block;
            margin-bottom: 5px;
            color: #E5A0A5;
            font-size: 12px;
        }

        .notice p {
            color: #B7A0A8;
            font-size: 11px;
            line-height: 1.7;
        }

        /* FORM CARD */

        .form-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--panel);
            box-shadow: 0 14px 40px rgba(0, 0, 0, .13);
        }

        .card-header {
            padding: 23px 27px;
            border-bottom: 1px solid var(--border);
        }

        .card-header h2 {
            margin-bottom: 6px;
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 600;
        }

        .card-header p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .card-body {
            padding: 27px;
        }

        /* ORDER INFORMATION */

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

        .order-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--panel-soft);
        }

        .info-item {
            min-width: 0;
        }

        .info-label {
            display: block;
            margin-bottom: 7px;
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
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .order-number {
            color: #9DB4F2;
        }

        .status-value {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border: 1px solid rgba(201, 168, 117, .2);
            border-radius: 20px;
            background: rgba(201, 168, 117, .09);
            color: #D7B987;
            font-size: 10px;
            font-weight: 700;
        }

        .divider {
            height: 1px;
            margin: 27px 0;
            border: 0;
            background: var(--border);
        }

        /* INPUT */

        .form-group {
            margin-bottom: 10px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            color: #E4EAF5;
            font-size: 12px;
            font-weight: 700;
        }

        .required {
            color: #E58D95;
        }

        .form-hint {
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        textarea {
            display: block;
            width: 100%;
            min-height: 155px;
            padding: 15px;
            border: 1px solid rgba(151, 171, 207, .2);
            border-radius: 10px;
            outline: none;
            background: #0D1728;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            line-height: 1.8;
            resize: vertical;
            transition: .2s;
        }

        textarea::placeholder {
            color: #66758D;
        }

        textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(120, 152, 232, .1);
        }

        textarea.is-invalid {
            border-color: #D77D86;
        }

        .invalid-feedback {
            display: block;
            margin-top: 8px;
            color: #E58D95;
            font-size: 11px;
            line-height: 1.6;
        }

        /* ACTION BUTTONS */

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 11px;
            margin-top: 26px;
        }

        .btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 19px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn-danger {
            background: #A94D59;
            color: white;
        }

        .btn-danger:hover {
            background: #BD5D69;
            transform: translateY(-1px);
        }

        .btn-secondary {
            border-color: var(--border);
            background: #1A263A;
            color: #B7C3D6;
        }

        .btn-secondary:hover {
            border-color: rgba(151, 171, 207, .3);
            background: #202F47;
            color: white;
        }

        .alert {
            padding: 14px 17px;
            margin-bottom: 20px;
            border: 1px solid rgba(215, 125, 134, .22);
            border-radius: 9px;
            background: var(--red-soft);
            color: #E7A0A6;
            font-size: 12px;
            line-height: 1.7;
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

            .card-header,
            .card-body {
                padding: 19px;
            }

            .order-info {
                grid-template-columns: 1fr;
                gap: 15px;
                padding: 16px;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn {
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

            <a href="{{ route('customer.cancellations.index') }}" class="nav-link active">
                <span class="nav-icon">↶</span>
                Pembatalan
            </a>

            <a href="{{ route('customer.revisions.index') }}" class="nav-link">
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
                Customer Area <strong>/ Pengajuan Pembatalan</strong>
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
                <a href="{{ route('customer.orders') }}">Pesanan Saya</a>
                <span>/</span>
                <span>Ajukan Pembatalan</span>
            </div>

            <!-- PAGE HEADING -->
            <section class="page-heading">
                <div class="eyebrow">Permintaan Pembatalan</div>

                <h1>Ajukan Pembatalan</h1>

                <p class="subtitle">
                    Sampaikan alasan pembatalan pesanan dengan jelas agar Admin
                    dapat meninjau permintaan kamu.
                </p>
            </section>

            <!-- NOTICE -->
            <div class="notice">
                <div class="notice-icon">!</div>

                <div>
                    <strong>Perhatikan sebelum mengirim pengajuan</strong>
                    <p>
                        Pengajuan pembatalan akan ditinjau oleh Admin.
                        Pastikan alasan yang kamu tulis sudah benar dan sesuai
                        dengan kondisi pesanan.
                    </p>
                </div>
            </div>

            <!-- ERROR ALERT -->
            @if(session('error'))
                <div class="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- FORM CARD -->
            <section class="form-card">

                <div class="card-header">
                    <h2>Formulir Pembatalan</h2>
                    <p>
                        Periksa informasi pesanan, kemudian isi alasan
                        pembatalan pada kolom yang tersedia.
                    </p>
                </div>

                <div class="card-body">

                    <!-- ORDER INFORMATION -->
                    <div class="section-title">
                        <span>▣</span>
                        Informasi Pesanan
                    </div>

                    <div class="order-info">

                        <div class="info-item">
                            <span class="info-label">Nomor Pesanan</span>
                            <div class="info-value order-number">
                                {{ $order->order_number }}
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Nama Layanan</span>
                            <div class="info-value">
                                {{ $order->service_title }}
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Total Harga</span>
                            <div class="info-value">
                                Rp {{ number_format($order->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Status Pesanan</span>
                            <div class="info-value">
                                <span class="status-value">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </div>
                        </div>

                    </div>

                    <hr class="divider">

                    <!-- CANCELLATION FORM -->
                    <form action="{{ route('customer.cancellations.store', $order->id) }}" method="POST">
                        @csrf

                        <div class="section-title">
                            <span>✎</span>
                            Alasan Pembatalan
                        </div>

                        <div class="form-group">

                            <label for="reason" class="form-label">
                                Jelaskan alasan pembatalan kamu
                                <span class="required">*</span>
                            </label>

                            <p class="form-hint">
                                Tuliskan alasan secara jelas dan sopan agar
                                Admin dapat memahami permintaan kamu.
                            </p>

                            <textarea
                                name="reason"
                                id="reason"
                                class="@error('reason') is-invalid @enderror"
                                placeholder="Contoh: Saya ingin membatalkan pesanan karena terjadi perubahan kebutuhan..."
                            >{{ old('reason') }}</textarea>

                            @error('reason')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="form-actions">

                            <a href="{{ route('customer.orders.show', $order->id) }}"
                               class="btn btn-secondary">
                                ← Kembali
                            </a>

                            <button type="submit" class="btn btn-danger">
                                Kirim Pengajuan
                                <span>→</span>
                            </button>

                        </div>

                    </form>

                </div>
            </section>

        </main>

    </div>

</div>

</body>
</html>
