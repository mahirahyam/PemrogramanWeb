# Laporan Tugas 14 Pemrograman Web
## Membuat Laporan PDF Daftar Siswa Kelas IX RPL

| Identitas | Keterangan |
|---|---|
| Nama | Mahirah Yasmin Aulia Mawahib |
| NRP | 5025241095 |
| Kelas | B |
| Mata kuliah | Pemrograman Web |

[Unduh contoh laporan PDF](docs/daftar-siswa-ix-rpl.pdf) · [Usulan proyek EAS](#viii-usulan-proyek-eas)

## I. Latar Belakang

Saat sekolah membutuhkan daftar siswa untuk dicetak, menyalin ulang data dari aplikasi ke dokumen dapat menyebabkan kesalahan penulisan atau baris yang terlewat. Pada praktikum ini, PHP mengambil data siswa kelas IX jurusan Rekayasa Perangkat Lunak di SMK Negeri 2 Langsa dari MySQL dan menyusunnya menjadi dokumen PDF.

Sesuai [materi Membuat Laporan PDF oleh Fajar Baskoro](https://fajarbaskoro.blogspot.com/2022/11/membuat-laporan-pdf.html), latihan pertama membahas pembuatan laporan dengan FPDF. Latihan kedua berupa usulan proyek EAS pada bagian VIII. Seluruh identitas siswa dalam aplikasi merupakan data fiktif.

## II. Tujuan

- Mengambil data siswa dari MySQL menggunakan PHP dan MySQLi.
- Mengatur ukuran halaman, lebar kolom, judul, dan nomor halaman dengan FPDF.
- Memastikan isi PDF sesuai dengan hasil pencarian pada halaman web.

## III. Landasan Teori

[FPDF](https://www.fpdf.org/) merupakan pustaka PHP untuk membuat dokumen PDF. Program menggunakan `AddPage()` untuk menambah halaman dan `Cell()` untuk mencetak setiap sel tabel. Metode `Header()` dan `Footer()` mengatur bagian yang berulang di setiap halaman.

MySQL menyimpan data siswa. PHP menggunakan prepared statement untuk mengirim kata kunci pencarian sebagai parameter. Halaman web dan pembuat PDF memanggil fungsi pengambilan data yang sama.

## IV. Perancangan Sistem

```mermaid
flowchart TD
    A[Buka daftar siswa] --> B[Ambil data sesuai kata kunci]
    B --> C[Tampilkan tabel dan jumlah siswa]
    C --> D{Pilihan pengguna}
    D -->|Cari atau reset| B
    D -->|Lihat atau unduh PDF| E[Jalankan kueri dengan filter yang sama]
    E --> F[Susun judul dan tabel dengan FPDF]
    F --> G{Mode keluaran}
    G -->|Lihat| H[Tampilkan PDF di tab baru]
    G -->|Unduh| I[Simpan berkas PDF]
```

### Struktur database

Nama database `tutorial`, tabel `mahasiswa`, dan kolom `nim` mengikuti contoh pada materi. Dalam aplikasi ini, setiap baris mewakili seorang siswa kelas IX RPL.

| Kolom | Tipe | Keterangan |
|---|---|---|
| nim | VARCHAR(12) | Nomor identitas unik sebagai primary key |
| nama_lengkap | VARCHAR(70) | Nama siswa |
| no_hp | VARCHAR(16) | Nomor telepon disimpan sebagai teks agar angka nol di depan tetap ada |
| tanggal_lahir | DATE | Tanggal lahir ditampilkan dalam format hari-bulan-tahun |

## V. Implementasi Program

### 1. Mengambil dan mencari data

[database.sql](database.sql) menyiapkan tabel dan 18 data contoh. Fungsi `daftarSiswa()` pada [koneksi.php](koneksi.php) mencari kata kunci dalam NIM atau nama. Jika kata kunci kosong, semua siswa ditampilkan. Hasil diurutkan berdasarkan NIM.

```sql
SELECT nim, nama_lengkap, no_hp,
       DATE_FORMAT(tanggal_lahir, '%d-%m-%Y') AS lahir
FROM mahasiswa
WHERE LOCATE(?, nim) > 0 OR LOCATE(?, nama_lengkap) > 0
ORDER BY nim
```

[index.php](index.php) menampilkan tabel dan meneruskan kata kunci melalui parameter `q` pada kedua tautan PDF. [style.css](style.css) mengatur tampilan halaman dan memungkinkan tabel digulir secara horizontal di layar kecil.

### 2. Menyusun laporan A5

[laporan.php](laporan.php) mendefinisikan kelas `LaporanSiswa` yang mewarisi FPDF. Orientasi mendatar menyediakan ruang untuk lima kolom dengan total lebar 190 mm. Sebelum mencetak baris berikutnya, program memeriksa apakah masih ada ruang di atas footer. Jika ruang habis, halaman baru dibuat dan judul tabel dicetak kembali.

```php
$pdf = new LaporanSiswa('L', 'mm', 'A5');
$pdf->jumlah = count($siswa);
$pdf->SetTitle('Daftar Siswa Kelas IX RPL - SMK Negeri 2 Langsa');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();
foreach ($siswa as $i => $row) {
    $pdf->baris($i + 1, $row);
}
```

### 3. Menampilkan dan mengunduh laporan

Tombol **Lihat PDF** menggunakan mode `I` agar browser dapat menampilkan dokumen. Tombol **Unduh PDF** mengirim parameter `unduh=1` untuk memilih mode `D`. Jika pencarian tidak menemukan data, laporan menampilkan jumlah nol dan pesan bahwa tidak ada siswa yang cocok.

## VI. Hasil Pengujian

Pengujian menggunakan PHP 8.3, MariaDB, Chromium, dan PyMuPDF untuk memeriksa teks serta jumlah halaman berkas hasil unduhan.

| Pengujian | Hasil pengamatan | Status |
|---|---|---|
| Membuka halaman utama | Tabel memuat 18 siswa | Lulus |
| Mencari nama `Putri` | Tiga siswa tampil di web dan PDF | Lulus |
| Mencari NIM `2609001` | Satu siswa ditemukan di web dan PDF | Lulus |
| Mencari `zzzzz` | Jumlah siswa nol dan PDF memuat pesan data kosong | Lulus |
| Menekan Reset | Seluruh 18 siswa tampil kembali | Lulus |
| Mengunduh laporan lengkap | Dua halaman A5 mendatar, masing-masing sembilan siswa. Setiap NIM muncul sekali | Lulus |
| Memeriksa halaman kedua | Judul kolom berulang, nomor siswa berlanjut dari 10 dan footer menunjukkan halaman 2 dari 2 | Lulus |

### Dokumentasi

[Daftar lengkap di halaman web](docs/daftar.png)

![Hasil pencarian Putri](docs/pencarian.png)

| Halaman pertama | Halaman kedua |
|---|---|
| ![Siswa 1 sampai 9](docs/halaman-1.png) | ![Siswa 10 sampai 18](docs/halaman-2.png) |

## VII. Cara Menjalankan

1. Siapkan PHP 8.x dengan MySQLi, mysqlnd, iconv, dan zlib. Jalankan MySQL atau MariaDB melalui XAMPP. Pustaka FPDF 1.86 beserta font Helvetica dan [lisensi](fpdf/license.txt) sudah disertakan di folder `fpdf`.
2. Jika menggunakan komputer baru, impor [database.sql](database.sql) melalui menu **Import** di phpMyAdmin. Database lokal untuk pengujian sudah disiapkan.
3. Sesuaikan [koneksi.php](koneksi.php) apabila konfigurasi berbeda. Konfigurasi awal menggunakan `127.0.0.1`, port `3306`, pengguna `root`, dan kata sandi kosong.
4. Buka terminal di folder `Tugas-14` lalu jalankan perintah berikut.

```powershell
php -S 127.0.0.1:8314
```

5. Buka [halaman daftar siswa](http://127.0.0.1:8314/). Klik **Lihat PDF** atau **Unduh PDF**. Untuk mencetak seluruh siswa setelah pencarian, klik **Reset** terlebih dahulu.

## VIII. Usulan Proyek EAS

### Inventra — Sistem Informasi Inventaris Barang

**Permasalahan.** Saat barang masuk dan keluar dicatat di lembar yang berbeda, petugas perlu mencocokkan beberapa catatan untuk mengetahui jumlah barang yang tersedia. Kesalahan pencatatan juga menyulitkan penelusuran selisih stok.

**Usulan.** Saya mengusulkan [Inventra](../Inventra/README.md), aplikasi web yang membantu admin mengelola inventaris dan menelusuri perubahan stok. Admin dapat mendaftarkan barang, menentukan kategori dan pemasok, kemudian mencatat jumlah barang yang diterima atau dikeluarkan. Setiap transaksi memperbarui stok dan masuk ke riwayat.

**Contoh penggunaan.** Jika stok awal sebuah barang 12 unit dan admin mencatat pengeluaran 8 unit, sistem menampilkan sisa 4 unit pada daftar stok menipis. Apabila admin mencoba mengeluarkan 5 unit lagi, sistem menolak transaksi karena stok tidak cukup.

**Ruang lingkup fitur**

- Login dan logout admin.
- Pengelolaan data barang, kategori, dan pemasok.
- Pencatatan transaksi masuk dan keluar dengan validasi jumlah.
- Pencarian riwayat berdasarkan barang, jenis transaksi, dan rentang tanggal.
- Dashboard ringkasan stok dan grafik pergerakan barang selama tujuh hari.

**Teknologi dan hasil yang diharapkan.** Aplikasi akan menggunakan PHP Native, PDO, MySQL, Bootstrap, dan JavaScript. Admin diharapkan dapat mengetahui persediaan terkini dan menelusuri asal perubahan stok dari riwayat transaksi.

## IX. Kesimpulan

FPDF berhasil menghasilkan daftar 18 siswa dalam dua halaman A5. Penggunaan fungsi kueri yang sama membuat pencarian pada web dan laporan PDF menghasilkan daftar yang konsisten. Pemeriksaan setiap NIM memastikan pergantian halaman tidak menghilangkan atau menggandakan data.
