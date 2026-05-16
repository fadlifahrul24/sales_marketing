<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing & Sales Intelligence | Pro Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --info: #6366f1;
            --bg: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* --- Navbar Clean --- */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
        }

        /* --- Animated Mesh Background --- */
        .mesh-bg {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 500px;
            background: radial-gradient(circle at 70% 20%, rgba(37, 99, 235, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.05) 0%, transparent 50%);
            z-index: -1;
        }

        /* --- Hero Header --- */
        .hero-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 4rem;
            box-shadow: 0 20px 50px rgba(0,0,0,0.02);
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .section-tag {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        /* --- Stats Card --- */
        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 1.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.05);
        }

        .icon-square {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 1.25rem;
        }

        .sparkline-container {
            height: 40px;
            width: 80px;
            position: absolute;
            top: 25px; right: 25px;
        }
        .sparkline-svg {
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 150;
            stroke-dashoffset: 150;
            animation: draw 2s forwards ease-in-out;
        }
        @keyframes draw { to { stroke-dashoffset: 0; } }

        .data-box {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
        }

        .list-item {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            transition: 0.2s;
        }
        .list-item:hover { background: var(--bg); }

        .cta-blue-box {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            border-radius: 24px;
            padding: 2.5rem;
            color: #fff;
            height: 100%;
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.2);
        }

        .btn-white {
            background: #fff;
            color: var(--primary);
            font-weight: 700;
            border-radius: 12px;
            padding: 12px 24px;
            text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center;
            transition: 0.3s;
            border: none;
        }
        .btn-white:hover { transform: scale(1.05); box-shadow: 0 10px 20px rgba(255,255,255,0.2); }

        .form-control, .form-select {
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 0.75rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            border-color: var(--primary);
        }
    </style>
</head>
<body>

    <div class="mesh-bg"></div>

    <nav class="navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="bg-primary rounded-3 p-2 me-2 shadow-sm d-flex align-items-center justify-content-center" style="width:34px; height:34px;">
                    <i class="fa-solid fa-bolt text-white fs-6"></i>
                </div>
                <span class="fw-bold tracking-tight">PRO<span class="text-primary">PANEL</span></span>
            </a>
            <div class="d-flex gap-2">
                <a href="/admin" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm">Dashboard</a>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container mt-4" data-aos="fade-down">
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center py-3" style="border-radius: 16px;">
            <i class="fa-solid fa-circle-check fs-4 me-3 text-success"></i>
            <div>
                <strong class="d-block text-success">Pengiriman Berhasil!</strong>
                <span class="small text-dark">{{ session('success') }}</span>
            </div>
        </div>
    </div>
    @endif

    <main class="container my-5">
        <div class="hero-card" data-aos="fade-down">
            <span class="section-tag">Sales Intelligence</span>
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-800 mb-2" style="letter-spacing: -2px;">Ringkasan Marketing & Sales</h1>
                    <p class="text-muted fs-5 mb-0">Visualisasi performa profit dan data prospek yang tercatat secara periodik.</p>
                    
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-primary fw-bold px-4 py-2 rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#modalRegisterLead">
                            <i class="fa-solid fa-user-plus me-2"></i>Daftar Prospek Baru
                        </button>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="d-inline-flex align-items-center p-3 rounded-4 border bg-light shadow-sm">
                        <i class="fa-solid fa-calendar-check text-primary me-3 fs-3"></i>
                        <div class="text-start">
                            <small class="text-muted d-block fw-bold small text-uppercase">Update Terakhir</small>
                            <span class="fw-bold">{{ date('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="sparkline-container">
                        <svg class="sparkline-svg" viewBox="0 0 100 40"><path d="M0,35 Q20,5 40,30 T80,10 T100,20" stroke="var(--primary)"/></svg>
                    </div>
                    <div class="icon-square bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-coins"></i></div>
                    <small class="text-muted fw-bold text-uppercase small" style="letter-spacing: 1px;">Total Revenue</small>
                    <h2 class="fw-800 my-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</h2>
                    <div class="text-success small fw-bold"><i class="fa-solid fa-arrow-trend-up"></i> +12.4% vs Bulan Lalu</div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="sparkline-container">
                        <svg class="sparkline-svg" viewBox="0 0 100 40"><path d="M0,25 L20,20 L40,30 L60,10 L80,15 L100,5" stroke="var(--success)"/></svg>
                    </div>
                    <div class="icon-square bg-success bg-opacity-10 text-success"><i class="fa-solid fa-check-double"></i></div>
                    <small class="text-muted fw-bold text-uppercase small" style="letter-spacing: 1px;">Deal Terverifikasi</small>
                    <h2 class="fw-800 my-1">{{ $totalTransactions }} Transaksi</h2>
                    <div class="text-success small fw-bold"><i class="fa-solid fa-shield-check"></i> Seluruh data aman</div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="sparkline-container">
                        <svg class="sparkline-svg" viewBox="0 0 100 40"><path d="M0,35 L25,30 L50,15 L75,20 L100,5" stroke="var(--info)"/></svg>
                    </div>
                    <div class="icon-square bg-info bg-opacity-10 text-info"><i class="fa-solid fa-users-viewfinder"></i></div>
                    <small class="text-muted fw-bold text-uppercase small" style="letter-spacing: 1px;">Marketing Leads</small>
                    <h2 class="fw-800 my-1">{{ $totalLeads }} Kontak</h2>
                    <div class="text-info small fw-bold"><i class="fa-solid fa-bullseye"></i> Potensi Prospek Tinggi</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="data-box h-100">
                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light">
                        <h6 class="fw-bold m-0"><i class="fa-solid fa-microchip me-2 text-primary"></i>Metrik Operasional</h6>
                        <a href="/admin" class="btn btn-sm btn-white border px-3">Lihat Detail</a>
                    </div>
                    <div class="list-item">
                        <span class="text-muted fw-bold small text-uppercase">Efisiensi Konversi</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">OPTIMIZED</span>
                    </div>
                    <div class="list-item">
                        <span class="text-muted fw-bold small text-uppercase">Sistem Server</span>
                        <span class="fw-bold small">Cloud Node v2.0</span>
                    </div>
                    <div class="list-item border-0">
                        <span class="text-muted fw-bold small text-uppercase">Sinkronisasi</span>
                        <span class="text-warning fw-800 small"><i class="fa-solid fa-rotate-right fa-spin me-1"></i> REAL-TIME</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="cta-blue-box">
                    <div>
                        <h3 class="fw-800 mb-3" style="letter-spacing: -1px;">Analisis Lanjutan</h3>
                        <p class="opacity-75 mb-4" style="line-height: 1.6;">Gunakan panel admin untuk mengelola database pelanggan, mencetak invoice otomatis, dan mengatur strategi harian.</p>
                    </div>
                    <a href="/admin" class="btn-white w-100">
                        Akses Panel Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalRegisterLead" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 32px; border: none; overflow: hidden;">
                <div class="modal-header border-0 pt-4 px-4">
                    <h4 class="fw-800 mb-0" style="letter-spacing: -1px;">Registrasi Klien Prospek</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('leads.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap *</label>
                                <input type="text" name="client_name" class="form-control" placeholder="Nama entitas" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">No. WhatsApp *</label>
                                <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Email Bisnis *</label>
                                <input type="email" name="email" class="form-control" placeholder="kantor@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Nama Instansi/PT *</label>
                                <input type="text" name="company_name" class="form-control" placeholder="Nama organisasi" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Posisi Jabatan *</label>
                                <select name="job_title" class="form-select" required>
                                    <option value="" disabled selected>Pilih...</option>
                                    <option value="Owner">Pemilik/CEO</option>
                                    <option value="Manager">Manajerial</option>
                                    <option value="Staff">Fungsional/Staff</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Estimasi Budget *</label>
                                <select name="budget_range" class="form-select" required>
                                    <option value="" disabled selected>Pilih...</option>
                                    <option value="< 10jt">< 10jt</option>
                                    <option value="10jt - 50jt">10jt - 50jt</option>
                                    <option value="> 50jt">> 50jt</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Sumber Info *</label>
                                <select name="discovery_source" class="form-select" required>
                                    <option value="Google">Google Search</option>
                                    <option value="Sosial Media">Sosial Media</option>
                                    <option value="Rekan">Rekomendasi Rekan</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Preferensi Konsumsi *</label>
                                <select name="bubur_team" class="form-select" required>
                                    <option value="Diaduk">Metode Diaduk</option>
                                    <option value="Tidak Diaduk">Metode Tidak Diaduk</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Validasi Ekstraterestrial *</label>
                                <select name="alien_belief" class="form-select" required>
                                    <option value="Ya">Terverifikasi</option>
                                    <option value="Tidak">Tidak Terverifikasi</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Indeks Prioritas (1-10) *</label>
                                <input type="number" name="gabut_level" class="form-control" min="1" max="10" placeholder="Skala 1-10" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted text-uppercase">Detail Kebutuhan Layanan *</label>
                                <textarea name="message_detail" class="form-control" rows="3" placeholder="Ceritakan detail permintaan layanan Anda secara komprehensif..." required></textarea>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow" style="border-radius: 16px;">
                                SUBMIT DATA KE SISTEM <i class="fa-solid fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0 pb-4 text-center d-block">
                    <small class="text-muted"><i class="fa-solid fa-lock me-1"></i> Seluruh data diproses secara terenkripsi oleh Intelligence System.</small>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-5 mt-5">
        <div class="container border-top pt-4 text-center">
            <p class="text-muted small fw-800" style="letter-spacing: 2px;">PRO PANEL &copy; {{ date('Y') }} — DATA INTELLIGENCE SYSTEM</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>