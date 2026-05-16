<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | Pro Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --bg-body: #f8fafc;
            --sidebar-width: 260px;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-dark); }

        /* Sidebar Styling */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; background: #fff; 
            padding: 2rem 1.5rem; position: fixed; top: 0; left: 0; 
            border-right: 1px solid #e2e8f0; z-index: 1000;
            display: flex; flex-direction: column;
        }

        .brand-section { margin-bottom: 3rem; }

        .nav-link { 
            color: var(--text-muted); font-weight: 500; padding: 0.8rem 1rem;
            border-radius: 0.75rem; margin-bottom: 0.5rem; display: flex;
            align-items: center; gap: 12px; transition: all 0.2s; text-decoration: none;
        }

        .nav-link:hover { color: var(--primary); background: #eff6ff; }
        .nav-link.active { color: #fff; background: var(--primary); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }

        .card-pro { 
            background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem; 
            box-shadow: 0 1px 2px rgba(0,0,0,0.03); padding: 1.5rem;
        }

        /* Summary Cards */
        .stat-card {
            border-left: 4px solid var(--primary);
        }

        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 2px solid #e2e8f0;
        }

        .form-label { font-size: 0.85rem; font-weight: 600; color: var(--text-muted); }
        .form-control { border-radius: 0.5rem; border: 1px solid #e2e8f0; padding: 0.6rem 1rem; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        /* Print Hiding */
        @media print {
            .sidebar, .card-pro form, .btn-export-group, header .btn-user-area {
                display: none !important;
            }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            .card-pro { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="brand-section d-flex align-items-center">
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
        
        {{-- MENU KHUSUS SUPER ADMIN --}}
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
    <header class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <p class="text-muted mb-1 small fw-medium text-uppercase" style="letter-spacing: 1px;">Sales Analytics</p>
            <h3 class="fw-bold mb-0">Laporan Penjualan</h3>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="btn-export-group me-3 pe-3 border-end">
                <button class="btn btn-outline-success fw-bold px-4 rounded-3 me-2 shadow-sm btn-sm" onclick="exportToExcel()">
                    <i class="fa-solid fa-file-excel me-2"></i> Excel
                </button>
                <button class="btn btn-outline-primary fw-bold px-4 rounded-3 shadow-sm btn-sm" onclick="window.print()">
                    <i class="fa-solid fa-print me-2"></i> Cetak
                </button>
            </div>
            {{-- USER PROFILE AREA --}}
            <div class="d-flex align-items-center gap-3 btn-user-area">
                <div class="text-end d-none d-md-block">
                    <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                    <p class="mb-0 text-muted" style="font-size: 10px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" alt="user" class="rounded-circle border border-2 border-white shadow-sm" width="42">
            </div>
        </div>
    </header>

    <div class="card-pro mb-4">
        <form action="/admin/laporan" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">RENTANG TANGGAL AWAL</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-calendar text-muted"></i></span>
                    <input type="date" name="start_date" class="form-control border-start-0" value="{{ $startDate }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">RENTANG TANGGAL AKHIR</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-calendar text-muted"></i></span>
                    <input type="date" name="end_date" class="form-control border-start-0" value="{{ $endDate }}">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                    <i class="fa-solid fa-magnifying-glass me-2"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="/admin/laporan" class="btn btn-light border w-100 fw-bold py-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card-pro stat-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">TOTAL PENDAPATAN</p>
                        <h2 class="fw-bold mb-0">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-wallet text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-pro stat-card shadow-sm" style="border-left-color: #10b981;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">VOLUME TRANSAKSI</p>
                        <h2 class="fw-bold mb-0">{{ $totalTransactions }} Transaksi</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fa-solid fa-receipt text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-pro px-0 pt-0 overflow-hidden shadow-sm">
        <div class="table-responsive">
            <table id="reportTable" class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="py-3 px-4">Nama Pelanggan</th>
                        <th class="py-3">Produk / Layanan</th>
                        <th class="py-3">Nominal Transaksi</th>
                        <th class="py-3">Tanggal Penjualan</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="px-4">
                            <div class="fw-bold text-dark">{{ $sale->customer_name }}</div>
                            <small class="text-muted">ID: #SLS-{{ 1000 + $sale->id }}</small>
                        </td>
                        <td class="fw-medium text-secondary">{{ $sale->product_name }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                        <td>
                            <div class="small fw-semibold text-muted">
                                <i class="fa-regular fa-calendar-check me-1"></i>
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d F Y') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                Success
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                            <p class="text-muted mb-0">Data transaksi tidak ditemukan untuk rentang waktu ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function exportToExcel() {
        const table = document.getElementById("reportTable");
        const html = table.outerHTML;
        const url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
        const downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        const date = new Date().toLocaleDateString('id-ID').replace(/\//g, '-');
        downloadLink.href = url;
        downloadLink.download = 'Laporan_Penjualan_' + date + '.xls';
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
</script>
</body>
</html>