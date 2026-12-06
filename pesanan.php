<?php include "koneksi.php";

if (isset($_POST['pesan'])) {
  $nama = $_POST['nama_pembeli'];
  foreach ($_POST['id_menu'] as $i => $id_menu) {
    $jumlah = $_POST['jumlah'][$i];
    mysqli_query($db, "INSERT INTO pesanan (nama_pembeli, id_menu, jumlah) VALUES ('$nama', '$id_menu', '$jumlah')");
  }
  header("Location: pesanan.php");
}

$daftar = [];
$q = mysqli_query($db, "SELECT * FROM menu");
while ($m = mysqli_fetch_assoc($q)) { $daftar[] = $m; }

$dipilih = isset($_GET['menu']) ? (int)$_GET['menu'] : 0;

$pesanan = mysqli_query($db, "SELECT pesanan.*, menu.nama, menu.harga FROM pesanan JOIN menu ON pesanan.id_menu = menu.id ORDER BY pesanan.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesanan</title>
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
  <h4>Buat Pesanan</h4>
  <form method="post" class="mb-4">
    <input name="nama_pembeli" class="form-control mb-2" placeholder="Nama pembeli" required>

    <div id="daftar-baris">
      <div class="row g-2 mb-2 baris">
        <div class="col-md-7">
          <select name="id_menu[]" class="form-select">
            <?php foreach ($daftar as $m) { ?>
              <option value="<?= $m['id'] ?>" <?= $m['id'] == $dipilih ? 'selected' : '' ?>>
                <?= $m['nama'] ?> (Rp <?= number_format($m['harga']) ?>)
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-3"><input name="jumlah[]" type="number" min="1" value="1" class="form-control"></div>
        <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="hapusBaris(this)">Hapus</button></div>
      </div>
    </div>

    <button type="button" class="btn btn-outline-dark btn-sm mb-3" onclick="tambahBaris()">+ Tambah menu</button><br>
    <button name="pesan" class="btn btn-success">Pesan</button>
  </form>

  <table class="table table-bordered bg-white">
    <tr><th>Pembeli</th><th>Menu</th><th>Jumlah</th><th>Total</th><th>Waktu</th></tr>
    <?php while ($p = mysqli_fetch_assoc($pesanan)) { ?>
    <tr>
      <td><?= $p['nama_pembeli'] ?></td>
      <td><?= $p['nama'] ?></td>
      <td><?= $p['jumlah'] ?></td>
      <td>Rp <?= number_format($p['harga'] * $p['jumlah']) ?></td>
      <td><?= $p['tanggal'] ?></td>
    </tr>
    <?php } ?>
  </table>
</div>

<script>
function tambahBaris() {
  var baris = document.querySelector('.baris').cloneNode(true);
  baris.querySelector('input').value = 1;
  baris.querySelector('select').selectedIndex = 0;
  document.getElementById('daftar-baris').appendChild(baris);
}
function hapusBaris(tombol) {
  if (document.querySelectorAll('.baris').length > 1) {
    tombol.closest('.baris').remove();
  }
}
</script>
</body>
</html>