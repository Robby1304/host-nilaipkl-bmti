<?php
require 'vendor/autoload.php';
require 'config/app.php'; // koneksi database dengan mysqli, sesuaikan file ini

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil data durasi_pkl join siswa
$sql = "SELECT d.id_pkl, d.nis, s.nama_siswa, s.asal_sekolah, s.jenis_kelamin, d.tanggal_mulai, d.tanggal_selesai 
        FROM durasi_pkl d
        JOIN siswa s ON d.nis = s.nis";
$query = mysqli_query($conn, $sql);
$data_durasi = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_durasi[] = $row;
}

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Id PKL');
$sheet->setCellValue('C1', 'NIS');
$sheet->setCellValue('D1', 'Nama Siswa');
$sheet->setCellValue('E1', 'Asal Sekolah');
$sheet->setCellValue('F1', 'Jenis Kelamin');
$sheet->setCellValue('G1', 'Tanggal Mulai');
$sheet->setCellValue('H1', 'Tanggal Selesai');

// Isi data
$no = 1;
$rowExcel = 2;
foreach ($data_durasi as $durasi) {
    $sheet->setCellValue('A' . $rowExcel, $no++);
    $sheet->setCellValue('B' . $rowExcel, $durasi['id_pkl']);
    $sheet->setCellValue('C' . $rowExcel, $durasi['nis']);
    $sheet->setCellValue('D' . $rowExcel, $durasi['nama_siswa']);
    $sheet->setCellValue('E' . $rowExcel, $durasi['asal_sekolah']);
    $sheet->setCellValue('F' . $rowExcel, $durasi['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan');
    $sheet->setCellValue('G' . $rowExcel, date("d/m/Y", strtotime($durasi['tanggal_mulai'])));
    $sheet->setCellValue('H' . $rowExcel, date("d/m/Y", strtotime($durasi['tanggal_selesai'])));
    $rowExcel++;
}

// Auto size kolom
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Download file
$writer = new Xlsx($spreadsheet);
$filename = "Data_Durasi_PKL.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
