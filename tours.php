<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/auth.php';

// Ambil daftar tour terbaru (tanpa PDO)
$sql = "SELECT * FROM tours ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

$tours = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Tours - Triptify</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <nav class="mb-3 text-end">
    <?php if(is_logged_in()): ?>
      Hello, <?=htmlspecialchars(current_user()['name'])?> |
      <a class="nav-link text-danger d-inline-block" href="logout.php">Keluar</a>
    <?php else: ?>
      <a href="login.php">Masuk</a> | <a href="register.php">Daftar</a>
    <?php endif; ?>
  </nav>
  <div class="mb-3">
    <button class="btn btn-outline-secondary" onclick="history.back()">
      ← Kembali
    </button>
  </div>
  <h1>Daftar Destinasi</h1>
  <div class="row">
    <?php foreach($tours as $t): ?>
    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <?php if($t['image']): ?>
          <img src="uploads/tours/<?=htmlspecialchars($t['image'])?>" class="card-img-top" style="height:180px;object-fit:cover;">
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?=htmlspecialchars($t['title'])?></h5>
          <p class="card-text text-truncate"><?=htmlspecialchars($t['description'])?></p>
          <p class="mt-auto"><strong>Rp <?=number_format($t['price'],0,',','.')?></strong></p>
          <a href="tours_detail.php?id=<?= $t['id'] ?>" class="btn btn-primary">Lihat</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
