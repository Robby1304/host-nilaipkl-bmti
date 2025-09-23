<?php
require 'vendor/autoload.php';
require 'config/app.php'; // koneksi database mysqli

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil data nilai join siswa
$sql = "SELECT n.id_nilai, n.nis, s.nama_siswa, n.nilai_database, n.nilai_web, n.nilai_android, n.nilai_gamedev
        FROM nilai n
        JOIN siswa s ON n.nis = s.nis";
$query = mysqli_query($conn, $sql);

$data_nilai = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_nilai[] = $row;
}

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'ID Nilai');
$sheet->setCellValue('C1', 'NIS');
$sheet->setCellValue('D1', 'Nama Siswa');
$sheet->setCellValue('E1', 'Database');
$sheet->setCellValue('F1', 'Web');
$sheet->setCellValue('G1', 'Android');
$sheet->setCellValue('H1', 'Game Dev');

// Isi data
$no = 1;
$rowExcel = 2;
foreach ($data_nilai as $nilai) {
    $sheet->setCellValue('A' . $rowExcel, $no++);
    $sheet->setCellValue('B' . $rowExcel, $nilai['id_nilai']);
    $sheet->setCellValue('C' . $rowExcel, $nilai['nis']);
    $sheet->setCellValue('D' . $rowExcel, $nilai['nama_siswa']);
    $sheet->setCellValue('E' . $rowExcel, $nilai['nilai_database']);
    $sheet->setCellValue('F' . $rowExcel, $nilai['nilai_web']);
    $sheet->setCellValue('G' . $rowExcel, $nilai['nilai_android']);
    $sheet->setCellValue('H' . $rowExcel, $nilai['nilai_gamedev']);
    $rowExcel++;
}

// Auto size kolom
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Download file
$writer = new Xlsx($spreadsheet);
$filename = "Data_Nilai.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
