<?php
$x = 0;

$peramalan_q = mysqli_query($koneksi, "SELECT * FROM tbl_peramalan_produk WHERE kode_produk = '$id'");
while ($peramalan_d = mysqli_fetch_assoc($peramalan_q)) {

    $xy[] = $peramalan_d['data_penjualan'] * $x;
    $x_2[] = pow($x, 2);
    $total_penjualan[] = $peramalan_d['data_penjualan'];

    $x++;
    $nilai_x[] = $x - 1;
}

function persamaanLinier($a1, $b1, $c1, $a2, $b2, $c2)
{
    $det = $a1 * $b2 - $a2 * $b1;
    $detX = $c1 * $b2 - $c2 * $b1;
    $detY = $a1 * $c2 - $a2 * $c1;

    $a = $detX / $det;
    $b = $detY / $det;

    return [$a, $b];
}

// Menentukan koefisien x, y, dan z untuk masing-masing persamaan
$x1 = $x;
$y1 = array_sum($nilai_x);
$z1 = array_sum($total_penjualan);
$x2 = array_sum($nilai_x);
$y2 = array_sum($x_2);
$z2 = array_sum($xy);

// Memanggil fungsi untuk menyelesaikan sistem persamaan
$solution = persamaanLinier($x1, $y1, $z1, $x2, $y2, $z2);

// Menampilkan hasil
$x = number_format($solution[0], 2);
if ($x < 0) {
    $hasil_x = $x * -1;
} else {
    $hasil_x = $x;
}

$y = number_format($solution[1], 2);
if ($y < 0) {
    $hasil_y = $y * -1;
} else {
    $hasil_y = $y;
}

// Rumus Trend Moment
$hasil_ramalan = $hasil_x + ($hasil_y * $x1);
