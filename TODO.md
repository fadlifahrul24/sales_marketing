# TODO - Fitur Upload Foto Super Admin

- [x] (1) Tambah migration tabel penyimpanan foto
- [x] (2) Tambah model `SuperadminPhoto`
- [x] (3) Tambah route GET/POST untuk upload & list (middleware `can:superadmin-only`)
- [x] (4) Tambah method di `DashboardController` untuk upload + validasi mimes jpg/png
- [x] (5) Update view `resources/views/admin/dashboard.blade.php` (section upload tanpa halaman baru)

- [x] (6) Buat folder storage (pakai `storage:link`), lalu pandu command migrate
- [ ] (7) Test manual: upload berhasil & foto tampil
