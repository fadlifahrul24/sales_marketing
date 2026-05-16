<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin | PRO PANEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; height: 100vh; display: flex; align-items: center; }
        .auth-card { background: #fff; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: none; width: 100%; max-width: 480px; margin: auto; }
        .form-control { border-radius: 12px; padding: 10px 16px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.9rem; }
        .btn-primary { border-radius: 12px; padding: 12px; font-weight: 700; background: #2563eb; border: none; }
    </style>
</head>
<body>
    <div class="container p-4">
        <div class="auth-card p-4 p-md-5">
            <h3 class="fw-bold text-dark mb-1">Registrasi Akun</h3>
            <p class="text-muted small mb-4">Pengajuan akses admin untuk manajemen panel.</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase mb-1">Email Bisnis</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="small fw-bold text-muted text-uppercase mb-1">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted text-uppercase mb-1">Ulangi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                
                <div class="p-3 bg-light rounded-3 mb-4 border border-dashed text-center">
                    <small class="text-muted"><i class="fa-solid fa-shield-halved me-1"></i> Akun baru akan melalui tahap verifikasi manual oleh <strong>Super Admin</strong>.</small>
                </div>

                <button type="submit" class="btn btn-primary w-100 shadow-sm mb-3">AJUKAN AKSES ADMIN</button>
            </form>

            <div class="text-center mt-3">
                <p class="small text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>