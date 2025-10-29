<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $sutradara = $_POST['sutradara'] ?? '';
    $tahun = $_POST['tahun'] ?? '';

    if ($judul && $genre && $sutradara && $tahun) {
        try {
            $stmt = $koneksi->prepare("INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)");
            
            $stmt->bind_param("sssi", $judul, $genre, $sutradara, $tahun);
            
            $stmt->execute();
            
            $stmt->close();
            
            header("Location: index.php");
            exit;
        } catch (Exception $e) {
            echo "Gagal menyimpan data: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Semua field wajib diisi!";
    }
} else {
    echo "Metode request tidak valid.";
}
?>