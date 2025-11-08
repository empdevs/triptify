<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/auth.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$transaction_id = $_GET['id'] ?? '';

// Ambil transaksi terakhir user
$sql = "SELECT t.*, tours.title 
        FROM transactions t 
        JOIN tours ON t.tour_id = tours.id 
        WHERE t.id = '$transaction_id'
        ORDER BY t.created_at DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$transaction = mysqli_fetch_assoc($result);

if (!$transaction) {
    echo "<p class='text-center mt-5'>Belum ada transaksi ditemukan.</p>";
    exit;
}

// Proses upload bukti transfer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['evidence'])) {
    $file = $_FILES['evidence'];
    if ($file['error'] === 0) {
        $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = time() . '.' . $file_ext;
        $target = __DIR__ . '/uploads/transactions/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $sqlUpdate = "UPDATE transactions 
                          SET 
                            evidence = '$filename', 
                            status = 'waiting_approval' 
                          WHERE id = '{$transaction['id']}'";
            mysqli_query($conn, $sqlUpdate);
            header('Location: user_transactions.php');
            exit;
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pembayaran Tiket - Triptify</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .bank-logo {
      max-height: 250px;
      margin-bottom: 20px;
    }
    .card-upload {
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="container py-4">
  <h1 class="mb-4 text-center">Pembayaran Tiket</h1>
    <div class="mb-3">
        <button class="btn btn-outline-secondary" onclick="history.back()">
        ← Kembali
        </button>
    </div>
  <div class="row g-4">
    <!-- Bagian kiri: Info Bank -->
    <div class="col-md-6 text-center">
      <img src="assets/img/bca.png" alt="BCA" class="bank-logo">
      <h4>Bank BCA</h4>
      <p class="mb-1">Nomor Rekening:</p>
      <h5 class="fw-bold">1234567890</h5>
      <p class="mb-1">Atas Nama:</p>
      <h5 class="fw-bold">Admin Triptify</h5>
      <p class="text-muted mt-3">Silakan transfer sesuai total pembayaran Anda, lalu upload bukti transfer di sisi kanan.</p>
    </div>

    <!-- Bagian kanan: Info tiket & upload -->
    <div class="col-md-6">
      <div class="card-upload">
        <h4 class="mb-3">Detail Tiket</h4>
        <p><strong>Tempat Wisata:</strong> <?= htmlspecialchars($transaction['title']) ?></p>
        <p><strong>Jumlah Tiket:</strong> <?= htmlspecialchars($transaction['quantity']) ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($transaction['total'], 0, ',', '.') ?></p>
        <p><strong>Status:</strong> <?= ucfirst($transaction['status']) ?></p>

        <?php if ($transaction['evidence']): ?>
          <div class="alert alert-success mt-3">
            Bukti transfer sudah diunggah.  
            <a href="uploads/transactions/<?= htmlspecialchars($transaction['evidence']) ?>" target="_blank">Lihat Bukti</a>
          </div>
        <?php else: ?>
          <form method="post" enctype="multipart/form-data" class="mt-3">
            <div class="mb-3">
              <label for="evidence" class="form-label">Upload Bukti Transfer</label>
              <input type="file" name="evidence" id="evidence" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Upload Bukti Pembayaran</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
