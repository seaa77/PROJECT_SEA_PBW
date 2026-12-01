<?php
$username = '';
$errors = [];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['user']) && is_string($_POST['user'])
        ? trim($_POST['user'])
        : '';
    $password = isset($_POST['pass']) && is_string($_POST['pass'])
        ? $_POST['pass']
        : '';

    if ($username === '') {
        $errors[] = 'Username tidak boleh kosong!';
    }

    if ($password === '') {
        $errors[] = 'Password tidak boleh kosong!';
    }

    if ($errors === []) {
        if (hash_equals('admin', $username) && hash_equals('123456', $password)) {
            $message = 'Username dan Password Benar';
            $messageType = 'success';
        } else {
            $message = 'Username dan Password Salah';
            $messageType = 'danger';
        }
    } else {
        $message = implode(' ', $errors);
        $messageType = 'warning';
    }
}

$escapedUsername = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
$escapedMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f7f4ec">
  <title>Login | little universe.</title>
  <link rel="icon" type="image/svg+xml" href="assets/icon_casey.svg?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --cream: #f7f4ec;
      --paper: #fffdf8;
      --ink: #26312b;
      --muted: #718078;
      --sage: #7d927d;
      --sage-dark: #526858;
      --line: rgba(38,49,43,.11);
      --shadow: 0 22px 60px rgba(70,82,72,.12);
    }
    body {
      min-height: 100vh;
      margin: 0;
      display: grid;
      place-items: center;
      padding: 24px;
      background: radial-gradient(circle at 15% 15%, rgba(223,183,154,.2), transparent 25%), var(--cream);
      color: var(--ink);
      font-family: "DM Sans", sans-serif;
    }
    .login-card {
      width: min(100%, 440px);
      padding: clamp(28px, 7vw, 48px);
      border: 1px solid var(--line);
      border-radius: 24px;
      background: var(--paper);
      box-shadow: var(--shadow);
    }
    .brand-icon {
      width: 58px;
      height: 58px;
      padding: 11px;
      border-radius: 18px;
      background: #e8eee4;
    }
    .brand-title {
      margin: 14px 0 5px;
      font-family: "Playfair Display", serif;
      font-weight: 800;
      letter-spacing: -.03em;
    }
    .muted { color: var(--muted); }
    .form-label { font-size: .88rem; font-weight: 700; }
    .form-control {
      min-height: 48px;
      border-color: var(--line);
      border-radius: 12px;
      background-color: #fff;
    }
    .form-control:focus {
      border-color: var(--sage);
      box-shadow: 0 0 0 .22rem rgba(125,146,125,.18);
    }
    .input-group-text {
      border-color: var(--line);
      border-radius: 12px 0 0 12px;
      background: #f4f6f1;
      color: var(--sage-dark);
    }
    .input-group .form-control { border-radius: 0 12px 12px 0; }
    .btn-login {
      min-height: 48px;
      border: 0;
      border-radius: 999px;
      background: var(--sage-dark);
      color: #fff;
      font-weight: 800;
    }
    .btn-login:hover, .btn-login:focus { background: var(--ink); color: #fff; }
    .back-link { color: var(--sage-dark); font-size: .9rem; font-weight: 700; text-decoration: none; }
    .back-link:hover { color: var(--ink); text-decoration: underline; }
  </style>
</head>
<body>
  <main class="login-card">
    <header class="text-center mb-4">
      <img class="brand-icon" src="assets/icon_casey.svg?v=2" alt="">
      <h1 class="brand-title h2">little universe.</h1>
      <p class="muted mb-0">Masuk ke ruang kecilku</p>
    </header>

    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
        <?= $escapedMessage ?>
      </div>
    <?php endif; ?>

    <form id="loginForm" action="" method="post" novalidate>
      <div class="mb-3">
        <label class="form-label" for="user">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
          <input class="form-control" type="text" id="user" name="user" value="<?= $escapedUsername ?>" autocomplete="username" placeholder="Masukkan username">
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label" for="pass">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
          <input class="form-control" type="password" id="pass" name="pass" autocomplete="current-password" placeholder="Masukkan password">
        </div>
      </div>
      <button class="btn btn-login w-100" type="submit">Login <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></button>
    </form>

    <p class="text-center mt-4 mb-0"><a class="back-link" href="index.html"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke beranda</a></p>
  </main>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function (event) {
      const username = document.getElementById('user').value.trim();
      const password = document.getElementById('pass').value;

      if (!username || !password) {
        event.preventDefault();
        alert(!username && !password
          ? 'Username dan password tidak boleh kosong!'
          : !username
            ? 'Username tidak boleh kosong!'
            : 'Password tidak boleh kosong!');
      }
    });
  </script>
</body>
</html>
