<?php include "koneksi.php";

if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  mysqli_query($db, "INSERT INTO menu (nama, harga) VALUES ('$nama', '$harga')");
  header("Location: index.php");
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  mysqli_query($db, "DELETE FROM menu WHERE id=$id");
  header("Location: index.php");
}

$menu = mysqli_query($db, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kedai Kopi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <span class="navbar-brand">☕ Kedai Kopi</span>
    <div>
      <a href="beranda.php" class="btn btn-outline-light btn-sm">Beranda</a>
      <a href="index.php" class="btn btn-outline-light btn-sm">Menu</a>
      <a href="pesanan.php" class="btn btn-outline-light btn-sm">Pesanan</a>
    </div>
  </div>
</nav>

<div class="container">
  <h4>Daftar Menu</h4>
  <form method="post" class="row g-2 mb-3">
    <div class="col-md-5"><input name="nama" class="form-control" placeholder="Nama menu" required></div>
    <div class="col-md-4"><input name="harga" type="number" class="form-control" placeholder="Harga" required></div>
    <div class="col-md-3"><button name="tambah" class="btn btn-success w-100">Tambah</button></div>
  </form>

  <table class="table table-bordered bg-white">
    <tr><th>No</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
    <?php $no = 1; while ($m = mysqli_fetch_assoc($menu)) { ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $m['nama'] ?></td>
      <td>Rp <?= number_format($m['harga']) ?></td>
      <td>
        <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="index.php?hapus=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>