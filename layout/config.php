<?php 
session_start();

if (isset($_SESSION['id_user'])) {

$id_user = $_SESSION['id_user'];
$akun_q = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user = '$id_user'");
$akun_d = mysqli_fetch_array($akun_q);

} else {
header('Location:index.php');
}
?>