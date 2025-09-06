<?php
include 'proses/koneksi.php';
include_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$document = new Dompdf();

$html = '
<head>
    <title>Document</title>
</head>

<style>
.table1 {

    font-size : 10;

    font-family: sans-serif;
    border-collapse: collapse;
}
 
.table1 th, td {
    border: 1px solid #999;
    padding: 8px 30px;
}

th {
    background-color: #00bcd4;
    color: white;
}
.center {
    margin-left: auto;
    margin-right: auto;
  }

</style>

<body>
<main>

<center>
<div style="line-height: 0px ;">
<h2>TOKO ISANI KOSMETIK</h2>
<h4>Jl.Perhubungan, Tembung, Kec. Percut Sei Tuan, Kabupaten Deli Serdang, Sumatera Utara 20371</h4>
<hr />
<h4>LAPORAN TAHUNAN</h4>
<p></p>
<p>Berikut adalah ringkasan dari penjualan produk kosmetik, Data ini mencakup </p>
<p>Tahun dan Total Penjualan</p>
</div>
</center>

<table class="table1 center">
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>tahun</th>
<th>Total Peramalan</th>
<th>Total Penjualan</th>
</tr>	
';

$no = 1;
$q1 = mysqli_query($koneksi, "SELECT kode_produk, tahun, SUM(data_peramalan) AS total_peramalan, SUM(data_penjualan) AS total_penjualan FROM tbl_peramalan_produk GROUP BY kode_produk, tahun");
while ($q2 = mysqli_fetch_assoc($q1)) {
    $id = $q2['kode_produk'];
    $nbrg=mysqli_query($koneksi,"SELECT * FROM tbl_produk WHERE kode_produk='$id'");
    $dbrg=mysqli_fetch_array($nbrg);

    $total[] = $q2['total_penjualan'];
    $html .= '
    <tr>
    <td>'.$no.'</td>
    <td>'.$dbrg['nama_produk'].'</td>
    <td>'.$q2['tahun'].'</td>
    <td>'.$q2['total_peramalan'].'</td>
    <td>'.$q2['total_penjualan'].'</td>
    </tr>
    ';
    $no++;
}

$html .= '
<tr>
<td colspan = 4>Total :</td>
<td>'.array_sum($total).'</td>
</tr>
</table>

</main>
</body>
';

$document->loadHtml($html);
$document->setPaper('A4','potrait');
$document->render();
$document->stream("Laporan", array('Attachment' => 0 ));

?>
