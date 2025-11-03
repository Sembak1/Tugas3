<?php
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "FAIZ12345";
$db   = "Mahasiswa";

$connection = new mysqli($host, $user, $pass, $db, $port);
if ($connection->connect_error) {
    die("Koneksi gagal: " . $connection->connect_error);
}
$connection->set_charset("utf8mb4");
