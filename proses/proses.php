<?php
include 'koneksi.php';

    // login
    if (isset($_POST['login'])) {

		$us = $_POST['us'];
		$ps = $_POST['ps'];
		$q1 = mysqli_query($koneksi, "SELECT * from user  where username='$us' and password='$ps'");
	
	
		if (mysqli_num_rows($q1) !== 0) {
	
		$r1 = mysqli_fetch_array($q1);
		session_start();
		$_SESSION['id_user'] = $r1['id_user'];
	
		header('location:../dashboard.php');
		}
		else {
		header('Location:index.php?status=fail');
		}
		}
		// selesai
	

// Tambah Produk
if (isset($_POST['simpan_produk'])) {
	$kd_produk=$_POST['kd_produk'];
	$nm_produk=$_POST['nm_produk'];
	$jenis=$_POST['jenis'];
	$qty=$_POST['quantity'];
	$harga=$_POST['harga'];

	mysqli_query($koneksi,"INSERT INTO tbl_produk VALUES('$kd_produk','$nm_produk','$jenis','$qty','$harga')");
	header('location:../produk.php');
}
// End Tambah Produk

// Edit Produk
if (isset($_POST['edit_produk'])) {
	$kd_produk=$_POST['kd_produk'];
	$nm_produk=$_POST['nm_produk'];
	$jenis=$_POST['jenis'];
	$qty=$_POST['quantity'];
	$harga=$_POST['harga'];

	mysqli_query($koneksi,"UPDATE tbl_produk SET nama_produk = '$nm_produk', jenis = '$jenis', qty = '$qty', harga = '$harga' WHERE kode_produk = '$kd_produk'");
	header('location:../produk.php');
}
// End Edit Produk

// Hapus Produk
if (isset($_GET['hapus_produk'])) {
	$kd_produk=$_GET['hapus_produk'];

	mysqli_query($koneksi,"DELETE FROM tbl_produk WHERE kode_produk = '$kd_produk'");
	header('location:../produk.php');
}
// End Hapus Produk

// Tambah Hasil Peramalan Penjualan
if (isset($_POST['simpan_penjualan'])) {
	$kd_produk=$_POST['kd_produk'];
	$hasil=$_POST['hasil'];
	$bulan=$_POST['bulan'];
	$tahun=$_POST['tahun'];
	$penjualan=$_POST['penjualan'];

	mysqli_query($koneksi,"INSERT INTO tbl_peramalan_produk VALUES('','$kd_produk','$bulan','$tahun','$hasil','$penjualan')");
	header('location:../peramalan.php');
}
// End Hasil Peramalan Penjualan
?>