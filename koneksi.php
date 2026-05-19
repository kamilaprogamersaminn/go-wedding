<?php
$conn = mysqli_connect("localhost", "root", "", "undangan_pesta");

if(!$conn) {
    die("koneksi gagal: ". mysqli_connect_error());
}
?>