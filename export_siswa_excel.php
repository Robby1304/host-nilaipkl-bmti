<?php
require 'vendor/autoload.php';
require 'config/app.php'; // sesuaikan dengan file koneksi DB kamu

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil data siswa
$query = mysqli_query($conn, "SELECT * FROM siswa");
$data_siswa = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_siswa[] = $row;
}

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'NIS');
$sheet->setCellValue('C1', 'Nama Siswa');
$sheet->setCellValue('D1', 'Asal Sekolah');
$sheet->setCellValue('E1', 'Jenis Kelamin');
$sheet->setCellValue('F1', 'Nomor Telepon');

// Isi data
$no = 1;
$rowExcel = 2;
foreach ($data_siswa as $siswa) {
    $sheet->setCellValue('A' . $rowExcel, $no++);
    $sheet->setCellValue('B' . $rowExcel, $siswa['nis']);
    $sheet->setCellValue('C' . $rowExcel, $siswa['nama_siswa']);
    $sheet->setCellValue('D' . $rowExcel, $siswa['asal_sekolah']);
    $sheet->setCellValue('E' . $rowExcel, $siswa['jenis_kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan');
    $sheet->setCellValue('F' . $rowExcel, $siswa['nomor_phone']);
    $rowExcel++;
}

// Auto size kolom
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Download file
$writer = new Xlsx($spreadsheet);
$filename = "Data_Siswa.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;

