<?php
require 'vendor/autoload.php';
require 'config/app.php'; // sesuaikan dengan koneksi mysqli kamu

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil data laporan join siswa
$sql = "SELECT l.id_laporan, l.nis, s.nama_siswa, l.link_file_laporan, l.link_file_project 
        FROM laporan l
        JOIN siswa s ON l.nis = s.nis";
$query = mysqli_query($conn, $sql);

$data_laporan = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_laporan[] = $row;
}

// Buat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'ID Laporan');
$sheet->setCellValue('C1', 'NIS');
$sheet->setCellValue('D1', 'Nama Siswa');
$sheet->setCellValue('E1', 'Link File Laporan');
$sheet->setCellValue('F1', 'Link File Project');

// Isi data
$no = 1;
$rowExcel = 2;
foreach ($data_laporan as $laporan) {
    $sheet->setCellValue('A' . $rowExcel, $no++);
    $sheet->setCellValue('B' . $rowExcel, $laporan['id_laporan']);
    $sheet->setCellValue('C' . $rowExcel, $laporan['nis']);
    $sheet->setCellValue('D' . $rowExcel, $laporan['nama_siswa']);
    
    // Tampilkan link file laporan, atau teks jika kosong
    if (!empty($laporan['link_file_laporan'])) {
        $sheet->setCellValue('E' . $rowExcel, $laporan['link_file_laporan']);
        // Bisa juga buat hyperlink:
        $sheet->getCell('E' . $rowExcel)->getHyperlink()->setUrl($laporan['link_file_laporan']);
    } else {
        $sheet->setCellValue('E' . $rowExcel, 'Belum ada file');
    }
    
    // Tampilkan link file project, atau teks jika kosong
    if (!empty($laporan['link_file_project'])) {
        $sheet->setCellValue('F' . $rowExcel, $laporan['link_file_project']);
        $sheet->getCell('F' . $rowExcel)->getHyperlink()->setUrl($laporan['link_file_project']);
    } else {
        $sheet->setCellValue('F' . $rowExcel, 'Belum ada file');
    }
    
    $rowExcel++;
}

// Auto size kolom
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Download file
$writer = new Xlsx($spreadsheet);
$filename = "Data_Laporan.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
