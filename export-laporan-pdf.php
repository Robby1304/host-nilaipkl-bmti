<?php
require 'vendor/autoload.php';
require 'config/app.php'; // file koneksi db

$mpdf = new \Mpdf\Mpdf();

// Query join laporan + siswa
$sql = "SELECT l.id_laporan, l.nis, s.nama_siswa, l.link_file_laporan, l.link_file_project
        FROM laporan l
        JOIN siswa s ON l.nis = s.nis
        ORDER BY l.id_laporan DESC";
$result = $conn->query($sql);

// Awal HTML
$html = '
<h2 style="text-align:center;">Daftar Laporan PKL</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<thead>
<tr style="background-color:#343a40; color:white; text-align:center;">
  <th width="8%">ID</th>
  <th width="15%">NIS</th>
  <th width="20%">Nama Siswa</th>
  <th width="28%">File Laporan</th>
  <th width="29%">File Project</th>
</tr>
</thead>
<tbody>';

// Loop data
while ($row = $result->fetch_assoc()) {
    $laporan = $row['link_file_laporan'] ? $row['link_file_laporan'] : 'Belum ada file';
    $project = $row['link_file_project'] ? $row['link_file_project'] : 'Belum ada file';

    $html .= '
    <tr>
      <td style="text-align:center;">'.$row['id_laporan'].'</td>
      <td>'.$row['nis'].'</td>
      <td>'.$row['nama_siswa'].'</td>
      <td>'.$laporan.'</td>
      <td>'.$project.'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Cetak PDF
$mpdf->WriteHTML($html);
$mpdf->Output('laporan-pkl.pdf', 'D'); // download otomatis
