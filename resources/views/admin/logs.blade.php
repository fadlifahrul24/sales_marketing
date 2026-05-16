<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Trail | Pro Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root { --primary: #2563eb; --bg: #f8fafc; --sidebar-width: 260px; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: #0f172a; }
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; background: #fff; 
            position: fixed; border-right: 1px solid #e2e8f0; padding: 2rem 1.5rem; 
            display: flex; flex-direction: column; z-index: 1000; 
        }
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }
        .nav-link { 
            color: #64748b; font-weight: 500; padding: 0.8rem 1rem; 
            border-radius: 0.75rem; display: flex; align-items: center; 
            gap: 12px; text-decoration: none; margin-bottom: 0.5rem; 
        }
        .nav-link.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .card-pro { background: #fff; border: none; border-radius: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.75rem; }
        .badge-action { padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.7rem; text-transform: uppercase; }
        
        /* Pagination Styling agar sesuai tema biru */
        .pagination { margin-bottom: 0; gap: 5px; }
        .page-link { border-radius: 8px !important; border: none; color: var(--primary); background: #f1f5f9; }
        .page-item.active .page-link { background-color: var(--primary); color: white; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="brand-section d-flex align-items-center mb-5">
        <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
            <i class="fa-solid fa-bolt-lightning text-white fs-5"></i>
        </div>
        <div class="lh-1">
            <h5 class="fw-bold mb-0">PANEL</h5>
            <span class="fw-medium text-primary" style="font-size: 0.85rem;">PROFESIONAL</span>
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
        <li class="nav-item text-muted small fw-bold px-3 mt-3 mb-2" style="font-size: 10px; letter-spacing: 1px;">KONTROL SUPER</li>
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

        <li class="nav-item mt-3">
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
    <header class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold mb-0">Audit Trail</h3>
            <p class="text-muted">Rekam jejak aktivitas seluruh admin di panel</p>
        </div>
        <div class="d-flex align-items-center gap-3 ps-3 border-start">
            <div class="text-end d-none d-md-block">
                <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                <p class="mb-0 text-muted" style="font-size: 10px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" class="rounded-circle border border-2 border-white shadow-sm" width="42">
        </div>
    </header>

    <div class="card-pro">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3">Admin</th>
                        <th class="py-3">Aksi</th>
                        <th class="py-3">Detail Deskripsi</th>
                        <th class="py-3 text-center">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="px-4 small text-muted text-nowrap">
                            <i class="fa-regular fa-clock me-1"></i> {{ $log->created_at->diffForHumans() }}
                        </td>
                        <td>
                            <div class="fw-bold text-dark text-nowrap">{{ $log->user->name ?? 'System' }}</div>
                        </td>
                        <td>
                            <span class="badge-action bg-light text-primary border">{{ $log->action }}</span>
                        </td>
                        <td class="small text-secondary" style="min-width: 250px;">{{ $log->description }}</td>
                        <td class="text-center small font-monospace text-muted">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            <i class="fa-solid fa-database mb-2 fs-3 opacity-25"></i><br>
                            Belum ada riwayat aktivitas sistem.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>