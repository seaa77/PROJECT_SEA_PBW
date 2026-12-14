<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login/login.php");
    exit;
}

require dirname(__DIR__) . "/koneksi.php";

$page = $_GET["page"] ?? "dashboard";
$allowedPages = ["dashboard", "article"];
if (!in_array($page, $allowedPages, true)) {
    $page = "dashboard";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Little Universe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { min-height: 100vh; display: flex; flex-direction: column; background: #f7f4ec; color: #26312b; }
    .admin-content { flex: 1; }
    .navbar { background: #34443a; }
    .navbar-brand, .nav-link { color: #edf1e9 !important; }
    .nav-link.active { color: #dfb79a !important; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php?page=dashboard">Little Universe Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link <?= $page === "dashboard" ? "active" : "" ?>" href="index.php?page=dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?= $page === "article" ? "active" : "" ?>" href="index.php?page=article">Article</a></li>
        </ul>
        <span class="navbar-text text-light me-3"><?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?></span>
        <a class="btn btn-outline-light btn-sm" href="../login/logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <main class="admin-content py-4">
    <div class="container">
      <?php if ($page === "dashboard"): ?>
        <h1 class="h3">Dashboard</h1>
        <p class="text-secondary">Selamat datang, <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?>.</p>
      <?php else: ?>
        <?php require __DIR__ . "/article_admin.php"; ?>
      <?php endif; ?>
    </div>
  </main>

  <footer class="py-3 text-center text-light" style="background:#34443a;">
    <div class="container">Little Universe © <?= date("Y") ?></div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
