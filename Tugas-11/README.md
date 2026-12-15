# Laporan Tugas Pemrograman Web — LaundryCrafty

| Identitas | Keterangan |
|---|---|
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP / NIM | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |

## 1. Latar Belakang
Usaha laundry memerlukan pencatatan pelanggan, layanan, transaksi dan status cucian yang terintegrasi. Pencatatan manual dapat menyebabkan kesalahan penghitungan biaya dan menyulitkan penyusunan laporan. LaundryCrafty dibangun sebagai sistem informasi berbasis web untuk mengatasi masalah tersebut.

## 2. Tujuan
- Mengimplementasikan CRUD pelanggan dan layanan.
- Mengotomatisasi penghitungan biaya berdasarkan berat dan harga layanan.
- Mengelola transaksi serta status cucian.
- Menyediakan statistik dan laporan harian, mingguan, bulanan serta rentang tanggal.
- Menerapkan autentikasi dan pembatasan hak akses.

## 3. Landasan Teori dan Teknologi
CRUD merupakan operasi Create, Read, Update dan Delete pada data. PHP 8.x memproses permintaan HTTP dan logika bisnis. PDO menggunakan prepared statements untuk mengikat parameter SQL. SQLite menyimpan data pada satu berkas lokal. HTML5, CSS3, Bootstrap 5 (CDN) dan JavaScript membangun antarmuka responsif dan estimasi harga interaktif. PHP built-in server digunakan untuk pengembangan lokal.

**Penyesuaian modul:** SQLite menggantikan MySQL/MariaDB dan PHP built-in server menggantikan Apache sesuai preferensi pengembangan tanpa XAMPP. Perlu persetujuan dosen jika spesifikasi database/server bersifat wajib. Bootstrap CDN membutuhkan internet, tetapi CSS lokal tetap menyediakan tampilan dasar.

## 4. Analisis Kebutuhan
| Fitur | Admin | Kasir |
|---|---|---|
| Dashboard | Ya | Ya |
| Tambah, lihat, edit pelanggan | Ya | Ya |
| Hapus pelanggan | Ya | Tidak |
| Kelola layanan | Ya | Tidak |
| Input transaksi, pencarian, update status, nota | Ya | Ya |
| Hapus transaksi | Ya | Tidak |
| Laporan pendapatan | Ya | Tidak |

Login pelanggan dan API merupakan fitur opsional yang tidak diimplementasikan. Integrasi WhatsApp, QR dan pembayaran berada di luar cakupan versi ini.

## 5. Perancangan Sistem
```mermaid
flowchart TD
 A[Login] --> B{Autentikasi valid?}
 B -->|Tidak| A
 B -->|Ya| C[Dashboard sesuai role]
 C --> D[Kelola pelanggan]
 D --> E[Input transaksi]
 E --> F[Hitung biaya otomatis]
 F --> G[Simpan transaksi]
 G --> H[Update status dan cetak nota]
 C --> I[Laporan khusus admin]
```

### Struktur database
| Tabel | Kolom |
|---|---|
| pelanggan | id_pelanggan (PK), nama, alamat, no_hp |
| layanan | id_layanan (PK), nama_layanan, harga_per_kg |
| transaksi | id_transaksi (PK), id_pelanggan (FK), id_layanan (FK), tanggal_masuk, tanggal_selesai, berat, total_harga, status |
| user | id_user (PK), username, password, role |

```mermaid
erDiagram
 PELANGGAN ||--o{ TRANSAKSI : memiliki
 LAYANAN ||--o{ TRANSAKSI : digunakan
 PELANGGAN {
   int id_pelanggan PK
 }
 LAYANAN {
   int id_layanan PK
 }
 TRANSAKSI {
   int id_transaksi PK
 }
 USER {
   int id_user PK
 }
```
Relasi foreign key mencegah penghapusan pelanggan atau layanan yang masih dirujuk transaksi.

## 6. Implementasi
### Koneksi database
```php
$db = new PDO('sqlite:'.__DIR__.'/../data/laundry.sqlite');
```
Skema dibuat otomatis melalui `schema.sql`. Database disimpan di luar document root.

### Operasi CRUD
| Operasi | Implementasi |
|---|---|
| Create | INSERT pelanggan, layanan dan transaksi |
| Read | SELECT, JOIN, pencarian dengan LIKE dan filter tanggal |
| Update | UPDATE pelanggan, layanan dan status transaksi |
| Delete | DELETE dengan metode POST dan konfirmasi |

### Perhitungan biaya
Total = berat (kg) × harga per kg. Misalnya Cuci Setrika 3 kg × Rp8.000 = Rp24.000. JavaScript menampilkan estimasi, sedangkan PHP membaca harga dari database dan menghitung ulang sebelum menyimpan.

```php
round($b * $harga)
```

### Autentikasi dan keamanan
Password disimpan dengan `password_hash()` dan diverifikasi dengan `password_verify()`. Session menyimpan role dan username; ID session diperbarui setelah login. Operasi perubahan data memerlukan token CSRF. Prepared statements, escaping HTML, validasi server dan pembatasan akses admin diterapkan.

### Laporan
Laporan menghitung jumlah dan total nilai transaksi berdasarkan tanggal masuk. Harian berarti hari ini, mingguan berarti Senin sampai hari ini, bulanan berarti awal bulan sampai hari ini. Filter tanggal khusus juga tersedia. Karena modul tidak menyediakan status pembayaran, angka ini adalah nilai transaksi, bukan kas yang sudah diterima. Tanggal selesai merupakan estimasi yang diinput saat transaksi.

## 7. Perbaikan dan Hasil Pengujian

Folder penyimpanan kini dibuat sebelum koneksi SQLite dibuka. Nomor HP harus memuat minimal enam digit. Rentang tanggal terbalik menampilkan pesan kesalahan dan kasir menerima HTTP 403 jika membuka halaman khusus admin.

Setiap aplikasi menggunakan sesi PHP tersendiri di luar folder publik. Folder `data` dibuat otomatis dan diabaikan Git agar database, sesi, dan berkas pengguna tetap lokal.

Pengujian dilakukan pada 15 Desember 2026 menggunakan PHP 8.3, PDO SQLite dan Chromium melalui Playwright. Setiap pengujian dimulai dari salinan proyek dengan database kosong dan data fiktif.

| Skenario | Hasil pengamatan | Status |
|---|---|---|
| Memulai aplikasi dengan penyimpanan kosong | Database, layanan awal dan akun demo tersedia. | Lulus |
| Mengisi nomor HP dengan enam tanda hubung | Form menolak nomor tersebut. Pelanggan dengan nomor berisi digit berhasil disimpan. | Lulus |
| Menambah layanan Cuci Lipat | Layanan baru muncul pada tabel. | Lulus |
| Memilih Cuci Setrika dengan berat 2,5 kg dan tarif Rp8.000/kg | Estimasi, nilai tersimpan, dashboard dan laporan harian menunjukkan Rp20.000. | Lulus |
| Mengubah status menjadi Selesai dan membuka nota | Status tersimpan dan nota nomor 1 dapat dibuka. | Lulus |
| Memilih tanggal awal setelah tanggal akhir | Aplikasi menampilkan peringatan rentang tanggal. | Lulus |
| Masuk sebagai kasir | Transaksi terlihat tanpa tombol hapus. URL layanan dan laporan mengembalikan HTTP 403. | Lulus |
| Menghapus pelanggan yang memiliki transaksi | Database menolak penghapusan. Setelah admin menghapus transaksi, pelanggan dapat dihapus. | Lulus |
| Membuka dashboard dan transaksi pada lebar 375 piksel | Halaman tidak melebar di luar layar. | Lulus |

### Dokumentasi tampilan

| Login | Dashboard admin |
|---|---|
| ![Login](docs/login.png) | ![Dashboard admin](docs/dashboard.png) |

| Data pelanggan | Tarif layanan |
|---|---|
| ![Data pelanggan](docs/pelanggan.png) | ![Tarif layanan](docs/layanan.png) |

| Transaksi dan status | Nota pelanggan |
|---|---|
| ![Transaksi dan status](docs/transaksi.png) | ![Nota pelanggan](docs/nota.png) |

| Laporan harian | Tampilan kasir |
|---|---|
| ![Laporan harian](docs/laporan.png) | ![Tampilan kasir](docs/kasir.png) |

## 8. Struktur Proyek dan Cara Menjalankan
```text
Tugas-11/
├── docs/
├── app/bootstrap.php
├── data/ (otomatis)
├── public/
│   ├── index.php
│   ├── style.css
│   └── app.js
├── schema.sql
├── .gitignore
└── README.md
```
PHP 8.x dengan PDO SQLite diperlukan. Di Windows, jalankan `php --ini`, kemudian aktifkan `extension=pdo_sqlite` pada php.ini dan pastikan `extension_dir` menunjuk folder ext. Periksa dengan `php -m`.

Buka folder Tugas-11 di VS Code dan jalankan:
```sh
php -S 127.0.0.1:8311 -t public
```
Akses http://127.0.0.1:8311. Database dan akun demo dibuat otomatis.

| Role | Username | Password demo |
|---|---|---|
| Admin | admin | admin123 |
| Kasir | kasir | kasir123 |

Kredensial ini hanya untuk demonstrasi lokal. Jangan gunakan pada server publik. Data pelanggan asli tidak boleh diunggah ke repository.