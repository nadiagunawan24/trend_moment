<?php 
$id = $_GET['kode_barang'];
$peramalan_q=mysqli_query($koneksi,"SELECT * FROM tbl_peramalan_produk WHERE kode_produk = '$id' ORDER BY tahun ASC");
$n_rows = mysqli_num_rows($peramalan_q);

while ($peramalan_d=mysqli_fetch_assoc($peramalan_q)) {
    $bulan_akhir[] = $peramalan_d['bulan'];
}

$pr_id = $n_rows - 1;
$num = number_format($pr_id);

$bulan = $bulan_akhir[$num];

if ($bulan == 12) { 
$bulan_a =  1; 

} else { 

$bulan_a = $bulan+1; }

?>
<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">Input Produk</h6>
</div>
<div class="card-body">

<form action="proses/proses.php" method="post">
<div class="row">
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Kode Produk :</label>
<input name="kd_produk" type="text" class="form-control" value="<?= $_GET['kode_barang'] ?>" readonly>
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Analisi Penjualan :</label>
<input name="hasil" type="text" class="form-control" value="<?= $_GET['hasil'] ?>">
</div>
</div>

<div class="row">
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">bulan :</label>
<input name="bulan" type="text" class="form-control" value="<?= $bulan_a ?>">
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Tahun :</label>
<input name="tahun" type="text" class="form-control" value="<?= date('Y') ?>">
</div>
</div>

<div class="row">
<div class="form-group col-lg-12 ">
<label for="exampleFormControlInput1">Pencapaian Penjualan :</label>
<input name="penjualan" type="text" class="form-control" aria-required="" required >
</div>
</div>

<div class="row">
<button name="simpan_penjualan" class="btn btn-primary" type="submit">Simpan</button>
&nbsp;<a href="javascript:window.history.go(-1)" class="btn btn-danger btn-icon-split">
<span class="text">Batal</span>
</a>
</div>
</form>

</div>
</div>