# Laporan Tugas Pemrograman Web
## CRUD Upload Pas Foto Pelengkap Pendaftaran Siswa

| Identitas | Keterangan |
|---|---|
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP / NIM | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |

## I. Latar Belakang
Pendaftaran siswa membutuhkan biodata dan pas foto untuk melengkapi identitas calon siswa. Aplikasi FotoDaftar mengintegrasikan penyimpanan biodata dengan pengunggahan foto melalui formulir berbasis web. Tugas ini mengacu pada materi Fajar Baskoro tentang upload pas foto pelengkap pendaftaran.

## II. Tujuan
- Memahami pengiriman file melalui formulir HTML dan PHP.
- Mengimplementasikan CRUD biodata siswa beserta foto.
- Memvalidasi jenis, ukuran dan rasio gambar di server.
- Menghasilkan bukti pendaftaran yang dapat dicetak.

## III. Landasan Teori
PHP menangani request HTTP dan operasi backend. Formulir dengan `multipart/form-data` mengirimkan data teks dan file; PHP menyediakan informasi file melalui `$_FILES`. SQLite menyimpan biodata dan nama file dengan PDO prepared statements. HTML dan CSS membangun antarmuka, sedangkan JavaScript menampilkan preview lokal sebelum upload.

## IV. Perancangan Sistem
```mermaid
flowchart TD
 A[Daftar siswa] --> B[Form biodata dan foto]
 B --> C{Validasi server}
 C -->|Tidak valid| B
 C -->|Valid| D[Simpan foto ke data/images]
 D --> E[Simpan biodata ke SQLite]
 E --> F[Bukti pendaftaran]
 E --> G[Daftar siswa]
 G --> H[Edit atau hapus]
 H --> C
```
Diagram menyederhanakan alur; penghapusan langsung menghapus record dan file, bukan melalui validasi upload.

### Struktur tabel siswa
| Kolom | Tipe | Fungsi |
|---|---|---|
| id | INTEGER | Primary key, auto increment |
| nama | TEXT | Nama lengkap |
| alamat | TEXT | Alamat siswa |
| jenis_kelamin | TEXT | Jenis kelamin |
| agama | TEXT | Agama |
| sekolah_asal | TEXT | Sekolah sebelumnya |
| foto | TEXT | Nama file foto yang disimpan |

Foto disimpan di direktori `data/images` di luar document root; database hanya menyimpan nama file. Foto dilayani melalui endpoint PHP berdasarkan ID siswa.

## V. Implementasi Program
### 1. Formulir upload
```html
<form method="post" enctype="multipart/form-data">
  <input type="file" name="foto" accept="image/jpeg,image/png" required>
  <button>Simpan</button>
</form>
```
Atribut `enctype` diperlukan agar file dikirim bersama biodata. Pada form edit, input foto tidak wajib karena foto lama boleh dipertahankan.

### 2. Backend upload
Potongan logika dari fungsi `upload()`:
```php
$name = bin2hex(random_bytes(16)).'.'.$types[$mime];
if (!move_uploaded_file($f['tmp_name'], $dir.'/'.$name)) {
    throw new RuntimeException('Foto gagal disimpan.');
}
```
Sebelum pemindahan, program memeriksa status upload, batas 2 MB, MIME menggunakan Fileinfo, dimensi melalui `getimagesize()` dan rasio lebar:tinggi mendekati 3:4 (toleransi 0,08). Nama acak mencegah benturan nama file. Rasio ini tidak menjamin ukuran fisik cetak 3 × 4 cm.

### 3. Create dan Read
Data baru dimasukkan dengan prepared statement:
```php
$q = $db->prepare('INSERT INTO siswa(nama,alamat,jenis_kelamin,agama,sekolah_asal,foto) VALUES(?,?,?,?,?,?)');
$q->execute($values);
```
Daftar siswa menampilkan foto, nama, jenis kelamin dan sekolah asal. Pencarian menggunakan `LIKE` dengan parameter.

### 4. Update dan Delete
Update menggunakan `UPDATE siswa SET ... WHERE id=?`. Jika pengguna mengganti foto, file lama dihapus setelah update berhasil. Jika tidak, foto lama dipertahankan. Delete menggunakan POST dengan token CSRF dan konfirmasi pengguna, lalu menghapus record dan file foto.

### 5. Bukti pendaftaran
Setelah penyimpanan, halaman bukti menampilkan nomor pendaftaran, biodata dan foto. Tombol cetak menjalankan `window.print()`; CSS print menyembunyikan navigasi.

### 6. Keamanan dan batasan
Prepared statements, escaping HTML, token CSRF, validasi file dan nama acak digunakan untuk mengurangi risiko umum. Aplikasi merupakan demonstrasi lokal tanpa autentikasi; jangan membuka server ke internet atau memasukkan data siswa asli. Penghapusan file dan transaksi database bukan operasi atomik lintas sistem penyimpanan.

## VI. Perbaikan dan Hasil Pengujian

Validasi server memeriksa tipe dan dimensi gambar sebelum menghitung rasio. Saat pilihan file dikosongkan, pratinjau kembali ke foto yang tersimpan. Batas panjang biodata di server disamakan dengan formulir, yaitu 200 karakter per kolom.

Setiap aplikasi menggunakan sesi PHP tersendiri di luar folder publik. Folder `data` dibuat otomatis dan diabaikan Git agar database, sesi, dan berkas pengguna tetap lokal.

Pengujian dilakukan pada 15 Desember 2026 menggunakan PHP 8.3, PDO SQLite dan Chromium melalui Playwright. Setiap pengujian dimulai dari salinan proyek dengan database kosong dan data fiktif.

| Skenario | Hasil pengamatan | Status |
|---|---|---|
| Mengunggah teks bernama gagal.png dan gambar 400 x 400 piksel | Server menolak isi berkas yang salah dan rasio persegi. | Lulus |
| Mengunggah PNG 300 x 400 piksel | Pratinjau muncul dan bukti bernomor PPDB-00001 diterbitkan. | Lulus |
| Memeriksa tampilan media cetak di Chromium | Navigasi disembunyikan dan bukti pendaftaran tetap terlihat. | Lulus |
| Mengedit nama tanpa memilih foto baru | Nama diperbarui dan nama berkas PNG tetap sama. | Lulus |
| Memilih foto baru lalu mengosongkan pilihan | Pratinjau kembali ke foto tersimpan. | Lulus |
| Mengganti PNG dengan JPEG | Folder gambar hanya berisi satu JPEG. PNG lama terhapus. | Lulus |
| Mencari Nadia lalu menghapus siswa | Satu hasil ditemukan. Setelah dihapus, tabel dan folder foto kosong serta URL foto lama mengembalikan HTTP 404. | Lulus |
| Membuka formulir dan daftar pada lebar 375 piksel | Halaman tidak melebar di luar layar. | Lulus |

### Dokumentasi tampilan

| Pratinjau foto PNG | Penolakan foto persegi |
|---|---|
| ![Pratinjau foto PNG](docs/form.png) | ![Penolakan foto persegi](docs/validasi.png) |

| Bukti pendaftaran | Daftar siswa |
|---|---|
| ![Bukti pendaftaran](docs/bukti.png) | ![Daftar siswa](docs/daftar.png) |

| Penggantian foto JPEG |
|---|
| ![Penggantian foto JPEG](docs/edit.png) |

## VII. Struktur Proyek dan Cara Menjalankan
```text
Tugas-12/
├── docs/
├── data/images/ (otomatis)
├── public/
│   ├── index.php
│   ├── style.css
│   └── app.js
├── schema.sql
├── .gitignore
└── README.md
```
Persyaratan: PHP 8.x dengan PDO SQLite dan Fileinfo. Pastikan `file_uploads=On`, `upload_max_filesize=2M` atau lebih, serta `post_max_size` lebih besar dari batas file.

Buka folder `Tugas-12` di VS Code, lalu jalankan:
```powershell
php -d "upload_tmp_dir=$env:TEMP" -S 127.0.0.1:8312 -t public
```
Buka http://127.0.0.1:8312. Database dibuat otomatis.

Opsi `upload_tmp_dir` menggunakan folder sementara Windows yang dapat ditulis PHP selama proses unggah. Tidak perlu mengubah `php.ini` untuk pengaturan ini.
