<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Pro Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root { --primary: #2563eb; --bg-body: #f1f5f9; --sidebar-width: 260px; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: #0f172a; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #fff; padding: 2rem 1.5rem; position: fixed; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; z-index: 1000; }
        .nav-link { color: #64748b; font-weight: 500; padding: 0.8rem 1rem; border-radius: 0.75rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 12px; text-decoration: none; transition: all 0.2s; }
        .nav-link:hover { color: var(--primary); background: #eff6ff; }
        .nav-link.active { color: #fff; background: var(--primary); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }
        .card-pro { background: #fff; border-radius: 1.25rem; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 2rem; }
        .form-label { font-weight: 600; font-size: 0.75rem; color: #64748b; text-transform: uppercase; }
        .form-control { border-radius: 0.5rem; padding: 0.6rem 1rem; border: 1px solid #e2e8f0; }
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
        <a href="/admin" class="nav-link {{ Request::is('admin') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dasbor</a>
        <a href="/admin/laporan" class="nav-link {{ Request::is('admin/laporan*') ? 'active' : '' }}"><i class="fa-solid fa-chart-column"></i> Laporan Penjualan</a>
        <a href="/admin/leads" class="nav-link {{ Request::is('admin/leads*') ? 'active' : '' }}"><i class="fa-solid fa-address-book"></i> Klien Prospek</a>
        
        {{-- MENU KHUSUS SUPER ADMIN --}}
        @can('superadmin-only')
        <a href="{{ route('admin.users') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users-gear"></i> Kelola Admin
        </a>
        <a href="{{ route('admin.logs') }}" class="nav-link {{ Request::is('admin/logs*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left"></i> Audit Trail
        </a>
        @endcan

        <a href="/admin/pengaturan" class="nav-link {{ Request::is('admin/pengaturan*') ? 'active' : '' }}"><i class="fa-solid fa-gears"></i> Pengaturan</a>
    </ul>

    {{-- TOMBOL LOGOUT --}}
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
            <h3 class="fw-bold mb-0">Pengaturan</h3>
            <p class="text-muted">Kelola profil akun dan keamanan panel Anda.</p>
        </div>
        {{-- USER IDENTITY AREA --}}
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                <p class="mb-0 text-muted" style="font-size: 10px; text-transform: uppercase;">{{ Auth::user()->role }}</p>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" alt="user" class="rounded-circle border border-2 border-white shadow-sm" width="42">
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-pro shadow-sm" style="max-width: 600px;">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3">Profil Pengguna</h6>
                <div class="mb-3">
                    <label class="form-label">Nama Admin</label>
                    <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                </div>
            </div>

            <div class="mb-4 border-top pt-4">
                <h6 class="fw-bold text-primary mb-3">Keamanan</h6>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin ganti password">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">
                Simpan Perubahan
            </button>
        </form>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>