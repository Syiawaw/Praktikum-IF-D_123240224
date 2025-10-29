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
   
    .table thead{
        background: #bcf1adff;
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
          <a class="nav-link active" aria-current="page" href="index.php"
           style = "color:white; font-weight:bold;  opacity:0.6;">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="addFilm.php"
           style="color: white; font-weight: bold;">Tambahkan Film</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="card mx-auto" style="max-width:700px; margin-top: 40px;">
    <div class="card-body">
      <h1 class="card-title text-center">Tambah FILM</h1> 
      <form method="post" action="create.php" novalidate>
        <div class="mb-3">
          <label for="judul" class="form-label">Judul Film</label>
          <input type="text" class="form-control" id="judul" name="judul" required maxlength="255">
        </div>

        <div class="mb-3">
          <label for="genre" class="form-label">Genre</label>
          <select class="form-select" id="genre" name="genre" required>
            <option value="">-- Pilih Genre --</option>
            <option value="Romance">Romance</option>
            <option value="Action">Action</option>
            <option value="Horror">Horror</option>
            <option value="Comedy">Comedy</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="sutradara" class="form-label">Sutradara</label>
          <input type="text" class="form-control" id="sutradara" name="sutradara" required maxlength="255" placeholder="Sutradara">
        </div>

        <div class="mb-3">
          <label for="tahun" class="form-label">Tahun Rilis</label>
          <input type="number" class="form-control" id="tahun" name="tahun" required min="1888" max="2025" placeholder="Contoh: 2020">
          <div class="form-text">Masukkan tahun antara 1888 - 2025.</div>
        </div>

        <button type="submit" class="btn btn-success w-100">Tambah</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>  
<script>
document.querySelector("form").addEventListener("submit", function(event) {
  const tahunInput = document.getElementById("tahun");
  const tahun = parseInt(tahunInput.value);

  if (tahun < 1888 || tahun > 2025) {
    event.preventDefault();
    alert("Tahun rilis harus antara 1888 dan 2025!");
    tahunInput.focus();
  }
});
</script>
</body>
</html>