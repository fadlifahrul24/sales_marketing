<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel | PRO PANEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; height: 100vh; display: flex; align-items: center; }
        .auth-card { background: #fff; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: none; overflow: hidden; width: 100%; max-width: 420px; margin: auto; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.95rem; }
        .form-control:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .btn-primary { border-radius: 12px; padding: 14px; font-weight: 700; background: #2563eb; border: none; transition: 0.3s; }
        .btn-primary:hover { background: #1e40af; transform: translateY(-2px); }
        .brand-icon { width: 48px; height: 48px; background: #2563eb; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="container p-4">
        <div class="auth-card p-4 p-md-5">
            <div class="brand-icon shadow-sm">
                <i class="fa-solid fa-bolt-lightning text-white fs-4"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Log In</h3>
            <p class="text-muted small mb-4">Akses sistem manajemen sales terpadu.</p>

            @if(session('success'))
                <div class="alert alert-success border-0 small py-2 mb-4" style="border-radius: 10px;">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 small py-2 mb-4" style="border-radius: 10px;">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase mb-1">Email Kerja</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted text-uppercase mb-1">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 shadow-sm mb-3">MASUK KE DASHBOARD</button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="small text-muted mb-0">Belum punya akses? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar Admin</a></p>
                <a href="/" class="small text-muted text-decoration-none d-block mt-2"><i class="fa-solid fa-house me-1"></i> Landing Page</a>
            </div>
        </div>
    </div>
</body>
</html>