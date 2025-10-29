<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_film";

$koneksi = null;

try {
    $koneksi = new mysqli($host, $username, $password, $database);
    $koneksi->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>