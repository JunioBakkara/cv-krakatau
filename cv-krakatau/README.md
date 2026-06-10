# CV. Krakatau — Sistem Pemesanan Percetakan Online

Aplikasi web PHP Native + MySQL untuk pemesanan percetakan online, lengkap dengan
fitur **Customer** dan **Admin**: registrasi/login, katalog produk, keranjang,
checkout dengan kode pesanan otomatis, upload file desain, pembayaran transfer +
verifikasi admin, serta pelacakan status pesanan (tracking).

---

## 1. Kebutuhan
- XAMPP (Apache + MySQL) atau setara — **PHP 7.4+** disarankan
- Browser modern

## 2. Cara Instalasi (XAMPP)
1. Salin seluruh folder `cvkrakatau/` ke dalam `C:\xampp\htdocs\`
   sehingga menjadi `C:\xampp\htdocs\cvkrakatau\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin: `http://localhost/phpmyadmin`.
4. Buat / impor database:
   - Klik tab **Import** → pilih file `database/cv_krakatau.sql` → **Go**.
   - File ini otomatis membuat database `cv_krakatau` beserta seluruh tabel & data awal.
5. Pastikan konfigurasi koneksi di `config/koneksi.php` sesuai (default XAMPP):
   - host: `localhost`, user: `root`, password: *(kosong)*, db: `cv_krakatau`.
6. Buka aplikasi: `http://localhost/cvkrakatau/`.

## 3. Akun Default
| Peran    | Email                | Password     |
|----------|----------------------|--------------|
| Admin    | admin@krakatau.com   | admin123     |
| Customer | budi@gmail.com       | customer123  |

> Segera ganti password setelah login pertama (menu Profil).

## 4. Folder Upload
Folder berikut harus dapat ditulis (writable) oleh server:
- `uploads/desain/`  — file desain dari customer (PDF/AI/PSD/JPG/PNG, maks 20 MB)
- `uploads/bukti/`   — bukti transfer pembayaran
- `uploads/produk/`  — gambar produk (dikelola admin)

Di Windows/XAMPP umumnya sudah writable. Di Linux jalankan:
```
chmod -R 775 uploads/
```

## 5. Alur Penggunaan
**Customer:** Daftar → Login → pilih Produk → isi spesifikasi + upload desain →
masukkan ke Keranjang → Checkout (dapat kode `KRT-2026-00001`) → lihat rekening &
upload bukti transfer → pantau status di Detail Pesanan / halaman **Lacak Pesanan**.

**Admin:** Login → Dashboard (statistik) → Kelola Pesanan (perbarui tracking) →
Kelola Pembayaran (verifikasi/tolak bukti) → Kelola Produk, Customer, Testimoni,
dan Rekening Bank.

## 6. Struktur Folder
```
cvkrakatau/
├── index.php                  Landing page (navbar dinamis + tombol pesan online)
├── login.php / register.php / logout.php
├── tracking.php               Lacak pesanan publik via kode
├── testimoni.php              Tampilan testimoni (di-include index)
├── simpan_testimoni.php       Simpan testimoni (prepared statement)
├── config/
│   ├── koneksi.php            Koneksi MySQLi
│   └── functions.php          Bootstrap: session, helper, auth, upload, status
├── auth/
│   ├── proses_login.php
│   ├── proses_register.php
│   └── proses_profil.php
├── customer/
│   ├── dashboard.php  produk.php  pesan.php  proses_pesan.php
│   ├── keranjang.php  proses_checkout.php
│   ├── pesanan.php    detail_pesanan.php  proses_pembayaran.php
│   ├── profil.php
│   └── partials/ (header, sidebar, footer)
├── admin/
│   ├── dashboard.php  pesanan.php  pesanan_detail.php
│   ├── tracking_simpan.php  pembayaran.php  pembayaran_verifikasi.php
│   ├── produk.php  produk_simpan.php  produk_hapus.php
│   ├── customer.php  testimoni.php
│   ├── rekening.php  rekening_simpan.php  rekening_hapus.php
│   └── partials/ (header, sidebar, footer)
├── assets/ (css/style.css, css/app.css, js/script.js, Images/)
├── uploads/ (desain/, bukti/, produk/)
└── database/cv_krakatau.sql
```

## 7. Keamanan
- Semua query memakai **prepared statement** (mysqli) untuk mencegah SQL injection.
- Password disimpan dengan `password_hash()` (bcrypt) & diverifikasi `password_verify()`.
- Output di-escape dengan `htmlspecialchars()` (fungsi `e()`) untuk mencegah XSS.
- Proteksi halaman per peran (`require_login`), `session_regenerate_id` saat login.
- Validasi tipe & ukuran file pada setiap upload.

## 8. Daftar Status
**Pesanan/Tracking:** Pesanan Masuk → Sedang Diproses → Desain Dicek → Sedang Dicetak
→ Finishing → Siap Diambil → Sedang Dikirim → Selesai.

**Pembayaran:** Menunggu Pembayaran → Menunggu Verifikasi → Pembayaran Diterima /
Pembayaran Ditolak.
