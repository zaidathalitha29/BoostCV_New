<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembatalan - BoostCV</title>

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

    .info-label {
        color: #788196;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        margin-bottom: 20px;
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

    .status-refund_pending {
        background: #DCEBFF;
        color: #174A8B;
    }

    .status-refunded {
        background: #E2D9F3;
        color: #59359A;
    }

    .status-verified {
        background: #D1E7DD;
        color: #146C43;
    }

    .status-unpaid {
        background: #E9ECEF;
        color: #495057;
    }

    .action-card {
        background: #F8F9FC;
        border: 1px solid #ECE9E2;
        border-radius: 12px;
        padding: 20px;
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

    @media(max-width:767px) {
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

        <div class="brand">BoostCV.</div>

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

        <a href="{{ route('admin.services.index') }}">
            <i class="bi bi-briefcase"></i>
            Kelola Layanan
        </a>

        <a href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags"></i>
            Kelola Kategori
        </a>

        <a href="{{ route('admin.cancellations.index') }}" class="active">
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

            <a href="{{ route('admin.cancellations.index') }}"
               class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <p class="text-muted mb-1">
                Panel Administrator
            </p>

            <h1 class="page-title">
                Detail Pembatalan
            </h1>

            <p class="text-muted">
                Periksa permintaan pembatalan dan lakukan tindakan yang diperlukan.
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

        @php
            $order = $cancellation->order;
            $payment = optional($order)->payment;
        @endphp

        <div class="row">

            <div class="col-lg-8">

                <div class="section-card mb-4">

                    <h5 class="mb-4">
                        Informasi Pembatalan
                    </h5>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="info-label">
                                Status Pembatalan
                            </div>

                            <div class="info-value">

                                @if($cancellation->status == 'pending')
                                    <span class="status-badge status-pending">
                                        Pending
                                    </span>
                                @elseif($cancellation->status == 'approved')
                                    <span class="status-badge status-approved">
                                        Approved
                                    </span>
                                @elseif($cancellation->status == 'rejected')
                                    <span class="status-badge status-rejected">
                                        Rejected
                                    </span>
                                @else
                                    <span class="status-badge">
                                        {{ $cancellation->status }}
                                    </span>
                                @endif

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Tanggal Pengajuan
                            </div>

                            <div class="info-value">
                                {{ $cancellation->created_at
                                    ? $cancellation->created_at->format('d/m/Y H:i')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-label">
                                Alasan Pembatalan
                            </div>

                            <div class="info-value">
                                {{ $cancellation->reason ?: '-' }}
                            </div>
                        </div>

                        @if($cancellation->admin_note)
                            <div class="col-12">
                                <div class="info-label">
                                    Catatan Admin
                                </div>

                                <div class="info-value">
                                    {{ $cancellation->admin_note }}
                                </div>
                            </div>
                        @endif

                    </div>

                </div>

                <div class="section-card mb-4">

                    <h5 class="mb-4">
                        Informasi Pesanan
                    </h5>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="info-label">
                                Nomor Pesanan
                            </div>

                            <div class="info-value fw-semibold">
                                {{ optional($order)->order_number ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Status Pesanan
                            </div>

                            <div class="info-value">
                                {{ optional($order)->status ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Customer
                            </div>

                            <div class="info-value">
                                {{ optional(optional($order)->customer)->name
                                    ?? optional($order)->customer_name
                                    ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Creator
                            </div>

                            <div class="info-value">
                                {{ optional(optional($order)->creator)->display_name ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Layanan
                            </div>

                            <div class="info-value">
                                {{ optional(optional($order)->service)->title
                                    ?? optional($order)->service_title
                                    ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-label">
                                Harga
                            </div>

                            <div class="info-value fw-semibold">
                                Rp{{ number_format(
                                    (float) (optional($order)->price ?? 0),
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                    </div>

                </div>

                <div class="section-card mb-4">

                    <h5 class="mb-4">
                        Informasi Pembayaran
                    </h5>

                    @if($payment)

                        <div class="row">

                            <div class="col-md-6">
                                <div class="info-label">
                                    Metode Pembayaran
                                </div>

                                <div class="info-value">
                                    {{ $payment->method ?: '-' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">
                                    Jumlah
                                </div>

                                <div class="info-value fw-semibold">
                                    Rp{{ number_format(
                                        (float) $payment->amount,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">
                                    Status Pembayaran
                                </div>

                                <div class="info-value">

                                    @if($payment->status == 'verified')
                                        <span class="status-badge status-verified">
                                            Verified
                                        </span>
                                    @elseif($payment->status == 'refund_pending')
                                        <span class="status-badge status-refund_pending">
                                            Refund Pending
                                        </span>
                                    @elseif($payment->status == 'refunded')
                                        <span class="status-badge status-refunded">
                                            Refunded
                                        </span>
                                    @elseif($payment->status == 'rejected')
                                        <span class="status-badge status-rejected">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="status-badge status-unpaid">
                                            {{ ucwords(str_replace('_', ' ', $payment->status)) }}
                                        </span>
                                    @endif

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">
                                    Provider
                                </div>

                                <div class="info-value">
                                    {{ $payment->provider ?: '-' }}
                                </div>
                            </div>

                        </div>

                    @else

                        <div class="text-center text-muted py-3">
                            <i class="bi bi-credit-card fs-2 d-block mb-2"></i>
                            Belum ada data pembayaran.
                        </div>

                    @endif

                </div>

                @if($cancellation->status == 'approved' && optional($payment)->status == 'refund_pending')

                    <div class="section-card">

                        <h5 class="mb-3">
                            Proses Refund
                        </h5>

                        <p class="text-muted small">
                            Pembatalan telah disetujui. Silakan isi data refund setelah dana dikembalikan kepada Customer.
                        </p>

                        <form action="{{ route('admin.cancellations.refund', $cancellation->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    Jumlah Refund
                                </label>

                                <input type="number"
                                       name="refund_amount"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       value="{{ old('refund_amount', $payment->amount) }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Bukti Refund
                                </label>

                                <input type="file"
                                       name="refund_proof"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.pdf">

                                <div class="form-text">
                                    Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Catatan Refund
                                </label>

                                <textarea name="refund_note"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Tambahkan catatan refund jika diperlukan">{{ old('refund_note') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-gold">
                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Refund
                            </button>

                        </form>

                    </div>

                @elseif($payment && $payment->status == 'refunded')

                    <div class="section-card">

                        <h5 class="mb-3">
                            Refund Selesai
                        </h5>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="info-label">
                                    Jumlah Refund
                                </div>

                                <div class="info-value fw-semibold">
                                    Rp{{ number_format(
                                        (float) $payment->refund_amount,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-label">
                                    Tanggal Refund
                                </div>

                                <div class="info-value">
                                    {{ $payment->refunded_at
                                        ? $payment->refunded_at->format('d/m/Y H:i')
                                        : '-' }}
                                </div>
                            </div>

                            @if($payment->refund_note)
                                <div class="col-12">
                                    <div class="info-label">
                                        Catatan Refund
                                    </div>

                                    <div class="info-value">
                                        {{ $payment->refund_note }}
                                    </div>
                                </div>
                            @endif

                            @if($payment->refund_proof)
                                <div class="col-12">
                                    <a href="{{ asset('storage/' . $payment->refund_proof) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        Lihat Bukti Refund
                                    </a>
                                </div>
                            @endif

                        </div>

                    </div>

                @endif

            </div>

            <div class="col-lg-4">

                @if($cancellation->status == 'pending')

                    <div class="action-card mb-4">

                        <h5 class="mb-3">
                            Tindakan Admin
                        </h5>

                        <p class="text-muted small">
                            Pilih tindakan untuk permintaan pembatalan ini.
                        </p>

                        <form action="{{ route('admin.cancellations.approve', $cancellation->id) }}"
                              method="POST"
                              class="mb-3">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    Catatan Admin
                                </label>

                                <textarea name="admin_note"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Catatan jika diperlukan">{{ old('admin_note') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="btn btn-success w-100"
                                    onclick="return confirm('Setujui permintaan pembatalan ini?')">
                                <i class="bi bi-check-circle"></i>
                                Setujui Pembatalan
                            </button>

                        </form>

                        <form action="{{ route('admin.cancellations.reject', $cancellation->id) }}"
                              method="POST">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    Alasan Penolakan
                                </label>

                                <textarea name="admin_note"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Wajib diisi"
                                          required></textarea>
                            </div>

                            <button type="submit"
                                    class="btn btn-outline-danger w-100"
                                    onclick="return confirm('Tolak permintaan pembatalan ini?')">
                                <i class="bi bi-x-circle"></i>
                                Tolak Pembatalan
                            </button>

                        </form>

                    </div>

                @elseif($cancellation->status == 'approved')

                    <div class="action-card mb-4">

                        <h5 class="mb-3">
                            Status Pembatalan
                        </h5>

                        <p class="text-success mb-0">
                            <i class="bi bi-check-circle"></i>
                            Permintaan pembatalan telah disetujui.
                        </p>

                        @if($payment && $payment->status == 'refund_pending')
                            <p class="text-muted small mt-2 mb-0">
                                Pembayaran sedang menunggu proses refund.
                            </p>
                        @elseif($payment && $payment->status == 'refunded')
                            <p class="text-muted small mt-2 mb-0">
                                Refund telah selesai diproses.
                            </p>
                        @endif

                    </div>

                @elseif($cancellation->status == 'rejected')

                    <div class="action-card mb-4">

                        <h5 class="mb-3">
                            Status Pembatalan
                        </h5>

                        <p class="text-danger mb-0">
                            <i class="bi bi-x-circle"></i>
                            Permintaan pembatalan telah ditolak.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </main>

</div>

</div>

</body> 
</html>