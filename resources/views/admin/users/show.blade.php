<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - BoostCV</title>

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
            margin-bottom: 20px;
        }

        .detail-label {
            color: #788196;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .role-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .role-admin {
            background: #E2D9F3;
            color: #59359A;
        }

        .role-creator {
            background: #DCEBFF;
            color: #174A8B;
        }

        .role-customer {
            background: #D1E7DD;
            color: #146C43;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #F2F4F8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #223A66;
            font-size: 18px;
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

        .danger-box {
            background: #FFF7F7;
            border: 1px solid #F3D4D4;
            border-radius: 12px;
            padding: 18px;
        }

        .danger-box h6 {
            color: #842029;
            font-weight: 700;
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

            <a href="{{ route('admin.users.index') }}" class="active">
                <i class="bi bi-people"></i>
                Kelola Pengguna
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
                    Detail Pengguna
                </h1>

                <p class="text-muted">
                    Lihat dan kelola informasi pengguna BoostCV.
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

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="info-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <div>

                        <div class="detail-label">
                            Nama Pengguna
                        </div>

                        <h4 class="fw-bold mb-0">
                            {{ $user->name }}
                        </h4>

                    </div>

                </div>

                <hr>

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person-vcard me-2"></i>
                    Informasi Pengguna
                </h5>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="detail-label">
                            Nama
                        </div>

                        <div class="detail-value">
                            {{ $user->name }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Email
                        </div>

                        <div class="detail-value">
                            {{ $user->email }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Role
                        </div>

                        <div>

                            @if($user->role == 'admin')

                                <span class="role-badge role-admin">
                                    Admin
                                </span>

                            @elseif($user->role == 'creator')

                                <span class="role-badge role-creator">
                                    Creator
                                </span>

                            @elseif($user->role == 'customer')

                                <span class="role-badge role-customer">
                                    Customer
                                </span>

                            @else

                                <span class="role-badge">
                                    {{ ucfirst($user->role) }}
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Terdaftar Sejak
                        </div>

                        <div class="detail-value">
                            {{ $user->created_at
                                ? $user->created_at->format('d M Y, H:i')
                                : '-' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="section-card">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Pengguna
                </h5>

                <form action="{{ route('admin.users.update', $user->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Nama
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>

                            @error('name')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>

                            @error('email')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Role
                            </label>

                            <select name="role"
                                    class="form-select"
                                    required>

                                <option value="admin"
                                    {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>

                                <option value="creator"
                                    {{ old('role', $user->role) == 'creator' ? 'selected' : '' }}>
                                    Creator
                                </option>

                                <option value="customer"
                                    {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>
                                    Customer
                                </option>

                            </select>

                            @error('role')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="mt-4">

                        <button type="submit" class="btn btn-gold">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

            @if($user->id != auth()->id() && $user->role != 'admin')

                <div class="section-card">

                    <div class="danger-box">

                        <h6>
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Hapus Pengguna
                        </h6>

                        <p class="text-muted small mb-3">
                            Pengguna hanya dapat dihapus jika tidak memiliki riwayat pesanan.
                            Penghapusan tidak dapat dibatalkan.
                        </p>

                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1"></i>
                                Hapus Pengguna
                            </button>

                        </form>

                    </div>

                </div>

            @endif

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-gold">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Daftar Pengguna

            </a>

        </main>

    </div>
</div>

</body>
</html>