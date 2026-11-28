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

## 6. Tampilan aplikasi
| Halaman | Fungsi |
|---|---|
| Beranda | Informasi alur dan total pendaftar |
| Pendaftaran | Form identitas siswa |
| Statistik | Total dan distribusi jenis kelamin |
| Login | Autentikasi petugas |
| Dashboard | Tabel, pencarian, tambah, edit, hapus |
| Edit | Memperbarui identitas siswa |

Tambahkan screenshot hasil menjalankan halaman-halaman tersebut di sini sebelum pengumpulan. Screenshot belum disertakan karena pengujian browser dengan SQLite belum dilakukan.

## 7. Struktur folder dan cara menjalankan
```text
sipensis/
├── data/.gitkeep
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

Persyaratan: PHP 8.1+ dengan PDO SQLite aktif. Tidak memerlukan XAMPP, MySQL, atau Composer. Pastikan folder `data` dapat ditulis.

```powershell
php -v
php -m | Select-String pdo_sqlite
php -S localhost:8000 -t public
```

Jika PDO SQLite belum aktif, jalankan `php --ini`, buka php.ini dan aktifkan `extension=pdo_sqlite` (serta `extension_dir = "ext"` bila diperlukan pada Windows). Buka http://localhost:8000. Database dibuat otomatis pada akses pertama.

Akun demo lokal: username `admin`, password `admin123`. Jangan gunakan kredensial ini untuk deployment publik; aplikasi dibuat untuk praktikum lokal. Jangan menggunakan data pribadi asli untuk demonstrasi.

### GitHub
Buat repository kosong, lalu jalankan dari folder proyek:
```bash
git init
git add .
git commit -m "Implementasi CRUD 2 SIPENSIS"
git branch -M main
git remote add origin https://github.com/USERNAME/sipensis.git
git push -u origin main
```
Ganti USERNAME dengan username GitHub. Database lokal dikecualikan oleh `.gitignore`. GitHub Pages tidak menjalankan PHP.

## 8. Pengujian fungsional
Pemeriksaan sintaks seluruh 14 file PHP berhasil. Pengujian runtime belum dilakukan karena ekstensi PDO SQLite tidak tersedia di lingkungan pemeriksaan. Gunakan tabel berikut untuk mencatat hasil pengujian lokal yang sebenarnya.

| Skenario | Hasil yang diharapkan | Hasil aktual |
|---|---|---|
| Buka beranda | Total awal 0 | Belum diuji |
| Tambah siswa | Data tersimpan, total bertambah | Belum diuji |
| Form kosong | Ditolak | Belum diuji |
| Login salah | Pesan kesalahan | Belum diuji |
| Login benar | Dashboard terbuka | Belum diuji |
| Akses daftar tanpa login | Dialihkan ke login | Belum diuji |
| Cari nama | Data sesuai pencarian | Belum diuji |
| Edit siswa | Perubahan tersimpan | Belum diuji |
| Hapus siswa | Data hilang dan total berkurang | Belum diuji |
| Logout | Session berakhir | Belum diuji |

## 9. Kesimpulan
SIPENSIS mengimplementasikan rancangan CRUD untuk pendaftaran siswa dengan autentikasi admin, pencarian dan statistik. SQLite dipilih untuk menyederhanakan konfigurasi lokal. Keberhasilan fungsional perlu dikonfirmasi melalui pengujian lokal sebelum laporan dikumpulkan.

## 10. Referensi dan batasan
- Fajar Baskoro, [CRUD - 2 Pendaftaran Siswa Baru](https://fajarbaskoro.blogspot.com/2022/11/crud-2-pendaftaran-siswa-baru.html).
- [PHP PDO](https://www.php.net/manual/en/book.pdo.php).
- [SQLite](https://www.sqlite.org/).

Implementasi dibuat mandiri berdasarkan struktur pada artikel utama. PRD dan arsip login yang ditautkan tidak dapat dibaca penuh, sehingga kesesuaian terhadap detail dokumen tersebut belum dapat diverifikasi. SQLite menggantikan skema MySQL dari materi; pastikan perubahan ini diizinkan dosen. Nama SIPENSIS, tampilan, akun demo, dan pencarian merupakan pilihan implementasi tambahan.
