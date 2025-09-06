<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">List Produk</h6>
</div>
<div class="card-body">

<a href="?tambah_data=true" class="btn btn-info btn-icon-split">
</span>
<span class="text">Tambah Produk</span>
</a>
<br>
<br>

<div class="table-responsive">
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
<thead>
<tr>
<th>No</th>
<th>Kode Produk</th>
<th>Nama Produk</th>
<th>Jenis</th>
<th>Quantity</th>
<th>Harga</th>
<th>Opsi</th>
</tr>
</thead>
<tbody>
<?php 
$no = 1;
$produk_q=mysqli_query($koneksi,"SELECT * FROM tbl_produk");
while ($produk_d=mysqli_fetch_assoc($produk_q)) {
?>
<tr>
<td><?= $no ?></td>
<td><?= $produk_d['kode_produk'] ?></td>
<td><?= $produk_d['nama_produk'] ?></td>
<td><?= $produk_d['jenis'] ?></td>
<td><?= $produk_d['qty'] ?></td>
<td><?= $produk_d['harga'] ?></td>
<td>
<a href="?edit_data=<?= $produk_d['kode_produk'] ?>" class="btn btn-success">
<span class="icon">
<i class="fas fa-pen"></i>
</span>
</a>
&nbsp;
<a href="./proses/proses.php?hapus_produk=<?= $produk_d['kode_produk'] ?>" class="btn btn-danger">
<span class="icon">
<i class="fas fa-trash"></i>
</span>
</a>
</td>
</tr>
<?php 
$no++;
}
?>
</tbody>
</table>
</div>
</div>
</div>