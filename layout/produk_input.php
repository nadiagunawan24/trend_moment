<?php 
// mengambil data barang dengan kode paling besar
$query = mysqli_query($koneksi, "SELECT max(kode_produk) as kodeTerbesar FROM tbl_produk");
$data = mysqli_fetch_array($query);
$kodeBarang = $data['kodeTerbesar'];
 
// mengambil angka dari kode barang terbesar, menggunakan fungsi substr
// dan diubah ke integer dengan (int)
$urutan = (int) substr($kodeBarang, 3, 3);
 
// bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
$urutan++;
 
// membentuk kode barang baru
// perintah sprintf("%03s", $urutan); berguna untuk membuat string menjadi 3 karakter
// misalnya perintah sprintf("%03s", 15); maka akan menghasilkan '015'
// angka yang diambil tadi digabungkan dengan kode huruf yang kita inginkan, misalnya BRG 
$huruf = "BRG";
$kodeBarang = $huruf . sprintf("%03s", $urutan);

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
<input name="kd_produk" type="text" class="form-control" value="<?= $kodeBarang ?>" readonly>
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Nama Produk :</label>
<input name="nm_produk" type="text" class="form-control" aria-required="" required >
</div>
</div>

<div class="row">
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Jenis :</label>
<input name="jenis" type="text" class="form-control" aria-required="" required >
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Quantity :</label>
<input name="quantity" type="text" class="form-control" aria-required="" required >
</div>
</div>

<div class="row">
<div class="form-group col-lg-12 ">
<label for="exampleFormControlInput1">Harga :</label>
<input name="harga" type="text" class="form-control" aria-required="" required >
</div>
</div>

<div class="row">
<button name="simpan_produk" class="btn btn-primary" type="submit">Simpan</button>
&nbsp;<a href="produk.php" class="btn btn-danger btn-icon-split">
<span class="text">Batal</span>
</a>
</div>
</form>

</div>
</div>