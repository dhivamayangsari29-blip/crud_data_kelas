<?php
include 'config/koneksi.php';

$kode_kelas = $_POST['kode_kelas'];
$nama_kelas = $_POST['nama_kelas'];

$query = mysqli_query($conn, "INSERT INTO kelas (kode_kelas, nama_kelas) 
VALUES ('$kode_kelas', '$nama_kelas')");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>