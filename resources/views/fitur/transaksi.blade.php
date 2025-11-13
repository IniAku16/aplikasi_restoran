<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📑 Daftar Transaksi BilSky</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Definisi Nuansa Biru */
            --primary-blue: #2196F3;     /* Biru terang utama */
            --dark-blue: #1565C0;        /* Biru gelap untuk header/teks penting */
            --medium-blue: #42A5F5;      /* Biru sedang */
            --light-blue: #90CAF9;       /* Biru muda untuk border/garis */
            --extra-light-blue: #E3F2FD; /* Biru sangat muda untuk latar belakang */
            --text-dark: #1A237E;        /* Biru keunguan sangat gelap untuk teks kontras */
            --text-medium: #4A148C;      /* Biru keunguan sedang */
            --text-subtle: #7986CB;      /* Biru keunguan halus untuk teks sekunder */
            --background-body: #F0F8FF;  /* Latar belakang halaman paling terang */
            --background-card: #E8F5FD;  /* Latar belakang card/area input */
        }

        body {
            background: var(--background-body);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: var(--text-dark);
            line-height: 1.6;
        }

        h2 { 
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-blue);
            display: inline-flex;
            align-items: center;
        }
        h2 .fas { margin-right: 10px; }

        .container { max-width: 1200px; margin-top: 40px; }

        .main-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-blue);
        }

        .input-group-text {
            background-color: var(--primary-blue);
            color: white;
            border: 1px solid var(--primary-blue);
            border-right: none;
            border-radius: 8px 0 0 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--light-blue);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(33, 150, 243, 0.2);
        }
        .form-control::placeholder {
            color: var(--text-subtle);
            opacity: 0.7;
        }

        .btn {
            font-weight: 500;
            border-radius: 8px;
            color: white;
        }
        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        .btn-primary:hover {
            background-color: var(--dark-blue);
            border-color: var(--dark-blue);
        }

        .btn-outline-secondary {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            background-color: transparent;
        }
        .btn-outline-secondary:hover {
            background: var(--primary-blue);
            color: white;
        }

        .search-filter {
            background: var(--background-card);
            border: 1px solid var(--light-blue);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        /* Table Styling */
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--light-blue);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .table {
            margin-bottom: 0;
            border-collapse: separate; /* Untuk border-radius di head */
            border-spacing: 0;
            width: 100%;
        }
        .table thead {
            background-color: var(--dark-blue);
            color: white;
            font-weight: 600;
        }
        .table thead th {
            padding: 12px 15px;
            border-bottom: 1px solid var(--light-blue);
            border-right: 1px solid rgba(255,255,255,0.1); /* Garis pemisah header */
        }
        .table thead th:last-child { border-right: none; }
        .table tbody tr:nth-child(even) {
            background-color: var(--extra-light-blue);
        }
        .table tbody tr:nth-child(odd) {
            background-color: white;
        }
        .table tbody td {
            padding: 10px 15px;
            vertical-align: top; /* Agar rincian menu rata atas */
            border-bottom: 1px solid var(--light-blue);
            border-right: 1px solid var(--extra-light-blue); /* Garis pemisah body */
            color: var(--text-dark);
        }
        .table tbody td:last-child { border-right: none; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover {
            background-color: var(--light-blue);
            color: var(--text-dark);
        }

        /* Detail Menu dalam Tabel */
        .table ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }
        .table ul li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 4px;
            font-size: 0.95em;
        }
        .table ul li::before {
            content: '•'; /* Bullet sederhana */
            position: absolute;
            left: 0;
            color: var(--primary-blue);
            font-weight: bold;
            font-size: 1.2em;
            line-height: 1;
        }
        .table ul li:last-child { margin-bottom: 0; }
        .table ul li strong { color: var(--dark-blue); }

        /* Status Badge dalam Tabel */
        .status-badge-table {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
            margin-top: 5px; /* Sedikit spasi dari waktu */
        }
        .status-badge-table.lunas {
            background-color: var(--dark-blue) !important;
            color: white;
        }
        .status-badge-table.belum-lunas {
            background-color: var(--primary-blue) !important;
            color: white;
        }

        /* Aksi di tabel */
        .action-buttons .btn {
            font-size: 0.85rem;
            padding: 6px 10px;
            margin-right: 5px;
        }
        .btn-pay-table {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }
        .btn-pay-table:hover {
            background: var(--dark-blue);
            border-color: var(--dark-blue);
        }
        .btn-download-table {
            background: var(--medium-blue);
            border-color: var(--medium-blue);
        }
        .btn-download-table:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        .btn-paid-status {
            background-color: var(--extra-light-blue);
            color: var(--dark-blue);
            border: 1px solid var(--light-blue);
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Input pembayaran di tabel */
        .table-input-pay .input-group-text {
            border-radius: 6px 0 0 6px;
            background-color: var(--medium-blue);
            border-color: var(--medium-blue);
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }
        .table-input-pay .form-control {
            border-radius: 0 6px 6px 0;
            font-size: 0.85rem;
        }


        .text-muted i.fas {
            color: var(--text-subtle);
        }

        .text-center .fas.fa-receipt {
            color: var(--light-blue);
        }

        /* Alert styling */
        .alert-success {
            background-color: #e6f7ff;
            color: var(--dark-blue);
            border-color: #91d5ff;
        }
        .alert-success .btn-close {
            filter: invert(10%) sepia(90%) saturate(1000%) hue-rotate(190deg) brightness(80%) contrast(100%);
        }
        .alert-danger {
            background-color: #ffe6e6; /* Merah muda, dipertahankan untuk error */
            color: #d9534f;
            border-color: #ffb3b3;
        }
        .alert-danger .btn-close {
            filter: invert(30%) sepia(90%) saturate(1000%) hue-rotate(330deg) brightness(80%) contrast(100%);
        }

        /* Cetak */
        @media print {
            .no-print { display: none !important; }
            body { background: white; color: black; font-size: 11px; }
            .main-container {
                box-shadow: none;
                padding: 0;
                background: white;
                border: none;
            }
            .table { border: 1px solid #ccc; }
            .table thead { background-color: #eee !important; color: black !important; }
            .table thead th, .table tbody td {
                border-color: #ccc !important;
                color: black !important;
                padding: 5px 8px;
            }
            .table tbody tr:nth-child(even) { background-color: #f9f9f9 !important; }
            .table tbody tr:nth-child(odd) { background-color: white !important; }
            .status-badge-table.lunas { background-color: #28a745 !important; color: white !important; }
            .status-badge-table.belum-lunas { background-color: #ffc107 !important; color: black !important; }
            h2::after { display: none; }
        }

        @media (max-width: 768px) {
            .container { padding: 15px; }
            .main-container { padding: 15px; }
            .search-filter .row > div { margin-bottom: 10px; }
            .search-filter .d-flex.align-items-end {
                flex-direction: column;
                align-items: stretch !important;
            }
            .search-filter .btn { width: 100%; margin-bottom: 5px; }
            .table-responsive { overflow-x: auto; } /* Untuk tabel scrollable */
            .table { font-size: 12px; }
            .table thead th, .table tbody td { padding: 8px 10px; }
            .table ul li { font-size: 0.9em; }
        }
    </style>
</head>
<body>

<div class="container mt-3">
    <div class="main-container">
        <div class="mb-3 no-print">
            @include('partials.back-to-dashboard')
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-receipt"></i>
                Daftar Transaksi
            </h2>
            <div class="text-muted small">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ now()->timezone(config('app.timezone'))->format('d M Y H:i') }}
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="search-filter no-print">
            <form method="GET" action="{{ route('transaksi.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Cari Pelanggan/Meja</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ $search ?? '' }}" placeholder="Nama pelanggan atau nomor meja">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status Pembayaran</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="lunas" {{ ($status ?? '') == 'lunas' ? 'selected' : '' }}>Sudah Bayar</option>
                            <option value="belum_lunas" {{ ($status ?? '') == 'belum_lunas' ? 'selected' : '' }}>Belum Bayar</option>
                        </select>
                    </div>
                    <div class="col-md-5 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary flex-grow-1">
                            <i class="fas fa-redo me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <?php if (session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4 no-print" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 no-print" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 15%;">Waktu & Status</th>
                        <th style="width: 15%;">Pelanggan & Meja</th>
                        <th>Rincian Pesanan</th>
                        <th style="width: 12%;" class="text-end">Total Harga</th>
                        <th style="width: 25%;" class="text-center no-print">Aksi Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transaksiWithTotal->count() > 0): ?>
                        <?php foreach ($transaksiWithTotal as $i => $group): ?>
                            <tr>
                                <td>
                                    {{ $group->created_at_local->format('d M Y') }}<br>
                                    <small class="text-muted">{{ $group->created_at_local->format('H:i') }}</small><br>
                                    <span class="status-badge-table <?= $group->is_lunas ? 'lunas' : 'belum-lunas' ?>">
                                        <?= $group->is_lunas ? 'LUNAS' : 'BELUM LUNAS' ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($group->nama_pelanggan) ?></strong><br>
                                    <small class="text-muted">Meja <?= $group->id_meja ?></small><br>
                                    <a href="<?= route('transaksi.download-pdf', $group->items->first()->idtransaksi) ?>" 
                                       class="btn btn-sm btn-outline-secondary mt-2 no-print" title="Download PDF">
                                        <i class="fas fa-download me-1"></i> PDF
                                    </a>
                                </td>
                                <td>
                                    <ul>
                                        <?php foreach ($group->items as $item): ?>
                                            <li>
                                                <?= htmlspecialchars($item->nama_menu) ?> (<?= (int)$item->jumlah ?>x) 
                                                <strong>Rp <?= number_format($item->total, 0, ',', '.') ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td class="text-end">
                                    <h5 class="mb-0">Rp <?= number_format($group->total_harga, 0, ',', '.') ?></h5>
                                    <?php if ($group->total_bayar > 0): ?>
                                        <small class="text-muted">
                                            Bayar: Rp <?= number_format($group->total_bayar, 0, ',', '.') ?> | 
                                            Kembali: Rp <?= number_format($group->kembalian, 0, ',', '.') ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center no-print">
                                    <?php if (!$group->is_lunas): ?>
                                        <form action="<?= route('transaksi.pay', $group->items->first()->idtransaksi) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="input-group table-input-pay mb-2">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" name="bayar" class="form-control" 
                                                       placeholder="Jumlah bayar" 
                                                       min="<?= $group->total_harga ?>" 
                                                       value="<?= $group->total_bayar > 0 ? $group->total_bayar : $group->total_harga ?>"
                                                       required>
                                            </div>
                                            <button type="submit" class="btn btn-pay-table btn-sm w-100">
                                                <i class="fas fa-credit-card me-1"></i> Bayar Sekarang
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <div class="btn-paid-status">
                                            <i class="fas fa-check-circle me-1"></i> Pembayaran Lunas
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada transaksi dalam periode ini.</h5>
                                <p class="text-muted">Transaksi akan muncul setelah ada pesanan yang dicatat.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>