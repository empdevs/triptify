<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helper/auth.php';

if (!is_logged_in() || current_user()['role'] !== 'admin') {
    header('Location: /');
    exit;
}

$id = $_GET['id'];

$getImgSql = "SELECT image FROM tours WHERE id = '$id'";
$result = mysqli_query($conn, $getImgSql);
$tour = mysqli_fetch_assoc($result);
 
if (!$tour) {
    die('Data tidak ditemukan');
}else{
     $image = $tour['image'];
     if (!empty($image)) {
            $oldImagePath = __DIR__ . '/../uploads/tours/' . $image;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
}

$sql = "DELETE FROM tours WHERE id = '$id'";
mysqli_query($conn, $sql);

header('Location: tours_list.php');
exit;
