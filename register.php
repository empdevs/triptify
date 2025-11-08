<?php
require_once __DIR__ .'/config/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password) {
        $errors[] = "Semua field wajib diisi.";
    }

    if ($password !== $confirm) {
        $errors[] = "Password dan konfirmasi tidak cocok.";
    }

    if (!$errors) {
      
        $name  = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);

        // cek apakah email sudah ada
        $sql    = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $errors[] = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $hash = mysqli_real_escape_string($conn, $hash);

            $sql = "INSERT INTO users (name, email, password) 
                    VALUES ('$name', '$email', '$hash')";
            if (mysqli_query($conn, $sql)) {
                header('Location: login.php');
                exit;
            } else {
                $errors[] = "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Daftar - Triptify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles/style.css">
</head>

<body class="register">
    <div class="overlay"></div>

    <div class="register-container">
        <div class="register-card">
            <div class="brand-title">Triptify</div>
            <h5 class="text-center mb-4">Buat Akun Baru</h5>

            <!-- Alert error jika ada kesalahan -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <input name="name" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-3">
                    <input name="email" type="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input name="password" type="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="mb-3">
                    <input name="confirm" type="password" class="form-control" placeholder="Konfirmasi Password" required>
                </div>
                <button class="btn btn-primary">Daftar</button>
                <a href="./login.php" class="btn-link">Sudah punya akun? Login</a>
            </form>
        </div>
    </div>
</body>

</html>