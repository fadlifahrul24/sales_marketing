<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Leads | Pro Panel</title>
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
            background: #fff; border: none; border-radius: 1.25rem; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1.75rem;
        }

        .badge-status { padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 600; font-size: 0.75rem; }
        .bg-new { background-color: #fef9c3; color: #854d0e; } 
        
        .form-control, .form-select { border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #e2e8f0; font-size: 0.9rem; }

        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            transition: all 0.2s;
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

    {{-- TOMBOL LOGOUT DINAMIS --}}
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
            <p class="text-muted mb-0 small fw-medium">Halaman Leads</p>
            <h3 class="fw-bold mb-0">Manajemen Prospek</h3>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalLead">
                <i class="fa-solid fa-plus me-2"></i> Tambah Prospek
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

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card-pro">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th class="py-3 px-4 text-uppercase">Calon Klien</th>
                        <th class="py-3 text-uppercase">Instansi / Jabatan</th>
                        <th class="py-3 text-uppercase">Budget / Parameter</th>
                        <th class="py-3 text-center text-uppercase">Status</th>
                        <th class="py-3 text-center text-uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allLeads as $lead)
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($lead->client_name) }}&background=eff6ff&color=2563eb" class="rounded-circle" width="35">
                                <div>
                                    <div class="fw-semibold">{{ $lead->client_name }}</div>
                                    <small class="text-muted">{{ $lead->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $lead->company_name ?? '-' }}</div>
                            <small class="badge bg-light text-dark border fw-normal">{{ $lead->job_title ?? 'Staff' }}</small>
                        </td>
                        <td>
                            <div class="small fw-bold text-primary">{{ $lead->budget_range ?? '-' }}</div>
                            <small class="text-muted">Metode: {{ $lead->bubur_team ?? '?' }}</small>
                        </td>
                        <td class="text-center"><span class="badge-status bg-new">Prospek Baru</span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                {{-- WHATSAPP QUICK CHAT --}}
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}?text=Halo%20{{ urlencode($lead->client_name) }},%20saya%20Fadli%20dari%20Panel%20Profesional.%20Ingin%20menindaklanjuti%20permintaan%20Anda%20mengenai%20layanan%20kami." 
                                   target="_blank" class="btn btn-sm btn-light text-success border btn-action" title="Chat WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>

                                <button class="btn btn-sm btn-success text-white border-0 btn-action shadow-sm" title="Closing Deal" data-bs-toggle="modal" data-bs-target="#convertModal{{ $lead->id }}">
                                    <i class="fa-solid fa-handshake"></i>
                                </button>

                                <button class="btn btn-sm btn-light text-primary border btn-action" title="Edit Data" data-bs-toggle="modal" data-bs-target="#editModal{{ $lead->id }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                
                                {{-- PROTEKSI TOMBOL HAPUS --}}
                                @can('superadmin-only')
                                <form action="/admin/leads/{{ $lead->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data prospek ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger border btn-action" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <div class="btn-action bg-light text-muted border small" title="Hanya Super Admin">
                                    <i class="fa-solid fa-lock" style="font-size: 10px;"></i>
                                </div>
                                @endcan
                            </div>
                        </td>
                    </tr>

                    {{-- MODAL EDIT LEAD --}}
                    <div class="modal fade" id="editModal{{ $lead->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow" style="border-radius: 1.25rem;">
                                <form action="/admin/leads/{{ $lead->id }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header border-0 px-4 pt-4">
                                        <h5 class="fw-bold">Edit Data Prospek</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body px-4 pb-4">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap</label>
                                                <input type="text" name="client_name" class="form-control" value="{{ $lead->client_name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">Email Bisnis</label>
                                                <input type="email" name="email" class="form-control" value="{{ $lead->email }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">No. WhatsApp</label>
                                                <input type="text" name="phone" class="form-control" value="{{ $lead->phone }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">Nama Perusahaan</label>
                                                <input type="text" name="company_name" class="form-control" value="{{ $lead->company_name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">Sumber</label>
                                                <input type="text" name="source" class="form-control" value="{{ $lead->source }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>Prospek Baru</option>
                                                    <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Dihubungi</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 px-4 pb-4">
                                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">Update Data Prospek</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL CONVERT TO SALE --}}
                    <div class="modal fade" id="convertModal{{ $lead->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
                                <form action="/admin/leads/convert/{{ $lead->id }}" method="POST">
                                    @csrf
                                    <div class="modal-header border-0 px-4 pt-4">
                                        <h5 class="fw-bold text-success">Closing Deal!</h5>
                                    </div>
                                    <div class="modal-body px-4">
                                        <p class="small text-muted mb-3">Masukkan nominal transaksi untuk <strong>{{ $lead->client_name }}</strong></p>
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold">NOMINAL PENJUALAN (RP)</label>
                                            <input type="number" name="amount" class="form-control" placeholder="Contoh: 5000000" required autofocus>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 px-4 pb-4">
                                        <button type="submit" class="btn btn-success text-white w-100 py-2 fw-bold rounded-3">Konversi ke Penjualan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted small">Belum ada data calon pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

{{-- MODAL TAMBAH LEAD MANUAL --}}
<div class="modal fade" id="modalLead" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <form action="/admin/leads" method="POST">
                @csrf
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold">Catat Prospek Baru (Manual)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap *</label>
                            <input type="text" name="client_name" class="form-control" placeholder="Masukkan nama klien" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Email Bisnis *</label>
                            <input type="email" name="email" class="form-control" placeholder="kantor@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Sumber Datang *</label>
                            <input type="text" name="source" class="form-control" placeholder="WhatsApp / Instagram" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">No. WhatsApp *</label>
                            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxx" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nama Perusahaan *</label>
                            <input type="text" name="company_name" class="form-control" placeholder="PT / CV" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Jabatan *</label>
                            <select name="job_title" class="form-select" required>
                                <option value="Owner">Owner</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Budget *</label>
                            <select name="budget_range" class="form-select" required>
                                <option value="< 10jt">< 10jt</option>
                                <option value="10jt - 50jt">10jt-50jt</option>
                                <option value="> 50jt">> 50jt</option>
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
                            <input type="number" name="gabut_level" class="form-control" min="1" max="10" value="1" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Detail Kebutuhan *</label>
                            <textarea name="message_detail" class="form-control" rows="3" placeholder="Apa yang bisa kami bantu?" required></textarea>
                        </div>
                        
                        <input type="hidden" name="status" value="new">
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">Simpan Data Prospek</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>