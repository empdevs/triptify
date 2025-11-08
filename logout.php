<?php
require_once __DIR__ . '/config/config.php';
session_destroy();
// Redirect kembali ke halaman sebelumnya jika ada
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: index.php');
}
exit;
?>
