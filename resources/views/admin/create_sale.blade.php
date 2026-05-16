<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penjualan Baru | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --bg-body: #f1f5f9;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-dark);
            min-height: 100vh;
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
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .form-container {
            max-width: 500px;
            width: 100%;
        }

        .card { 
            border: none; 
            border-radius: 1.25rem; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            background: #fff;
            padding: 2rem;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .back-link {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover { color: var(--primary); }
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
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/admin" class="nav-link active">
                <i class="fa-solid fa-house"></i> Dasbor
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/laporan" class="nav-link">
                <i class="fa-solid fa-chart-column"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/leads" class="nav-link">
                <i class="fa-solid fa-address-book"></i> Klien Prospek
            </a>
        </li>
        <li class="nav-item">
            <a href="/admin/pengaturan" class="nav-link">
                <i class="fa-solid fa-gears"></i> Pengaturan
            </a>
        </li>
    </ul>
</nav>

<main class="main-content">
    <div class="form-container">
        <a href="/admin" class="back-link">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Kembali ke Dashboard
        </a>

        <div class="card">
            <h4 class="fw-bold mb-1">Input Penjualan</h4>
            <p class="text-muted small mb-4">Tambahkan data transaksi terbaru ke sistem.</p>

            <form action="/admin/sales" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="customer_name" class="form-label text-uppercase">Nama Pelanggan</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Masukkan nama pelanggan" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="product_name" class="form-label text-uppercase">Produk</label>
                    <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Nama produk yang terjual" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label text-uppercase">Nominal (IDR)</label>
                    <input type="number" class="form-control" id="amount" name="amount" placeholder="Contoh: 5000000" required>
                </div>

                <div class="mb-4">
                    <label for="sale_date" class="form-label text-uppercase">Tanggal Transaksi</label>
                    <input type="date" class="form-control" id="sale_date" name="sale_date" value="{{ date('Y-m-d') }}" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Penjualan</button>
            </form>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>