<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helper/auth.php';

if (!is_logged_in() || current_user()['role'] !== 'admin') {
    header('Location: /');
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM tours WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$tour = mysqli_fetch_assoc($result);

if (!$tour) {
    die('Data tidak ditemukan');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);
    $price = (int)$_POST['price'];
    $image = $tour['image'];

    if ($_FILES['image']['name']) {

        
        if (!empty($image)) {
            $oldImagePath = __DIR__ . '/../uploads/tours/' . $image;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/tours/' . $image);
    }

    $sql = "UPDATE tours SET 
            title='$title', address='$address', description='$description', price='$price', image='$image'
            WHERE id='$id'";
    mysqli_query($conn, $sql);
    header('Location: tours_list.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Tour - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<h1>Edit Tour</h1>
<form method="post" enctype="multipart/form-data" class="mt-3">
    <div class="mb-3">
        <label>Nama Tempat</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($tour['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($tour['address']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($tour['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Harga (Rp)</label>
        <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($tour['price']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Gambar</label><br>
        <?php if($tour['image']): ?>
            <img src="../uploads/tours/<?= htmlspecialchars($tour['image']) ?>" width="120" class="mb-2">
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="tours_list.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>
