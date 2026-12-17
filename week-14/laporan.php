<?php
require 'config.php';
require 'fpdf/fpdf.php';
function t(string $s): string { return iconv('UTF-8', 'windows-1252//TRANSLIT', $s); }
class Laporan extends FPDF {
    const LEBAR = [12, 28, 75, 15, 60];
    function Header() {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 8, JUDUL, 0, 1, 'C');
        $this->Ln(4);
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(230, 225, 215);
        foreach (['No', 'NIS', 'Nama', 'L/P', 'Alamat'] as $i => $h) $this->Cell(self::LEBAR[$i], 8, $h, 1, 0, 'C', true);
        $this->Ln();
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'C');
    }
}
$pdf = new Laporan('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$data = siswa_rpl();
foreach ($data as $i => $s) {
    foreach ([$i + 1, $s['nis'], $s['nama'], $s['jk'], $s['alamat']] as $k => $v) $pdf->Cell(Laporan::LEBAR[$k], 7, t((string) $v), 1, 0, $k === 2 || $k === 4 ? 'L' : 'C');
    $pdf->Ln();
}
$pdf->Ln(4);
$pdf->Cell(0, 7, 'Jumlah siswa: ' . count($data), 0, 1);
$pdf->Output(isset($_GET['unduh']) ? 'D' : 'I', 'siswa-ix-rpl.pdf');
