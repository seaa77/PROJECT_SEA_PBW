<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login/login.php");
    exit;
}

require dirname(__DIR__) . "/koneksi.php";

$article = [
    "id" => 0,
    "judul" => "",
    "isi" => "",
    "gambar" => "",
    "tanggal" => date("Y-m-d\TH:i"),
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    $gambar = trim($_POST["gambar"] ?? "");
    $tanggal = trim($_POST["tanggal"] ?? "");

    $article = compact("id", "judul", "isi", "gambar", "tanggal");

    if ($judul === "" || $isi === "" || $tanggal === "") {
        $errors[] = "Judul, isi, dan tanggal wajib diisi.";
    }

    if (!$errors) {
        $tanggalDb = str_replace("T", " ", $tanggal) . ":00";
        if ($id > 0) {
            $statement = $dbConnection->prepare(
                "UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?"
            );
            $statement->bind_param("sssssi", $judul, $isi, $gambar, $tanggalDb, $_SESSION["username"], $id);
        } else {
            $statement = $dbConnection->prepare(
                "INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)"
            );
            $statement->bind_param("sssss", $judul, $isi, $gambar, $tanggalDb, $_SESSION["username"]);
        }
        $statement->execute();
        $statement->close();
        header("Location: index.php?page=article&message=" . urlencode($id > 0 ? "Article berhasil diperbarui." : "Article berhasil ditambahkan."));
        exit;
    }
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $statement = $dbConnection->prepare("SELECT id, judul, isi, gambar, tanggal FROM article WHERE id = ?");
    $statement->bind_param("i", $id);
    $statement->execute();
    $result = $statement->get_result();
    $found = $result->fetch_assoc();
    $statement->close();

    if ($found) {
        $article = $found;
        $article["tanggal"] = date("Y-m-d\TH:i", strtotime($article["tanggal"]));
    } else {
        header("Location: index.php?page=article");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $article["id"] ? "Edit" : "Tambah" ?> Article</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-5">
  <div class="card border-0 shadow-sm mx-auto" style="max-width:760px;">
    <div class="card-body p-4">
      <h1 class="h3 mb-4"><?= $article["id"] ? "Edit" : "Tambah" ?> Article</h1>
      <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></div>
      <?php endforeach; ?>
      <form method="post">
        <input type="hidden" name="id" value="<?= (int) $article["id"] ?>">
        <div class="mb-3">
          <label class="form-label" for="judul">Judul</label>
          <input class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="isi">Isi</label>
          <textarea class="form-control" id="isi" name="isi" rows="8" required><?= htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8") ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label" for="gambar">Nama gambar</label>
          <input class="form-control" id="gambar" name="gambar" value="<?= htmlspecialchars($article["gambar"], ENT_QUOTES, "UTF-8") ?>" placeholder="Contoh: 2.jpeg atau assets/2.jpeg">
          <div class="form-text">Masukkan nama file yang tersedia di folder assets atau img.</div>
        </div>
        <div class="mb-4">
          <label class="form-label" for="tanggal">Tanggal</label>
          <input class="form-control" id="tanggal" name="tanggal" type="datetime-local" value="<?= htmlspecialchars($article["tanggal"], ENT_QUOTES, "UTF-8") ?>" required>
        </div>
        <button class="btn btn-success" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="index.php?page=article">Batal</a>
      </form>
    </div>
  </div>
</main>
</body>
</html>
