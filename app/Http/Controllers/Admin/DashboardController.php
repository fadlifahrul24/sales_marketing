<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Lead;
use App\Models\User;
use App\Models\ActivityLog; // Ditambahkan untuk Audit Trail
use App\Mail\NewLeadNotification; // Ditambahkan untuk Notifikasi Email
use App\Models\SuperadminPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail; // Ditambahkan untuk Facade Mail
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * FUNGSI HELPER: Mencatat Aktivitas ke Database (Audit Trail)
     * Ditambahkan untuk mendukung fitur Log Aktivitas.
     */
    private function logActivity($action, $description)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * FITUR CANGGIH: Magic Global Search (Spotlight)
     * Mencari data secara real-time di tabel Sales dan Leads.
     */
    public function globalSearch(Request $request)
    {
        $query = $request->get('q');
        
        // Hanya cari jika input lebih dari 1 karakter
        if (strlen($query) < 2) return response()->json([]);

        // 1. Cari di data Penjualan
        $sales = Sale::where('customer_name', 'LIKE', "%{$query}%")
                    ->orWhere('product_name', 'LIKE', "%{$query}%")
                    ->take(5)->get()->map(function($item) {
                        return [
                            'title' => $item->customer_name,
                            'category' => 'Penjualan',
                            'desc' => $item->product_name . ' - Rp ' . number_format($item->amount, 0, ',', '.'),
                            'url' => '/admin/sales-report?start_date=' . $item->sale_date // Link ke laporan
                        ];
                    });

        // 2. Cari di data Leads
        $leads = Lead::where('client_name', 'LIKE', "%{$query}%")
                    ->orWhere('company_name', 'LIKE', "%{$query}%")
                    ->take(5)->get()->map(function($item) {
                        return [
                            'title' => $item->client_name,
                            'category' => 'Prospek (Leads)',
                            'desc' => $item->company_name . ' (' . $item->phone . ')',
                            'url' => '/admin/leads' // Link ke halaman leads
                        ];
                    });

        // Gabungkan hasil pencarian
        $results = $sales->merge($leads);
        
        return response()->json($results);
    }

    public function index()
    {
        // 1. Mengambil ringkasan data statis
        $totalRevenue = Sale::where('status', 'success')->sum('amount');
        $activeLeads = Lead::where('status', 'new')->count();
        $recentSales = Sale::latest()->take(5)->get();

        // 2. LOGIKA GRAFIK DINAMIS: Hitung pendapatan 4 minggu terakhir
        $salesData = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();

            $weeklySum = Sale::where('status', 'success')
                ->whereBetween('sale_date', [$startOfWeek, $endOfWeek])
                ->sum('amount');
            
            $salesData[] = $weeklySum;
        }

        return view('admin.dashboard', compact('totalRevenue', 'activeLeads', 'recentSales', 'salesData'));
    }

    public function createSale()
    {
        return view('admin.create_sale');
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'product_name'  => 'required|string|max:255',
            'amount'        => 'required|numeric',
            'sale_date'     => 'required|date',
        ]);

        $sale = Sale::create([
            'customer_name' => $request->customer_name,
            'product_name'  => $request->product_name,
            'amount'        => $request->amount,
            'sale_date'     => $request->sale_date,
            'status'        => 'success', 
        ]);

        // LOG: Catat penjualan baru
        $this->logActivity('Tambah Penjualan', 'Menambah transaksi baru untuk ' . $request->customer_name . ' senilai Rp ' . number_format($request->amount, 0, ',', '.'));

        return redirect('/admin')->with('success', 'Data penjualan berhasil ditambahkan!');
    }

    public function updateSale(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'product_name'  => 'required|string|max:255',
            'amount'        => 'required|numeric',
            'sale_date'     => 'required|date',
        ]);

        $sale = Sale::findOrFail($id);
        $sale->update([
            'customer_name' => $request->customer_name,
            'product_name'  => $request->product_name,
            'amount'        => $request->amount,
            'sale_date'     => $request->sale_date,
        ]);

        // LOG: Catat pembaruan transaksi
        $this->logActivity('Update Penjualan', 'Memperbarui data transaksi milik ' . $sale->customer_name);

        return redirect('/admin')->with('success', 'Data transaksi berhasil diperbarui!');
    }

    public function destroySale($id)
    {
        if (Gate::denies('superadmin-only')) {
            return back()->with('error', 'Akses Ditolak: Hanya Super Admin yang diperbolehkan menghapus transaksi.');
        }

        $sale = Sale::findOrFail($id);
        
        // LOG: Catat penghapusan sebelum data hilang
        $this->logActivity('Hapus Penjualan', 'Menghapus transaksi ' . $sale->customer_name . ' senilai Rp ' . number_format($sale->amount, 0, ',', '.'));

        $sale->delete();
        return redirect('/admin')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function leads()
    {
        $allLeads = Lead::latest()->get();
        $activeLeadsCount = Lead::where('status', 'new')->count();
        return view('admin.leads', compact('allLeads', 'activeLeadsCount'));
    }

    public function storeLead(Request $request)
    {
        $request->validate([
            'client_name'      => 'required|string|max:255',
            'source'           => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'status'           => 'required|string',
            'email'            => 'required|email|unique:leads,email',
            'company_name'     => 'required|string',
            'job_title'        => 'required|string',
            'budget_range'     => 'required|string',
            'message_detail'   => 'required|string',
            'bubur_team'       => 'required|string',
            'alien_belief'     => 'required|string',
            'gabut_level'      => 'required|numeric',
        ]);

        // 1. Simpan Lead ke Database
        $lead = Lead::create($request->all());

        // 2. KIRIM NOTIFIKASI EMAIL
        try {
            // Masukkan email tujuan yang akan menerima notifikasi ini
            Mail::to('email_tujuan_kamu@gmail.com')->send(new NewLeadNotification($lead));
        } catch (\Exception $e) {
            // Jika email gagal, catat error di log aplikasi agar sistem tidak crash
            \Log::error("Gagal mengirim email notifikasi: " . $e->getMessage());
        }

        // 3. LOG: Catat prospek baru ke Audit Trail
        $this->logActivity('Tambah Prospek', 'Mencatat prospek klien baru: ' . $request->client_name . ' (Email notifikasi dikirim)');

        return redirect('/admin/leads')->with('success', 'Calon pelanggan baru berhasil dicatat dan notifikasi telah dikirim!');
    }

    public function updateLead(Request $request, $id)
    {
        $request->validate([
            'client_name'      => 'required|string|max:255',
            'source'           => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'email'            => 'required|email|unique:leads,email,' . $id,
            'company_name'     => 'required|string',
        ]);

        $lead = Lead::findOrFail($id);
        $lead->update($request->all());

        // LOG: Catat update prospek
        $this->logActivity('Update Prospek', 'Memperbarui data prospek ' . $lead->client_name);

        return redirect('/admin/leads')->with('success', 'Data klien prospek berhasil diperbarui!');
    }

    public function destroyLead($id)
    {
        if (Gate::denies('superadmin-only')) {
            return back()->with('error', 'Akses Ditolak: Hanya Super Admin yang diperbolehkan menghapus prospek.');
        }

        $lead = Lead::findOrFail($id);
        
        // LOG: Catat penghapusan prospek
        $this->logActivity('Hapus Prospek', 'Menghapus data klien prospek: ' . $lead->client_name);

        $lead->delete();
        return redirect('/admin/leads')->with('success', 'Data klien prospek berhasil dihapus!');
    }

    public function convertLead(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        Sale::create([
            'customer_name' => $lead->client_name,
            'product_name'  => 'Closing via CRM (' . $lead->source . ')',
            'amount'        => $request->amount,
            'sale_date'     => now(),
            'status'        => 'success',
        ]);

        // LOG: Catat keberhasilan closing
        $this->logActivity('Closing Deal', 'Mengonversi prospek ' . $lead->client_name . ' menjadi penjualan Rp ' . number_format($request->amount, 0, ',', '.'));

        $lead->delete();
        return redirect('/admin')->with('success', 'Prospek ' . $lead->client_name . ' berhasil dikonversi menjadi Penjualan!');
    }

    public function salesReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Sale::query();
        if ($startDate && $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate]);
        }

        $sales = $query->latest()->get();
        $totalAmount = $sales->sum('amount');
        $totalTransactions = $sales->count();

        return view('admin.sales_report', compact('sales', 'totalAmount', 'totalTransactions', 'startDate', 'endDate'));
    }

    public function settings()
    {
        return view('admin.pengaturan');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $this->logActivity('Ganti Password', 'User memperbarui password keamanan panel.');
        }

        $user->save();

        // LOG: Catat update profil
        $this->logActivity('Update Profil', 'Memperbarui informasi dasar profil.');

        return redirect()->back()->with('success', 'Pengaturan profil dan keamanan berhasil diperbarui!');
    }

    // --- FITUR KHUSUS: MANAJEMEN OTORITAS (SUPER ADMIN ONLY) ---

    public function manageUsers()
    {
        if (Gate::denies('superadmin-only')) {
            return abort(403, 'Akses Ditolak: Anda bukan Super Admin.');
        }

        $users = User::where('id', '!=', Auth::id())
                    ->orderBy('is_active', 'asc')
                    ->latest()
                    ->get();

        return view('admin.users', compact('users'));
    }

    public function approveUser($id)
    {
        if (Gate::denies('superadmin-only')) {
            return abort(403);
        }

        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);

        // LOG: Catat pemberian akses
        $this->logActivity('Approve User', 'Memberikan akses admin kepada: ' . $user->name);

        return back()->with('success', 'Akses Admin untuk ' . $user->name . ' telah diaktifkan!');
    }

    /**
     * Menampilkan Halaman Audit Trail (Log Aktivitas)
     */
    public function showLogs()
    {
        if (Gate::denies('superadmin-only')) {
            return abort(403);
        }

        $logs = ActivityLog::with('user')->latest()->paginate(15);
        return view('admin.logs', compact('logs'));
    }

    /**
     * UPLOAD FOTO SUPER ADMIN (hanya untuk super admin)
     */
    public function storeSuperadminPhoto(Request $request)
    {
        if (Gate::denies('superadmin-only')) {
            return back()->with('error', 'Akses Ditolak: Hanya Super Admin yang dapat mengupload foto.');
        }

        $request->validate([
            'photo' => 'required|file|image|mimes:jpg,jpeg,png|max:5120',
            // max 5MB
        ], [
            'photo.image' => 'File harus berupa gambar (jpg/jpeg/png).',
            'photo.mimes' => 'Format file harus jpg, jpeg, atau png.',
            'photo.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $file = $request->file('photo');
        $originalName = $file->getClientOriginalName();

        $relativePath = $file->storeAs(
            'superadmin-photos',
            uniqid('photo_') . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', $originalName),
            'public'
        );

        SuperadminPhoto::create([
            'uploaded_by' => Auth::id(),
            'path' => $relativePath,
            'original_name' => $originalName,
        ]);

        // LOG: Catat upload foto
        $this->logActivity('Upload Foto Super Admin', 'Mengupload foto: ' . ($originalName ?: 'tanpa nama file'));

        return back()->with('success', 'Foto berhasil diupload!');
    }
}