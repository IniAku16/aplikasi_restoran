<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ Entri Pesanan - Restoran BilSky</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-light: #C0DEED; /* Light Blue */
            --primary-normal: #4682B4; /* Steel Blue */
            --primary-dark: #366188;  /* Darker Steel Blue */
            --accent-blue: #007bff; /* A standard accent blue */
            --bg-gradient: linear-gradient(135deg, #e0f7fa 0%, #bbdefb 100%); /* Soft blue background */
            --card-bg: #FFFFFF;
            --text-dark: #2C3E50;
            --text-light: #FFFFFF;
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.1);
            --border-radius-lg: 18px;
            --border-radius-md: 12px;
            --border-radius-sm: 8px;
        }

        body {
            background: var(--bg-gradient);
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            margin-top: 0;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        h2 {
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 1.8rem;
            text-align: center;
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .card {
            background: var(--card-bg);
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(5px);
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-medium);
        }

        .card-header {
            background: linear-gradient(90deg, var(--primary-light), var(--primary-normal));
            color: var(--text-light);
            border-top-left-radius: var(--border-radius-lg);
            border-top-right-radius: var(--border-radius-lg);
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label {
            font-weight: 500;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .form-select, .form-control {
            border: 1px solid #ced4da;
            border-radius: var(--border-radius-md);
            padding: 0.75rem 1rem;
            font-weight: 400;
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-dark);
            transition: all 0.3s ease-in-out;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-normal);
            box-shadow: 0 0 0 0.25rem rgba(70, 130, 180, 0.25);
            outline: none;
            background: var(--text-light);
        }

        .btn-primary, .btn-success {
            background: var(--primary-normal);
            border: none;
            color: var(--text-light);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius-md);
            cursor: pointer;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease-in-out;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-primary:hover, .btn-success:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(70, 130, 180, 0.4);
            color: var(--text-light);
        }
        .btn-success {
            background: linear-gradient(90deg, #28a745, #218838); /* Green gradient */
        }
        .btn-success:hover {
            background: linear-gradient(90deg, #218838, #1e7e34);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid var(--primary-normal);
            background: transparent;
            color: var(--primary-normal);
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius-md);
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            font-size: 0.9rem;
        }
        .btn-outline-secondary:hover,
        .btn-outline-secondary.active {
            background: var(--primary-normal);
            color: var(--text-light);
            transform: translateY(-1px);
            box-shadow: var(--shadow-light);
        }

        /* Alerts */
        .alert {
            border-radius: var(--border-radius-md);
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }
        .alert-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
        .alert-warning { background-color: #fff3cd; color: #856404; border-color: #ffeeba; }
        .alert .btn-close { font-size: 0.8rem; }

        /* Back to dashboard link */
        .back-to-dashboard {
            display: inline-flex;
            align-items: center;
            margin-bottom: 2rem;
            color: var(--primary-normal);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease-in-out;
        }
        .back-to-dashboard:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        .back-to-dashboard i {
            margin-right: 8px;
            font-size: 1.1em;
        }

        /* Meja Layout */
        .layout-meja {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1.5rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: var(--border-radius-lg);
            border: 2px dashed var(--primary-light);
            min-height: 180px;
            align-items: start;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .meja-box {
            background: var(--card-bg);
            border: 2px solid var(--primary-light);
            border-radius: var(--border-radius-md);
            text-align: center;
            padding: 20px 15px;
            cursor: pointer;
            user-select: none;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-light);
            position: relative;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .meja-box:hover { 
            transform: translateY(-5px) scale(1.02); 
            box-shadow: var(--shadow-medium); 
            border-color: var(--primary-normal);
        }
        
        .meja-box.active { 
            background: linear-gradient(135deg, var(--primary-light), var(--accent-blue));
            color: var(--text-light);
            border-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 123, 255, 0.3);
        }
        .meja-box.active .nomor, .meja-box.active .kapasitas {
            color: var(--text-light) !important;
        }
        
        .meja-box.disabled { 
            background: linear-gradient(135deg, #f0f4f8, #e0e4e8);
            border-color: #b0c4de; 
            cursor: not-allowed !important;
            opacity: 0.8;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .meja-box.disabled:hover { 
            transform: none !important; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
        }
        
        .meja-box .nomor {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary-dark);
        }
        
        .meja-box .kapasitas {
            font-size: 0.9rem;
            font-weight: 500;
            color: #6c757d;
        }
        
        .meja-box.disabled .nomor {
            color: #778899 !important;
        }
        
        .meja-box.disabled .kapasitas {
            color: #a0aec0 !important;
        }

        /* Menu Grid */
        .menu-grid .card-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1.5rem;
        }
        .menu-grid img {
            max-width: 100%; 
            height: auto; 
            max-height: 120px; /* Adjusted max-height for better balance */
            object-fit: contain; 
            border-radius: var(--border-radius-sm); 
            margin-bottom: 12px;
            border: 1px solid #eee;
        }
        .menu-grid .no-image-placeholder {
            width: 100%; 
            min-height: 100px; 
            background: #f8f9fa; 
            border-radius: var(--border-radius-sm); 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            justify-content: center; 
            color: #aebfdc; 
            margin-bottom: 12px;
            border: 1px dashed #cfd8dc;
            font-size: 1.5rem;
        }
        .menu-grid .no-image-placeholder small {
            font-size: 0.75rem;
            margin-top: 5px;
        }
        .menu-grid .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        .menu-grid .card-text {
            font-size: 1rem;
            font-weight: 500;
            color: var(--primary-dark);
        }
        .qty-input {
            width: 100px !important;
            text-align: center;
            border-radius: var(--border-radius-sm);
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
            font-weight: 500;
            border: 2px solid var(--primary-light);
            background: white;
            cursor: text;
            transition: all 0.3s ease;
        }
        .qty-input:focus {
            border-color: var(--primary-normal);
            box-shadow: 0 0 0 0.2rem rgba(70, 130, 180, 0.25);
            outline: none;
        }
        .qty-input:hover:not(:disabled) {
            border-color: var(--primary-normal);
        }
        .qty-input:disabled {
            background-color: #f8f9fa;
            cursor: not-allowed;
            opacity: 0.6;
        }
        .form-check-label {
            font-weight: 400;
            color: var(--text-dark);
        }
        .form-check-input {
            border-radius: 0.25em; /* default square for checkbox */
            border-color: var(--primary-normal);
        }
        .form-check-input:checked {
            background-color: var(--primary-normal);
            border-color: var(--primary-normal);
        }


        /* Pesanan Aktif Pelanggan Card */
        #pesananPelanggan .card-header {
            background: linear-gradient(90deg, #66bb6a, #43a047); /* Green gradient */
        }
        #pesananPelanggan .card-header h6 {
            color: var(--text-light);
        }
        #pesananPelanggan .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        #pesananPelanggan .table th, #pesananPelanggan .table td {
            padding: 0.75rem;
            font-size: 0.9rem;
            border-bottom: 1px solid #e9ecef;
        }
        #pesananPelanggan .table th {
            background-color: #e9ecef;
            color: var(--text-dark);
            font-weight: 600;
            text-align: left;
        }
        #pesananPelanggan .table tbody tr:last-child td {
            border-bottom: none;
        }
        #pesananPelanggan .badge.bg-success { background-color: #28a745 !important; }
        #pesananPelanggan .badge.bg-warning { background-color: #ffc107 !important; color: var(--text-dark); }
        .spinner-border-sm { width: 1.2rem; height: 1.2rem; border-width: 0.15em; }

        /* Grand Total */
        .total-section {
            background: linear-gradient(90deg, var(--primary-light), var(--primary-normal));
            padding: 1.5rem 2rem;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-medium);
            margin-top: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-light);
        }
        .total-section .fs-5 {
            font-size: 1.8rem !important;
            font-weight: 600;
        }
        .total-section strong {
            font-weight: 700;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .row.mb-4 > div {
                margin-bottom: 1.5rem;
            }
            .menu-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
            .total-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .total-section .btn-lg {
                width: 100%;
            }
        }
        @media (max-width: 768px) {
            body { padding: 1rem; }
            h2 { font-size: 1.8rem; flex-direction: column; gap: 8px; }
            .layout-meja {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 1rem;
                padding: 1rem;
            }
            .meja-box { min-height: 100px; padding: 15px 10px; }
            .meja-box .nomor { font-size: 1.1rem; }
            .meja-box .kapasitas { font-size: 0.8rem; }
            .menu-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            .menu-grid img, .menu-grid .no-image-placeholder {
                max-height: 80px;
                min-height: 70px;
            }
            .card-title { font-size: 1rem; }
            .card-text { font-size: 0.9rem; }
            .btn-outline-secondary { padding: 0.5rem 1rem; font-size: 0.85rem; }
            .total-section .fs-5 { font-size: 1.5rem !important; }
        }
        @media (max-width: 480px) {
            .d-flex.justify-content-center.gap-2 {
                flex-wrap: wrap;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
            .menu-grid .card {
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>
<body>

<div class="container">
   <div class="text-center mb-4">
      @include('partials.back-to-dashboard')
    </div>

    <h2><i class="fas fa-cash-register"></i> Entri Pesanan</h2>
    
    <div class="d-flex justify-content-center gap-2 mb-4">
        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary {{ request('jenis') ? '' : 'active' }}">Semua</a>
        <a href="{{ route('pesanan.index', ['jenis' => 'makanan']) }}" class="btn btn-outline-secondary {{ request('jenis') === 'makanan' ? 'active' : '' }}">Makanan</a>
        <a href="{{ route('pesanan.index', ['jenis' => 'minuman']) }}" class="btn btn-outline-secondary {{ request('jenis') === 'minuman' ? 'active' : '' }}">Minuman</a>
    </div>

    <?php if (session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?= session('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan:
            <ul class="mb-0 mt-2">
                <?php foreach ($errors->all() as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="<?= route('pesanan.store') ?>" method="POST" class="mb-4">
        <?= csrf_field() ?>

        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-user-circle"></i> Pilih Pelanggan
                    </div>
                    <div class="card-body">
                        <label for="idpelanggan" class="form-label visually-hidden">Pilih Pelanggan</label>
                        <select name="idpelanggan" id="idpelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php if(isset($pelanggans)): ?>
                                <?php foreach($pelanggans as $pel): ?>
                                    <option value="<?= $pel->idpelanggan ?>" <?= old('idpelanggan') == $pel->idpelanggan ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pel->nama_pelanggan) ?> (<?= $pel->jenis_kelamin ? 'L' : 'P' ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        
                        <!-- List Pesanan Pelanggan -->
                        <div id="pesananPelanggan" class="mt-4" style="display: none;">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fas fa-clipboard-list"></i> Pesanan Aktif Pelanggan
                                </div>
                                <div class="card-body">
                                    <div id="listPesanan" class="text-muted text-center">
                                        Pilih pelanggan untuk melihat pesanan aktif.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-chair"></i> Pilih Meja
                    </div>
                    <div class="card-body">
                        <div id="mejaGrid">
                            <?php if(isset($meja) && count($meja) > 0): ?>
                                <div class="layout-meja">
                                    <?php foreach($meja as $m): ?>
                                        <?php 
                                            $checked = old('id_meja', isset($preselectedMeja) ? $preselectedMeja : '') == $m['id'];
                                            $isTerisi = isset($m['status']) && $m['status'] === 'terisi';
                                            $disabled = $isTerisi;
                                        ?>
                                        <label class="meja-box <?= $checked && !$disabled ? 'active' : '' ?> <?= $disabled ? 'disabled' : '' ?>" 
                                               for="meja_radio_<?= $m['id'] ?>">
                                            <input type="radio" class="d-none meja-radio" 
                                                   id="meja_radio_<?= $m['id'] ?>" 
                                                   name="id_meja" 
                                                   value="<?= $m['id'] ?>" 
                                                   <?= $checked && !$disabled ? 'checked' : '' ?> 
                                                   <?= $disabled ? 'disabled' : '' ?>
                                                   required>
                                            <div class="nomor fw-semibold">
                                                <?= htmlspecialchars($m['nomor_meja']) ?>
                                                <?= $disabled ? ' (TERISI)' : '' ?>
                                            </div>
                                            <div class="kapasitas">👥 <?= (int)$m['kapasitas'] ?> orang</div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning text-center my-3">
                                    <i class="fas fa-exclamation-triangle"></i> Belum ada layout meja. Tambahkan di menu Meja.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3 mt-5 d-flex align-items-center gap-2" style="color: var(--primary-dark); font-weight: 600;">
            <i class="fas fa-list-alt"></i> Pilih Menu Pesanan
        </h4>
        <div class="menu-grid row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php if(isset($menus) && count($menus) > 0): ?>
                <?php foreach($menus as $m): ?>
                    <div class="col">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                @if($m->foto)
                                    <img src="{{ asset($m->foto) }}" alt="{{ $m->nama_menu }}">
                                @else
                                    <div class="no-image-placeholder">
                                        <i class="fas fa-image"></i><small>No Image</small>
                                    </div>
                                @endif
                                <h5 class="card-title mb-1"><?= htmlspecialchars($m->nama_menu) ?></h5>
                                <p class="card-text mb-2">Rp <span class="price" data-price="<?= (int)$m->harga ?>"><?= number_format($m->harga, 0, ',', '.') ?></span></p>
                                <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-auto">
                                    <?php $chkId = 'menu_chk_' . $m->idmenu; ?>
                                    <div class="form-check">
                                        <input class="form-check-input menu-check" type="checkbox" id="<?= $chkId ?>" data-menu="<?= $m->idmenu ?>">
                                        <label class="form-check-label" for="<?= $chkId ?>">Pilih</label>
                                    </div>
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        <label for="qty_<?= $m->idmenu ?>" class="small text-muted mb-0" style="font-size: 0.75rem;"></label>
                                        <input type="number" 
                                               id="qty_<?= $m->idmenu ?>" 
                                               class="form-control qty-input" 
                                               min="0" 
                                               value="0" 
                                               data-menu="<?= $m->idmenu ?>" 
                                               placeholder="0"
                                               disabled>
                                    </div>
                                </div>
                                <!-- Hidden input that will be enabled when checked -->
                                <input type="hidden" name="items[<?= $m->idmenu ?>][qty]" value="0" class="hidden-qty" data-menu="<?= $m->idmenu ?>">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-info-circle"></i> Tidak ada menu tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="total-section">
            <div class="fs-5"><i class="fas fa-money-bill-wave"></i> Total Pesanan: <strong id="grandTotal">Rp 0</strong></div>
            <button type="submit" class="btn btn-success btn-lg px-4"> <i class="fas fa-save"></i> Simpan Pesanan</button>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currency = (n) => new Intl.NumberFormat('id-ID').format(n);
    const grandTotalEl = document.getElementById('grandTotal');
    const checks = Array.from(document.querySelectorAll('.menu-check'));

    function recalc(skipValidation = false) {
        let total = 0;
        checks.forEach(chk => {
            const menuId = chk.getAttribute('data-menu');
            const priceEl = chk.closest('.card-body').querySelector('.price');
            const price = parseInt(priceEl.getAttribute('data-price')) || 0;
            const qtyInput = document.querySelector(`.qty-input[data-menu="${menuId}"]`);
            const hiddenQty = document.querySelector(`.hidden-qty[data-menu="${menuId}"]`);
            if (chk.checked) {
                qtyInput.disabled = false;
                let qty = parseInt(qtyInput.value) || 0;
                // Only validate and enforce minimum if not skipping validation (e.g., during typing)
                if (!skipValidation && (qty < 1 || isNaN(qty) || qtyInput.value.trim() === '')) {
                    qty = 1;
                    qtyInput.value = qty;
                }
                hiddenQty.name = `items[${menuId}][qty]`; // Ensure name is set
                hiddenQty.value = qty > 0 ? qty : 1;
                total += price * (qty > 0 ? qty : 1);
            } else {
                qtyInput.disabled = true;
                qtyInput.value = 1; // Reset to default when unchecked
                hiddenQty.name = `items_disabled[${menuId}][qty]`; // Change name to prevent submission
                hiddenQty.value = 0;
            }
        });
        grandTotalEl.textContent = 'Rp ' + currency(total);
    }

    // Meja selection (radio-based) → toggle active class on label
    const mejaRadios = Array.from(document.querySelectorAll('.meja-radio'));
    function updateMejaActive() {
        const labels = document.querySelectorAll('.meja-box');
        labels.forEach(l => {
            if (!l.classList.contains('disabled')) { // Only remove active from non-disabled
                l.classList.remove('active');
            }
        });
        const checked = document.querySelector('.meja-radio:checked');
        if (checked) {
            const label = checked.closest('.meja-box');
            if (label) label.classList.add('active');
        }
    }
    mejaRadios.forEach(r => r.addEventListener('change', updateMejaActive));
    updateMejaActive();

    checks.forEach(chk => {
    const menuId = chk.getAttribute('data-menu');
    const qtyInput = document.querySelector(`.qty-input[data-menu="${menuId}"]`);
    const hiddenQty = document.querySelector(`.hidden-qty[data-menu="${menuId}"]`);

    chk.addEventListener('change', () => recalc(false));

    // Saat mengetik, jangan paksa angka 1 — biarkan kosong dulu
    qtyInput.addEventListener('input', () => {
        const val = qtyInput.value.trim();
        if (val === '' || isNaN(val) || parseInt(val) < 0) {
            hiddenQty.value = 0;
        } else {
            hiddenQty.value = parseInt(val);
        }
        recalc(true); // hitung tanpa validasi paksa
    });

    // Saat blur baru validasi
    qtyInput.addEventListener('blur', function() {
        let val = parseInt(this.value);
        if (isNaN(val) || val < 1) {
            this.value = 1;
            hiddenQty.value = 1;
        }
        recalc(false);
    });

    // Saat tekan Enter, validasi juga
    qtyInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            this.blur();
        }
    });
});


    recalc();

    // Load pesanan pelanggan saat dipilih
    const pelangganSelect = document.getElementById('idpelanggan');
    const pesananContainer = document.getElementById('pesananPelanggan');
    const listPesanan = document.getElementById('listPesanan');

    pelangganSelect.addEventListener('change', function() {
        const pelangganId = this.value;
        
        if (pelangganId) {
            listPesanan.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div> Memuat pesanan...</div>';
            pesananContainer.style.display = 'block';
            
            fetch(`/api/pesanan-pelanggan/${pelangganId}`) // Pastikan endpoint API ini ada di Laravel
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.length > 0) {
                        let html = '<div class="table-responsive"><table class="table table-sm">';
                        html += '<thead><tr><th>Menu</th><th>Jumlah</th><th>Meja</th><th>Status</th></tr></thead><tbody>';
                        
                        data.forEach(pesanan => {
                            html += `<tr>
                                <td>${pesanan.nama_menu}</td>
                                <td>${pesanan.jumlah}</td>
                                <td>${pesanan.nomor_meja}</td>
                                <td><span class="badge ${pesanan.status === 'lunas' ? 'bg-success' : 'bg-warning'}">${pesanan.status}</span></td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        listPesanan.innerHTML = html;
                    } else {
                        listPesanan.innerHTML = '<div class="text-muted text-center py-3">Tidak ada pesanan aktif untuk pelanggan ini.</div>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching customer orders:', error);
                    listPesanan.innerHTML = '<div class="text-danger text-center py-3"><i class="fas fa-exclamation-triangle"></i> Gagal memuat pesanan.</div>';
                });
        } else {
            pesananContainer.style.display = 'none';
            listPesanan.innerHTML = '<div class="text-muted text-center py-3">Pilih pelanggan untuk melihat pesanan aktif.</div>';
        }
    });

    // Initial check for old('idpelanggan')
    if (pelangganSelect.value) {
        pelangganSelect.dispatchEvent(new Event('change'));
    }
});
</script>

</body>
</html>