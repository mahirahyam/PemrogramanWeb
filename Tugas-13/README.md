# Laporan Tugas 13 Pemrograman Web
## Manajemen User dengan PHP dan MySQLi

| Identitas | Keterangan |
|---|---|
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |

## I. Latar Belakang

Di sebuah portal kerja, admin perlu melihat akun yang terdaftar, pegawai perlu melihat agendanya, dan pengurus perlu memantau kegiatan tim. Ketiganya dapat menggunakan formulir masuk yang sama. Tantangannya adalah memastikan pengguna hanya dapat melihat halaman sesuai tugasnya, termasuk saat mengetik alamat halaman secara langsung.

Aplikasi **Ruang Kerja** menerapkan skenario tersebut berdasarkan materi [PHP – Manajemen User oleh Fajar Baskoro](https://fajarbaskoro.blogspot.com/2021/12/php-manajemen-user.html).

## II. Tujuan

- Memeriksa username dan kata sandi menggunakan PHP dan MySQLi.
- Menentukan dashboard dari level akun yang tersimpan di database.
- Membatasi akses pada setiap permintaan halaman dan mengakhiri sesi saat pengguna keluar.

## III. Landasan Teori

**Autentikasi** memeriksa identitas pengguna. Aplikasi mencari akun berdasarkan username, kemudian mencocokkan kata sandi dengan hash menggunakan `password_verify()`.

**Otorisasi** menentukan halaman yang boleh dibuka setelah identitas terverifikasi. Sebagai contoh, pegawai yang sudah berhasil masuk tetap tidak boleh melihat daftar akun admin.

**Sesi PHP** menyimpan identitas dan level pengguna di server selama pengguna masuk. Browser membawa cookie pengenal sesi sehingga pengguna tidak perlu mengirim ulang kata sandi setiap kali membuka halaman.

## IV. Perancangan Sistem

### Alur program

```mermaid
flowchart TD
    A[Form login] --> B[Cari akun berdasarkan username]
    B --> C{Akun dan kata sandi valid?}
    C -->|Tidak| D[Tampilkan pesan gagal]
    D --> A
    C -->|Ya| E[Buat ulang ID sesi dan simpan identitas]
    E --> F{Level akun}
    F -->|Admin| G[Daftar pengguna]
    F -->|Pegawai| H[Agenda kerja]
    F -->|Pengurus| I[Rekap kegiatan]
    G --> J[Keluar dan hapus sesi]
    H --> J
    I --> J
    J --> A
```

### Matriks hak akses

| Halaman | Belum masuk | Admin | Pegawai | Pengurus |
|---|---|---|---|---|
| Daftar pengguna | Ditolak | Diizinkan | Ditolak | Ditolak |
| Agenda kerja | Ditolak | Ditolak | Diizinkan | Ditolak |
| Rekap kegiatan | Ditolak | Ditolak | Ditolak | Diizinkan |

Pengguna tanpa sesi diarahkan ke formulir masuk. Pengguna dengan level yang keliru dikembalikan ke dashboard miliknya disertai pemberitahuan.

### Tabel `pengguna` dalam database `tugas13_portal`

| Kolom | Tipe | Fungsi |
|---|---|---|
| id | INT UNSIGNED | Kunci utama dengan AUTO_INCREMENT |
| nama | VARCHAR(80) | Nama lengkap |
| username | VARCHAR(40) UNIQUE | Nama akun untuk login |
| password_hash | VARCHAR(255) | Hash bcrypt kata sandi |
| level | ENUM | admin, pegawai, atau pengurus |

## V. Implementasi Program

1. [index.php](index.php) mengirim username dan kata sandi melalui POST. Formulir tidak meminta pengguna memilih level.
2. [cek_login.php](cek_login.php) membuka koneksi melalui [koneksi.php](koneksi.php). Parameter username diikat ke prepared statement sehingga diproses terpisah dari perintah SQL.

```php
$stmt = $db->prepare('SELECT id, nama, username, password_hash, level FROM pengguna WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();
```

3. Setelah verifikasi berhasil, PHP mengganti ID sesi, menghapus hash dari data yang akan disimpan, lalu memilih tujuan berdasarkan pemetaan level di [sesi.php](sesi.php).

```php
session_regenerate_id(true);
unset($akun['password_hash']);
$_SESSION['akun'] = $akun;
arahkan(HALAMAN[$akun['level']]);
```

4. [halaman_admin.php](halaman_admin.php), [halaman_pegawai.php](halaman_pegawai.php), dan [halaman_pengurus.php](halaman_pengurus.php) memanggil `wajibLevel()` sebelum menyiapkan data. [dashboard.php](dashboard.php) menampilkan hasil dalam tabel. Admin membaca data akun langsung dari database. Agenda pegawai dan rekap pengurus memakai data contoh statis untuk memperagakan perbedaan akses.
5. Tombol **Keluar** mengirim POST ke [logout.php](logout.php) untuk mengosongkan data sesi, menghapus cookie, dan mengakhiri sesi.

## VI. Hasil Pengujian

Pengujian dilakukan dengan PHP 8.3, MariaDB 10.11 dan Chromium. Seluruh berkas PHP juga lulus pemeriksaan sintaks dengan `php -l`.

| Skenario | Hasil pengamatan | Status |
|---|---|---|
| Buka tiga URL dashboard tanpa sesi | Kembali ke formulir masuk | Lulus |
| Masuk sebagai admin dengan kata sandi salah | Muncul pesan kesalahan | Lulus |
| Masuk dengan masing-masing akun demo | Ketiga akun diarahkan ke halaman yang sesuai | Lulus |
| Buka dua dashboard lain dari setiap akun | Semua enam percobaan kembali ke dashboard asal dengan pesan penolakan | Lulus |
| Keluar lalu buka kembali URL dashboard | Ketiga akun diminta masuk kembali | Lulus |
| Buka tiap dashboard pada lebar 375 piksel | Tidak ada gulir horizontal pada halaman | Lulus |

### Dokumentasi tampilan

![Formulir masuk bersama](docs/login.png)

| Admin | Pegawai | Pengurus |
|---|---|---|
| ![Daftar akun](docs/admin.png) | ![Agenda pegawai](docs/pegawai.png) | ![Rekap kegiatan](docs/pengurus.png) |

| Kata sandi salah | Akses lintas level ditolak |
|---|---|
| ![Login gagal](docs/gagal.png) | ![Pegawai kembali ke agendanya](docs/ditolak.png) |

## VII. Cara Menjalankan

1. Siapkan PHP 8.1 atau lebih baru dengan MySQLi dan mysqlnd. Jalankan MySQL atau MariaDB melalui XAMPP.
2. Impor [database.sql](database.sql) sekali melalui menu **Import** di phpMyAdmin. Skrip membuat database, tabel, dan tiga akun demo. Database lokal yang dipakai untuk pengujian sudah diimpor.
3. Sesuaikan [koneksi.php](koneksi.php) jika konfigurasi berbeda. Pengaturan awal memakai `127.0.0.1`, port `3306`, pengguna `root`, dan kata sandi kosong.
4. Dari folder `Tugas-13`, jalankan perintah berikut.

```powershell
php -S 127.0.0.1:8313
```

5. Buka [Ruang Kerja](http://127.0.0.1:8313/) dan gunakan salah satu akun berikut. Klik **Keluar** sebelum mencoba akun lainnya.

| Username | Kata sandi | Halaman tujuan |
|---|---|---|
| admin | `13012026` | halaman_admin.php |
| pegawai | `13022026` | halaman_pegawai.php |
| pengurus | `13032026` | halaman_pengurus.php |

Akun demo ditampilkan pada formulir agar praktikum mudah diulang. Konfigurasi ini hanya untuk pengujian lokal.

## VIII. Kesimpulan

Ketiga akun berhasil masuk melalui satu formulir. Pengujian dengan URL langsung menunjukkan bahwa pemeriksaan level di setiap halaman mencegah pengguna membuka dashboard milik level lain. Setelah sesi dihapus, pengguna harus masuk kembali untuk mengakses dashboard.
