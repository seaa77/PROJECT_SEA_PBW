<?php
$loginStatus = null;
$username = "";

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedUsername = $_POST["user"] ?? "";
    $submittedPassword = $_POST["pass"] ?? "";

    if (!is_string($submittedUsername) || !is_string($submittedPassword)) {
        $loginStatus = "invalid";
    } else {
        $username = trim($submittedUsername);
        $password = $submittedPassword;
        if ($username === "" || $password === "") {
            $loginStatus = "empty";
        } else {
            try {
                require dirname(__DIR__) . "/koneksi.php";

                $statement = $dbConnection->prepare(
                    "SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1"
                );
                $statement->bind_param("s", $username);
                $statement->execute();
                $statement->bind_result($userId, $storedUsername, $storedPasswordHash);
                $userFound = $statement->fetch();
                $statement->close();

                if ($userFound && password_verify($password, $storedPasswordHash)) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = (int) $userId;
                    $_SESSION["username"] = $storedUsername;
                    header("Location: ../admin/index.php?page=dashboard");
                    exit;
                } else {
                    $loginStatus = "error";
                }
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $loginStatus = "database_error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f8d7da">
  <title>Login | Little Universe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      background: #f8d7da;
      color: #26312b;
      font-family: "DM Sans", Arial, sans-serif;
    }
    .login-card {
      width: min(100%, 400px);
      padding: 28px 30px 24px;
      border: 0;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 12px 24px rgba(38, 49, 43, .16);
    }
    .login-icon {
      color: #26312b;
      font-size: 2.8rem;
      line-height: 1;
    }
    .login-title {
      margin: 8px 0 18px;
      font-size: .95rem;
      font-weight: 600;
    }
    .login-divider {
      margin: 0 0 18px;
      border-color: rgba(38, 49, 43, .12);
      opacity: 1;
    }
    .form-control {
      min-height: 42px;
      border-color: #e7e7e7;
      border-radius: 999px;
      padding-inline: 15px;
      font-size: .9rem;
    }
    .form-control:focus {
      border-color: #7d927d;
      box-shadow: 0 0 0 .2rem rgba(125, 146, 125, .18);
    }
    .login-button {
      min-height: 42px;
      border: 0;
      border-radius: 999px;
      background: #dc3545;
      font-size: .9rem;
      font-weight: 600;
    }
    .login-button:hover,
    .login-button:focus {
      background: #bd2838;
    }
    .alert {
      border-radius: 12px;
      font-size: .9rem;
    }
  </style>
</head>
<body>
  <main class="card login-card">
    <header class="text-center">
      <i class="bi bi-person-circle login-icon" aria-hidden="true"></i>
      <h1 class="login-title">Little Universe</h1>
    </header>
    <hr class="login-divider">

    <?php if ($loginStatus === "success"): ?>
      <div class="alert alert-success mb-3" role="status">Username dan Password Benar</div>
    <?php elseif ($loginStatus === "error"): ?>
      <div class="alert alert-danger mb-3" role="alert">Username dan Password Salah</div>
    <?php elseif ($loginStatus === "empty"): ?>
      <div class="alert alert-warning mb-3" role="alert">Username dan password wajib diisi.</div>
    <?php elseif ($loginStatus === "invalid"): ?>
      <div class="alert alert-warning mb-3" role="alert">Data login tidak valid.</div>
    <?php elseif ($loginStatus === "database_error"): ?>
      <div class="alert alert-danger mb-3" role="alert">
        Database belum siap. Pastikan MySQL Laragon aktif, database dan tabel sudah dibuat,
        lalu periksa konfigurasi di <code>koneksi.php</code>.
      </div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="mb-3">
        <label class="visually-hidden" for="username">Username</label>
        <input class="form-control" id="username" name="user" type="text" placeholder="Username" autocomplete="username" value="<?= htmlspecialchars($username, ENT_QUOTES, "UTF-8") ?>" required>
      </div>
      <div class="mb-3">
        <label class="visually-hidden" for="password">Password</label>
        <input class="form-control" id="password" name="pass" type="password" placeholder="Password" autocomplete="current-password" required>
      </div>
      <button class="btn btn-danger login-button w-100" type="submit">Login</button>
    </form>
  </main>
</body>
</html>