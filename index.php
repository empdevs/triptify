<?php
require_once __DIR__ .'/config/config.php';
require_once __DIR__ .'/helper/auth.php';


// Ambil daftar tour terbaru (tanpa PDO)
$sql = "SELECT * FROM tours ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);

$tours = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
}

?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Triptify - Aplikasi Pembelian Tiket Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles/style.css">
</head>

<body class="landing">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Triptify</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(is_logged_in()): ?>
                        <li class="nav-item">
                            <span class="nav-link">Hai, <?= htmlspecialchars(current_user()['name']) ?></span>
                        </li>

                        <?php if(current_user()['role'] === 'admin'): ?> 
                            <li class="nav-item"><a class="nav-link" href="admin/tours_list.php">Kelola Tour</a></li>
                        <?php endif; ?>

                    <li class="nav-item"><a class="nav-link" href="<?= current_user()["role"] === "admin" ? 'admin/admin_transactions.php' :'user_transactions.php' ?>">Daftar Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="tours.php">Daftar Tour</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Keluar</a></li>
                    <?php else: ?>
                       <li class="nav-item">
                            <a href="login.php" class="btn btn-primary me-2">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a href="register.php" class="btn btn-outline-primary">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <h1 class="display-4 fw-bold">Selamat Datang di Triptify</h1>
        <p class="lead">Pesan tiket destinasi wisata favoritmu dengan mudah dan cepat!</p>
        <a href="tours.php" class="btn btn-primary btn-lg mt-3">Lihat Semua Destinasi</a>
    </div>

    <!-- Daftar Tour -->
    <section class="tours-section container shadow-sm">
        <h2 class="mb-4 text-center">Destinasi Terbaru</h2>
        <div class="row">
            <?php if(count($tours) > 0): ?>
                <?php foreach($tours as $t): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if($t['image']): ?>
                            <img src="uploads/tours/<?= htmlspecialchars($t['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($t['title']) ?>">
                        <?php else: ?>
                        <img src="/assets/img/no-image.png" class="card-img-top" alt="No image">
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <?= htmlspecialchars($t['title']) ?>
                            </h5>
                            <p class="card-text text-truncate">
                                <?= htmlspecialchars($t['description']) ?>
                            </p>
                            <p class="mt-auto fw-bold">
                                Rp <?= number_format($t['price'], 0, ',', '.') ?>
                            </p>
                            <a href="tours_detail.php?id=<?=$t["id"]?>" class="btn btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada destinasi yang tersedia.</div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center mt-5 mb-3 text-muted">
        <small>&copy; <?= date('Y') ?> Triptify. Semua Hak Dilindungi.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>