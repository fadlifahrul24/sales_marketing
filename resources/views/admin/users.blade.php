<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Otoritas Admin | Pro Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root { --primary: #2563eb; --bg: #f1f5f9; --sidebar-width: 260px; }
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
            transition: all 0.2s;
        }
        
        .nav-link:hover { color: var(--primary); background: #eff6ff; }
        .nav-link.active { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(37,99,235,0.2); }
        
        .card-pro { background: #fff; border: none; border-radius: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.75rem; }
        .badge-status { padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }
        .bg-pending { background-color: #fef9c3; color: #854d0e; }
        .bg-active { background-color: #dcfce7; color: #16a34a; }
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
        <li class="nav-item"><a href="/admin" class="nav-link {{ Request::is('admin') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dasbor</a></li>
        <li class="nav-item"><a href="/admin/laporan" class="nav-link {{ Request::is('admin/laporan*') ? 'active' : '' }}"><i class="fa-solid fa-chart-column"></i> Laporan Penjualan</a></li>
        <li class="nav-item"><a href="/admin/leads" class="nav-link {{ Request::is('admin/leads*') ? 'active' : '' }}"><i class="fa-solid fa-address-book"></i> Klien Prospek</a></li>
        
        {{-- MENU KHUSUS SUPER ADMIN --}}
        @can('superadmin-only')
        <li class="nav-item">
            <a href="{{ route('admin.users') }}" class="nav-link active">
                <i class="fa-solid fa-users-gear"></i> Kelola Admin
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.logs') }}" class="nav-link {{ Request::is('admin/logs*') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i> Audit Trail
            </a>
        </li>
        @endcan

        <li class="nav-item mt-3"><a href="/admin/pengaturan" class="nav-link {{ Request::is('admin/pengaturan*') ? 'active' : '' }}"><i class="fa-solid fa-gears"></i> Pengaturan</a></li>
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
            <p class="text-muted mb-0 small fw-medium">Kontrol Otoritas</p>
            <h3 class="fw-bold mb-0">Manajemen Akun Admin</h3>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                <p class="mb-0 text-muted" style="font-size: 10px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" alt="user" class="rounded-circle border border-2 border-white shadow-sm" width="42">
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card-pro">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="py-3 px-4">Info Akun</th>
                        <th class="py-3 text-center">Status Akses</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=f1f5f9&color=64748b" class="rounded-circle" width="38">
                                <div>
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if($user->is_active)
                                <span class="badge-status bg-active">Aktif & Terverifikasi</span>
                            @else
                                <span class="badge-status bg-pending">Menunggu Approval</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(!$user->is_active)
                                <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary btn-sm px-4 fw-bold rounded-pill shadow-sm">Setujui Akses</button>
                                </form>
                            @else
                                <span class="text-muted small fw-medium"><i class="fa-solid fa-circle-check text-success"></i> Akses Terbuka</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center py-5 text-muted">Belum ada pendaftar admin baru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>