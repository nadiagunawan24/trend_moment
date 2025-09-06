<?php 
$id = $_GET['peramalan_produk'];
include 'perhitungan_metode.php';

$hasil_ramalan;

$prx=mysqli_query($koneksi,"SELECT * FROM tbl_produk WHERE kode_produk='$id'");
$brx=mysqli_fetch_array($prx);

?>
<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">List Produk <?= ($brx['nama_produk']) ?></h6>
</div>
<div class="card-body">

<?php 
if ($akun_d['status'] == 'admin') {
?>
<a href="?tambah_data=true&kode_barang=<?= $id ?>&hasil=<?= $hasil_ramalan ?>" class="btn btn-info btn-icon-split">
<span class="text">Tambah Hasil Penjualan</span>
</a>
<?php 
}
?>
            
&nbsp;<a href="peramalan.php" class="btn btn-danger btn-icon-split">
<span class="text">Kembali</span>
</a>
<br>
<br>

<div class="table-responsive">
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
<th>No</th>
<th>Bulan</th>
<th>Tahun</th>
<th>Analisi Penjualan</th>
<th>Pencapaian Penjualan</th>
</tr>
</thead>
<tbody>
<?php 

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
$no = 1;
$peramalan_q=mysqli_query($koneksi,"SELECT * FROM tbl_peramalan_produk WHERE kode_produk = '$id' ");
$n_rows = mysqli_num_rows($peramalan_q);


while ($peramalan_d=mysqli_fetch_assoc($peramalan_q)) {

$bulan_akhir[] = $peramalan_d['bulan'];
$xy[] = $peramalan_d['data_penjualan'] * $x;
$x_2[] = pow($x,2);
$total_penjualan[] = $peramalan_d['data_penjualan'];

?>
<tr>
<td><?= $no ?></td>
<td><?= getBulan($peramalan_d['bulan']) ?></td>
<td><?= $peramalan_d['tahun'] ?></td>
<td><?= $peramalan_d['data_peramalan'] ?></td>
<td><?= $peramalan_d['data_penjualan'] ?></td>
</tr>
<?php 
$no++;
}
?>
</tbody>
<tfoot>
<tr>
<?php 

$pr_id = $n_rows - 1;
$pr_id = sprintf("%02d", $pr_id);
$num = number_format($pr_id);

$bulan = $bulan_akhir[$num];
$n_rows = mysqli_fetch_assoc($peramalan_q);
$nbrg=mysqli_query($koneksi,"SELECT * FROM tbl_produk WHERE kode_produk='$n_rows[kode_produk]'");
$dbrg=mysqli_fetch_array($nbrg);

?>
<th colspan="5" style="color:#000"><h2><strong>Peramalan untuk Bulan <?php if ($bulan == 12) { echo getBulan(1); } else { echo getBulan($bulan+1); } ?> Tahun <?= date('Y') ?> Adalah : <?= number_format($hasil_ramalan) 
 ?></strong></h2></th>
</tr>
</tfoot>
</table>
</div>
</div>
</div>