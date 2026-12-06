<?php include "koneksi.php";
$id = $_GET['id'];

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  mysqli_query($db, "UPDATE menu SET nama='$nama', harga='$harga' WHERE id=$id");
  header("Location: index.php");
}

$m = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM menu WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:500px">
  <h4>Edit Menu</h4>
  <form method="post">
    <input name="nama" class="form-control mb-2" value="<?= $m['nama'] ?>" required>
    <input name="harga" type="number" class="form-control mb-2" value="<?= $m['harga'] ?>" required>
    <button name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>