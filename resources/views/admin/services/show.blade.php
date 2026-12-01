<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Layanan - BoostCV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F7F8FC;
            color: #1C2434;
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #223A66;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 38px;
            padding-left: 12px;
        }

        .menu-title {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255,255,255,.55);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 12px 12px;
        }

        .nav-link {
            color: rgba(255,255,255,.78);
            padding: 11px 12px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: rgba(255,255,255,.13);
            color: white;
            font-weight: 600;
        }

        .nav-link i {
            font-size: 16px;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 600;
            margin: 0;
        }

        .back-btn {
            color: #223A66;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-btn:hover {
            color: #C98A2C;
        }

        .section-card {
            background: white;
            border: 1px solid #ECE9E2;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .section-title {
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .info-label {
            color: #8A91A1;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            color: #1C2434;
            margin-bottom: 18px;
        }

        .description {
            font-size: 14px;
            line-height: 1.8;
            color: #555E70;
            white-space: pre-line;
        }

        .price {
            font-size: 20px;
            font-weight: 700;
            color: #C98A2C;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pending {
            background: #FFF4D8;
            color: #9A6A00;
        }

        .status-approved {
            background: #E3F5EA;
            color: #287A48;
        }

        .status-rejected {
            background: #FCE4E4;
            color: #A93636;
        }

        .creator-box {
            background: #F7F8FC;
            border-radius: 12px;
            padding: 18px;
        }

        .action-box {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-approve {
            background: #287A48;
            border: none;
            color: white;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-approve:hover {
            background: #21653B;
            color: white;
        }

        .btn-reject {
            background: #A93636;
            border: none;
            color: white;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-reject:hover {
            background: #8D2D2D;
            color: white;
        }

        .btn-back {
            background: #EEF1F6;
            color: #223A66;
            border: none;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #E2E6EE;
            color: #223A66;
        }

        .review-box {
            background: #F7F8FC;
            border-radius: 10px;
            padding: 15px;
        }

        .review-note {
            font-size: 14px;
            color: #555E70;
            line-height: 1.7;
            white-space: pre-line;
        }

        textarea {
            resize: vertical;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">BoostCV</div>

    <div class="menu-title">Menu Utama</div>

    <a href="{{ route('admin') }}" class="nav-link">
        <i class="bi bi-grid-1x2-fill"></i>
        Dashboard
    </a>

    <a href="{{ route('admin.orders.index') }}" class="nav-link">
        <i class="bi bi-cart3"></i>
        Kelola Pesanan
    </a>

    <a href="{{ route('admin.payments.index') }}" class="nav-link">
        <i class="bi bi-credit-card"></i>
        Kelola Pembayaran
    </a>

    <a href="{{ route('admin.users.index') }}" class="nav-link">
        <i class="bi bi-people"></i>
        Kelola Pengguna
    </a>

    <a href="{{ route('admin.services.index') }}" class="nav-link active">
        <i class="bi bi-briefcase"></i>
        Kelola Layanan
    </a>

    <a href="{{ route('admin.categories.index') }}" class="nav-link">
        <i class="bi bi-tags"></i>
        Kelola Kategori
    </a>

    <a href="{{ route('admin.cancellations.index') }}" class="nav-link">
        <i class="bi bi-arrow-counterclockwise"></i>
        Pembatalan
    </a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>
    </div>
</div>

<div class="main-content">

    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Layanan</h1>
        </div>

        <a href="{{ route('admin.services.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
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

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="section-card">
        <div class="section-title">Informasi Layanan</div>

        <div class="row">
            <div class="col-md-8">

                <div class="info-label">Nama Layanan</div>
                <div class="info-value">
                    {{ $service->title }}
                </div>

                <div class="info-label">Deskripsi</div>
                <div class="description mb-4">
                    {{ $service->description }}
                </div>

                <div class="info-label">Harga</div>
                <div class="price">
                    Rp {{ number_format($service->price, 0, ',', '.') }}
                </div>

            </div>

            <div class="col-md-4">

                <div class="info-label">Kategori</div>
                <div class="info-value">
                    {{ $service->category->name ?? '-' }}
                </div>

                <div class="info-label">Status</div>
                <div class="info-value">
                    @if($service->status == 'pending')
                        <span class="badge-status status-pending">
                            Menunggu Persetujuan
                        </span>
                    @elseif($service->status == 'approved')
                        <span class="badge-status status-approved">
                            Disetujui
                        </span>
                    @elseif($service->status == 'rejected')
                        <span class="badge-status status-rejected">
                            Ditolak
                        </span>
                    @endif
                </div>

                <div class="info-label">Tanggal Dibuat</div>
                <div class="info-value">
                    {{ $service->created_at ? $service->created_at->format('d M Y H:i') : '-' }}
                </div>

            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-title">Informasi Creator</div>

        <div class="creator-box">

            <div class="row">

                <div class="col-md-6">
                    <div class="info-label">Nama Creator</div>
                    <div class="info-value">
                        {{ $service->creator->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">Email Creator</div>
                    <div class="info-value">
                        {{ $service->creator->user->email ?? '-' }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    @if($service->status == 'pending')

        <div class="section-card">
            <div class="section-title">Tindakan Admin</div>

            <div class="action-box">

                <form action="{{ route('admin.services.approve', $service->id) }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-approve">
                        <i class="bi bi-check-circle me-1"></i>
                        Setujui Layanan
                    </button>
                </form>

                <button type="button"
                        class="btn btn-reject"
                        data-bs-toggle="modal"
                        data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle me-1"></i>
                    Tolak Layanan
                </button>

            </div>
        </div>

    @endif

    @if($service->status == 'rejected')

        <div class="section-card">
            <div class="section-title">Alasan Penolakan</div>

            <div class="review-box">
                <div class="review-note">
                    {{ $service->admin_note ?? 'Tidak ada catatan penolakan.' }}
                </div>
            </div>
        </div>

    @endif

    @if($service->status == 'approved' && $service->reviewed_at)

        <div class="section-card">
            <div class="section-title">Informasi Persetujuan</div>

            <div class="review-box">

                <div class="row">

                    <div class="col-md-6">
                        <div class="info-label">Direview Oleh</div>
                        <div class="info-value mb-0">
                            {{ $service->reviewer->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Tanggal Review</div>
                        <div class="info-value mb-0">
                            {{ $service->reviewed_at->format('d M Y H:i') }}
                        </div>
                    </div>

                </div>

            </div>
        </div>

    @endif

</div>

@if($service->status == 'pending')

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 15px;">

            <div class="modal-header">
                <h5 class="modal-title" style="font-family: 'Fraunces', serif;">
                    Tolak Layanan
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.services.reject', $service->id) }}" method="POST">
                @csrf

                <div class="modal-body">

                    <label class="form-label fw-semibold">
                        Alasan Penolakan
                    </label>

                    <textarea
                        name="admin_note"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan alasan penolakan layanan..."
                        required></textarea>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-back"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-reject">
                        Tolak Layanan
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>

@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>