# Laporan Tugas Pemrograman Web
## Implementasi Aplikasi CRUD Pendaftaran Siswa Baru dengan PHP dan SQLite

| Identitas | Keterangan |
| --- | --- |
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP / NIM | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |

## 1. Latar Belakang

Pendaftaran siswa baru membutuhkan pengelolaan data yang terstruktur. Pencatatan secara manual dapat menyulitkan pencarian, pembaruan, dan penghapusan data. Oleh karena itu, pada tugas ini dibuat aplikasi berbasis web yang menerapkan operasi CRUD (Create, Read, Update, Delete) untuk mengelola data calon siswa.

Aplikasi dikembangkan berdasarkan tutorial Petani Kode mengenai PHP dan MySQL, dengan penyesuaian berupa penggunaan SQLite sebagai penyimpanan data. SQLite dipilih karena tidak memerlukan server database terpisah sehingga aplikasi dapat dijalankan melalui terminal Visual Studio Code tanpa XAMPP.

## 2. Tujuan

- Memahami penggunaan PHP dalam pengembangan aplikasi web dinamis.
- Mengimplementasikan koneksi antara PHP dan database SQLite melalui PDO.
- Menerapkan operasi CRUD pada data calon siswa.
- Membuat antarmuka formulir dan tabel menggunakan HTML dan CSS.
- Memahami validasi input dan dasar keamanan pengolahan data.

## 3. Landasan Teori dan Teknologi

| Teknologi | Fungsi |
| --- | --- |
| PHP Native | Memproses permintaan, formulir, dan operasi database. |
| SQLite | Menyimpan data secara persisten dalam satu file. |
| PDO | Menjadi antarmuka koneksi PHP dengan database. |
| SQL | Menjalankan perintah INSERT, SELECT, UPDATE, dan DELETE. |
| HTML dan CSS | Membentuk struktur dan tampilan halaman web responsif. |
| JavaScript | Menampilkan konfirmasi sebelum penghapusan data. |
| Git dan GitHub | Mengelola versi dan menyimpan source code proyek. |

CRUD merupakan empat operasi dasar dalam pengelolaan data: Create untuk menambah data, Read untuk membaca data, Update untuk memperbarui data, dan Delete untuk menghapus data.

## 4. Perancangan Sistem

### 4.1 Alur aplikasi

```mermaid
flowchart TD
    A[Halaman utama] --> B[Form pendaftaran]
    A --> C[Daftar siswa]
    B --> D[Validasi dan INSERT]
    D --> C
    C --> E[Form edit]
    E --> F[Validasi dan UPDATE]
    F --> C
    C --> G[Konfirmasi hapus]
    G --> H[DELETE]
    H --> C
    D --> I[(SQLite)]
    F --> I
    H --> I
    I --> C
```

### 4.2 Struktur database

Database `pendaftaran_siswa.sqlite` memiliki tabel `calon_siswa` dengan struktur berikut:

| Kolom | Tipe data | Keterangan |
| --- | --- | --- |
| id | INTEGER | Primary key, autoincrement |
| nama | TEXT | Nama lengkap calon siswa |
| alamat | TEXT | Alamat calon siswa |
| jenis_kelamin | TEXT | Jenis kelamin |
| agama | TEXT | Agama |
| sekolah_asal | TEXT | Nama sekolah asal |

Seluruh kolom identitas wajib diisi. Database dan tabel dibuat otomatis menggunakan `schema.sql` ketika aplikasi dijalankan.

### 4.3 Struktur proyek

```text
pendaftaran-siswa-sqlite/
├── public/
│   ├── assets/style.css
│   ├── config.php
│   ├── index.php
│   ├── form-daftar.php
│   ├── proses-pendaftaran.php
│   ├── list-siswa.php
│   ├── form-edit.php
│   ├── proses-edit.php
│   ├── hapus.php
│   ├── form-siswa.php
│   ├── fungsi.php
│   ├── header.php
│   └── footer.php
├── data/
│   └── .gitkeep
├── schema.sql
├── .gitignore
└── README.md
```

## 5. Implementasi Program

### 5.1 Koneksi database

File `public/config.php` menggunakan PDO untuk membuka database SQLite. Potongan kode koneksi:

```php
$db = new PDO('sqlite:' . $folder . '/pendaftaran_siswa.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
```

Folder database berada di luar document root `public` agar file database tidak dapat diakses langsung melalui browser.

### 5.2 Create — Menambahkan data

Pengguna mengisi formulir pada `form-daftar.php`. Data divalidasi dan disimpan oleh `proses-pendaftaran.php` menggunakan prepared statement:

```php
$stmt = $db->prepare('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)');
$stmt->execute($data);
```

### 5.3 Read — Menampilkan data

File `list-siswa.php` mengambil seluruh data siswa dan menampilkannya dalam tabel, termasuk tombol edit dan hapus.

```php
$hasil = $db->query('SELECT * FROM calon_siswa ORDER BY id DESC')->fetchAll();
```

### 5.4 Update — Mengubah data

File `form-edit.php` menampilkan data yang dipilih. Perubahan diproses oleh `proses-edit.php` berdasarkan ID siswa.

```php
$stmt = $db->prepare('UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?');
$stmt->execute($data);
```

Array `$data` pada proses edit berisi lima nilai formulir diikuti ID siswa.

### 5.5 Delete — Menghapus data

File `hapus.php` menghapus data berdasarkan ID setelah pengguna menyetujui konfirmasi penghapusan.

```php
$stmt = $db->prepare('DELETE FROM calon_siswa WHERE id=?');
$stmt->execute([$id]);
```

### 5.6 Validasi dan keamanan dasar

Aplikasi menerapkan validasi kolom wajib dan panjang input, prepared statements untuk mengurangi risiko SQL injection, escaping HTML untuk mengurangi risiko XSS, serta token CSRF pada permintaan yang mengubah data. Aplikasi belum memiliki autentikasi pengguna dan ditujukan sebagai latihan lokal, bukan sistem produksi.

## 6. Tampilan Aplikasi

| Halaman | Deskripsi |
| --- | --- |
| Beranda | Halaman awal dengan navigasi pendaftaran dan pengelolaan data. |
| Form pendaftaran | Formulir pengisian identitas calon siswa. |
| Daftar siswa | Tabel data siswa beserta tindakan edit dan hapus. |
| Form edit | Formulir pembaruan data siswa yang telah tersimpan. |
| Konfirmasi hapus | Dialog konfirmasi sebelum data dihapus. |

> Dokumentasi screenshot dapat ditambahkan setelah aplikasi dijalankan pada komputer lokal. Gunakan data siswa fiktif.

## 7. Cara Menjalankan Aplikasi

1. Instal PHP 8.x dan tambahkan folder PHP ke PATH Windows.
2. Periksa konfigurasi dengan `php --ini`. Jika belum ada `php.ini`, salin `php.ini-development` menjadi `php.ini`.
3. Aktifkan `extension_dir = "ext"` dan `extension=pdo_sqlite` pada `php.ini`.
4. Buka folder proyek di Visual Studio Code, lalu jalankan perintah berikut melalui terminal PowerShell:

```powershell
php -v
php -m | Select-String pdo_sqlite
php -S localhost:8000 -t public
```

5. Buka [http://localhost:8000](http://localhost:8000) di browser. Database dibuat otomatis tanpa import manual. Tekan `Ctrl+C` untuk menghentikan server.

## 8. Pengujian Fungsional

Pengujian dilakukan secara manual dengan skenario berikut. Kolom status perlu diisi setelah pengujian langsung pada komputer lokal; hasil yang diharapkan bukan klaim bahwa pengujian telah berhasil.

| No. | Skenario | Hasil yang diharapkan | Status |
| --- | --- | --- | --- |
| 1 | Membuka beranda | Halaman tampil dan database dibuat otomatis | Belum diverifikasi |
| 2 | Mengisi formulir valid | Data siswa berhasil disimpan | Belum diverifikasi |
| 3 | Membuka daftar siswa | Data yang tersimpan tampil dalam tabel | Belum diverifikasi |
| 4 | Mengedit data siswa | Perubahan tersimpan dan tampil pada daftar | Belum diverifikasi |
| 5 | Menghapus data siswa | Data hilang setelah konfirmasi | Belum diverifikasi |
| 6 | Mengirim formulir kosong | Input ditolak | Belum diverifikasi |
| 7 | Menjalankan ulang server | Data tetap tersimpan | Belum diverifikasi |

## 9. Kesimpulan

Tugas ini menghasilkan aplikasi web pendaftaran siswa baru yang mengimplementasikan empat operasi dasar CRUD dengan PHP Native dan SQLite. Penggunaan PDO memungkinkan pengolahan data melalui perintah SQL dan prepared statements. SQLite menyederhanakan kebutuhan instalasi karena tidak memerlukan server database terpisah. Implementasi ini menunjukkan hubungan antara antarmuka web, logika program PHP, dan penyimpanan data. Pengujian langsung tetap diperlukan untuk memastikan seluruh fitur berjalan pada lingkungan pengguna.

## 10. Referensi

- Petani Kode. [Tutorial PHP dan MySQL: Membuat Aplikasi CRUD Pendaftaran Siswa Baru](https://www.petanikode.com/tutorial-php-mysql/).
- PHP Documentation. [PDO_SQLITE](https://www.php.net/manual/en/ref.pdo-sqlite.php).
- SQLite Documentation. [SQLite](https://www.sqlite.org/docs.html).