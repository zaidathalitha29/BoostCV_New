
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Layanan - BoostCV</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --sidebar: #0D1525;
            --panel: #121D30;
            --panel-soft: #16243A;
            --line: rgba(157, 178, 211, .13);
            --text: #F1F5FC;
            --muted: #A1AEC3;
            --subtle: #74839C;
            --blue: #7898E8;
            --blue-strong: #5278D5;
            --gold: #C9A875;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(
                    ellipse at 78% 0%,
                    rgba(54, 83, 139, .15),
                    transparent 34%
                ),
                var(--bg);
            color: var(--text);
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
            background: linear-gradient(
                180deg,
                #101A2D 0%,
                #0C1423 100%
            );
            border-right: 1px solid var(--line);
            color: var(--text);
            padding: 27px 19px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            font-family: 'Manrope', sans-serif;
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
            font-weight: 500;
            transition: .2s;
        }

        .menu a span {
            width: 20px;
            color: #8FA3C4;
            font-size: 16px;
            text-align: center;
        }

        .menu a:hover {
            background: rgba(111, 145, 214, .09);
            color: white;
        }

        .menu a.active {
            background: linear-gradient(
                100deg,
                rgba(88, 125, 203, .22),
                rgba(88, 125, 203, .08)
            );
            color: #F4F7FF;
            border: 1px solid rgba(120, 152, 232, .2);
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
            background: rgba(217, 130, 140, .06);
            border: 1px solid rgba(217, 130, 140, .28);
            color: #DFA0A7;
            border-radius: 9px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(217, 130, 140, .15);
            color: #FFDDE0;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 258px;
            padding: 27px 34px 42px;
            min-height: 100vh;
            max-width: 1700px;
        }

        .topbar {
            background: rgba(18, 29, 48, .82);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 16px 21px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .10);
        }

        .topbar h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .topbar p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        .profile {
            width: 41px;
            height: 41px;
            flex-shrink: 0;
            border-radius: 13px;
            background: linear-gradient(145deg, #304A78, #1B2B48);
            border: 1px solid rgba(137, 165, 224, .4);
            color: #E5EDFF;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 14px;
        }

        /* BREADCRUMB */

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
            color: #5E6E88;
        }

        /* DETAIL LAYOUT */

        .detail-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.65fr)
                minmax(290px, .9fr);
            gap: 20px;
            align-items: start;
        }

        .card {
            background: linear-gradient(
                180deg,
                #152238 0%,
                #111C2E 100%
            );
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 18px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .10);
        }

        /* SERVICE IMAGE */

        .service-banner {
            height: 255px;
            position: relative;
            background:
                radial-gradient(
                    circle at 75% 20%,
                    rgba(111, 145, 214, .3),
                    transparent 35%
                ),
                linear-gradient(135deg, #20385E, #14233C);
            border: 1px solid rgba(157, 178, 211, .12);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #C5D5F4;
            font-size: 52px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .service-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* SERVICE INFORMATION */

        .category {
            display: inline-flex;
            background: rgba(201, 168, 117, .12);
            border: 1px solid rgba(201, 168, 117, .22);
            color: #D9BC8F;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .25px;
            margin-bottom: 13px;
        }

        .service-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.8px;
            color: #F0F4FC;
            margin-bottom: 13px;
            line-height: 1.4;
        }

        .description {
            font-size: 12px;
            color: #A8B5C9;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* CREATOR */

        .card h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.3px;
            color: #EDF2FC;
            margin-bottom: 18px;
        }

        .creator-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 15px;
        }

        .creator-avatar {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            border-radius: 15px;
            background: linear-gradient(145deg, #304A78, #1B2B48);
            border: 1px solid rgba(137, 165, 224, .32);
            color: #D8E4FA;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            overflow: hidden;
        }

        .creator-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .creator-name {
            font-weight: 700;
            font-size: 13px;
            color: #DCE6F7;
            margin-bottom: 5px;
        }

        .creator-profession {
            color: #91A0B8;
            font-size: 10px;
        }

        .creator-description {
            color: #A1AEC3;
            font-size: 11px;
            line-height: 1.85;
            white-space: pre-line;
        }

        /* PRICE AND SERVICE DETAILS */

        .price-label {
            color: #9BAAC0;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .price {
            font-family: 'Manrope', sans-serif;
            color: #D8C09A;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 19px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid var(--line);
            font-size: 11px;
        }

        .info-row:last-of-type {
            border-bottom: none;
        }

        .info-row span:first-child {
            color: #94A2B8;
        }

        .info-row strong {
            color: #D7E1F1;
            text-align: right;
            font-weight: 700;
        }

        /* NOTICE */

        .notice {
            background: rgba(105, 143, 224, .08);
            border: 1px solid rgba(120, 152, 232, .17);
            border-radius: 9px;
            padding: 13px;
            margin-top: 18px;
            font-size: 10px;
            color: #AFC0DC;
            line-height: 1.8;
        }

        /* BACK BUTTON */

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(91, 126, 199, .15);
            border: 1px solid rgba(120, 152, 232, .32);
            color: #C6D7FA;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 18px;
            transition: .2s;
        }

        .btn-back:hover {
            background: var(--blue-strong);
            border-color: var(--blue);
            color: white;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #687790;
            font-size: 10px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .detail-grid {
                grid-template-columns: 1fr;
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

        @media (max-width: 580px) {
            .main {
                padding: 15px;
            }

            .topbar {
                padding: 14px;
            }

            .card {
                padding: 17px;
            }

            .service-banner {
                height: 195px;
            }

            .service-title {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $creator = $service->creator;

    $creatorName = optional($creator)->display_name
        ?: optional(optional($creator)->user)->name
        ?: 'Creator BoostCV';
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
        <a href="{{ route('customer.services') }}" class="active">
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

            <button type="submit" class="logout-btn">
                ↪ Keluar
            </button>
        </form>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Detail Layanan</h2>
            <p>Pelajari informasi layanan sebelum menentukan pilihan.</p>
        </div>

        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('customer.services') }}">Cari Layanan</a>
        <span>/</span>
        Detail Layanan
    </div>

    <div class="detail-grid">

        <div>

            <section class="card">

                <div class="service-banner">

                    @if($service->thumbnail)
                        <img
                            src="{{ asset('storage/' . $service->thumbnail) }}"
                            alt="Thumbnail {{ $service->title }}"
                        >
                    @else
                        ✦
                    @endif

                </div>

                <span class="category">
                    {{ optional($service->category)->name ?? 'Umum' }}
                </span>

                <h1 class="service-title">
                    {{ $service->title }}
                </h1>

                <p class="description">
                    {{ $service->description ?: 'Belum ada deskripsi layanan.' }}
                </p>

            </section>

            <section class="card">

                <h3>Profil Creator</h3>

                <div class="creator-header">

                    <div class="creator-avatar">

                        @if($creator && $creator->photo)
                            <img
                                src="{{ asset('storage/' . $creator->photo) }}"
                                alt="Foto {{ $creatorName }}"
                            >
                        @else
                            {{ strtoupper(substr($creatorName, 0, 1)) }}
                        @endif

                    </div>

                    <div>
                        <div class="creator-name">
                            {{ $creatorName }}
                        </div>

                        <div class="creator-profession">
                            {{ optional($creator)->profession ?? 'Creator BoostCV' }}
                        </div>
                    </div>

                </div>

                <p class="creator-description">
                    {{ optional($creator)->bio ?? 'Creator ini belum menambahkan deskripsi profil.' }}
                </p>

            </section>

        </div>

        <div>

            <section class="card">

                <p class="price-label">Harga layanan</p>

                <div class="price">
                    Rp {{ number_format($service->price, 0, ',', '.') }}
                </div>

                <div class="info-row">
                    <span>Kategori</span>

                    <strong>
                        {{ optional($service->category)->name ?? 'Umum' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>Estimasi pengerjaan</span>

                    <strong>
                        {{ $service->estimated_days }} Hari
                    </strong>
                </div>

                <div class="info-row">
                    <span>Batas revisi</span>

                    <strong>
                        {{ $service->revision_limit }} Kali
                    </strong>
                </div>

                <div class="info-row">
                    <span>Penyedia layanan</span>

                    <strong>
                        {{ $creatorName }}
                    </strong>
                </div>

                <div class="notice">
                    Pastikan kamu sudah membaca deskripsi, harga, estimasi
                    pengerjaan, dan batas revisi sebelum melanjutkan pemesanan.
                </div>

                <a
                    href="{{ route('customer.services') }}"
                    class="btn-back"
                >
                    ← Kembali ke Daftar Layanan
                </a>
            </section>
        </div>
    </div>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>
</main>
</body>
</html>
