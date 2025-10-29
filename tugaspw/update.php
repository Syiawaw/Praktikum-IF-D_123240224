<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $judul = $_POST['judul'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $sutradara = $_POST['sutradara'] ?? '';
    $tahun = $_POST['tahun'] ?? '';

    if ($id && is_numeric($id) && $judul && $genre && $sutradara && $tahun) {
        try {
            $stmt = $koneksi->prepare("UPDATE film SET judul = ?, genre = ?, sutradara = ?, tahun = ? WHERE id = ?");
            $stmt->bind_param("sssii", $judul, $genre, $sutradara, $tahun, $id);

            $stmt->execute();
            $stmt->close();

            header("Location: index.php");
            exit;
        } catch (Exception $e) {
            echo "Gagal memperbarui data: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Data tidak lengkap atau ID tidak valid.";
    }
} else {
    echo "Metode tidak valid.";
}
?>