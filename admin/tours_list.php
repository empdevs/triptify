<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helper/auth.php';

// Pastikan hanya admin yang boleh mengakses
if (!is_logged_in() || current_user()['role'] !== 'admin') {
    header('Location: /');
    exit;
}


// Ambil keyword pencarian (jika ada)
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query dengan search
if ($search) {
    $sql = "SELECT * FROM tours 
            WHERE title LIKE '%$search%' 
            OR description LIKE '%$search%'
            OR address LIKE '%$search%'
            ORDER BY created_at DESC";
} else {
    // Default tanpa search
    $sql = "SELECT * FROM tours ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Tours - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<h1 class="mb-4">Kelola Data Tours</h1>

<div class="d-flex justify-content-between">
    <a href="tours_create.php" class="btn btn-primary mb-3">+ Tambah Tour</a>
    <form method="GET" class="mb-3 d-flex" style="max-width: 400px;">
        <input type="text" name="search" class="form-control me-2"
            placeholder="Cari nama, deskripsi, atau alamat..."
            value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-success">Cari</button>
    </form>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Gambar</th>
            <th>Nama Tempat</th>
            <th>Deskripsi</th>
            <th>Alamat</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): $no=1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><img src="../uploads/tours/<?= htmlspecialchars($row['image']) ?>" style="height:60px;width:100px;object-fit:cover;"></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                <td>
                    <a href="tours_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="tours_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data tour</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="../index.php" class="btn btn-secondary">Kembali ke Beranda</a>
</body>
</html>
