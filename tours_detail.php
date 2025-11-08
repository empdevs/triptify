<?php
// Koneksi ke database
require_once __DIR__ .'/config/config.php';
require_once __DIR__ . '/helper/auth.php';

// Ambil data berdasarkan ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$query = "SELECT * FROM tours WHERE id = $id";
$result = mysqli_query($conn, $query);
$tour = mysqli_fetch_assoc($result);

if (!$tour) {
    echo "<div class='container mt-5'><h3>Data destinasi tidak ditemukan.</h3></div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!is_logged_in()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }

    $user = current_user();
    $user_id = $user['id'];
    $tour_id = (int) $_POST['tour_id'];
    $quantity = (int) $_POST['quantity'];

    // Ambil harga dari tour
    $result = mysqli_query($conn, "SELECT price FROM tours WHERE id = $tour_id");
    $tour = mysqli_fetch_assoc($result);
    if (!$tour) {
        die("Tour tidak ditemukan.");
    }

    $total = $tour['price'] * $quantity;

    // Simpan transaksi
    $sql = "INSERT INTO transactions VALUES ('', $user_id, $tour_id, $quantity, $total, 'pending','','', NOW())";
    if (mysqli_query($conn, $sql)) {
        
        $result = mysqli_query($conn, "SELECT id FROM transactions WHERE user_id = $user_id ORDER BY id DESC LIMIT 1");
        $row = mysqli_fetch_assoc($result);

        // ID transaction after insert into database, we have to sent into user payments file
        $id=$row['id'];
        header('Location: user_payments.php?id='.$id);
        exit;
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tour['title']); ?> - Detail Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .tour-image {
            width: 100%;
            border-radius: 10px;
            object-fit: cover;
            max-height: 450px; /* ubah dari sebelumnya yang terlalu tinggi */
        }
        .price-card {
            position: sticky;
            top: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="mb-3">
        <button class="btn btn-outline-secondary" onclick="history.back()">
        ← Kembali
        </button>
    </div>
    <div class="row g-4">
        <!-- BAGIAN KIRI -->
        <div class="col-md-9">
            <img src="uploads/tours/<?= htmlspecialchars($tour['image']); ?>" alt="<?= htmlspecialchars($tour['title']); ?>" class="tour-image img-fluid mb-4">
            <h2><?= htmlspecialchars($tour['title']); ?></h2>
            <p class="text-muted"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($tour['address']); ?></p>
            <hr>
            <p><?= nl2br(htmlspecialchars($tour['description'])); ?></p>
        </div>

        <!-- BAGIAN KANAN -->
        <div class="col-md-3">
            <div class="card price-card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Harga Tiket</h5>
                    <h3 class="text-primary mb-3">Rp <?= number_format($tour['price'], 0, ',', '.'); ?></h3>
                    <form method="POST">
                        <input type="hidden" name="tour_id" value="<?= $tour['id'] ?>">
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah Tiket</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Harga</label>
                            <h4 id="totalPrice" class="text-success">Rp <?= number_format($tour['price'], 0, ',', '.'); ?></h4>
                        </div>

                        <button class="btn btn-success w-100">Beli Tiket</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap & JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Hitung total harga otomatis
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity');
    const totalPrice = document.getElementById('totalPrice');
    const basePrice = <?= (int)$tour['price']; ?>;

    quantityInput.addEventListener('input', function() {
        let qty = parseInt(quantityInput.value) || 1;
        let total = basePrice * qty;
        totalPrice.textContent = "Rp " + total.toLocaleString('id-ID');
    });
});
</script>
</body>
</html>
