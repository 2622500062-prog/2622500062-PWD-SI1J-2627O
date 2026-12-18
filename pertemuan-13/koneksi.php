<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_pwd_2622500062");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>