<?php
include 'proses/koneksi.php';
include_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$document = new Dompdf();
function  getBulan($bln){
    switch  ($bln){
        case  1:
        return  "Januari";
        break;
        case  2:
        return  "Februari";
        break;
        case  3:
        return  "Maret";
        break;
        case  4:
        return  "April";
        break;
        case  5:
        return  "Mei";
        break;
        case  6:
        return  "Juni";
        break;
        case  7:
        return  "Juli";
        break;
        case  8:
        return  "Agustus";
        break;
        case  9:
        return  "September";
        break;
        case  10:
        return  "Oktober";
        break;
        case  11:
        return  "November";
        break;
        case  12:
        return  "Desember";
        break;
    }
}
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
<h4>LAPORAN BULANAN</h4>
<p></p>
<p>Berikut adalah ringkasan dari penjualan produk kosmetik, Data ini mencakup</p>
<p>Bulan, Tahun, Analisis dan Penjualan</p>
</div>


<table class="table1 center">
<tr>
<th>No</th>
<th>Nama Barang</th>
<th>Bulan</th>
<th>Tahun</th>
<th>Analisis</th>
<th>Penjualan</th>
</tr>
';

$no = 1;
$q1 = mysqli_query($koneksi, "SELECT * FROM tbl_peramalan_produk");
while ($q2 = mysqli_fetch_assoc($q1)) {
    $q3 = mysqli_query($koneksi, "SELECT * FROM tbl_produk WHERE kode_produk = '$q2[kode_produk]'");
    $q4 = mysqli_fetch_array($q3);   
    $total[] = $q2['data_penjualan'];
    $html .= '
    <tr>
    <td>'.$no.'</td>
    <td>'.$q4['nama_produk'].'</td>
    <td>'.getBulan($q2['bulan']).'</td>
    <td>'.$q2['tahun'].'</td>
    <td>'.$q2['data_peramalan'].'</td>
    <td>'.$q2['data_penjualan'].'</td>
    </tr>
    ';
    $no++;
}

$html .= '
<tr>
<td colspan = 5>Total :</td>
<td colspan>'.array_sum($total).'</td>
</tr>
</table>
</center>

</main>
</body>
';

$document->loadHtml($html);
$document->setPaper('A4','potrait');
$document->render();
$document->stream("Laporan", array('Attachment' => 0 ));

?>
