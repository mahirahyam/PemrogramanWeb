# INVENTRA — Sistem Informasi Inventaris Barang
## Laporan Ujian Praktik Pemrograman Web
Nama: [Isi nama]  
NIM: [Isi NIM]  
Pilihan project: 1 — Inventory Management

## 1. Pendahuluan
Inventra merupakan aplikasi web untuk membantu pengelolaan inventaris barang. Pencatatan manual dapat menyebabkan kesalahan jumlah stok dan menyulitkan pencarian data. Aplikasi ini menyediakan pengelolaan barang, kategori, supplier, serta pencatatan stok masuk dan keluar dalam satu sistem.

## 2. Tujuan
Mengimplementasikan aplikasi full-stack berbasis CRUD menggunakan PHP Native dan MySQL dengan antarmuka responsif, autentikasi, pencarian, serta validasi data.

## 3. Teknologi
HTML5, CSS, Bootstrap 5 (CDN), JavaScript, PHP Native (PHP 8.0+), MySQL/MariaDB, PDO, XAMPP dan VS Code. Bootstrap memerlukan koneksi internet.

## 4. Fitur
- Login/logout admin dengan session dan password hashing.
- Dashboard statistik barang, kategori, supplier, serta stok menipis (maksimal 5 unit).
- CRUD dan pencarian barang, kategori, supplier.
- Stok masuk/keluar dan riwayat transaksi.
- Validasi HTML/JavaScript dan PHP, prepared statements PDO, token CSRF, escaping HTML.
- Stok awal diisi saat membuat barang; perubahan berikutnya melalui transaksi stok. Pengurangan stok tidak boleh melampaui stok tersedia.
- Penghapusan kategori/supplier yang masih dirujuk ditolak. Riwayat stok tetap menyimpan nama barang ketika barang dihapus.

## 5. Struktur database
| Tabel | Fungsi |
|---|---|
| users | Akun admin dan hash password |
| categories | Kategori barang |
| suppliers | Data pemasok |
| products | Kode, nama, harga, stok dan relasi kategori/supplier |
| stock_transactions | Jenis transaksi, jumlah, waktu dan catatan |

Relasi: categories 1:N products; suppliers 1:N products; products 1:N stock_transactions (referensi dapat NULL jika barang dihapus). Data awal berisi 10 barang, 3 kategori, 3 supplier, dan 1 admin.

## 6. Instalasi
1. Ekstrak ZIP sehingga folder Inventra berada di `C:\xampp\htdocs\Inventra`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin, pilih Import, lalu pilih `inventra.sql` dan klik Import/Go. Gunakan database baru; skrip tidak dirancang untuk diimpor berulang pada database yang sudah berisi tabel.
4. Jika konfigurasi MySQL berbeda, sesuaikan DB_HOST, DB_USER, DB_PASS di `config.php`.
5. Buka http://localhost/Inventra/.
6. Login dengan username `admin` dan password `Admin123!`.

Akun tersebut hanya untuk demo lokal. Jangan gunakan kredensial bawaan untuk produksi. Jika Apache memakai port lain, sesuaikan URL. Pastikan ekstensi pdo_mysql aktif.

Alternatif tanpa Apache (MySQL tetap harus aktif): buka terminal VS Code pada folder Inventra, jalankan `php -S localhost:8000`, lalu buka http://localhost:8000.

## 7. Struktur file
```
Inventra/
├── index.php          # Controller dan tampilan aplikasi
├── config.php         # Koneksi database dan fungsi bantuan
├── inventra.sql       # Skema dan data dummy
├── assets/
│   ├── style.css      # Desain responsif
│   └── app.js         # Validasi dan konfirmasi hapus
├── README.md          # Laporan dan instalasi
└── PANDUAN_DEMO.md    # Pengujian, screenshot, dan demo
```

## 8. Implementasi dan keamanan
Aplikasi menggunakan parameter page untuk menentukan halaman. Form mengirimkan data melalui POST. PDO menyiapkan query dengan parameter terikat. Password tersimpan sebagai hash, diperiksa menggunakan password_verify, dan session ID diperbarui setelah login. Token CSRF digunakan untuk permintaan POST. Stok masuk/keluar dijalankan dalam transaksi database dengan penguncian baris agar pembaruan stok dan pencatatan riwayat konsisten.

## 9. Pengujian
Pemeriksaan sintaks PHP telah dilakukan. Pengujian fungsional menggunakan server MySQL dan browser belum dilakukan di lingkungan pembuatan. Ikuti PANDUAN_DEMO.md dan catat hasil aktual sebelum pengumpulan.

## 10. Kesimpulan
Inventra dirancang untuk mendigitalisasi pencatatan inventaris dengan fitur CRUD, autentikasi, pencarian, dan pengelolaan stok. Implementasi menggabungkan frontend, backend, dan database sesuai ruang lingkup project Inventory Management. Keberhasilan fungsi perlu dikonfirmasi melalui pengujian lokal.
