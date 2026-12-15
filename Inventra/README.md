# INVENTRA — Sistem Informasi Inventaris Barang
## Laporan EAS Pemrograman Web B
Mahirah Yasmin Aulia Mawahib

5025241095 

Pilihan project: 1 - Inventory Management

## 1. Pendahuluan
Inventra merupakan aplikasi web untuk membantu pengelolaan inventaris barang. Pencatatan manual dapat menyebabkan kesalahan jumlah stok dan menyulitkan pencarian data. Aplikasi ini menyediakan pengelolaan barang, kategori, supplier, serta pencatatan stok masuk dan keluar dalam satu sistem.

## 2. Tujuan
Mengimplementasikan aplikasi full-stack berbasis CRUD menggunakan PHP Native dan MySQL dengan antarmuka responsif, autentikasi, pencarian, serta validasi data.

## 3. Teknologi
HTML5, CSS, Bootstrap 5 (CDN), JavaScript, PHP Native (PHP 8.0+), MySQL/MariaDB, PDO, XAMPP dan VS Code. Bootstrap memerlukan koneksi internet.

## 4. Fitur
- Login/logout admin dengan session dan password hashing.
- Dashboard dengan grafik pergerakan stok tujuh hari, lima transaksi terbaru, dan statistik barang, kategori, supplier, serta stok menipis (maksimal 5 unit).
- CRUD dan pencarian barang, kategori, supplier. Klik judul kolom untuk mengurutkan data. Setiap halaman memuat maksimal 10 baris.
- Stok masuk/keluar dan riwayat transaksi dengan filter jenis, nama barang, serta tanggal awal dan akhir (inklusif).
- Validasi HTML dan PHP, konfirmasi hapus dengan JavaScript, prepared statements PDO, token CSRF, escaping HTML.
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

Akun tersebut hanya untuk demo lokal. Jangan gunakan kredensial bawaan untuk produksi. Jika Apache memakai port lain, sesuaikan URL. Pastikan ekstensi pdo_mysql dan mbstring aktif.

Alternatif tanpa Apache (MySQL tetap harus aktif): buka terminal VS Code pada folder Inventra, jalankan `php -S localhost:8000`, lalu buka http://localhost:8000.

Harga disimpan sebagai DECIMAL(12,2) dan ditampilkan dengan dua angka desimal. Contohnya, 1200.55 ditampilkan sebagai Rp 1.200,55.

### Jika sudah memiliki database Inventra

Struktur tabel tetap sama. Gunakan database lama tanpa mengimpor ulang SQL. Barang baru dengan stok positif otomatis mendapat transaksi masuk berlabel “Stok awal”. Stok nol tidak menghasilkan transaksi. Instalasi baru mencatat sembilan transaksi awal dari sepuluh barang contoh. Aplikasi tidak membuat riwayat secara retrospektif untuk barang lama karena saldo saat ini bisa berbeda dari stok awal.

## 7. Struktur file

```text
Inventra/
├── index.php             # Routing, pemeriksaan sesi, dan pesan hasil
├── config.php            # Koneksi PDO dan fungsi bantuan
├── includes/
│   ├── actions.php       # Login, logout, CRUD, dan transaksi stok
│   ├── layout.php        # Navigasi dan kerangka halaman
│   └── table.php         # Filter, pengurutan, dan pembagian halaman
├── pages/
│   ├── login.php
│   ├── dashboard.php
│   ├── catalog.php       # Form barang, kategori, dan supplier
│   ├── stock.php         # Form stok masuk dan keluar
│   └── history.php
├── assets/
│   ├── style.css
│   └── app.js
├── docs/                 # Tangkapan layar pengujian
├── inventra.sql
└── README.md
```

## 8. Implementasi dan keamanan
Aplikasi menggunakan parameter page untuk menentukan halaman. Form mengirimkan data melalui POST. PDO menyiapkan query dengan parameter terikat. Password tersimpan sebagai hash, diperiksa menggunakan password_verify, dan session ID diperbarui setelah login. Token CSRF digunakan untuk permintaan POST. Stok masuk/keluar dijalankan dalam transaksi database dengan penguncian baris agar pembaruan stok dan pencatatan riwayat konsisten.

## 9. Pengujian

Pengujian lokal menggunakan PHP 8.3.37 dan MariaDB sementara dengan data dari inventra.sql. Permintaan HTTP dikirim melalui skrip Python yang mempertahankan sesi dan token CSRF. Seluruh 10 file PHP lulus pemeriksaan sintaks.

| Skenario | Hasil yang diamati | Status |
|---|---|---|
| Login salah, login benar, lalu logout di akhir sesi | Pesan kesalahan muncul, dashboard terbuka setelah login benar, logout kembali ke halaman masuk | Lulus |
| Tambah Tes14 dengan stok 12 dan harga 1200.55 | Harga tampil Rp 1.200,55 dan riwayat mencatat stok awal | Lulus |
| Simpan kode TEST14 dua kali | Pesan duplikasi muncul dan nama barang tetap terisi | Lulus |
| Urutkan nama dan buka halaman kedua dari 11 barang | Halaman kedua memuat tautan kembali | Lulus |
| Hapus kategori Elektronik yang masih digunakan | Penghapusan ditolak | Lulus |
| Keluarkan 13 dari stok 12 | Transaksi ditolak dan pesan menyebut sisa 12 unit | Lulus |
| Masukkan 5 lalu keluarkan 3 | Stok berubah dari 12 menjadi 14 unit | Lulus |
| Filter Tes14, jenis keluar, tanggal awal dan akhir sama dengan hari pengujian | Transaksi keluar 3 unit muncul dan stok awal tersaring | Lulus |
| Edit harga menjadi 2000.01 sambil mengirim nilai stok 999 | Harga menjadi Rp 2.000,01 dan stok tetap 14 | Lulus |
| Hapus Tes14 | Barang terhapus dan namanya tetap tercatat di riwayat | Lulus |

### Tampilan saat pengujian

Firefox merender halaman dari respons HTTP pengujian sebelum Tes14 dihapus. Barang tambahan ini menjelaskan jumlah 11 barang pada dashboard.

![Dashboard dengan grafik stok tujuh hari dan lima transaksi terbaru](docs/dashboard.png)

![Riwayat transaksi dengan filter jenis dan tanggal](docs/history.png)

## 10. Kesimpulan

Pengujian menunjukkan bahwa stok berubah melalui transaksi masuk dan keluar. Aplikasi menolak pengeluaran melebihi persediaan dan mempertahankan nama barang pada riwayat setelah penghapusan. Tampilan seluler dan penggunaan bersamaan oleh beberapa pengguna belum diuji.
