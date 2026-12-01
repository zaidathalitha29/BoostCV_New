<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kategori - BoostCV</title>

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
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 600;
            margin: 0;
        }

        .page-subtitle {
            color: #8A91A1;
            font-size: 14px;
            margin-top: 7px;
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

        .form-control {
            border: 1px solid #DDE1E8;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #C98A2C;
            box-shadow: 0 0 0 .2rem rgba(201, 138, 44, .12);
        }

        .btn-gold {
            background: #C98A2C;
            border: none;
            color: white;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-gold:hover {
            background: #AE7321;
            color: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            color: #8A91A1;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            border-bottom: 1px solid #ECE9E2;
            padding: 13px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            color: #444C5E;
            font-size: 13px;
            padding: 16px 12px;
            border-bottom: 1px solid #F0F0F2;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .category-name {
            color: #1C2434;
            font-weight: 600;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active {
            background: #E3F5EA;
            color: #287A48;
        }

        .status-inactive {
            background: #FCE4E4;
            color: #A93636;
        }

        .btn-action {
            border: 1px solid #E1E4EA;
            background: white;
            color: #4B5468;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        .btn-action:hover {
            background: #F7F8FC;
        }

        .btn-edit {
            color: #223A66;
        }

        .btn-delete {
            color: #A93636;
        }

        .empty-state {
            text-align: center;
            color: #8A91A1;
            padding: 45px 20px !important;
        }

        .empty-state i {
            font-size: 32px;
            display: block;
            margin-bottom: 10px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #223A66;
            border-color: #E5E7EB;
            font-size: 12px;
        }

        .pagination .page-item.active .page-link {
            background: #223A66;
            border-color: #223A66;
            color: white;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
        }

        .modal-title {
            font-family: 'Fraunces', serif;
            font-weight: 600;
        }

        .btn-secondary-custom {
            background: #EEF1F6;
            color: #223A66;
            border: none;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-secondary-custom:hover {
            background: #E2E6EE;
            color: #223A66;
        }

        .btn-danger-custom {
            background: #A93636;
            border: none;
            color: white;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-danger-custom:hover {
            background: #8D2D2D;
            color: white;
        }

        .btn-status {
            background: transparent;
            border: none;
            padding: 0;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main-content {
                margin-left: 0;
                padding: 25px 20px;
            }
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

    <a href="{{ route('admin.services.index') }}" class="nav-link">
        <i class="bi bi-briefcase"></i>
        Kelola Layanan
    </a>

    <a href="{{ route('admin.categories.index') }}" class="nav-link active">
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
            <h1 class="page-title">Kelola Kategori</h1>

            <div class="page-subtitle">
                Kelola kategori yang digunakan untuk layanan BoostCV.
            </div>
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
        <div class="section-title">
            Tambah Kategori
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="row g-3 align-items-start">

                <div class="col-md-9">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama kategori"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Kategori
                    </button>
                </div>

            </div>
        </form>
    </div>

    <div class="section-card">

        <div class="section-title">
            Daftar Kategori
        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Layanan</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td>
                            {{ $loop->iteration + ($categories->firstItem() ?? 0) - 1 }}
                        </td>

                        <td>
                            <div class="category-name">
                                {{ $category->name }}
                            </div>
                        </td>

                        <td>
                            {{ $category->services_count ?? 0 }} layanan
                        </td>

                        <td>

                            @if($category->is_active ?? true)

                                <span class="badge-status status-active">
                                    Aktif
                                </span>

                            @else

                                <span class="badge-status status-inactive">
                                    Nonaktif
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $category->created_at ? $category->created_at->format('d/m/Y') : '-' }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <button
                                    type="button"
                                    class="btn-action btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $category->id }}"
                                    title="Edit kategori">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form
                                    action="{{ route('admin.categories.toggle-status', $category->id) }}"
                                    method="POST">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn-action"
                                        title="{{ ($category->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($category->is_active ?? true)
                                            <i class="bi bi-toggle-on"></i>
                                        @else
                                            <i class="bi bi-toggle-off"></i>
                                        @endif
                                    </button>

                                </form>

                                <button
                                    type="button"
                                    class="btn-action btn-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $category->id }}"
                                    title="Hapus kategori">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="bi bi-tags"></i>
                            Belum ada kategori.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if(method_exists($categories, 'links'))
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

</div>

@foreach($categories as $category)

<div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Edit Kategori
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <form
                action="{{ route('admin.categories.update', $category->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ $category->name }}"
                        required>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-secondary-custom"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn-gold">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Hapus Kategori
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <p class="mb-0">
                    Yakin ingin menghapus kategori
                    <strong>{{ $category->name }}</strong>?
                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-secondary-custom"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <form
                    action="{{ route('admin.categories.destroy', $category->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn-danger-custom">
                        Hapus Kategori
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>