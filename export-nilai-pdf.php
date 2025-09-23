<?php
require 'vendor/autoload.php';
require 'config/app.php';

$mpdf = new \Mpdf\Mpdf();

// Query join nilai + siswa
$sql = "SELECT n.id_nilai, n.nis, s.nama_siswa, 
               n.nilai_database, n.nilai_web, 
               n.nilai_android, n.nilai_gamedev
        FROM nilai n
        JOIN siswa s ON n.nis = s.nis
        ORDER BY n.id_nilai DESC";
$result = $conn->query($sql);

// Awal HTML
$html = '
<h2 style="text-align:center;">Daftar Nilai PKL</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<thead>
<tr style="background-color:#343a40; color:white; text-align:center;">
  <th width="8%">ID</th>
  <th width="12%">NIS</th>
  <th width="20%">Nama Siswa</th>
  <th width="12%">Database</th>
  <th width="12%">Web</th>
  <th width="12%">Android</th>
  <th width="12%">Game Dev</th>
</tr>
</thead>
<tbody>';

// Loop data
while ($row = $result->fetch_assoc()) {
    $html .= '
    <tr>
      <td style="text-align:center;">'.$row['id_nilai'].'</td>
      <td>'.$row['nis'].'</td>
      <td>'.$row['nama_siswa'].'</td>
      <td>'.$row['nilai_database'].'</td>
      <td>'.$row['nilai_web'].'</td>
      <td>'.$row['nilai_android'].'</td>
      <td>'.$row['nilai_gamedev'].'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Cetak PDF
$mpdf->WriteHTML($html);
$mpdf->Output('nilai-pkl.pdf', 'D'); // download otomatis
