<?php

require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (is_numeric($id)) {
        try {
            $stmt = $koneksi->prepare("DELETE FROM film WHERE id = ?");
            
            $stmt->bind_param("i", $id);
            
            $stmt->execute();
            
            $stmt->close();

            header("Location: index.php");
            exit;
        } catch (Exception $e) {
            echo "Gagal menghapus data: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "ID tidak valid.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>