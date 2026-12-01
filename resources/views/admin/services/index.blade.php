<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - BoostCV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F7F8FC;
            color: #1C2434;
        }

        .sidebar {
            min-height: 100vh;
            background: #223A66;
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Fraunces', serif;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: flex;
            gap: 12px;
            align-items: center;
            color: #E4EAF4;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.15);
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 600;
        }

        .section-card {
            background: white;
            border: 1px solid #ECE9E2;
            border-radius: 15px;
            padding: 24px;
        }

        .table th {
            color: #788196;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-approved {
            background: #D1E7DD;
            color: #146C43;
        }

        .status-rejected {
            background: #F8D7DA;
            color: #842029;
        }

        .status-inactive {
            background: #E9ECEF;
            color: #495057;
        }

        .btn-gold {
            background: #C98A2C;
            color: white;
            border: none;
        }

        .btn-gold:hover {
            background: #AD7220;
            color: white;
        }

        .empty-state {
            padding: 55px 20px;
        }

        .empty-state i {
            font-size: 42px;
            color: #9AA3B5;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 22px 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                BoostCV.
            </div>

            <small class="text-white-50 d-block mb-3">
                MENU ADMIN
            </small>

            <a href="{{ route('admin') }}">
                <i class="bi bi-grid"></i>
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

            <hr class="border-light opacity-25">

            <small class="text-white-50 d-block mb-3">
                MANAJEMEN
            </small>

            <a href="{{ route('admin.users.index') }}">
                <i class="bi bi-people"></i>
                Kelola Pengguna
            </a>

            <a href="{{ route('admin.services.index') }}" class="active">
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

            <hr class="border-light opacity-25">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    Keluar
                </button>
            </form>

        </aside>

        <main class="col-md-9 col-lg-10 main-content">

            <div class="mb-4">

                <p class="text-muted mb-1">
                    Panel Administrator
                </p>

                <h1 class="page-title">
                    Kelola Layanan
                </h1>

                <p class="text-muted">
                    Kelola layanan yang diajukan oleh Creator.
                </p>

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

                <form action="{{ route('admin.services.index') }}"
                      method="GET"
                      class="row g-2 mb-4">

                    <div class="col-md-5">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama layanan..."
                               value="{{ request('search') }}">

                    </div>

                    <div class="col-md-4">

                        <select name="status" class="form-select">

                            <option value="">
                                Semua Status
                            </option>

                            <option value="pending"
                                {{ request('status') == 'pending' ? 'selected' : '' }}>
                                Menunggu Persetujuan
                            </option>

                            <option value="approved"
                                {{ request('status') == 'approved' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="rejected"
                                {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button type="submit"
                                class="btn btn-gold flex-fill">
                            <i class="bi bi-filter"></i>
                            Filter
                        </button>

                        <a href="{{ route('admin.services.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>
                                <th>Nama Layanan</th>
                                <th>Creator</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Reviewer</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($services as $service)

                                <tr>

                                    <td class="fw-semibold">
                                        {{ $service->title }}
                                    </td>

                                    <td>
                                        {{ optional($service->creator)->display_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ optional($service->category)->name ?? '-' }}
                                    </td>

                                    <td>
                                        Rp{{ number_format(
                                            (float) $service->price,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td>

                                        @if($service->status == 'pending')

                                            <span class="status-badge status-pending">
                                                Menunggu Persetujuan
                                            </span>

                                        @elseif($service->status == 'approved')

                                            <span class="status-badge status-approved">
                                                Disetujui
                                            </span>

                                        @elseif($service->status == 'rejected')

                                            <span class="status-badge status-rejected">
                                                Ditolak
                                            </span>

                                        @else

                                            <span class="status-badge status-inactive">
                                                {{ ucfirst($service->status) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ optional($service->reviewer)->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $service->created_at
                                            ? $service->created_at->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>

                                        <a href="{{ route('admin.services.show', $service->id) }}"
                                           class="btn btn-sm btn-outline-primary">

                                            <i class="bi bi-eye"></i>
                                            Detail

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty-state text-center text-muted">

                                            <i class="bi bi-briefcase d-block mb-3"></i>

                                            <div class="fw-semibold mb-1">
                                                Belum ada data layanan
                                            </div>

                                            <div class="small">
                                                Layanan yang diajukan Creator akan muncul di halaman ini.
                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($services->hasPages())

                    <div class="mt-3">
                        {{ $services->appends(request()->query())->links() }}
                    </div>

                @endif

            </div>

        </main>

    </div>
</div>

</body>
</html>