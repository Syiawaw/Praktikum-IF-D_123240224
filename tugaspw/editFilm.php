<?php
require_once 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID tidak valid.";
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $koneksi->prepare("SELECT judul, genre, sutradara, tahun FROM film WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Data film tidak ditemukan.";
        exit;
    }

    $film = $result->fetch_assoc();
    $stmt->close();
} catch (Exception $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Film</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #92ff92c1;">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #147600ff;">
  <div class="container">
    <a class="navbar-brand" href="index.php">FilmCollector</a>
  </div>
</nav>

<div class="container">
  <div class="card mx-auto" style="max-width:700px; margin-top: 40px;">
    <div class="card-body">
      <h1 class="card-title text-center">Edit FILM</h1>
      
      <form method="post" action="update.php" novalidate>
        <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">

        <div class="mb-3">
          <label for="judul" class="form-label">Judul Film</label>
          <input type="text" class="form-control" id="judul" name="judul" 
                 value="<?= htmlspecialchars($film['judul']); ?>" required maxlength="255">
        </div>

        <div class="mb-3">
          <label for="genre" class="form-label">Genre</label>
          <select class="form-select" id="genre" name="genre" required>
            <option value="">-- Pilih Genre --</option>
            <option value="Romance" <?= $film['genre'] === 'Romance' ? 'selected' : ''; ?>>Romance</option>
            <option value="Action" <?= $film['genre'] === 'Action' ? 'selected' : ''; ?>>Action</option>
            <option value="Horror" <?= $film['genre'] === 'Horror' ? 'selected' : ''; ?>>Horror</option>
            <option value="Comedy" <?= $film['genre'] === 'Comedy' ? 'selected' : ''; ?>>Comedy</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="sutradara" class="form-label">Sutradara</label>
          <input type="text" class="form-control" id="sutradara" name="sutradara"
                 value="<?= htmlspecialchars($film['sutradara']); ?>" required maxlength="255">
        </div>

        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun Rilis</label>
          <input type="number" class="form-control" id="tahun" name="tahun"
                 value="<?= htmlspecialchars($film['tahun']); ?>" required min="1888" max="2025">
          <div class="form-text">Masukkan tahun antara 1888 - 2025.</div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>