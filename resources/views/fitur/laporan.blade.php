<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Transaksi BilSky</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
:root{
--primary:#2196F3;--dark:#1565C0;--medium:#42A5F5;--light:#90CAF9;--xlight:#E3F2FD;--text:#1A237E;--sub:#7986CB;--bg:#F0F8FF;--card:#E8F5FD
}
body{background:var(--bg);font-family:'Poppins',sans-serif;color:var(--text);line-height:1.6}
h2{font-weight:700;color:var(--dark);text-align:center;margin-bottom:30px;position:relative}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.container{margin-top:40px;max-width:1200px;background:#fff;border-radius:20px;padding:40px 50px;box-shadow:0 8px 24px rgba(0,0,0,.08);animation:fadeIn .8s ease-out}
.form-label{font-weight:600;color:var(--dark)}
.input-group-text{background:var(--primary);color:#fff;border:1px solid var(--primary);border-right:none;border-radius:10px 0 0 10px}
.form-control{border-radius:10px;border:1px solid var(--light);transition:.3s}
.form-control:focus{border-color:var(--primary);box-shadow:0 0 0 .25rem rgba(33,150,243,.25)}
.form-control::placeholder{color:var(--sub);opacity:.7}
.btn{font-weight:600;border-radius:10px;transition:.3s;box-shadow:0 2px 5px rgba(0,0,0,.1);color:#fff}
.btn:hover{transform:translateY(-2px);box-shadow:0 4px 10px rgba(0,0,0,.15);color:#fff}
.btn-primary{background:var(--primary);border:var(--primary)}
.btn-primary:hover{background:var(--dark);border:var(--dark)}
.btn-export{background:var(--medium);border:var(--medium)}
.btn-export:hover{background:var(--primary);border:var(--primary)}
.btn-outline-secondary{border:var(--primary);color:var(--primary)}
.btn-outline-secondary:hover{background:var(--primary);color:#fff}
.card{border:none;border-radius:16px;background:var(--card);color:var(--text);box-shadow:0 4px 15px rgba(0,0,0,.05);transition:.2s;position:relative;overflow:hidden}
.card::before{content:'';position:absolute;top:0;left:0;width:100%;height:5px;background:var(--primary);border-radius:16px 16px 0 0}
.card:hover{transform:translateY(-5px);box-shadow:0 8px 20px rgba(0,0,0,.1)}
.card .text-muted{color:var(--sub)!important;font-size:.9em}
.card .fs-4{font-weight:700;color:var(--dark)}
.card h5.text-primary{color:var(--dark)!important}
table{border-radius:12px;overflow:hidden;border-collapse:separate;border-spacing:0;width:100%;margin-top:15px}
thead{background:var(--dark);color:#fff}
thead th:first-child{border-top-left-radius:12px}thead th:last-child{border-top-right-radius:12px}
tbody tr:nth-child(even){background:var(--xlight)}
tbody tr:nth-child(odd){background:#fff}
tbody tr:hover{background:var(--light);color:var(--text);transition:.2s}
.table th,.table td{vertical-align:middle;padding:12px 15px;border-bottom:1px solid var(--light);border-right:1px solid var(--light)}
.table th:last-child,.table td:last-child{border-right:none}
.table tbody tr:last-child td:first-child{border-bottom-left-radius:12px}
.table tbody tr:last-child td:last-child{border-bottom-right-radius:12px}
ul{list-style:none;padding-left:0}
ul li{position:relative;padding-left:20px;margin-bottom:5px}
ul.mb-0 li:last-child{margin-bottom:0}
@media print{.no-print{display:none!important}body{background:#fff;color:#000}.container,.card{box-shadow:none;padding:0;background:#fff}.card::before{display:none}table,thead,tbody,th,td,tr{border-color:#ccc!important;color:#000!important}thead{background:#eee!important;color:#000!important}tbody tr:nth-child(even){background:#f9f9f9!important}h2::after{display:none}}
@media(max-width:768px){.container{padding:25px}.btn-group{flex-direction:column;align-items:stretch}.btn-group .btn{width:100%;margin-bottom:10px}}
</style>
</head>
<body>
<div class="container">
<h2>Laporan Transaksi BilSky</h2>
@include('partials.back-to-dashboard')
<form method="GET" class="no-print mb-5">
<div class="row g-3 align-items-end">
<div class="col-md-6">
<label class="form-label">Cari (nama pelanggan / menu / meja / ID pelanggan)</label>
<div class="input-group">
<span class="input-group-text"><i class="fas fa-search"></i></span>
<input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" class="form-control" placeholder="cth: Siti, Bakso, Meja 3, 102">
</div></div>
<div class="col-md-6 d-flex gap-2 flex-wrap">
<button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-filter me-2"></i>Terapkan Filter</button>
<a href="<?= route('laporan.export.csv',['search'=>$search]) ?>" class="btn btn-export flex-grow-1"><i class="fas fa-file-csv me-2"></i>Export CSV</a>
<a href="<?= route('laporan.export.pdf',['search'=>$search]) ?>" class="btn btn-export flex-grow-1"><i class="fas fa-file-pdf me-2"></i>Export PDF</a>
<a href="<?= route('laporan.index') ?>" class="btn btn-outline-secondary flex-grow-1"><i class="fas fa-redo me-2"></i>Reset Filter</a>
</div></div></form>

<!-- Ringkasan KPI -->
<div class="row g-4 mb-5">
<?php $kpi=[['Omzet Diterima',$omzetDiterima??0],['Total Tagihan',$totalTagihan??0],['Piutang (Belum Dibayar)',$piutang??0],['Transaksi (Lunas/Belum)',($jumlahLunas??0).' Lunas / '.($jumlahBelum??0),'Total Transaksi: '.($jumlahItem??0)]];foreach($kpi as $i=>$v): ?>
<div class="col-md-3">
<div class="card text-center">
<div class="card-body">
<div class="text-muted"><?=$v[0]?></div>
<div class="fs-4 fw-bold"><?=is_numeric($v[1])?'Rp '.number_format($v[1],0,',','.'):$v[1]?></div>
<?php if(isset($v[2])): ?><div class="small text-muted"><?=$v[2]?></div><?php endif;?>
</div></div></div>
<?php endforeach;?>
</div>

<!-- Menu Favorit -->
<div class="card shadow-sm mb-5">
<div class="card-body">
<h5 class="mb-3 text-start fw-bold text-primary">Menu Paling Favorit</h5>
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead><tr><th>#</th><th>Menu</th><th class="text-center">Qty Terjual</th><th class="text-end">Subtotal (Akru)</th></tr></thead>
<tbody>
<?php if(!empty($menuFavorit)): $rank=1; foreach($menuFavorit as $f): ?>
<tr><td><?=$rank++?></td><td><?=htmlspecialchars($f['nama_menu'])?></td><td class="text-center"><?= (int)$f['qty'] ?></td><td class="text-end">Rp <?=number_format($f['omzet_subtotal'],0,',','.')?></td></tr>
<?php endforeach; else: ?>
<tr><td colspan="4" class="text-center text-muted p-4">Belum ada data menu favorit dalam periode ini.</td></tr>
<?php endif;?>
</tbody>
</table>
</div></div></div>

<!-- Rincian Transaksi -->
<div class="card shadow-sm">
<div class="card-body">
<h5 class="mb-3 text-start fw-bold text-primary">Rincian Transaksi</h5>
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead><tr><th>Tanggal</th><th>Meja</th><th>Pelanggan</th><th>Rincian Menu</th><th class="text-center">Total Qty</th><th class="text-end">Total Harga</th><th class="text-end">Total Bayar</th></tr></thead>
<tbody>
<?php if(empty($grouped)): ?>
<tr><td colspan="7" class="text-center text-muted p-4">Tidak ada rincian transaksi dalam periode ini.</td></tr>
<?php else: foreach($grouped as $g): ?>
<tr>
<td><?=$g->created_at_local->format('d/m/Y H:i')?></td>
<td><?=$g->id_meja?></td>
<td><?=$g->nama_pelanggan?htmlspecialchars($g->nama_pelanggan).' (#'.$g->idpelanggan.')':$g->idpelanggan?></td>
<td><ul class="mb-0"><?php foreach($g->items as $it): ?><li><?=htmlspecialchars($it['nama_menu'])?> (<?= (int)$it['jumlah']?>x Rp <?=number_format($it['harga'],0,',','.')?>) = <span class="fw-medium">Rp <?=number_format($it['total'],0,',','.')?></span></li><?php endforeach;?></ul></td>
<td class="text-center"><?= (int)$g->total_qty ?></td>
<td class="text-end">Rp <?=number_format($g->total_harga,0,',','.')?></td>
<td class="text-end"><?=$g->total_bayar>0?'Rp '.number_format($g->total_bayar,0,',','.'):'-'?></td>
</tr>
<?php endforeach; endif;?>
</tbody>
</table>
</div></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
