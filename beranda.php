<?php include "koneksi.php";
$menu = mysqli_query($db, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kedai Kopi - Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .banner {
      background: linear-gradient(135deg, #3e2723, #795548);
      color: #fff;
      padding: 110px 0;
    }
    .banner h1 { font-size: 3rem; font-weight: 700; }
    .icon-besar { font-size: 3rem; }
    footer { background: #212529; color: #adb5bd; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="beranda.php">☕ Kedai Kopi</a>
    <div>
      <a href="#tentang" class="btn btn-outline-light btn-sm">Tentang</a>
      <a href="#menu" class="btn btn-outline-light btn-sm">Menu</a>
      <a href="#kontak" class="btn btn-outline-light btn-sm">Kontak</a>
      <a href="pesanan.php" class="btn btn-warning btn-sm">Pesan Sekarang</a>
      <a href="index.php" class="btn btn-secondary btn-sm">Admin</a>
    </div>
  </div>
</nav>

<!-- BANNER -->
<section class="banner text-center">
  <div class="container">
    <h1>Nikmati Kopi Terbaik Setiap Hari</h1>
    <p class="lead mb-4">Kopi berkualitas, harga bersahabat, suasana nyaman.</p>
    <a href="pesanan.php" class="btn btn-warning btn-lg">Pesan Sekarang</a>
  </div>
</section>

<!-- KEUNGGULAN -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="icon-besar">🌱</div>
        <h5 class="mt-2">Biji Pilihan</h5>
        <p class="text-muted">Dibuat dari biji kopi pilihan dengan rasa yang khas.</p>
      </div>
      <div class="col-md-4">
        <div class="icon-besar">⚡</div>
        <h5 class="mt-2">Pesan Cepat</h5>
        <p class="text-muted">Pesan lewat website, tanpa antre lama.</p>
      </div>
      <div class="col-md-4">
        <div class="icon-besar">💰</div>
        <h5 class="mt-2">Harga Terjangkau</h5>
        <p class="text-muted">Cocok untuk pelajar dan mahasiswa.</p>
      </div>
    </div>
  </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="py-5">
  <div class="container text-center" style="max-width:700px">
    <h2 class="mb-3">Tentang Kami</h2>
    <p class="text-muted">
      Kedai Kopi adalah usaha kecil yang menyajikan berbagai minuman kopi
      dengan harga terjangkau. Melalui website ini, pelanggan dapat melihat
      daftar menu dan memesan dengan mudah kapan saja.
    </p>
  </div>
</section>

<!-- MENU (dari database) -->
<section id="menu" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Menu Kami</h2>
    <div class="row g-4 justify-content-center">
      <?php while ($m = mysqli_fetch_assoc($menu)) { ?>
<div class="col-md-4">
  <div class="card h-100 text-center shadow-sm">
    <?php if (!empty($m['gambar'])) { ?>
      <img src="gambar/<?= $m['gambar'] ?>" class="card-img-top" style="height:200px;object-fit:cover" alt="<?= htmlspecialchars($m['nama']) ?>">
    <?php } else { ?>
      <div class="icon-besar pt-4">☕</div>
    <?php } ?>
    <div class="card-body">
      <h5 class="card-title"><?= htmlspecialchars($m['nama']) ?></h5>
      <p class="fs-5 text-success fw-bold">Rp <?= number_format($m['harga']) ?></p>
      <a href="pesanan.php?menu=<?= $m['id'] ?>" class="btn btn-dark btn-sm">Pesan</a>
    </div>
  </div>
</div>
<?php } ?>
    </div>
  </div>
</section>

<!-- POSTER IKLAN -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4">Promo Kami</h2>
    <img src="gambar/poster.png" class="img-fluid rounded shadow" style="max-width:480px" alt="Poster iklan Kedai Kopi">
  </div>
</section>

<!-- KONTAK -->
<section id="kontak" class="py-5">
  <div class="container text-center">
    <h2 class="mb-3">Hubungi Kami</h2>
    <p class="mb-1">📍 Balikpapan, Kalimantan Timur</p>
    <p class="mb-1">📞 0812-3456-7890</p>
    <p class="mb-1">🕘 Buka setiap hari, 08.00 - 21.00</p>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-3">
  <small>&copy; 2026 Kedai Kopi. Dibuat untuk tugas Web dan Basis Data.</small>
</footer>

</body>
</html>