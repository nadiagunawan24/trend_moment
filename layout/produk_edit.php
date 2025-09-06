<?php 
$id = $_GET['edit_data'];
$produk_q = mysqli_query($koneksi,"SELECT * FROM tbl_produk WHERE kode_produk='$id'");
$produk_d = mysqli_fetch_array($produk_q);
?>
<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">Edit Produk</h6>
</div>
<div class="card-body">

<form action="proses/proses.php" method="post">
<div class="row">
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Kode Produk :</label>
<input name="kd_produk" type="text" class="form-control" value="<?= $produk_d['kode_produk'] ?>" readonly>
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Nama Produk :</label>
<input name="nm_produk" type="text" class="form-control" value="<?= $produk_d['nama_produk'] ?>" aria-required="" required>
</div>
</div>

<div class="row">
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Jenis :</label>
<input name="jenis" type="text" class="form-control" value="<?= $produk_d['jenis'] ?>" aria-required="" required>
</div>
<div class="form-group col-lg-6 col-md-12">
<label for="exampleFormControlInput1">Quantity :</label>
<input name="quantity" type="text" class="form-control" value="<?= $produk_d['qty'] ?>" aria-required="" required>
</div>
</div>

<div class="row">
<div class="form-group col-lg-12 ">
<label for="exampleFormControlInput1">Harga :</label>
<input name="harga" type="text" class="form-control" value="<?= $produk_d['harga'] ?>" aria-required="" required>
</div>
</div>

<div class="row">
<button name="edit_produk" class="btn btn-success" type="submit">Edit</button>
&nbsp;<a href="produk.php" class="btn btn-danger btn-icon-split">
<span class="text">Batal</span>
</a>
</div>
</form>

</div>
</div>