<?php
require 'vendor/autoload.php';
require 'config/app.php'; // file koneksi db

$mpdf = new \Mpdf\Mpdf();

// Query data siswa
$sql = "SELECT * FROM siswa";
$result = $conn->query($sql);

// Awal HTML
$html = '
<h2 style="text-align:center;">Daftar Siswa PKL</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<thead>
<tr style="background-color:#343a40; color:white; text-align:center;">
  <th width="10%">No</th>
  <th width="15%">NIS</th>
  <th width="20%">Nama Siswa</th>
  <th width="25%">Asal Sekolah</th>
  <th width="15%">Jenis Kelamin</th>
  <th width="20%">Nomor Telepon</th>
</tr>
</thead>
<tbody>';

// Loop data
$no = 1;
while ($row = $result->fetch_assoc()) {
    $jenis_kelamin = ($row['jenis_kelamin'] == 'L') ? 'Laki-Laki' : 'Perempuan';
    $html .= '
    <tr>
      <td style="text-align:center;">'.$no++.'</td>
      <td>'.$row['nis'].'</td>
      <td>'.$row['nama_siswa'].'</td>
      <td>'.$row['asal_sekolah'].'</td>
      <td style="text-align:center;">'.$jenis_kelamin.'</td>
      <td>'.$row['nomor_phone'].'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Cetak PDF
$mpdf->WriteHTML($html);
$mpdf->Output('daftar-siswa.pdf', 'D'); // download otomatis
