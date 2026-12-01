<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Layanan - BoostCV</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #090E19;
            --sidebar: #0D1525;
            --panel: #121D30;
            --panel-soft: #16243A;
            --panel-hover: #1A2A43;
            --line: rgba(157, 178, 211, .13);
            --text: #F1F5FC;
            --muted: #A1AEC3;
            --subtle: #74839C;
            --blue: #7898E8;
            --blue-strong: #5278D5;
            --blue-soft: rgba(105, 143, 224, .13);
            --gold: #C9A875;
            --green: #75C5A4;
            --red: #D9828C;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(ellipse at 78% 0%, rgba(54, 83, 139, .15), transparent 34%),
                var(--bg);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }

        .sidebar {
            width: 258px; height: 100vh; position: fixed; inset: 0 auto 0 0;
            background: linear-gradient(180deg, #101A2D 0%, #0C1423 100%);
            border-right: 1px solid var(--line); color: var(--text);
            padding: 27px 19px; display: flex; flex-direction: column;
            overflow-y: auto; z-index: 100;
        }
        .logo {
            font-family: 'Manrope', sans-serif; font-size: 27px; font-weight: 800;
            letter-spacing: -1.5px; padding: 5px 10px 24px;
            border-bottom: 1px solid var(--line); margin-bottom: 27px;
        }
        .logo span { color: var(--blue); }
        .menu-title {
            color: #71819C; font-size: 10px; font-weight: 700;
            letter-spacing: 1.25px; margin: 0 0 11px 11px;
        }
        .menu { margin-bottom: 25px; }
        .menu a {
            display: flex; align-items: center; gap: 13px; color: #B8C4D7;
            padding: 12px 13px; margin-bottom: 5px; border-radius: 9px;
            font-size: 12px; font-weight: 500; transition: .2s;
        }
        .menu a span {
            width: 20px; color: #8FA3C4; font-size: 16px; text-align: center;
        }
        .menu a:hover { background: rgba(111, 145, 214, .09); color: white; }
        .menu a.active {
            background: linear-gradient(100deg, rgba(88, 125, 203, .22), rgba(88, 125, 203, .08));
            color: #F4F7FF; border: 1px solid rgba(120, 152, 232, .2);
        }
        .menu a.active span { color: var(--blue); }
        .sidebar-bottom { margin-top: auto; border-top: 1px solid var(--line); padding-top: 17px; }
        .logout-btn {
            width: 100%; padding: 11px 14px; background: rgba(217, 130, 140, .06);
            border: 1px solid rgba(217, 130, 140, .28); color: #DFA0A7;
            border-radius: 9px; cursor: pointer; font-family: inherit;
            font-size: 12px; font-weight: 600; transition: .2s;
        }
        .logout-btn:hover { background: rgba(217, 130, 140, .15); color: #FFDDE0; }

        .main { margin-left: 258px; padding: 27px 34px 42px; min-height: 100vh; max-width: 1700px; }
        .topbar {
            background: rgba(18, 29, 48, .82); border: 1px solid var(--line);
            border-radius: 13px; padding: 16px 21px; margin-bottom: 31px;
            display: flex; justify-content: space-between; align-items: center; gap: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,.10);
        }
        .topbar h2 { font-family: 'Manrope', sans-serif; font-size: 16px; font-weight: 700; letter-spacing: -.3px; }
        .topbar p { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .profile {
            width: 41px; height: 41px; flex-shrink: 0; border-radius: 13px;
            background: linear-gradient(145deg, #304A78, #1B2B48);
            border: 1px solid rgba(137, 165, 224, .4); color: #E5EDFF;
            display: flex; justify-content: center; align-items: center;
            font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 14px;
        }

        .page-heading { margin-bottom: 24px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; color: var(--blue);
            font-size: 10px; font-weight: 700; letter-spacing: 1.35px;
            text-transform: uppercase; margin-bottom: 10px;
        }
        .eyebrow:before { content: ''; width: 19px; height: 1px; background: var(--blue); }
        .page-heading h1 {
            font-family: 'Manrope', sans-serif; font-size: clamp(25px, 3vw, 34px);
            line-height: 1.2; letter-spacing: -1.1px; color: #F4F7FD; margin-bottom: 9px;
        }
        .page-heading p { max-width: 650px; color: var(--muted); font-size: 12px; line-height: 1.8; }

        .search-box {
            background: linear-gradient(135deg, rgba(23, 37, 60, .96), rgba(17, 28, 46, .96));
            padding: 21px; border: 1px solid rgba(125, 153, 204, .17);
            border-radius: 14px; margin-bottom: 31px;
            box-shadow: 0 15px 35px rgba(0,0,0,.12);
        }
        .search-caption { color: #DCE5F5; font-size: 12px; font-weight: 700; margin-bottom: 13px; }
        .search-form { display: grid; grid-template-columns: minmax(0, 1fr) 220px auto; gap: 11px; }
        .search-form input, .search-form select {
            width: 100%; min-width: 0; padding: 12px 14px;
            border: 1px solid rgba(157, 178, 211, .18); border-radius: 8px;
            font-family: inherit; font-size: 12px; background: #0D1728; color: var(--text); outline: none;
        }
        .search-form input::placeholder { color: #73829A; }
        .search-form select { color: #C6D1E2; }
        .search-form input:focus, .search-form select:focus {
            border-color: rgba(120, 152, 232, .75); box-shadow: 0 0 0 3px rgba(105, 143, 224, .10);
        }
        .btn-search {
            border: 1px solid rgba(143, 170, 231, .35);
            background: linear-gradient(135deg, #6386D9, #496FC2); color: white;
            padding: 12px 21px; border-radius: 8px; cursor: pointer;
            font-family: inherit; font-weight: 700; font-size: 11px; transition: .2s; white-space: nowrap;
        }
        .btn-search:hover { filter: brightness(1.1); transform: translateY(-1px); }
        .search-actions { margin-top: 13px; }
        .btn-reset { color: #9EAFCA; font-size: 11px; font-weight: 600; }
        .btn-reset:hover { color: #D5E1FA; }

        .section-heading {
            display: flex; justify-content: space-between; align-items: center;
            gap: 12px; margin-bottom: 17px;
        }
        .section-heading h3 {
            font-family: 'Manrope', sans-serif; font-size: 17px; font-weight: 800;
            letter-spacing: -.35px; color: #EDF2FC;
        }
        .section-heading span { color: var(--muted); font-size: 11px; }
        .service-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 17px; }
        .service-card {
            background: linear-gradient(180deg, #152238 0%, #111C2E 100%);
            border: 1px solid var(--line); border-radius: 13px; overflow: hidden;
            display: flex; flex-direction: column; min-width: 0; transition: .22s;
        }
        .service-card:hover {
            transform: translateY(-4px); border-color: rgba(120, 152, 232, .38);
            box-shadow: 0 16px 32px rgba(0,0,0,.22);
        }
        .service-image {
            height: 174px; position: relative;
            background: radial-gradient(circle at 75% 20%, rgba(111, 145, 214, .3), transparent 35%),
                        linear-gradient(135deg, #20385E, #14233C);
            display: flex; align-items: center; justify-content: center;
            color: #C5D5F4; font-size: 38px; overflow: hidden;
        }
        .service-image:after {
            content: ''; position: absolute; inset: auto 0 0; height: 55px;
            background: linear-gradient(transparent, rgba(8, 14, 25, .3)); pointer-events: none;
        }
        .service-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
        .service-card:hover .service-image img { transform: scale(1.035); }
        .service-content { padding: 18px; display: flex; flex-direction: column; flex: 1; }
        .category {
            display: inline-flex; width: fit-content; background: rgba(201, 168, 117, .12);
            border: 1px solid rgba(201, 168, 117, .22); color: #D9BC8F;
            padding: 5px 9px; border-radius: 6px; font-size: 9px; font-weight: 700;
            letter-spacing: .25px; margin-bottom: 12px;
        }
        .service-content h4 {
            font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 800;
            color: #F0F4FC; margin-bottom: 8px; line-height: 1.45; letter-spacing: -.25px;
        }
        .service-description {
            color: #9EACC2; font-size: 11px; line-height: 1.75;
            min-height: 58px; margin-bottom: 13px;
        }
        .creator {
            border-top: 1px solid var(--line); padding-top: 12px; margin-bottom: 13px;
            font-size: 10px; color: var(--subtle);
        }
        .creator strong { color: #C7D5ED; font-weight: 700; }
        .service-meta { display: flex; gap: 9px; margin-bottom: 15px; }
        .meta-item {
            flex: 1; background: rgba(8, 15, 27, .45); border: 1px solid var(--line);
            padding: 9px 7px; border-radius: 8px; text-align: center;
        }
        .meta-item span { display: block; color: #8190A8; font-size: 9px; margin-bottom: 5px; }
        .meta-item strong { color: #D4DFF1; font-size: 11px; font-weight: 700; }
        .price-label { color: #8998B0; font-size: 10px; margin-bottom: 3px; }
        .price {
            font-family: 'Manrope', sans-serif; color: #D8C09A; font-size: 20px;
            font-weight: 800; letter-spacing: -.5px; margin-bottom: 14px;
        }
        .btn-detail {
            display: block; margin-top: auto; text-align: center;
            background: rgba(91, 126, 199, .15); border: 1px solid rgba(120, 152, 232, .32);
            color: #C6D7FA; padding: 10px; border-radius: 8px;
            font-size: 11px; font-weight: 700; transition: .2s;
        }
        .btn-detail:hover { background: #5278D5; border-color: #7898E8; color: white; }
        .empty {
            background: #121D30; border: 1px solid var(--line); border-radius: 13px;
            padding: 48px 20px; text-align: center; grid-column: 1 / -1;
        }
        .empty-icon { font-size: 36px; margin-bottom: 13px; color: var(--blue); }
        .empty h3 { font-family: 'Manrope', sans-serif; color: #EAF0FA; font-size: 18px; margin-bottom: 8px; }
        .empty p { font-size: 11px; color: var(--muted); line-height: 1.8; }
        .empty a {
            display: inline-block; margin-top: 18px; background: #5278D5; color: white;
            padding: 10px 17px; border-radius: 8px; font-size: 11px; font-weight: 700;
        }
        .pagination { margin-top: 25px; color: var(--muted); }
        .pagination nav { display: flex; justify-content: center; }
        .pagination a, .pagination span {
            background: #142137 !important; color: #C6D3E8 !important;
            border-color: var(--line) !important;
        }
        .pagination [aria-current="page"] span { background: #5278D5 !important; color: white !important; }
        .alert {
            padding: 12px 15px; border-radius: 9px; margin-bottom: 17px; font-size: 11px;
            border: 1px solid transparent;
        }
        .alert-success { background: rgba(117, 197, 164, .10); color: #9AD9BE; border-color: rgba(117, 197, 164, .2); }
        .alert-danger { background: rgba(217, 130, 140, .10); color: #E6A1A8; border-color: rgba(217, 130, 140, .2); }
        .footer { text-align: center; color: #687790; font-size: 10px; margin-top: 35px; }

        @media (max-width: 1180px) { .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 850px) {
            .sidebar { width: 100%; height: auto; min-height: auto; position: relative; padding: 18px; }
            .logo { margin-bottom: 18px; padding-bottom: 15px; }
            .menu { margin-bottom: 12px; }
            .menu a { display: inline-flex; padding: 10px; font-size: 11px; }
            .menu-title { margin-top: 12px; }
            .sidebar-bottom { margin-top: 10px; }
            .main { margin-left: 0; padding: 20px; }
            .search-form { grid-template-columns: 1fr 1fr; }
            .search-form input { grid-column: 1 / -1; }
        }
        @media (max-width: 580px) {
            .main { padding: 15px; }
            .topbar { padding: 14px; margin-bottom: 24px; }
            .topbar h2 { font-size: 14px; }
            .page-heading h1 { font-size: 25px; }
            .search-form { grid-template-columns: 1fr; }
            .search-form input { grid-column: auto; }
            .service-grid { grid-template-columns: 1fr; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .service-image { height: 190px; }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
@endphp

<aside class="sidebar">
    <div class="logo">Boost<span>CV</span></div>

    <p class="menu-title">MENU UTAMA</p>
    <nav class="menu">
        <a href="{{ route('customer.dashboard') }}">
            <span>⌂</span> Dashboard
        </a>
    </nav>

    <p class="menu-title">LAYANAN CUSTOMER</p>
    <nav class="menu">
        <a href="{{ route('customer.services') }}" class="active">
            <span>▣</span> Cari Layanan
        </a>
        <a href="{{ route('customer.orders') }}">
            <span>▤</span> Pesanan Saya
        </a>
        <a href="{{ route('customer.history') }}">
            <span>◷</span> Riwayat Pesanan
        </a>
    </nav>

    <p class="menu-title">PENGELOLAAN PESANAN</p>
    <nav class="menu">
        <a href="{{ route('customer.cancellations.index') }}">
            <span>×</span> Pembatalan
        </a>
        <a href="{{ route('customer.revisions.index') }}">
            <span>↻</span> Revisi
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">↪ Keluar</button>
        </form>
    </div>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <h2>Cari Layanan</h2>
            <p>Temukan layanan CV yang sesuai dengan kebutuhan kariermu.</p>
        </div>
        <div class="profile">
            {{ strtoupper(substr($user->name ?? 'C', 0, 1)) }}
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <section class="page-heading">
        <h1>Bangun CV yang Lebih Meyakinkan.</h1>
    </section>

    <section class="search-box">
        <div class="search-caption">Temukan layanan yang kamu butuhkan</div>
        <form action="{{ route('customer.services') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Cari judul, deskripsi, atau nama Creator..."
                value="{{ request('search') }}"
            >

            <select name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-search">Cari Layanan</button>
        </form>

        @if(request('search') || request('category'))
            <div class="search-actions">
                <a href="{{ route('customer.services') }}" class="btn-reset">× Hapus pencarian dan filter</a>
            </div>
        @endif
    </section>

    <section>
        <div class="section-heading">
            <h3>Jelajahi Layanan</h3>
            <span>{{ $services->total() }} layanan tersedia</span>
        </div>

        <div class="service-grid">
            @forelse($services as $service)
                <article class="service-card">
                    <div class="service-image">
                        @if($service->thumbnail)
                            <img
                                src="{{ asset('storage/' . $service->thumbnail) }}"
                                alt="Thumbnail {{ $service->title }}"
                                loading="lazy"
                            >
                        @else
                            ✦
                        @endif
                    </div>

                    <div class="service-content">
                        <span class="category">
                            {{ optional($service->category)->name ?? 'Umum' }}
                        </span>

                        <h4>{{ $service->title }}</h4>

                        <p class="service-description">
                            {{ \Illuminate\Support\Str::limit($service->description, 110) }}
                        </p>

                        <div class="creator">
                            Creator:
                            <strong>
                                {{ optional($service->creator)->display_name
                                    ?: optional(optional($service->creator)->user)->name
                                    ?: 'Creator BoostCV' }}
                            </strong>
                        </div>

                        <div class="service-meta">
                            <div class="meta-item">
                                <span>Estimasi</span>
                                <strong>{{ $service->estimated_days }} Hari</strong>
                            </div>
                            <div class="meta-item">
                                <span>Batas Revisi</span>
                                <strong>{{ $service->revision_limit }} Kali</strong>
                            </div>
                        </div>

                        <div class="price-label">Harga layanan</div>
                        <div class="price">Rp {{ number_format($service->price, 0, ',', '.') }}</div>

                        <a href="{{ route('customer.services.show', $service->id) }}" class="btn-detail">
                            Lihat Detail Layanan →
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty">
                    <div class="empty-icon">✧</div>
                    <h3>Layanan Belum Tersedia</h3>
                    <p>
                        Belum ada layanan yang sesuai dengan pencarianmu.
                        Coba gunakan kata kunci atau kategori yang berbeda.
                    </p>
                    @if(request('search') || request('category'))
                        <a href="{{ route('customer.services') }}">Lihat Semua Layanan</a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $services->links() }}
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} BoostCV. Hak cipta dilindungi.
    </footer>
</main>

</body>
</html>
