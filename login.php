<?php
// login.php - verifikasi akun & redirect berdasarkan role
session_start();
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/includes/fungsi.php";

// Sudah login? langsung arahkan
if (isset($_SESSION['id_user'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? "admin/dashboard.php" : "kasir/pos.php"));
    exit;
}

$error = "";
if (isset($_GET['pesan']) && $_GET['pesan'] === 'belum_login') {
    $error = "Silakan login terlebih dahulu.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($koneksi,
        "SELECT id_user, nama_lengkap, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama_lengkap'];
        $_SESSION['role']    = $user['role'];
        // Redirect berdasarkan role
        header("Location: " . ($user['role'] === 'admin'
            ? "admin/dashboard.php" : "kasir/pos.php"));
        exit;
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - POS Kantin</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrap" style="max-width:380px;margin-top:80px">
  <div class="card">
    <h1 style="text-align:center">Login POS Kantin</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input type="text" name="username" required autofocus>
      <label>Password</label>
      <input type="password" name="password" required>
      <p><button class="btn" type="submit" style="width:100%">Masuk</button></p>
    </form>
  </div>
</div>
</body>
</html>
