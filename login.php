<?php
$sesi_lokal = __DIR__ . '/tmp_session';
if (!is_dir($sesi_lokal)) {
    @mkdir($sesi_lokal, 0777, true);
}
if (session_status() === PHP_SESSION_NONE) {
    if (is_dir($sesi_lokal) && is_writable($sesi_lokal)) {
        session_save_path($sesi_lokal);
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (!empty($_SESSION['login']) &&$_SESSION['login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === "admin" && $password === "GuruPPLG#2026") {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = "Wasiah";
        $_SESSION['role'] = "SMK Pembangunan";
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | CRUD Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    body.login-page {
      background: #f4f5f6;
      color: #111111;
      font-size: 14px;
    }
    .login-box {
      width: 360px;
    }
    .card {
      background-color: #ffffff;
      border: 1px solid #d4d4d4;
      border-top: 3px solid #111111;
      border-radius: 8px;
    }
    .btn-bw {
      background-color: #111111;
      border-color: #111111;
      color: #ffffff;
    }
    .btn-bw:hover {
      background-color: #2b2b2b;
      border-color: #2b2b2b;
      color: #ffffff;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card shadow-sm">
    <div class="card-body login-card-body">
      <div class="text-center mb-3">
        <i class="fas fa-database fa-2x text-dark mb-2"></i>
        <h4 class="mb-0 font-weight-bold text-dark">CRUD Admin</h4>
        <small class="text-muted">Silakan masuk untuk mengelola data</small>
      </div>

      <?php if ($error !== ""): ?>
        <div class="alert alert-danger py-2" style="font-size: 13px;">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text bg-white text-dark"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" required>
          <div class="input-group-append">
            <div class="input-group-text bg-white text-dark"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <button type="submit" class="btn btn-bw btn-block">Masuk</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>