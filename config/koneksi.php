<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "tokonline";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
  die("koneksi database gagal: " . mysqli_connect_error());
}
