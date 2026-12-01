
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran Pesanan | BoostCV</title>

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

        /* MAIN */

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

        /* HEADING */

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

        /* ALERT */

        .alert {
            padding: 14px 17px;
            margin-bottom: 20px;
            border: 1px solid rgba(215, 125, 134, .22);
            border-radius: 9px;
            background: rgba(215, 125, 134, .09);
            color: #E59AA1;
            font-size: 12px;
            line-height: 1.7;
        }

        /* LAYOUT */

        .payment-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(270px, .85fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--panel);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .12);
        }

        .card-header {
            padding: 22px 24px;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            color: var(--text);
            font-size: 14px;
            font-weight: 800;
        }

        .card-description {
            margin-top: 6px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .card-body {
            padding: 24px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #DCE5F3;
            font-size: 11px;
            font-weight: 700;
        }

        .required {
            color: #E59AA1;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            border: 1px solid rgba(151, 171, 207, .18);
            border-radius: 8px;
            outline: none;
            background: #0E192B;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: rgba(120, 152, 232, .65);
            box-shadow: 0 0 0 3px rgba(120, 152, 232, .08);
        }

        .form-control::placeholder {
            color: #63718A;
        }

        select.form-control {
            cursor: pointer;
        }

        select.form-control option {
            background: #121D30;
            color: var(--text);
        }

        input[type="file"].form-control {
            padding: 9px;
            color: #AAB8CE;
        }

        input[type="file"]::file-selector-button {
            padding: 8px 11px;
            margin-right: 10px;
            border: 0;
            border-radius: 6px;
            background: #263958;
            color: #DCE5F3;
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-hint {
            margin-top: 8px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .field-error {
            margin-top: 7px;
            color: #E59AA1;
            font-size: 10px;
        }

        .is-invalid {
            border-color: rgba(215, 125, 134, .65);
        }

        /* METHOD OPTIONS */

        .method-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .method-option {
            position: relative;
        }

        .method-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .method-option label {
            min-height: 72px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid rgba(151, 171, 207, .17);
            border-radius: 9px;
            background: #0E192B;
            cursor: pointer;
            transition: .2s;
        }

        .method-option input:checked + label {
            border-color: rgba(120, 152, 232, .65);
            background: rgba(120, 152, 232, .10);
        }

        .method-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 9px;
            background: #263958;
            color: #B7C8F4;
            font-size: 15px;
        }

        .method-name {
            color: #E4EAF5;
            font-size: 11px;
            font-weight: 800;
        }

        .method-desc {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        /* BUTTONS */

        .form-actions {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-top: 25px;
            padding-top: 21px;
            border-top: 1px solid var(--border);
        }

        .btn {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7898E8, #5278D5);
            color: white;
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }

        .btn-secondary {
            border-color: var(--border);
            background: transparent;
            color: #AAB8CE;
        }

        .btn-secondary:hover {
            background: rgba(151, 171, 207, .07);
            color: white;
        }

        /* ORDER SUMMARY */

        .summary-card {
            position: sticky;
            top: 22px;
        }

        .summary-body {
            padding: 22px;
        }

        .summary-number {
            padding: 15px;
            margin-bottom: 19px;
            border: 1px solid rgba(120, 152, 232, .15);
            border-radius: 9px;
            background: rgba(120, 152, 232, .07);
        }

        .summary-label {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .summary-order-number {
            color: #A9BDF2;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .summary-service {
            margin-bottom: 19px;
        }

        .summary-service-name {
            color: #E4EAF5;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.7;
        }

        .summary-divider {
            height: 1px;
            margin: 18px 0;
            border: 0;
            background: var(--border);
        }

        .summary-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .summary-total span:first-child {
            color: #AAB8CE;
            font-size: 11px;
            font-weight: 700;
        }

        .summary-price {
            color: #83D0B1;
            font-size: 20px;
            font-weight: 800;
            text-align: right;
        }

        .secure-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px;
            margin-top: 20px;
            border: 1px solid rgba(101, 185, 154, .15);
            border-radius: 8px;
            background: rgba(101, 185, 154, .06);
        }

        .secure-icon {
            color: #83D0B1;
            font-size: 14px;
        }

        .secure-note p {
            color: #9CB9B0;
            font-size: 10px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .sidebar {
                width: 215px;
            }

            .topbar {
                padding: 0 25px;
            }

            .content {
                padding: 30px 25px 45px;
            }

            .payment-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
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

            .method-options {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn {
                width: 100%;
            }

            .summary-body {
                padding: 19px;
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

            <a href="{{ route('customer.orders') }}" class="nav-link active">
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
                Customer Area <strong>/ Pembayaran</strong>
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
                <span>Pembayaran</span>
            </div>

            <!-- PAGE HEADING -->
            <section class="page-heading">
                <div class="eyebrow">Selesaikan Pesanan</div>

                <h1>Form Pembayaran</h1>

                <p class="subtitle">
                    Lengkapi informasi pembayaran dan unggah bukti transfer
                    agar pesanan kamu dapat segera diverifikasi oleh Admin.
                </p>
            </section>

            @if(session('error'))
                <div class="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert">
                    <strong>Periksa kembali data pembayaran kamu.</strong>
                    <ul style="margin: 8px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="payment-layout">

                <!-- PAYMENT FORM -->
                <section class="card">

                    <div class="card-header">
                        <div class="card-title">Informasi Pembayaran</div>
                        <p class="card-description">
                            Isi metode pembayaran dan lampirkan bukti transfer yang valid.
                        </p>
                    </div>

                    <div class="card-body">

                        <form
                            action="{{ route('customer.payments.store', $order->id) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <!-- PAYMENT METHOD -->
                            <div class="form-group">

                                <label class="form-label">
                                    Metode Pembayaran <span class="required">*</span>
                                </label>

                                <div class="method-options">

                                    <div class="method-option">
                                        <input
                                            type="radio"
                                            name="method"
                                            id="bank_transfer"
                                            value="bank_transfer"
                                            {{ old('method', optional($order->payment)->method) == 'bank_transfer' ? 'checked' : '' }}
                                            required
                                        >

                                        <label for="bank_transfer">
                                            <div class="method-icon">▤</div>

                                            <div>
                                                <div class="method-name">Transfer Bank</div>
                                                <div class="method-desc">Pembayaran melalui bank</div>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="method-option">
                                        <input
                                            type="radio"
                                            name="method"
                                            id="e_wallet"
                                            value="e_wallet"
                                            {{ old('method', optional($order->payment)->method) == 'e_wallet' ? 'checked' : '' }}
                                        >

                                        <label for="e_wallet">
                                            <div class="method-icon">◈</div>

                                            <div>
                                                <div class="method-name">E-Wallet</div>
                                                <div class="method-desc">Pembayaran dompet digital</div>
                                            </div>
                                        </label>
                                    </div>

                                </div>

                                @error('method')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                            </div>

                            <!-- PROVIDER -->
                            <div class="form-group">

                                <label for="provider" class="form-label">
                                    Nama Bank / E-Wallet
                                </label>

                                <input
                                    type="text"
                                    name="provider"
                                    id="provider"
                                    class="form-control {{ $errors->has('provider') ? 'is-invalid' : '' }}"
                                    placeholder="Contoh: BCA, BRI, DANA, OVO"
                                    value="{{ old('provider', optional($order->payment)->provider) }}"
                                    maxlength="255"
                                >

                                <p class="form-hint">
                                    Isi nama bank atau penyedia e-wallet yang kamu gunakan.
                                </p>

                                @error('provider')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                            </div>

                            <!-- ACCOUNT NAME -->
                            <div class="form-group">

                                <label for="account_name" class="form-label">
                                    Nama Pemilik Rekening
                                </label>

                                <input
                                    type="text"
                                    name="account_name"
                                    id="account_name"
                                    class="form-control {{ $errors->has('account_name') ? 'is-invalid' : '' }}"
                                    placeholder="Masukkan nama pemilik rekening"
                                    value="{{ old('account_name', optional($order->payment)->account_name) }}"
                                    maxlength="255"
                                >

                                <p class="form-hint">
                                    Masukkan nama yang tertera pada rekening atau akun pembayaran.
                                </p>

                                @error('account_name')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                            </div>

                            <!-- PROOF FILE -->
                            <div class="form-group">

                                <label for="proof_file" class="form-label">
                                    Bukti Pembayaran <span class="required">*</span>
                                </label>

                                <input
                                    type="file"
                                    name="proof_file"
                                    id="proof_file"
                                    class="form-control {{ $errors->has('proof_file') ? 'is-invalid' : '' }}"
                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                    required
                                >

                                <p class="form-hint">
                                    Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                                </p>

                                @error('proof_file')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                            </div>

                            <!-- ACTIONS -->
                            <div class="form-actions">

                                <button type="submit" class="btn btn-primary">
                                    Kirim Bukti Pembayaran →
                                </button>

                                <a
                                    href="{{ route('customer.orders.show', $order->id) }}"
                                    class="btn btn-secondary"
                                >
                                    Kembali
                                </a>

                            </div>

                        </form>

                    </div>

                </section>

                <!-- ORDER SUMMARY -->
                <aside class="card summary-card">

                    <div class="card-header">
                        <div class="card-title">Ringkasan Pesanan</div>
                        <p class="card-description">
                            Periksa kembali pesanan yang akan dibayar.
                        </p>
                    </div>

                    <div class="summary-body">

                        <div class="summary-number">
                            <div class="summary-label">Nomor Pesanan</div>

                            <div class="summary-order-number">
                                {{ $order->order_number ?? '-' }}
                            </div>
                        </div>

                        <div class="summary-service">
                            <div class="summary-label">Layanan</div>

                            <div class="summary-service-name">
                                {{ $order->service_title ?? (optional($order->service)->title ?? '-') }}
                            </div>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-total">
                            <span>Total Pembayaran</span>

                            <div class="summary-price">
                                Rp {{ number_format($order->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="secure-note">
                            <div class="secure-icon">✓</div>

                            <p>
                                Bukti pembayaran akan dikirim kepada Admin
                                untuk diperiksa. Status pembayaran akan
                                diperbarui setelah proses verifikasi.
                            </p>
                        </div>

                    </div>

                </aside>

            </div>

        </main>

    </div>

</div>

</body>
</html>
