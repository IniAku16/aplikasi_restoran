<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Transaksi</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  @page { margin: 24px; }
  body { 
    font-family: 'Poppins', DejaVu Sans, Arial, sans-serif; 
    font-size: 12px; 
    color: #333; 
    line-height: 1.6;
  }
  .header { text-align: center; margin-bottom: 20px; }
  .header .title { 
    font-size: 24px; 
    font-weight: 700; 
    color: #2c3e50; 
    margin-bottom: 5px;
  }
  .header .logo {
    margin-bottom: 10px;
  }
  .header .logo img {
    height: 40px; /* Adjust as needed */
  }
  .meta { text-align: center; font-size: 11px; color: #7f8c8d; margin-bottom: 20px; }
  .section-title { 
    font-size: 14px; 
    font-weight: 600; 
    color: #34495e; 
    margin-bottom: 10px; 
    border-bottom: 1px solid #eee; 
    padding-bottom: 5px;
  }
  .grid { width: 100%; border-collapse: collapse; margin-top: 10px; }
  .grid th, .grid td { 
    border: 1px solid #dfe6e9; 
    padding: 8px 10px; 
    text-align: left;
  }
  .grid thead th { 
    background: #ecf0f1; 
    font-weight: 600; 
    color: #2c3e50; 
    border-bottom: 2px solid #bdc3c7;
  }
  .grid tbody tr:nth-child(even) {
    background-color: #f9fbfb;
  }
  .section { margin-top: 25px; }
  .kpi { width: 100%; border-collapse: collapse; margin-top: 10px; }
  .kpi td { 
    border: 1px solid #dfe6e9; 
    padding: 10px 12px; 
  }
  .kpi .label { 
    background: #f4f6f7; 
    font-weight: 500; 
    width: 50%; 
    color: #34495e;
  }
  .right { text-align: right; }
  .center { text-align: center; }
  .small { font-size: 11px; color: #7f8c8d; }
  .total-row {
    font-weight: 700;
    background-color: #e0f2f7; /* Light blue for totals */
  }
  .info-block {
    background-color: #eaf6fa; /* Light blue background */
    border: 1px solid #b3e0f2;
    padding: 10px 15px;
    margin-bottom: 15px;
    text-align: center;
    font-size: 13px;
    font-weight: 500;
    color: #2196f3;
  }
</style>
</head>
<body>
  <div class="header">
    {{-- Anda bisa menambahkan logo di sini jika ada --}}
    {{-- <div class="logo">
        <img src="path/to/your/logo.png" alt="BilSky Logo">
    </div> --}}
    <div class="title">Laporan BilSky Restoran</div>
  </div>
  <div class="meta">
    Periode: {{ $from ?: '-' }} s/d {{ $to ?: '-' }} &bull; Dicetak: {{ date('d/m/Y H:i') }}
  </div>

  <div class="section">
    <div class="section-title">Ringkasan Kinerja (KPI)</div>
    <table class="kpi">
      <tr>
        <td class="label">Omzet Diterima (uang masuk)</td>
        <td class="right">Rp {{ number_format($omzetDiterima ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">Total Tagihan (semua pesanan)</td>
        <td class="right">Rp {{ number_format($totalTagihan ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr class="total-row">
        <td class="label">Piutang (belum dibayar)</td>
        <td class="right">Rp {{ number_format($piutang ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">HPP ({{ (float)($hppPercent ?? 0) }}%)</td>
        <td class="right">Rp {{ number_format($hpp ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">Biaya Operasional</td>
        <td class="right">Rp {{ number_format($biayaOperasional ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">Laba Kotor (Total Tagihan - HPP)</td>
        <td class="right">Rp {{ number_format($labaKotor ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr class="total-row">
        <td class="label">Laba Bersih (Laba Kotor - Biaya Operasional)</td>
        <td class="right">Rp {{ number_format($labaBersih ?? 0, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="label">Ringkasan Transaksi (Lunas / Belum Lunas / Total Item)</td>
        <td class="right">{{ (int)($jumlahLunas ?? 0) }} / {{ (int)($jumlahBelum ?? 0) }} / {{ (int)($jumlahItem ?? 0) }}</td>
      </tr>
    </table>
  </div>

  <div class="section">
    <div class="section-title">Menu Paling Favorit</div>
    <table class="grid">
      <thead>
        <tr>
          <th class="center" style="width:36px;">#</th>
          <th>Nama Menu</th>
          <th class="center" style="width:80px;">Qty Terjual</th>
          <th class="right" style="width:140px;">Omzet Diterima</th>
        </tr>
      </thead>
      <tbody>
        @php $i=1; @endphp
        @forelse(($menuFavorit ?? []) as $fav)
        <tr>
          <td class="center">{{ $i++ }}</td>
          <td>{{ $fav['nama_menu'] }}</td>
          <td class="center">{{ (int)$fav['qty'] }}</td>
          <td class="right">Rp {{ number_format($fav['omzet_diterima'], 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="center small">Tidak ada data menu favorit dalam periode ini.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="section">
    <div class="section-title">Rincian Transaksi</div>
    <table class="grid">
      <thead>
        <tr>
          <th style="width:90px;">Tanggal</th>
          <th class="center" style="width:50px;">Meja</th>
          <th class="center" style="width:70px;">Pelanggan</th>
          <th>Menu Item</th>
          <th class="center" style="width:60px;">Jumlah</th>
          <th class="right" style="width:100px;">Harga Satuan</th>
          <th class="right" style="width:120px;">Subtotal</th>
          <th class="right" style="width:120px;">Pembayaran</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
        <tr>
          <td>{{ date('d/m/Y H:i', strtotime($r->created_at)) }}</td>
          <td class="center">{{ $r->id_meja }}</td>
          <td class="center">{{ $r->idpelanggan }}</td>
          <td>{{ $r->nama_menu }}</td>
          <td class="center">{{ (int)$r->jumlah }}</td>
          <td class="right">Rp {{ number_format($r->harga, 0, ',', '.') }}</td>
          <td class="right">Rp {{ number_format($r->total, 0, ',', '.') }}</td>
          <td class="right">{!! ($r->bayar && $r->bayar>0) ? 'Rp '.number_format($r->bayar,0,',','.') : '-' !!}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="center small">Tidak ada rincian transaksi dalam periode ini.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</body>
</html>