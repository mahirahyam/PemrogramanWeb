<?php
require __DIR__ . '/koneksi.php';
require __DIR__ . '/fpdf/fpdf.php';

class LaporanSiswa extends FPDF
{
    public int $jumlah;
    private const LEBAR = [12, 30, 74, 38, 36];

    public function Header()
    {
        $this->SetTextColor(43, 73, 184);
        $this->SetFont('Helvetica', 'B', 10);
        $this->Cell(140, 6, 'SMK NEGERI 2 LANGSA');
        $this->Cell(50, 6, $this->jumlah . ' siswa', 0, 1, 'R');
        $this->SetTextColor(24, 39, 71);
        $this->SetFont('Helvetica', 'B', 13);
        $this->Cell(190, 9, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1);
        $this->Ln(4);
        $this->SetFillColor(43, 73, 184);
        $this->SetTextColor(255);
        $this->SetFont('Helvetica', 'B', 10);
        foreach (['No.', 'NIM', 'Nama lengkap', 'No. HP', 'Tanggal lahir'] as $i => $judul) {
            $this->Cell(self::LEBAR[$i], 9, $judul, 0, 0, 'L', true);
        }
        $this->Ln();
    }

    public function baris(int $nomor, array $row): void
    {
        // Sisakan ruang untuk footer dan ulangi judul pada halaman berikutnya.
        if ($this->GetY() + 10 > $this->GetPageHeight() - 16) {
            $this->AddPage();
        }
        $this->SetTextColor(24, 39, 71);
        $this->SetFillColor(239, 243, 253);
        foreach ([$nomor, $row['nim'], $row['nama_lengkap'], $row['no_hp'], $row['lahir']] as $i => $isi) {
            $teks = iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) $isi);
            $ukuran = 10;
            $this->SetFont('Helvetica', '', $ukuran);
            while ($this->GetStringWidth($teks) > self::LEBAR[$i] - 2) {
                $this->SetFont('Helvetica', '', --$ukuran);
            }
            $this->Cell(self::LEBAR[$i], 10, $teks, 0, 0, 'L', $nomor % 2 === 0);
        }
        $this->Ln();
    }

    public function Footer()
    {
        $this->SetY(-14);
        $this->SetTextColor(82, 97, 126);
        $this->SetFont('Helvetica', '', 9);
        $this->Cell(140, 6, 'IX RPL   /   Data contoh praktikum');
        $this->Cell(50, 6, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'R');
    }
}

$pdf = new LaporanSiswa('L', 'mm', 'A5');
$pdf->jumlah = count($siswa);
$pdf->SetTitle('Daftar Siswa Kelas IX RPL - SMK Negeri 2 Langsa');
$pdf->AliasNbPages();
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();
foreach ($siswa as $i => $row) {
    $pdf->baris($i + 1, $row);
}
if (!$siswa) {
    $pdf->SetTextColor(24, 39, 71);
    $pdf->Cell(190, 14, 'Tidak ada siswa yang cocok.', 0, 1, 'C');
}
$pdf->Output(($_GET['unduh'] ?? '') === '1' ? 'D' : 'I', 'daftar-siswa-ix-rpl.pdf');
