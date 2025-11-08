<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helper/auth.php';

if (!is_logged_in() || current_user()['role'] !== 'admin') {
    header('Location: /');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);
    $price = (int)$_POST['price'];
    $image = '';

    if ($_FILES['image']['name']) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/tours/' . $image);
    }

    $sql = "INSERT INTO tours (title, address, description, price, image, created_at) 
            VALUES ('$title', '$address', '$description', '$price', '$image', NOW())";

    if (mysqli_query($conn, $sql)) {
        header('Location: tours_list.php');
        exit;
    } else {
        $err = "Gagal menambah data: " . mysqli_error($conn);
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Tour - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<h1>Tambah Tour Baru</h1>

<?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mt-3">
    <div class="mb-3">
        <label>Nama Tempat</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="address" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>
    <div class="mb-3">
        <label>Harga (Rp)</label>
        <input type="number" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="tours_list.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>
