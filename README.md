<<<<<<< HEAD
# Kas Tabungan — PHP Native

Ringkasan singkat

- Aplikasi web pencatatan kas/tabungan anak sekolah, dibuat dengan PHP native (tanpa framework) dan MySQL (PDO).
- Dua peran: SUPER (admin sekolah) dan WALI (wali kelas). UI minimal, hitam-putih, dan responsif.

Daftar fitur utama

- Otentikasi berbasis session (login/logout).
- Role-based access: SUPER mengelola akun WALI dan melihat seluruh data; WALI hanya mengelola kelas sendiri.
- CRUD Siswa (tambah/edit/hapus).
- Transaksi: SETOR dan TARIK; riwayat transaksi, edit dan hapus transaksi.
- Laporan: saldo per siswa dan ringkasan kas sekolah.
- Semua saldo dihitung dari tabel transaksi (tidak menyimpan saldo di tabel siswa).
- Offline-friendly table: local simple-datatable (assets/js) — tidak bergantung pada CDN.

Struktur folder (ringkasan)

- `auth/` — login, proses login, register_wali (modal pendaftaran dari halaman login).
- `middleware/` — pemeriksaan session dan helper role.
- `config/` — `database.php` (koneksi PDO).
- `assets/` — CSS dan JS (local datatable, style, jquery shim).
- `users/` — manajemen akun WALI (SUPER only).
- `siswa/` — CRUD siswa.
- `transaksi/` — `setor.php`, `tarik.php`, `riwayat.php`, edit & hapus.
- `laporan/` — laporan saldo dan kas.
- `sql/` — `init.sql` (DDL + seed example).

Alur utama penggunaan

1. Instalasi & Database
   - Salin folder `kas_tabungan` ke XAMPP `htdocs` (contoh: `C:\xampp\htdocs\kas_tabungan`).
   - Import `sql/init.sql` ke MySQL (phpMyAdmin atau mysql client). File membuat database/tabel dan menambahkan sample data.
   - Sesuaikan koneksi di `config/database.php` (host, dbname, user, pass).

2. Login
   - Akses: `http://localhost/kas_tabungan/auth/login.php` atau `http://localhost/kas_tabungan/` (index mengarahkan ke dashboard jika sudah login).
   - SUPER dapat membuat/mereset WALI dan melihat semua data. WALI hanya melihat/manipulasi siswa dan transaksi untuk kelas mereka.

3. Mengelola siswa
   - SUPER/WALI (sesuai izin) menambah, mengedit, atau menghapus siswa lewat `siswa/`.

4. Transaksi (Setor/Tarik)
   - Pada saat menyetor atau menarik, sistem menyimpan record ke tabel `transaksi`.
   - Saldo dihitung on-the-fly: SUM(CASE WHEN jenis='SETOR' THEN jumlah ELSE -jumlah END).
   - Edit/hapus transaksi melakukan pengecekan agar saldo tidak menjadi negatif: operasi yang menyebabkan saldo < 0 ditolak.

5. Riwayat & Laporan
   - `transaksi/riwayat.php` menampilkan daftar transaksi dengan paging/search yang di-render oleh `assets/js/simple-datatable.js`.
   - `laporan/` menyediakan ringkasan saldo per siswa dan total kas sekolah.

Catatan keamanan & perbaikan yang disarankan

- Password di-hash menggunakan `password_hash()`; verifikasi dengan `password_verify()`.
- Saat ini ada endpoint pendaftaran wali (`auth/register_wali.php`) yang dapat dipanggil dari modal login; untuk produksi, batasi akses ini (SUPER-only) atau tambahkan token/CSRF.
- Belum ada CSRF protection, audit log (siapa yang mengubah apa), atau rate-limiting — pertimbangkan menambahkan.
- Validasi server-side sudah diterapkan pada beberapa tempat, tetapi perlu diperkuat (input sanitization & prepared statements sudah digunakan via PDO).

Catatan teknis singkat

- Koneksi DB: `config/database.php` (mengembalikan PDO). Sesuaikan kredensial.
- SQL init: `sql/init.sql` — jalankan sekali untuk membuat DB dan sample data.
- Local datatable: `assets/js/simple-datatable.js` menyediakan search, ordering, numbered paging, and info; styling di `assets/css/dataTables.local.css`.

Credensial contoh (di seed SQL)

- SUPER: username/test (lihat `sql/init.sql` untuk user dan password hash sample).

Langkah cepat menjalankan (XAMPP)

1. Pastikan Apache+MySQL berjalan di XAMPP.
2. Tempel folder `kas_tabungan` ke `C:\xampp\htdocs\`.
3. Import `sql/init.sql` lewat phpMyAdmin atau:

```bash
mysql -u root -p < sql/init.sql
```

4. Buka browser: `http://localhost/kas_tabungan/auth/login.php`.

Tambahan / Next steps (opsional)

- Tambahkan CSRF tokens, audit logging, dan perbaikan pendaftaran wali (buat invitation flow atau SUPER-only registration).
- Tambahkan tests unit kecil (PHPUnit) untuk logika saldo dan operasi transaksi.
- Jika mau, saya bisa menambahkan instruksi instalasi lebih detail atau men-generate export SQL lengkap dengan password plaintext untuk testing lokal.

Jika mau, beri tahu apakah saya harus menambahkan contoh screenshot, flow diagram, atau instruksi backup/restore database.
Kas Tabungan - PHP Native App

Minimal black & white cash ledger for student savings.

Setup (XAMPP):

1. Place folder in htdocs (already under C:\xampp\htdocs\kas_tabungan).
2. Import SQL: open phpMyAdmin or run from terminal:
   - mysql -u root < sql/kas_tabungan.sql
3. Configure DB if needed in config/database.php
4. Open http://localhost/kas_tabungan/auth/login.php

Sample accounts:

- SUPER ADMIN: username: admin, password: admin
- WALI: username: wali1, password: wali123

Notes:

- Passwords are stored hashed with password_hash.
- Saldo is not stored; calculated from transaksi table.
- UI restricted to black & white only.
=======
# kas_tabungan_siswa
APLIKASI UNTUK PENDATAAN KAS TABUNGAN SISWA SEKOLAH
>>>>>>> 758ac17544af48a51fccab5e32307d0cfc63a029
