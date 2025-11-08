<?php
require_once __DIR__ .'/config/config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input dan bersihkan
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Escape input untuk keamanan
    $email_safe = mysqli_real_escape_string($conn, $email);

    // Query manual
    $query = "SELECT id, name, email, password, role FROM users WHERE email = '$email_safe'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            unset($user['password']); // jangan simpan password di session
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        } else {
            $err = 'Email atau password salah.';
        }
    } else {
        $err = 'Email atau password salah.';
    }

    mysqli_free_result($result);
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Login - Triptify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./styles/style.css">
</head>

<body class="login">
    <div class="overlay"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="brand-title">Triptify</div>

            <!-- Alert error -->
            <?php if (!empty($err)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($err); ?>
                </div>
            <?php endif; ?>

            <!-- Alert success jika baru registrasi -->
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">
                    Registrasi sukses, silakan login.
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <input name="email" type="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input name="password" type="password" class="form-control" placeholder="Password" required>
                </div>
                <button class="btn btn-primary">Login</button>
                <a href="./register.php" class="btn-link">Belum punya akun? Daftar</a>
            </form>
        </div>
    </div>
</body>

</html>