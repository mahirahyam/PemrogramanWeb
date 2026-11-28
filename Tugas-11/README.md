# Laporan Tugas Pemrograman Web — LaundryCrafty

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

## 7. Tampilan Aplikasi
- Login: autentikasi admin dan kasir.
- Dashboard: kartu statistik, grafik batang jumlah dan nilai transaksi tujuh hari terakhir.
- Pelanggan: form, tabel, pencarian, edit dan hapus sesuai role.
- Layanan: pengaturan nama layanan dan tarif.
- Transaksi: input berat, tanggal, estimasi harga, pencarian, status serta nota cetak.
- Laporan: pilihan periode, filter tanggal, total dan cetak laporan.

## 8. Struktur Proyek dan Cara Menjalankan
```text
LaundryCrafty/
├── app/bootstrap.php
├── data/.gitkeep
├── public/
│   ├── index.php
│   ├── style.css
│   └── app.js
├── schema.sql
├── .gitignore
└── README.md
```
PHP 8.x dengan PDO SQLite diperlukan. Di Windows, jalankan `php --ini`, kemudian aktifkan `extension=pdo_sqlite` pada php.ini dan pastikan `extension_dir` menunjuk folder ext. Periksa dengan `php -m`.

Buka folder LaundryCrafty di VS Code dan jalankan:
```sh
php -S localhost:8000 -t public
```
Akses http://localhost:8000. Database dan akun demo dibuat otomatis. Jika port terpakai gunakan 8002.

| Role | Username | Password demo |
|---|---|---|
| Admin | admin | admin123 |
| Kasir | kasir | kasir123 |

Kredensial ini hanya untuk demonstrasi lokal. Jangan gunakan pada server publik. Data pelanggan asli tidak boleh diunggah ke repository.