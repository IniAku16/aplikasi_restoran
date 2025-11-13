<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Restoran BilSky</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
:root{--primary-light:#89CFF0;--primary-normal:#4682B4;--primary-dark:#366188;--secondary-bg-light:#E0F2F7;--text-dark:#2C3E50;--text-light:#FFF;--gradient-bg:linear-gradient(135deg,#e0f7fa,#bbdefb);--gradient-header:linear-gradient(90deg,#89CFF0,#4682B4);--shadow-light:0 4px 15px rgba(0,0,0,0.08);--shadow-medium:0 8px 30px rgba(0,0,0,0.1);--border-radius-card:18px;--border-radius-btn-input:12px}
body{background:var(--gradient-bg);font-family:'Poppins',sans-serif;color:var(--text-dark);min-height:100vh;margin:0;padding:2rem;display:flex;justify-content:center;align-items:flex-start}
.container.py-4{max-width:900px}
.card{background:var(--secondary-bg-light);border-radius:var(--border-radius-card);box-shadow:var(--shadow-medium);width:100%;transition:all .3s ease-in-out;backdrop-filter:blur(5px);border:none}
.card:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(0,0,0,.15)}
.card-header{background:var(--gradient-header);color:var(--text-light);border-radius:var(--border-radius-card) var(--border-radius-card) 0 0;padding:1.5rem 2rem;font-weight:600;font-size:1.4rem;text-align:center;box-shadow:var(--shadow-light);border-bottom:none}
.btn-primary{background:var(--gradient-header);border:none;color:var(--text-light);font-weight:500;padding:.75rem 1.5rem;border-radius:var(--border-radius-btn-input);cursor:pointer;box-shadow:var(--shadow-light);transition:all .3s;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.btn-primary:hover{opacity:.9;transform:translateY(-1px);box-shadow:0 6px 20px rgba(70,130,180,.4);color:var(--text-light)}
.btn-outline-secondary{border:2px solid var(--primary-normal);background:transparent;color:var(--primary-normal);font-weight:500;padding:.6rem 1.2rem;border-radius:var(--border-radius-btn-input);cursor:pointer;transition:all .3s;font-size:.9rem}
.btn-outline-secondary:hover,.btn-outline-secondary.active{background:var(--primary-normal);color:var(--text-light);transform:translateY(-1px);box-shadow:var(--shadow-light)}
.form-control,.form-select{border:1px solid #ced4da;border-radius:var(--border-radius-btn-input);padding:.75rem 1rem;font-weight:400;background:rgba(255,255,255,.95);color:var(--text-dark);width:100%;box-sizing:border-box;transition:all .3s;margin-bottom:.5rem}
.form-control:focus,.form-select:focus{border-color:var(--primary-normal);box-shadow:0 0 0 .25rem rgba(70,130,180,.25);outline:none;background:var(--text-light)}
.table{width:100%;border-radius:var(--border-radius-card);overflow:hidden;box-shadow:var(--shadow-medium);background:var(--text-light);border-collapse:separate;border-spacing:0;margin-top:1.5rem}
.table thead th{background:var(--primary-normal);color:var(--text-light);font-weight:600;border:none;padding:1rem;text-align:center;vertical-align:middle}
.table thead th:first-child{border-top-left-radius:var(--border-radius-card)}
.table thead th:last-child{border-top-right-radius:var(--border-radius-card)}
.table tbody td{padding:1rem;border-bottom:1px solid #e9ecef;color:var(--text-dark);text-align:center;vertical-align:middle}
.table tbody tr:last-child td{border-bottom:none}
.table-hover tbody tr:hover{background-color:rgba(70,130,180,.08);transform:scale(1.005);transition:all .2s}
h2{color:var(--primary-dark);font-weight:700;margin-bottom:1.8rem;text-align:center;font-size:2.2rem}
.section-title{font-size:1.6rem;font-weight:600;color:var(--primary-normal);margin-bottom:1.5rem;display:flex;align-items:center;gap:10px}
.badge-soldout{background:#dc3545;color:#fff;padding:.3em .7em;border-radius:.25rem;font-size:.75em;font-weight:600;vertical-align:middle}
.alert{border-radius:var(--border-radius-btn-input);padding:1rem 1.5rem;display:flex;align-items:center;gap:10px}
.alert-success{background:#d4edda;color:#155724;border-color:#c3e6cb}
.alert .btn-close{font-size:.8rem}
.table-img{width:60px;height:60px;object-fit:cover;border-radius:10px;border:1px solid #eee}
.table-img-placeholder{width:60px;height:60px;background:#f0f2f5;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#aebfdc;font-size:1.5em;border:1px solid #e0e6ef}
.modal-content{border-radius:var(--border-radius-card);box-shadow:var(--shadow-medium);border:none}
.modal-header{background:var(--gradient-header);color:var(--text-light);border-radius:var(--border-radius-card) var(--border-radius-card) 0 0;border-bottom:none;padding:1.2rem 1.5rem}
.modal-title{font-weight:600;font-size:1.3rem;display:flex;align-items:center;gap:10px}
.modal-footer{border-top:1px solid #e9ecef;padding:1rem 1.5rem}
.back-to-dashboard{display:inline-flex;align-items:center;margin-bottom:2rem;color:var(--primary-normal);text-decoration:none;font-weight:500;transition:color .2s}
.back-to-dashboard:hover{color:var(--primary-dark);text-decoration:underline}
.back-to-dashboard i{margin-right:8px;font-size:1.1em}
@media(max-width:768px){body{padding:1rem}.card{margin-bottom:1.5rem}.card-header{padding:1.2rem 1.5rem;font-size:1.3rem}.btn-primary,.btn-outline-secondary{padding:.6rem 1rem;font-size:.9rem}.form-control,.form-select{padding:.6rem .8rem}h2{font-size:1.8rem;margin-bottom:1.5rem}.section-title{font-size:1.4rem}.table thead th,.table tbody td{padding:.8rem;font-size:.9rem}.table-img,.table-img-placeholder{width:40px;height:40px}.d-flex.gap-2{flex-wrap:wrap}}
@media(max-width:576px){.d-grid{grid-template-columns:1fr}.col-md-4,.col-md-3,.col-md-2{width:100%}}
</style>

</head>

<body>
<div class="container py-4 fade-in">

    <div class="text-center mb-4">
      @include('partials.back-to-dashboard')
    </div>

    <h2 class="mb-4">Manajemen Menu</h2>
    
    <div class="d-flex gap-2 mb-4 justify-content-center">
        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary {{ empty($filterJenis) ? 'active' : '' }}">Semua</a>
        <a href="{{ route('menu.index', ['jenis' => 'makanan']) }}" class="btn btn-outline-secondary {{ ($filterJenis ?? '') === 'makanan' ? 'active' : '' }}">Makanan</a>
        <a href="{{ route('menu.index', ['jenis' => 'minuman']) }}" class="btn btn-outline-secondary {{ ($filterJenis ?? '') === 'minuman' ? 'active' : '' }}">Minuman</a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Tambah Menu --}}
    <div class="card mb-5">
        <div class="card-header">
            <i class="fas fa-utensils"></i> Tambah Menu Baru
        </div>
        <div class="card-body">
            <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="nama_menu" class="form-label visually-hidden">Nama Menu</label>
                    <input type="text" name="nama_menu" id="nama_menu"
                        class="form-control @error('nama_menu') is-invalid @enderror"
                        placeholder="Nama Menu" value="{{ old('nama_menu') }}" required>
                    @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="jenis" class="form-label visually-hidden">Pilih Jenis</label>
                    <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                        <option value="">Pilih Jenis</option>
                        <option value="makanan" {{ old('jenis') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="minuman" {{ old('jenis') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="harga" class="form-label visually-hidden">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga"
                        class="form-control @error('harga') is-invalid @enderror"
                        placeholder="Harga (Rp)" min="0" value="{{ old('harga') }}" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="foto" class="form-label visually-hidden">Foto</label>
                    <input type="file" name="foto" id="foto"
                        class="form-control @error('foto') is-invalid @enderror"
                        accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 d-grid">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-plus-circle"></i> Tambah Menu</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Menu Tersedia --}}
    <h4 class="section-title"><i class="fas fa-check-circle"></i> Menu Tersedia</h4>
    <div class="table-responsive mb-5">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Jenis</th>
                    <th>Harga (Rp)</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $available = $menus->filter(fn($m) => !$m->is_soldout); @endphp
                @forelse($available as $menu)
                    <tr>
                        <td>{{ $menu->idmenu }}</td>
                        <td>
                            @if($menu->foto)
                                <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama_menu }}" 
                                     class="table-img">
                            @else
                                <div class="table-img-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $menu->nama_menu }}</td>
                        <td class="text-muted text-capitalize">{{ $menu->jenis ?? '-' }}</td>
                        <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-1 btn-edit"
                                data-id="{{ $menu->idmenu }}"
                                data-nama="{{ $menu->nama_menu }}"
                                data-jenis="{{ $menu->jenis ?? '' }}"
                                data-harga="{{ $menu->harga }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <form action="{{ route('menu.destroy', $menu->idmenu) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus menu ini?')"
                                    class="btn btn-sm btn-danger me-1">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>

                            <form action="{{ route('menu.toggleSoldOut', $menu->idmenu) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-ban"></i> Tandai Sold Out
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada menu tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Daftar Menu Sold Out --}}
    <h4 class="section-title"><i class="fas fa-times-circle"></i> Menu Sold Out</h4>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Jenis</th>
                    <th>Harga (Rp)</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $sold = $menus->filter(fn($m) => $m->is_soldout); @endphp
                @forelse($sold as $menu)
                    <tr class="table-light">
                        <td>{{ $menu->idmenu }}</td>
                        <td>
                            @if($menu->foto)
                                <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama_menu }}" 
                                     class="table-img" style="opacity: 0.6;">
                            @else
                                <div class="table-img-placeholder" style="opacity: 0.6;">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            {{ $menu->nama_menu }}
                            <span class="badge-soldout ms-2">SOLD OUT</span>
                        </td>
                        <td class="text-muted text-capitalize">{{ $menu->jenis ?? '-' }}</td>
                        <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <form action="{{ route('menu.toggleSoldOut', $menu->idmenu) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-check-circle"></i> Tandai Tersedia
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada menu sold out.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Edit Menu --}}
<div class="modal fade" id="modalEditMenu" tabindex="-1" aria-labelledby="modalEditMenuLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formEditMenu" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditMenuLabel"><i class="fas fa-pencil-alt"></i> Edit Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editNamaMenu" class="form-label">Nama Menu</label>
                        <input type="text" class="form-control" id="editNamaMenu" name="nama_menu" required>
                    </div>
                    <div class="mb-3">
                        <label for="editJenisMenu" class="form-label">Jenis</label>
                        <select class="form-select" id="editJenisMenu" name="jenis" required>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editHargaMenu" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="editHargaMenu" name="harga" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="editFotoMenu" class="form-label">Foto Menu</label>
                        <input type="file" class="form-control" id="editFotoMenu" name="foto" accept="image/*">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalEdit = new bootstrap.Modal(document.getElementById('modalEditMenu'));
        const formEdit = document.getElementById('formEditMenu');
        const inputNama = document.getElementById('editNamaMenu');
        const inputHarga = document.getElementById('editHargaMenu');
        const selectJenis = document.getElementById('editJenisMenu');

        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                inputNama.value = btn.dataset.nama;
                inputHarga.value = btn.dataset.harga;
                selectJenis.value = btn.dataset.jenis || 'makanan';
                formEdit.action = `/menu/${id}`; // Pastikan route ini benar
                modalEdit.show();
            });
        });
    });
</script>

</body>
</html>