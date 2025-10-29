<?php
require_once 'koneksi.php';

try {
    $stmt = $koneksi->prepare("SELECT id, judul, genre, sutradara, tahun FROM film ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
} catch (Exception $e) {
    echo "Gagal mengambil data: " . htmlspecialchars($e->getMessage());
    exit;
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <style>
    .isi{
        margin-top:50px;
        margin-left:100px;
    }
   .table thead th{
    background-color:#d7f0e0;
   }
  
  </style>

<body>

<nav class="navbar navbar-expand-lg" style = "background-color :#1E8255;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#" style ="color:white; font-weight:bold;">Manajemen Film</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php"
           style = "color:white; font-weight:bold;">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="addFilm.php"
           style="color: white; font-weight: bold; opacity:0.6;">Tambahkan Film</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
<div class="row align-items-start">


    <div class="col-md-8">
      <h1>Selamat Datang di Manajemen Film</h1>
      <h5 style="font-weight:bold;">Ini adalah daftar Film Anda.</h5>
     <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-success">
            <tr>
              <th style="width:5%;">No</th>
              <th>Judul Film</th>
              <th>Genre</th>
              <th>Tahun Rilis</th>
              <th>Sutradara</th>
              <th style="width:16%;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars($row['judul']); ?></td>
              <td><?= htmlspecialchars($row['genre']); ?></td>
              <td><?= htmlspecialchars($row['tahun']); ?></td>
              <td><?= htmlspecialchars($row['sutradara']); ?></td>
              <td>
                <a class="btn btn-primary btn-sm" href="editFilm.php?id=<?= urlencode($row['id']); ?>">Edit</a>
                <a class="btn btn-danger btn-sm"
                   href="delete.php?id=<?= urlencode($row['id']); ?>"
                   onclick="return confirm('Apakah kamu yakin ingin menghapus film ini?')">
                   Delete
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows === 0): ?>
            <tr>
              <td colspan="6" class="text-center text-muted">Tidak ada data film.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-md-4 text-center">
      <img src="gambar.jpeg" alt="Gambar Film" class="img-fluid rounded" style="max-height: 350px;">
    </div>

  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>