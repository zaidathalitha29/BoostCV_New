<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Review - BoostCV</title>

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
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #E3E5EA;
            padding: 10px 12px;
        }

        .btn-gold {
            background: #C98A2C;
            border-color: #C98A2C;
            color: #fff;
        }

        .btn-gold:hover {
            background: #B57920;
            border-color: #B57920;
            color: #fff;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            color: #6B7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #ECE9E2;
        }

        .table tbody td {
            vertical-align: middle;
            font-size: 14px;
            border-color: #F0F0F0;
        }

        .review-text {
            max-width: 300px;
            color: #4B5563;
        }

        .rating {
            color: #C98A2C;
            white-space: nowrap;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #6B7280;
        }

        .pagination {
            margin-bottom: 0;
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

                <a href="{{ route('admin.creators.index') }}">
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

                <a href="{{ route('admin.reviews.index') }}" class="active">
                    <i class="bi bi-star"></i>
                    Kelola Review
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

                    <div class="page-title">
                        Kelola Review
                    </div>

                    <div class="page-subtitle">
                        Lihat ulasan pelanggan terhadap layanan Creator.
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

                <div class="section-card mb-4">

                    <form action="{{ route('admin.reviews.index') }}" method="GET">

                        <div class="row g-3 align-items-end">

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Cari Review
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari pelanggan, layanan, atau Creator..."
                                    value="{{ request('search') }}"
                                >

                            </div>

                            <div class="col-md-3">

                                <label class="form-label fw-semibold">
                                    Rating
                                </label>

                                <select name="rating" class="form-select">

                                    <option value="">
                                        Semua Rating
                                    </option>

                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}"
                                            {{ request('rating') == $i ? 'selected' : '' }}>
                                            {{ $i }} Bintang
                                        </option>
                                    @endfor

                                </select>

                            </div>

                            <div class="col-md-3 d-flex gap-2">

                                <button type="submit" class="btn btn-gold flex-grow-1">
                                    <i class="bi bi-search me-1"></i>
                                    Cari
                                </button>

                                <a href="{{ route('admin.reviews.index') }}"
                                   class="btn btn-outline-secondary">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                </div>

                <div class="section-card">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="mb-1">
                                Daftar Review
                            </h5>

                            <div class="text-muted small">
                                Total review: {{ $reviews->total() }}
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Creator</th>
                                    <th>Rating</th>
                                    <th>Ulasan</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($reviews as $review)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration + ($reviews->firstItem() ?? 0) - 1 }}
                                        </td>

                                        <td>
                                            {{ $review->customer->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $review->order->service->title ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $review->creator->user->name ?? '-' }}
                                        </td>

                                        <td>

                                            <div class="rating">
                                                {{ str_repeat('★', max(0, min(5, (int) $review->rating))) }}
                                                {{ str_repeat('☆', 5 - max(0, min(5, (int) $review->rating))) }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $review->rating }}/5
                                            </small>

                                        </td>

                                        <td>
                                            <div class="review-text">
                                                {{ $review->comment ?: '-' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $review->created_at ? $review->created_at->format('d/m/Y') : '-' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7">

                                            <div class="empty-state">

                                                <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>

                                                Belum ada review.

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if($reviews->hasPages())
                        <div class="mt-4">
                            {{ $reviews->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>