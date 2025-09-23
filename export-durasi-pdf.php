<?php
require 'vendor/autoload.php';
require 'config/app.php'; // file koneksi db

$mpdf = new \Mpdf\Mpdf();

// Query join durasi + siswa
$sql = "SELECT d.id_pkl, d.nis, s.nama_siswa, s.asal_sekolah, s.jenis_kelamin, 
               d.tanggal_mulai, d.tanggal_selesai
        FROM durasi_pkl d
        JOIN siswa s ON d.nis = s.nis
        ORDER BY d.id_pkl DESC";
$result = $conn->query($sql);

// Awal HTML
$html = '
<h2 style="text-align:center;">Daftar Durasi Praktik Siswa</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<thead>
<tr style="background-color:#343a40; color:white; text-align:center;">
  <th width="10%">Id PKL</th>
  <th width="15%">NIS</th>
  <th width="20%">Nama Siswa</th>
  <th width="22%">Asal Sekolah</th>
  <th width="13%">Jenis Kelamin</th>
  <th width="13%">Tanggal Mulai</th>
  <th width="13%">Tanggal Selesai</th>
</tr>
</thead>
<tbody>';

// Loop data
while ($row = $result->fetch_assoc()) {
    $jenis_kelamin = ($row['jenis_kelamin'] == 'L') ? 'Laki-Laki' : 'Perempuan';
    $tgl_mulai    = date("d/m/Y", strtotime($row['tanggal_mulai']));
    $tgl_selesai  = date("d/m/Y", strtotime($row['tanggal_selesai']));

    $html .= '
    <tr>
      <td style="text-align:center;">'.$row['id_pkl'].'</td>
      <td>'.$row['nis'].'</td>
      <td>'.$row['nama_siswa'].'</td>
      <td>'.$row['asal_sekolah'].'</td>
      <td style="text-align:center;">'.$jenis_kelamin.'</td>
      <td style="text-align:center;">'.$tgl_mulai.'</td>
      <td style="text-align:center;">'.$tgl_selesai.'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Cetak PDF
$mpdf->WriteHTML($html);
$mpdf->Output('durasi-pkl.pdf', 'D'); // otomatis download
