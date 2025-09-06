<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">List Produk </h6>
</div>
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
<th>No</th>
<th>Kode Produk</th>
<th>Nama Produk</th>
<th>Jenis</th>
<th>Opsi</th>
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
$produk_q=mysqli_query($koneksi,"SELECT * FROM tbl_produk");
while ($produk_d=mysqli_fetch_assoc($produk_q)) {
?>
<tr>
<td><?= $no ?></td>
<td><?= $produk_d['kode_produk'] ?></td>
<td><?= $produk_d['nama_produk'] ?></td>
<td><?= $produk_d['jenis'] ?></td>
<td>
<a href="?peramalan_produk=<?= $produk_d['kode_produk'] ?>" class="btn btn-primary btn-icon-split">
<span class="icon">
<i class="fas fa-arrow-right"></i>
</span>
<span class="text">Lihat Peramalan Produk</span>
</a>
</td>
</tr>
<?php 
$no++;
}
?>
</tbody>
<tfoot>
<?php 
$peramalan_q=mysqli_query($koneksi,"SELECT t1.kode_produk, t1.bulan, t1.tahun, t1.data_penjualan
FROM tbl_peramalan_produk t1
INNER JOIN (
    SELECT kode_produk, MAX(tahun*100 + bulan) as max_tahun_bulan
    FROM tbl_peramalan_produk
    GROUP BY kode_produk
) t2 ON t1.kode_produk = t2.kode_produk AND t1.tahun*100 + t1.bulan = t2.max_tahun_bulan
ORDER BY t1.data_penjualan DESC
LIMIT 1;
");

// kajskajska
$p_q1=mysqli_query($koneksi,"SELECT tbl_produk.kode_produk, SUM(tbl_peramalan_produk.data_peramalan) AS total FROM tbl_produk JOIN tbl_peramalan_produk ON tbl_produk.kode_produk = tbl_peramalan_produk.kode_produk GROUP BY tbl_produk.kode_produk");
while ($n_r1 = mysqli_fetch_assoc($p_q1)) {
$nilai[] = $n_r1['total'];
}

$max = max($nilai);

$p_q2=mysqli_query($koneksi,"SELECT tbl_produk.kode_produk, SUM(tbl_peramalan_produk.data_peramalan) AS total FROM tbl_produk JOIN tbl_peramalan_produk ON tbl_produk.kode_produk = tbl_peramalan_produk.kode_produk GROUP BY tbl_produk.kode_produk");
while ($n_r2 = mysqli_fetch_assoc($p_q2)) {

if ($n_r2['total'] == $max) {
   $kd = $n_r2['kode_produk'];
}

}
// saskajskas

$n_rows = mysqli_fetch_assoc($peramalan_q);
$nbrg=mysqli_query($koneksi,"SELECT * FROM tbl_produk WHERE kode_produk='$kd'");
$dbrg=mysqli_fetch_array($nbrg);
?>
<tr>
<th colspan="5" style="color:#000"><h4><strong>Dari Hasil Penerapan Trend Moment Dalam Memprediksi Produk Terlaris Di Bulan <?= getbulan($n_rows['bulan']+1) ?> Adalah <?= $dbrg['nama_produk'] ?></strong></h4></th>
</tr>
</tfoot> 
</table>
</div>
</div>
</div>