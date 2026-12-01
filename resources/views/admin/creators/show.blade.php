<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Creator - BoostCV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F7F8FC;
            color: #1C2434;
        }

        .sidebar {
            min-height: 100vh;
            background: #223A66;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 35px;
        }

        .menu-title {
            color: rgba(255, 255, 255, 0.55);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 20px 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .main-content {
            padding: 35px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #6B7280;
            font-size: 14px;
        }

        .section-card {
            background: #fff;
            border: 1px solid #ECE9E2;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #F0F1F5;
        }

        .profile-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #EEF1F7;
            color: #223A66;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        .creator-name {
            font-family: 'Fraunces', serif;
            font-size: 26px;
            font-weight: 600;
        }

        .creator-email {
            color: #6B7280;
            font-size: 14px;
        }

        .info-label {
            color: #6B7280;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #1C2434;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .social-link {
            text-decoration: none;
            color: #223A66;
            font-size: 14px;
        }

        .social-link:hover {
            color: #C98A2C;
        }

        .btn-back {
            color: #223A66;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-back:hover {
            color: #C98A2C;
        }

        .item-card {
            border: 1px solid #ECE9E2;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
        }

        .item-title {
            font-weight: 600;
            color: #1C2434;
        }

        .item-meta {
            color: #6B7280;
            font-size: 12px;
        }

        .empty-state {
            color: #6B7280;
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 px-0">
            <div class="sidebar">

                <div class="brand">
                    BoostCV
                </div>

                <div class="menu-title">Menu Utama</div>

                <a href="{{ route('admin') }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.orders.index') }}">
                    <i class="bi bi-receipt"></i>
                    Kelola Pesanan
                </a>

                <a href="{{ route('admin.payments.index') }}">
                    <i class="bi bi-credit-card"></i>
                    Kelola Pembayaran
                </a>

                <a href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people"></i>
                    Kelola Pengguna
                </a>

                <a href="{{ route('admin.creators.index') }}" class="active">
                    <i class="bi bi-person-badge"></i>
                    Kelola Creator
                </a>

                <a href="{{ route('admin.services.index') }}">
                    <i class="bi bi-briefcase"></i>
                    Kelola Layanan
                </a>

                <a href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags"></i>
                    Kelola Kategori
                </a>

                <a href="{{ route('admin.cancellations.index') }}">
                    <i class="bi bi-x-circle"></i>
                    Pembatalan
                </a>

                <div class="menu-title">Akun</div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-100 border-0 text-start"
                            style="background: transparent; color: rgba(255,255,255,.8); padding: 11px 12px; border-radius: 8px; font-size: 14px;">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>

        <div class="col-md-9 col-lg-10">
            <div class="main-content">

                <div class="mb-4">
                    <a href="{{ route('admin.creators.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Creator
                    </a>

                    <div class="page-title mt-3">
                        Detail Creator
                    </div>

                    <div class="page-subtitle">
                        Informasi lengkap Creator yang terdaftar di BoostCV.
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="section-card">

                    <div class="row align-items-center">

                        <div class="col-md-3 text-center mb-3 mb-md-0">

                            @if($creator->photo)
                                <img
                                    src="{{ asset('storage/' . $creator->photo) }}"
                                    alt="Foto Creator"
                                    class="profile-photo"
                                >
                            @else
                                <div class="profile-placeholder mx-auto">
                                    <i class="bi bi-person"></i>
                                </div>
                            @endif

                        </div>

                        <div class="col-md-9">

                            <div class="creator-name">
                                {{ $creator->display_name ?: ($creator->user->name ?? '-') }}
                            </div>

                            <div class="creator-email mb-3">
                                {{ $creator->user->email ?? '-' }}
                            </div>

                            @if($creator->profession)
                                <span class="badge bg-light text-dark border">
                                    {{ $creator->profession }}
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

                <div class="section-card">

                    <h5 class="mb-4">
                        Informasi Creator
                    </h5>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="info-label">
                                Nama Tampilan
                            </div>

                            <div class="info-value">
                                {{ $creator->display_name ?: '-' }}
                            </div>

                            <div class="info-label">
                                Profesi
                            </div>

                            <div class="info-value">
                                {{ $creator->profession ?: '-' }}
                            </div>

                            <div class="info-label">
                                Lokasi
                            </div>

                            <div class="info-value">
                                {{ $creator->location ?: '-' }}
                            </div>

                            <div class="info-label">
                                Nomor Telepon
                            </div>

                            <div class="info-value">
                                {{ $creator->phone ?: '-' }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-label">
                                Email
                            </div>

                            <div class="info-value">
                                {{ $creator->user->email ?? '-' }}
                            </div>

                            <div class="info-label">
                                Website
                            </div>

                            <div class="info-value">
                                @if($creator->website)
                                    <a href="{{ $creator->website }}"
                                       target="_blank"
                                       class="social-link">
                                        {{ $creator->website }}
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                            <div class="info-label">
                                Instagram
                            </div>

                            <div class="info-value">
                                @if($creator->instagram)
                                    <a href="{{ $creator->instagram }}"
                                       target="_blank"
                                       class="social-link">
                                        {{ $creator->instagram }}
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                            <div class="info-label">
                                LinkedIn
                            </div>

                            <div class="info-value">
                                @if($creator->linkedin)
                                    <a href="{{ $creator->linkedin }}"
                                       target="_blank"
                                       class="social-link">
                                        {{ $creator->linkedin }}
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                        </div>

                    </div>

                    <div class="mt-2">

                        <div class="info-label">
                            Bio
                        </div>

                        <div class="info-value">
                            {{ $creator->bio ?: '-' }}
                        </div>

                    </div>

                </div>

                <div class="section-card">

                    <h5 class="mb-4">
                        Layanan Creator
                    </h5>

                    @forelse($creator->services as $service)

                        <div class="item-card">

                            <div class="item-title">
                                {{ $service->title ?? $service->name ?? 'Layanan' }}
                            </div>

                            @if(isset($service->description))
                                <div class="item-meta mt-1">
                                    {{ $service->description }}
                                </div>
                            @endif

                        </div>

                    @empty

                        <div class="empty-state">
                            Belum ada layanan dari Creator ini.
                        </div>

                    @endforelse

                </div>

                <div class="section-card">

                    <h5 class="mb-4">
                        Portfolio Creator
                    </h5>

                    @forelse($creator->portofolios as $portfolio)

                        <div class="item-card">

                            <div class="item-title">
                                {{ $portfolio->title ?? 'Portfolio' }}
                            </div>

                            @if(isset($portfolio->description))
                                <div class="item-meta mt-1">
                                    {{ $portfolio->description }}
                                </div>
                            @endif

                        </div>

                    @empty

                        <div class="empty-state">
                            Belum ada portfolio dari Creator ini.
                        </div>

                    @endforelse

                </div>

                <div class="section-card">

                    <h5 class="mb-4">
                        Riwayat Pesanan
                    </h5>

                    @forelse($creator->orders as $order)

                        <div class="item-card">

                            <div class="item-title">
                                {{ $order->order_number ?? 'Pesanan #' . $order->id }}
                            </div>

                            <div class="item-meta mt-1">
                                Status:
                                {{ $order->status ?? '-' }}
                            </div>

                        </div>

                    @empty

                        <div class="empty-state">
                            Belum ada riwayat pesanan dari Creator ini.
                        </div>

                    @endforelse

                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>