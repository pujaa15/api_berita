<?php

$host = "db";
$user = "berita_user";
$password = "berita_password";
$dbname = "berita_db";

$koneksi = new mysqli($host, $user, $password, $dbname);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

?>