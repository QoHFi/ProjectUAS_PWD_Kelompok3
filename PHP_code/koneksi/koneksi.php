<?php

$koneksi = mysqli_connect("localhost", "root", "", "penjualan_fnb");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
