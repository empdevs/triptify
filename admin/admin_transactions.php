<?php
require_once __DIR__ . '../../config/config.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
    exit;
}

// Jika admin mengubah status pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transaction_id = intval($_POST['transaction_id']);
    $action = $_POST['action'];

    if ($action === 'confirm') {
        // Generate kode unik untuk tiket
        $code = strtoupper(substr(md5(time() . rand()), 0, 10));
        $conn->query("UPDATE transactions SET status='paid', code='$code' WHERE id=$transaction_id");
    } elseif ($action === 'cancel') {
        $conn->query("UPDATE transactions SET status='cancelled' WHERE id=$transaction_id");
    }
}

// Ambil semua transaksi dari user
$result = $conn->query("
    SELECT t.*, u.name AS user_name, tr.title AS tour_title 
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    JOIN tours tr ON t.tour_id = tr.id
    ORDER BY t.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Transaksi User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    
    <h3 class="mb-4 text-center">Daftar Transaksi User</h3>
<div class="mb-3">
        <button class="btn btn-outline-secondary" onclick="history.back()">
        ← Kembali
        </button>
    </div>
    <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama User</th>
                <th>Tempat Wisata</th>
                <th>Jumlah Ticket</th>
                <th>Total</th>
                <th>Status</th>
                <th>Kode</th>
                <th>Bukti Transfer</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['tour_title']) ?></td>
                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                    <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>
                        <?php 
                            $badge = match($row['status']) {
                                'pending' => 'secondary',
                                'paid' => 'success',
                                'cancelled' => 'danger',
                                default => 'dark'
                            };
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span>
                    </td>
                    <td><?= $row['code'] ?: '-' ?></td>
                    <td>
                        <?php if (!empty($row['evidence'])): ?>
                            <a href="../uploads/transactions/<?= htmlspecialchars($row['evidence']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                        <?php else: ?>
                            <span class="text-muted">Belum ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'waiting_approval'): ?>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="transaction_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="action" value="confirm" class="btn btn-success btn-sm">Konfirmasi</button>
                                <button type="submit" name="action" value="cancel" class="btn btn-danger btn-sm">Batalkan</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9" class="text-center text-muted">Belum ada transaksi</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
