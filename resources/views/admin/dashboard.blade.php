<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales & Marketing Dashboard | Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb; 
            --primary-dark: #1d4ed8;
            --bg-body: #f1f5f9;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- Sidebar Modern --- */
        .sidebar { 
            width: var(--sidebar-width);
            height: 100vh; 
            background: #fff; 
            padding: 2rem 1.5rem;
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand-section {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            letter-spacing: -1px;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link { 
            color: var(--text-muted); 
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-link:hover { color: var(--primary); background: #eff6ff; }
        .nav-link.active { color: #fff; background: var(--primary); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }

        /* --- Main Content --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2.5rem;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .card-pro { 
            background: #fff;
            border: none; 
            border-radius: 1.25rem; 
            box-shadow: 0 1px 2px rgba(0,0,0,0.03), 0 4px 6px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-pro:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.02);
        }

        .stat-icon-box {
            width: 54px;
            height: 54px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .text-stat-label {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .chart-container { padding: 1.5rem; }
        .table-container { padding: 1.75rem; }

        .badge-pro {
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.75rem;
        }
        .bg-success-subtle-pro { background-color: #dcfce7; color: #16a34a; }

        .bg-blue-subtle { background-color: #dbeafe; color: #2563eb; }
        .bg-green-subtle { background-color: #dcfce7; color: #16a34a; }
        .bg-purple-subtle { background-color: #f3e8ff; color: #9333ea; }
        .bg-orange-subtle { background-color: #ffedd5; color: #ea580c; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="brand-section d-flex align-items-center mb-5">
        <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
            <i class="fa-solid fa-bolt-lightning text-white fs-5"></i>
        </div>
        <div class="lh-1">
            <h5 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.5px; font-size: 1.1rem;">PANEL</h5>
            <span class="fw-medium text-primary" style="font-size: 0.85rem; letter-spacing: 1px;">PROFESIONAL</span>
        </div>
    </div>
    
    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item">
            <a href="/admin" class="nav-link {{ Request::is('admin') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dasbor
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/laporan" class="nav-link {{ Request::is('admin/laporan*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-column"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/leads" class="nav-link {{ Request::is('admin/leads*') ? 'active' : '' }}">
                <i class="fa-solid fa-address-book"></i> Klien Prospek
            </a>
        </li>

        @can('superadmin-only')
        <li class="nav-item">
            <a href="{{ route('admin.users') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear"></i> Kelola Admin
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.logs') }}" class="nav-link {{ Request::is('admin/logs*') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i> Audit Trail
            </a>
        </li>
        @endcan

        <li class="nav-item">
            <a href="/admin/pengaturan" class="nav-link {{ Request::is('admin/pengaturan*') ? 'active' : '' }}">
                <i class="fa-solid fa-gears"></i> Pengaturan
            </a>
        </li>
    </ul>

    <div class="mt-auto border-top pt-3">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 fw-bold">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar Sistem
            </button>
        </form>
    </div>
</nav>

<main class="main-content">
    <header class="topbar">
        <div>
            <p class="text-muted mb-0 small fw-medium">Halaman Ikhtisar</p>
            <h3 class="fw-bold mb-0">Performa Bisnis</h3>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-white border bg-white shadow-sm px-3 py-2 rounded-3 small fw-semibold">
                {{ date('d M Y') }}
            </button>
            <div class="d-flex align-items-center gap-3 ps-3 border-start">
                <div class="text-end d-none d-md-block">
                    <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                    <p class="mb-0 text-muted" style="font-size: 10px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" alt="user" class="rounded-circle border border-2 border-white shadow-sm" width="42">
            </div>
        </div>
    </header>

    <div class="mb-4">
        <div onclick="openSearch()" style="cursor: pointer; background: #fff; padding: 12px 20px; border-radius: 1rem; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#2563eb'">
            <i class="fa-solid fa-magnifying-glass text-primary"></i>
            <span class="text-muted small fw-medium"> Search: Ketik nama klien, produk, atau perusahaan...</span>
            <div class="ms-auto d-flex gap-1">
                <kbd style="background: #f1f5f9; color: #64748b; padding: 2px 6px; border-radius: 4px; font-size: 10px; border: 1px solid #e2e8f0; font-family: sans-serif;">/</kbd>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card card-pro p-4 h-100 d-flex flex-row align-items-center gap-3">
                <div class="stat-icon-box bg-blue-subtle"><i class="fa-solid fa-wallet"></i></div>
                <div><p class="text-stat-label">Total Revenue</p><h4 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-pro p-4 h-100 d-flex flex-row align-items-center gap-3">
                <div class="stat-icon-box bg-green-subtle"><i class="fa-solid fa-handshake"></i></div>
                <div><p class="text-stat-label">Kesepakatan Selesai</p><h4 class="fw-bold mb-0">{{ $recentSales->count() }} Transaksi</h4></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-pro p-4 h-100 d-flex flex-row align-items-center gap-3">
                <div class="stat-icon-box bg-purple-subtle"><i class="fa-solid fa-bullhorn"></i></div>
                <div><p class="text-stat-label">Prospek Baru</p><h4 class="fw-bold mb-0">{{ $activeLeads }} Klien</h4></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card card-pro p-4 h-100 d-flex flex-row align-items-center gap-3">
                <div class="stat-icon-box bg-orange-subtle"><i class="fa-solid fa-chart-line"></i></div>
                <div><p class="text-stat-label">Konversi %</p><h4 class="fw-bold mb-0">12.4%</h4></div>
            </div>
        </div>
    </div>

    @can('superadmin-only')
        <div class="row mb-5">
            <div class="col-12">
                <div class="card card-pro table-container shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold mb-0">Upload Foto (Super Admin)</h6>
                        <span class="text-muted small">Format: jpg, jpeg, png • Max 5MB</span>
                    </div>

                    <form action="{{ route('admin.superadmin-photos.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Pilih Foto</label>
                            <input type="file" name="photo" class="form-control" accept="image/*" required>
                            @error('photo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">
                                <i class="fa-solid fa-upload me-2"></i> Upload
                            </button>
                        </div>
                    </form>

                    <hr class="my-4"/>

                    <div>
                        <p class="text-muted small mb-3 fw-medium">Terakhir diupload:</p>
                        <div class="d-flex flex-wrap gap-3">
                            @php($photos = \App\Models\SuperadminPhoto::latest()->take(12)->get())
                            @forelse($photos as $photo)
                                <div class="border rounded-3 p-2" style="width: 140px;">
                                    <img src="{{ asset('storage/'.$photo->path) }}" alt="superadmin-photo" style="width:100%; height:90px; object-fit:cover; border-radius: 0.75rem;">
                                    <div class="small text-muted mt-2" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $photo->original_name }}
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted small">Belum ada foto yang diupload.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    <div class="row mb-5">
        <div class="col-12">
            <div class="card card-pro chart-container shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Tren Penjualan (4 Minggu Terakhir)</h5>
                    <a href="/admin/laporan" class="btn btn-sm btn-light border small text-muted fw-medium">Unduh Laporan</a>
                </div>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-pro table-container shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0">Aktivitas Transaksi Terbaru</h6>
                    <div class="d-flex gap-2">
                        <a href="/admin/leads" class="btn btn-sm btn-outline-primary fw-bold">Kelola Prospek</a>
                        <a href="/admin/sales/create" class="btn btn-sm btn-primary fw-bold">+ Penjualan Baru</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table custom-table table-hover mb-0">
                        <thead>
                            <tr class="text-muted small">
                                <th>PELANGGAN</th>
                                <th>DETAIL PRODUK</th>
                                <th>NOMINAL</th>
                                <th>TANGGAL</th>
                                <th>STATUS</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($sale->customer_name) }}&background=f1f5f9&color=64748b" class="rounded-circle" width="36">
                                        <span class="fw-semibold text-dark">{{ $sale->customer_name }}</span>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $sale->product_name }}</td>
                                <td class="fw-bold text-dark">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                                <td class="text-muted">{{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}</td>
                                <td><span class="badge-pro bg-success-subtle-pro">Success</span></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-light text-primary border" data-bs-toggle="modal" data-bs-target="#editSale{{ $sale->id }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        
                                        @can('superadmin-only')
                                        <form action="/admin/sales/{{ $sale->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                        @else
                                        <button class="btn btn-sm btn-light text-muted border disabled" title="Hanya Super Admin">
                                            <i class="fa-solid fa-lock"></i>
                                        </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted small">Belum ada aktivitas transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

@foreach($recentSales as $sale)
<div class="modal fade" id="editSale{{ $sale->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <form action="/admin/sales/{{ $sale->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold">Edit Transaksi Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nama Pelanggan</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ $sale->customer_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nama Produk</label>
                        <input type="text" name="product_name" class="form-control" value="{{ $sale->product_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control" value="{{ $sale->amount }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Transaksi</label>
                        <input type="date" name="sale_date" class="form-control" value="{{ $sale->sale_date }}" required>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div id="searchModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.7); z-index: 9999; backdrop-filter: blur(5px);">
    <div style="max-width: 650px; margin: 100px auto; background: #fff; border-radius: 1.25rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3); overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="padding: 20px; background: #f8fafc; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 15px;">
            <i class="fa-solid fa-magnifying-glass text-primary fs-4"></i>
            <input type="text" id="searchInput" placeholder="Cari apapun di sistem..." 
                   style="width: 100%; border: none; outline: none; background: transparent; font-size: 1.1rem; color: #1e293b; font-weight: 500;">
            <button onclick="closeSearch()" style="border:none; background:none; cursor:pointer;" class="text-muted"><i class="fa-solid fa-xmark fs-5"></i></button>
        </div>
        
        <div id="searchResults" style="max-height: 450px; overflow-y: auto; padding: 15px; background: #fff;">
            <div class="text-center p-5">
                <i class="fa-solid fa-keyboard text-light mb-3" style="font-size: 3rem;"></i>
                <p class="text-muted small">Ketik nama klien atau transaksi untuk mencari secara real-time...</p>
            </div>
        </div>

        <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #f1f5f9; display: flex; justify-content: center; gap: 20px; font-size: 11px; color: #94a3b8; font-weight: 600;">
            <span><i class="fa-solid fa-arrow-up-long me-1"></i><i class="fa-solid fa-arrow-down-long me-1"></i> Navigasi</span>
            <span><kbd style="background:#fff; color:#64748b; border:1px solid #e2e8f0; padding: 2px 4px;">Enter</kbd> Pilih</span>
            <span><kbd style="background:#fff; color:#64748b; border:1px solid #e2e8f0; padding: 2px 4px;">ESC</kbd> Tutup</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const searchModal = document.getElementById('searchModal');
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');

    function openSearch() {
        searchModal.style.display = 'block';
        setTimeout(() => { searchInput.focus(); }, 100);
    }

    function closeSearch() {
        searchModal.style.display = 'none';
        searchInput.value = '';
        searchResults.innerHTML = '<div class="text-center p-5"><p class="text-muted small">Ketik untuk mencari...</p></div>';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            openSearch();
        }
        if (e.key === 'Escape') closeSearch();
    });

    searchInput.addEventListener('input', function() {
        let q = this.value;
        if (q.length < 2) return;

        fetch(`/admin/global-search?q=${q}`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    searchResults.innerHTML = data.map(item => `
                        <a href="${item.url}" style="text-decoration: none; display: flex; justify-content: space-between; align-items: center; padding: 15px; border-radius: 12px; margin-bottom: 8px; border: 1px solid transparent; transition: all 0.2s;" onmouseover="this.style.background='#eff6ff'; this.style.borderColor='#dbeafe'" onmouseout="this.style.background='transparent'; this.style.borderColor='transparent'">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 40px; height: 40px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                                    <i class="fa-solid ${item.category === 'Penjualan' ? 'fa-wallet' : 'fa-user-tie'}"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 14px;">${item.title}</div>
                                    <div style="font-size: 12px; color: #64748b;">${item.desc}</div>
                                </div>
                            </div>
                            <span class="badge" style="background: ${item.category === 'Penjualan' ? '#dcfce7' : '#dbeafe'}; color: ${item.category === 'Penjualan' ? '#16a34a' : '#2563eb'}; font-size: 10px; font-weight: 800; border-radius: 6px;">${item.category}</span>
                        </a>
                    `).join('');
                } else {
                    searchResults.innerHTML = '<div class="text-center p-5 text-muted small">Data tidak ditemukan...</div>';
                }
            });
    });

    window.onclick = function(e) { if (e.target == searchModal) closeSearch(); }
</script>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)'); 
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Minggu 4 Lalu', 'Minggu 3 Lalu', 'Minggu 2 Lalu', 'Minggu Ini'],
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: {!! json_encode($salesData) !!}, 
                borderColor: '#2563eb',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: (v) => 'Rp ' + v.toLocaleString('id-ID'), color: '#64748b' }
                },
                x: { grid: { display: false }, ticks: { color: '#64748b' } }
            }
        }
    });
</script>
</body>
</html>