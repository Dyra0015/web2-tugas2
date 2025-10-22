<?php 
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$pesan = $_POST['pesan'];

// input data
$sql = "insert into tbphp(id, nama, pesan) values ('$id', '$nama', '$pesan')";
mysqli_query($koneksi, $sql);
?>