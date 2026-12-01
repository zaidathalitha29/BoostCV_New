<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - BoostCV</title>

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
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-text {
            font-size: 14px;
            color: #4B5563;
            line-height: 1.7;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pending_payment {
            background: #FFF3CD;
            color: #856404;
        }

        .status-payment_rejected {
            background: #F8D7DA;
            color: #842029;
        }

        .status-in_progress {
            background: #DCEBFF;
            color: #174A8B;
        }

        .status-revision {
            background: #E2D9F3;
            color: #59359A;
        }

        .status-completed {
            background: #D1E7DD;
            color: #146C43;
        }

        .status-cancelled {
            background: #F8D7DA;
            color: #842029;
        }

        .payment-unpaid {
            background: #E9ECEF;
            color: #495057;
        }

        .payment-pending_verification {
            background: #FFF3CD;
            color: #856404;
        }

        .payment-verified {
            background: #D1E7DD;
            color: #146C43;
        }

        .payment-rejected {
            background: #F8D7DA;
            color: #842029;
        }

        .payment-refund_pending {
            background: #E2D9F3;
            color: #59359A;
        }

        .payment-refunded {
            background: #CFE2FF;
            color: #084298;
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

        .info-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #F2F4F8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #223A66;
            margin-right: 10px;
        }

        .divider {
            margin: 28px 0;
            border-color: #ECE9E2;
        }

        .count-box {
            background: #F7F8FC;
            border: 1px solid #ECE9E2;
            border-radius: 12px;
            padding: 16px;
        }

        .count-number {
            font-size: 20px;
            font-weight: 700;
        }

        .count-label {
            color: #788196;
            font-size: 11px;
            margin-top: 3px;
        }

        .refund-box {
            background: #F8F9FC;
            border: 1px solid #E6E9F0;
            border-radius: 12px;
            padding: 18px;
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

            <a href="{{ route('admin.orders.index') }}" class="active">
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
                    Detail Pesanan
                </h1>

                <p class="text-muted">
                    Informasi lengkap pesanan Customer.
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

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div class="d-flex align-items-center">

                        <div class="info-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div>
                            <div class="detail-label">
                                Nomor Pesanan
                            </div>

                            <h4 class="fw-bold mb-0">
                                {{ $order->order_number }}
                            </h4>
                        </div>

                    </div>

                    <div>

                        @if($order->status == 'pending_payment')

                            <span class="status-badge status-pending_payment">
                                Menunggu Pembayaran
                            </span>

                        @elseif($order->status == 'payment_rejected')

                            <span class="status-badge status-payment_rejected">
                                Pembayaran Ditolak
                            </span>

                        @elseif($order->status == 'in_progress')

                            <span class="status-badge status-in_progress">
                                Sedang Dikerjakan
                            </span>

                        @elseif($order->status == 'revision')

                            <span class="status-badge status-revision">
                                Revisi
                            </span>

                        @elseif($order->status == 'completed')

                            <span class="status-badge status-completed">
                                Selesai
                            </span>

                        @elseif($order->status == 'cancelled')

                            <span class="status-badge status-cancelled">
                                Dibatalkan
                            </span>

                        @else

                            <span class="status-badge">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>

                        @endif

                    </div>

                </div>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Pesanan
                </h5>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="detail-label">
                            Nama Layanan
                        </div>

                        <div class="detail-value">
                            {{ optional($order->service)->title
                                ?? $order->service_title
                                ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Harga
                        </div>

                        <div class="detail-value">
                            Rp{{ number_format(
                                (float) $order->price,
                                0,
                                ',',
                                '.'
                            ) }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Tanggal Pesanan
                        </div>

                        <div class="detail-value">
                            {{ $order->created_at
                                ? $order->created_at->format('d M Y, H:i')
                                : '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Mulai Dikerjakan
                        </div>

                        <div class="detail-value">
                            {{ $order->started_at
                                ? $order->started_at->format('d M Y, H:i')
                                : '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Tanggal Selesai
                        </div>

                        <div class="detail-value">
                            {{ $order->completed_at
                                ? $order->completed_at->format('d M Y, H:i')
                                : '-' }}
                        </div>

                    </div>

                </div>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person me-2"></i>
                    Informasi Customer
                </h5>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="detail-label">
                            Nama Customer
                        </div>

                        <div class="detail-value">
                            {{ optional($order->customer)->name
                                ?? $order->customer_name
                                ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Email Customer
                        </div>

                        <div class="detail-value">
                            {{ optional($order->customer)->email ?? '-' }}
                        </div>

                    </div>

                </div>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person-badge me-2"></i>
                    Informasi Creator
                </h5>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="detail-label">
                            Nama Creator
                        </div>

                        <div class="detail-value">
                            {{ optional($order->creator)->display_name ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="detail-label">
                            Email Creator
                        </div>

                        <div class="detail-value">
                            {{ optional(optional($order->creator)->user)->email ?? '-' }}
                        </div>

                    </div>

                </div>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-chat-left-text me-2"></i>
                    Catatan Customer
                </h5>

                <p class="detail-text mb-0">
                    {{ $order->customer_notes ?: 'Tidak ada catatan dari Customer.' }}
                </p>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-pencil-square me-2"></i>
                    Catatan Creator
                </h5>

                <p class="detail-text mb-0">
                    {{ $order->creator_note ?: 'Belum ada catatan dari Creator.' }}
                </p>

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-credit-card me-2"></i>
                    Informasi Pembayaran
                </h5>

                @if($order->payment)

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div class="detail-label">
                                Metode Pembayaran
                            </div>

                            <div class="detail-value">
                                {{ $order->payment->method ?: '-' }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-label">
                                Provider
                            </div>

                            <div class="detail-value">
                                {{ $order->payment->provider ?: '-' }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-label">
                                Jumlah Pembayaran
                            </div>

                            <div class="detail-value">
                                Rp{{ number_format(
                                    (float) $order->payment->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="detail-label">
                                Status Pembayaran
                            </div>

                            <div>

                                @if($order->payment->status == 'unpaid')

                                    <span class="status-badge payment-unpaid">
                                        Belum Dibayar
                                    </span>

                                @elseif($order->payment->status == 'pending_verification')

                                    <span class="status-badge payment-pending_verification">
                                        Menunggu Verifikasi
                                    </span>

                                @elseif($order->payment->status == 'verified')

                                    <span class="status-badge payment-verified">
                                        Terverifikasi
                                    </span>

                                @elseif($order->payment->status == 'rejected')

                                    <span class="status-badge payment-rejected">
                                        Ditolak
                                    </span>

                                @elseif($order->payment->status == 'refund_pending')

                                    <span class="status-badge payment-refund_pending">
                                        Menunggu Refund
                                    </span>

                                @elseif($order->payment->status == 'refunded')

                                    <span class="status-badge payment-refunded">
                                        Sudah Direfund
                                    </span>

                                @else

                                    <span class="status-badge">
                                        {{ ucwords(str_replace('_', ' ', $order->payment->status)) }}
                                    </span>

                                @endif

                            </div>

                        </div>

                        @if($order->payment->verified_at)

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Waktu Verifikasi
                                </div>

                                <div class="detail-value">
                                    {{ $order->payment->verified_at->format('d M Y, H:i') }}
                                </div>

                            </div>

                        @endif

                        @if($order->payment->verification_note)

                            <div class="col-12">

                                <div class="detail-label">
                                    Catatan Verifikasi
                                </div>

                                <div class="detail-text">
                                    {{ $order->payment->verification_note }}
                                </div>

                            </div>

                        @endif

                        @if($order->payment->proof_file)

                            <div class="col-12">

                                <a href="{{ asset('storage/' . $order->payment->proof_file) }}"
                                   target="_blank"
                                   class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-file-earmark-image me-1"></i>
                                    Lihat Bukti Pembayaran

                                </a>

                            </div>

                        @endif

                    </div>

                @else

                    <p class="text-muted mb-0">
                        Belum ada informasi pembayaran.
                    </p>

                @endif

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-file-earmark-check me-2"></i>
                    Hasil Pesanan
                </h5>

                @if($order->result_file)

                    <a href="{{ asset('storage/' . $order->result_file) }}"
                       target="_blank"
                       class="btn btn-outline-primary btn-sm">

                        <i class="bi bi-file-earmark-arrow-down me-1"></i>
                        Lihat File Hasil

                    </a>

                @else

                    <p class="text-muted mb-0">
                        Belum ada file hasil pesanan.
                    </p>

                @endif

                <hr class="divider">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Aktivitas Pesanan
                </h5>

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="count-box">

                            <div class="count-number">
                                {{ $order->revisions->count() }}
                            </div>

                            <div class="count-label">
                                Jumlah Revisi
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="count-box">

                            <div class="count-number">
                                {{ $order->cancellationRequests->count() }}
                            </div>

                            <div class="count-label">
                                Permintaan Pembatalan
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="count-box">

                            <div class="count-number">
                                {{ $order->payment ? 1 : 0 }}
                            </div>

                            <div class="count-label">
                                Data Pembayaran
                            </div>

                        </div>

                    </div>

                </div>

                @if($order->cancellationRequests->count() > 0)

                    <hr class="divider">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-x-circle me-2"></i>
                        Informasi Pembatalan
                    </h5>

                    @foreach($order->cancellationRequests as $cancellation)

                        <div class="refund-box mb-3">

                            <div class="row g-3">

                                <div class="col-md-4">

                                    <div class="detail-label">
                                        Status
                                    </div>

                                    <div class="detail-value">
                                        {{ ucwords(str_replace('_', ' ', $cancellation->status)) }}
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="detail-label">
                                        Alasan
                                    </div>

                                    <div class="detail-text">
                                        {{ $cancellation->reason ?: '-' }}
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="detail-label">
                                        Tanggal Pengajuan
                                    </div>

                                    <div class="detail-value">
                                        {{ $cancellation->created_at
                                            ? $cancellation->created_at->format('d M Y, H:i')
                                            : '-' }}
                                    </div>

                                </div>

                                @if($cancellation->admin_note)

                                    <div class="col-12">

                                        <div class="detail-label">
                                            Catatan Admin
                                        </div>

                                        <div class="detail-text">
                                            {{ $cancellation->admin_note }}
                                        </div>

                                    </div>

                                @endif

                            </div>

                        </div>

                    @endforeach

                @endif

            </div>

            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-gold">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Daftar Pesanan

            </a>

        </main>

    </div>
</div>

</body>
</html>