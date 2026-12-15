# Laporan Praktikum Pemrograman Web — CRUD 2
## Sistem Informasi Penerimaan Siswa Baru (SIPENSIS)

| Identitas | Keterangan |
|---|---|
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP / NIM | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |
| Materi | CRUD 2 – Pendaftaran Siswa Baru |

## 1. Latar belakang
Pendaftaran siswa secara manual membutuhkan pencatatan dan pengolahan data yang berulang. SIPENSIS merupakan aplikasi web untuk menerima pendaftaran secara mandiri dan membantu petugas mengelola data calon siswa melalui halaman admin. Proyek ini mengembangkan latihan CRUD dengan pemisahan akses publik dan petugas serta statistik pendaftaran.

## 2. Tujuan
- Mengimplementasikan Create, Read, Update, dan Delete dengan PHP.
- Menghubungkan aplikasi dengan database relasional SQLite melalui PDO.
- Mengimplementasikan autentikasi berbasis session dan pembatasan akses admin.
- Menampilkan jumlah pendaftar secara dinamis dan menyediakan pencarian data.

## 3. Landasan teori dan teknologi
PHP memproses permintaan HTTP di server. SQLite menyimpan tabel dalam sebuah file tanpa layanan database terpisah. PDO menyediakan antarmuka koneksi serta prepared statement untuk memisahkan parameter dari perintah SQL. Session menyimpan status login pengguna. HTML dan CSS membentuk antarmuka responsif, sedangkan JavaScript digunakan untuk konfirmasi penghapusan.

## 4. Perancangan sistem
Pengunjung dapat membuka beranda, mengirim pendaftaran dan melihat statistik agregat. Admin harus login untuk mengakses daftar identitas, pencarian, pengeditan dan penghapusan. Data pribadi tidak ditampilkan pada halaman statistik publik.

```mermaid
flowchart TD
    A[Beranda] --> B[Form pendaftaran]
    B --> C[Validasi dan INSERT]
    C --> D[(SQLite)]
    A --> E[Statistik publik]
    D --> E
    A --> F[Login admin]
    F --> G{Kredensial valid?}
    G -->|Tidak| F
    G -->|Ya| H[Dashboard data siswa]
    H --> I[SELECT / pencarian]
    H --> J[UPDATE]
    H --> K[DELETE]
    I --> D
    J --> D
    K --> D
```

### Struktur database
Database `data/pendaftaran_siswa.sqlite` dibuat otomatis.

| Kolom calon_siswa | Tipe SQLite | Fungsi |
|---|---|---|
| id | INTEGER PRIMARY KEY AUTOINCREMENT | Identitas unik |
| nama | TEXT | Nama lengkap |
| alamat | TEXT | Alamat |
| jenis_kelamin | TEXT | Jenis kelamin |
| agama | TEXT | Agama |
| sekolah_asal | TEXT | Sekolah sebelumnya |

Tabel `admin` memiliki `id` (INTEGER PRIMARY KEY), `username` (TEXT UNIQUE), dan `password` (TEXT berisi hash). Batas panjang data siswa diperiksa oleh PHP.

## 5. Implementasi program

### Koneksi database
```php
$db = new PDO('sqlite:'.dirname(__DIR__).'/data/pendaftaran_siswa.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

### Create
`form-daftar.php` menerima data siswa, lalu `proses-pendaftaran.php` memvalidasi dan menyimpan data.
```php
$db->prepare('INSERT INTO calon_siswa (nama,alamat,jenis_kelamin,agama,sekolah_asal) VALUES (?,?,?,?,?)')->execute(fields());
```

### Read
`list-siswa.php` mengambil data berdasarkan nama atau sekolah asal.
```php
$s = $db->prepare('SELECT * FROM calon_siswa WHERE nama LIKE ? OR sekolah_asal LIKE ? ORDER BY id DESC');
$s->execute(['%'.$q.'%', '%'.$q.'%']);
```

### Update
`form-edit.php` memuat data lama dan `proses-edit.php` menyimpan perubahan.
```php
$db->prepare('UPDATE calon_siswa SET nama=?,alamat=?,jenis_kelamin=?,agama=?,sekolah_asal=? WHERE id=?')->execute([...fields(),$id]);
```

### Delete
`hapus.php` hanya menerima POST dengan token CSRF yang valid dan session admin.
```php
$db->prepare('DELETE FROM calon_siswa WHERE id=?')->execute([$id]);
```

### Login dan statistik
Login memeriksa hash menggunakan `password_verify()` dan memperbarui ID session setelah autentikasi. Fungsi `require_admin()` melindungi halaman pengelolaan. Statistik menggunakan `COUNT(*)` dan `GROUP BY jenis_kelamin`. Output teks di-escape dengan `htmlspecialchars()`.

## 6. Perbaikan dan Hasil Pengujian

Folder penyimpanan kini dibuat sebelum koneksi SQLite dibuka. Validasi panjang teks menghitung karakter agar nama dengan huruf beraksen tidak ditolak hanya karena ukuran byte.

Setiap aplikasi menggunakan sesi PHP tersendiri di luar folder publik. Folder `data` dibuat otomatis dan diabaikan Git agar database, sesi, dan berkas pengguna tetap lokal.

Pengujian dilakukan pada 15 Desember 2026 menggunakan PHP 8.3, PDO SQLite dan Chromium melalui Playwright. Setiap pengujian dimulai dari salinan proyek dengan database kosong dan data fiktif.

| Skenario | Hasil pengamatan | Status |
|---|---|---|
| Menjalankan aplikasi tanpa folder data | SQLite dan akun admin dibuat otomatis. | Lulus |
| Mendaftarkan dua siswa melalui halaman publik | Statistik menunjukkan satu siswa laki-laki dan satu perempuan, masing-masing 50%. | Lulus |
| Membuka daftar tanpa sesi dan mencoba kata sandi salah | Pengunjung diarahkan ke login dan kata sandi salah ditolak. | Lulus |
| Masuk sebagai admin dan mencari Rafi | Tabel menampilkan satu hasil dari dua pendaftar. | Lulus |
| Mengedit nama, membatalkan hapus, lalu mengonfirmasi hapus | Nama baru tampil. Jumlah siswa berubah dari dua menjadi satu hanya setelah konfirmasi. | Lulus |
| Menghapus tanpa token CSRF | Server mengembalikan HTTP 400. | Lulus |
| Keluar lalu membuka daftar siswa | Form login kembali muncul. | Lulus |
| Membuka beranda, formulir dan daftar pada lebar 375 piksel | Halaman tidak melebar di luar layar. | Lulus |

### Dokumentasi tampilan

| Beranda | Pendaftaran publik |
|---|---|
| ![Beranda](docs/beranda.png) | ![Pendaftaran publik](docs/form.png) |

| Statistik siswa | Login admin |
|---|---|
| ![Statistik siswa](docs/statistik.png) | ![Login admin](docs/login.png) |

| Daftar siswa | Edit siswa |
|---|---|
| ![Daftar siswa](docs/daftar.png) | ![Edit siswa](docs/edit.png) |

| Hasil penghapusan |
|---|
| ![Hasil penghapusan](docs/hapus.png) |

## 7. Struktur folder dan cara menjalankan
```text
Tugas-10/
├── docs/
├── data/ (otomatis)
├── public/
│   ├── config.php
│   ├── index.php
│   ├── form-daftar.php
│   ├── form-siswa.php
│   ├── proses-pendaftaran.php
│   ├── list-siswa.php
│   ├── form-edit.php
│   ├── proses-edit.php
│   ├── hapus.php
│   ├── jumlah-siswa.php
│   ├── login.php
│   ├── logout.php
│   ├── header.php
│   ├── footer.php
│   └── style.css
├── .gitignore
└── README.md
```

Persyaratan: PHP 8.1+ dengan PDO SQLite aktif. Tidak memerlukan XAMPP, MySQL, atau Composer. Pastikan PHP dapat membuat folder `data` di dalam proyek.

```powershell
php -v
php -m | Select-String pdo_sqlite
php -S 127.0.0.1:8310 -t public
```

Jika PDO SQLite belum aktif, jalankan `php --ini`, buka php.ini dan aktifkan `extension=pdo_sqlite` (serta `extension_dir = "ext"` bila diperlukan pada Windows). Buka http://127.0.0.1:8310. Database dibuat otomatis pada akses pertama.

Akun demo lokal: username `admin`, password `admin123`. Jangan gunakan kredensial ini untuk deployment publik; aplikasi dibuat untuk praktikum lokal. Jangan menggunakan data pribadi asli untuk demonstrasi.
