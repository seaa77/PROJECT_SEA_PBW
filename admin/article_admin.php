<?php
$message = $_GET["message"] ?? "";
$articleResult = $dbConnection->query(
    "SELECT id, judul, isi, gambar, tanggal, username
     FROM article
     ORDER BY tanggal DESC"
);
$articles = $articleResult->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . "/upload_foto.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "create" || $action === "update") {
        $id = (int) ($_POST["id"] ?? 0);
        $judul = trim($_POST["judul"] ?? "");
        $isi = trim($_POST["isi"] ?? "");
        $tanggal = trim($_POST["tanggal"] ?? date("Y-m-d H:i:s"));
        $gambarLama = trim($_POST["gambar_lama"] ?? "");
        $gambar = $gambarLama;

        if ($judul === "" || $isi === "") {
            $message = "Judul dan isi article wajib diisi.";
        } else {
            if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
                $upload = upload_foto($_FILES["gambar"]);
                if (!$upload["success"]) {
                    $message = $upload["message"];
                } else {
                    $gambar = $upload["message"];
                }
            }

            if (!isset($message) || $message === "") {
                $tanggalDb = str_replace("T", " ", $tanggal);
                if (strlen($tanggalDb) === 16) {
                    $tanggalDb .= ":00";
                }

                if ($action === "create") {
                    $statement = $dbConnection->prepare(
                        "INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)"
                    );
                    $statement->bind_param("sssss", $judul, $isi, $gambar, $tanggalDb, $_SESSION["username"]);
                    $statement->execute();
                    $statement->close();
                    header("Location: index.php?page=article&message=" . urlencode("Article berhasil ditambahkan."));
                    exit;
                }

                if ($id > 0) {
                    $statement = $dbConnection->prepare(
                        "UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?"
                    );
                    $statement->bind_param("sssssi", $judul, $isi, $gambar, $tanggalDb, $_SESSION["username"], $id);
                    $statement->execute();
                    $statement->close();

                    if ($gambar !== $gambarLama && $gambarLama !== "" && str_starts_with($gambarLama, "img/")) {
                        $oldImage = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $gambarLama);
                        if (is_file($oldImage)) {
                            unlink($oldImage);
                        }
                    }

                    header("Location: index.php?page=article&message=" . urlencode("Article berhasil diperbarui."));
                    exit;
                }
            }
        }
    } elseif ($action === "delete") {
        $id = (int) ($_POST["id"] ?? 0);
        $gambar = trim($_POST["gambar"] ?? "");

        if ($id > 0) {
            $statement = $dbConnection->prepare("DELETE FROM article WHERE id = ?");
            $statement->bind_param("i", $id);
            $statement->execute();
            $statement->close();

            if ($gambar !== "" && str_starts_with($gambar, "img/")) {
                $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $gambar);
                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            header("Location: index.php?page=article&message=" . urlencode("Article berhasil dihapus."));
            exit;
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Kelola Article</h1>
  <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalTambah">
    <i class="bi bi-plus-lg me-1"></i>Tambah Article
  </button>
</div>

<?php if ($message): ?>
  <div class="alert <?= str_contains($message, "berhasil") ? "alert-success" : "alert-danger" ?>">
    <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
  </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>#</th><th>Judul</th><th>Isi</th><th>Tanggal</th><th>Gambar</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php $number = 1; ?>
        <?php foreach ($articles as $article):
          $imageName = $article["gambar"];
          $imagePath = str_starts_with($imageName, "assets/") || str_starts_with($imageName, "img/")
              ? "../" . $imageName
              : (is_file(dirname(__DIR__) . "/img/" . $imageName) ? "../img/" . $imageName : "../assets/" . $imageName);
        ?>
          <tr>
            <td><?= $number++ ?></td>
            <td><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars(mb_strimwidth($article["isi"], 0, 80, "...", "UTF-8"), ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars(date("d M Y", strtotime($article["tanggal"])), ENT_QUOTES, "UTF-8") ?></td>
            <td><img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, "UTF-8") ?>" alt="" style="width:80px;height:55px;object-fit:cover;border-radius:6px;"></td>
            <td>
              <button class="btn btn-sm btn-warning" type="button" data-bs-toggle="modal" data-bs-target="#modalEdit<?= (int) $article["id"] ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <button class="btn btn-sm btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#modalHapus<?= (int) $article["id"] ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($articles) === 0): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada artikel.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" action="index.php?page=article" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">
        <div class="modal-header">
          <h2 class="modal-title fs-5">Tambah Article</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label" for="tambahJudul">Judul</label>
            <input class="form-control" id="tambahJudul" name="judul" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="tambahIsi">Isi</label>
            <textarea class="form-control" id="tambahIsi" name="isi" rows="6" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label" for="tambahGambar">Gambar</label>
            <input class="form-control" id="tambahGambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
          </div>
          <div class="mb-0">
            <label class="form-label" for="tambahTanggal">Tanggal</label>
            <input class="form-control" id="tambahTanggal" name="tanggal" type="datetime-local" value="<?= date("Y-m-d\TH:i") ?>" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-success" type="submit">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($articles as $article):
  $articleId = (int) $article["id"];
  $imageName = $article["gambar"];
  $imagePath = str_starts_with($imageName, "assets/") || str_starts_with($imageName, "img/")
      ? "../" . $imageName
      : (is_file(dirname(__DIR__) . "/img/" . $imageName) ? "../img/" . $imageName : "../assets/" . $imageName);
?>
  <div class="modal fade" id="modalEdit<?= $articleId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post" action="index.php?page=article" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id" value="<?= $articleId ?>">
          <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($imageName, ENT_QUOTES, "UTF-8") ?>">
          <div class="modal-header">
            <h2 class="modal-title fs-5">Edit Article</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="editJudul<?= $articleId ?>">Judul</label>
              <input class="form-control" id="editJudul<?= $articleId ?>" name="judul" value="<?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label" for="editIsi<?= $articleId ?>">Isi</label>
              <textarea class="form-control" id="editIsi<?= $articleId ?>" name="isi" rows="6" required><?= htmlspecialchars($article["isi"], ENT_QUOTES, "UTF-8") ?></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label" for="editGambar<?= $articleId ?>">Ganti Gambar</label>
              <input class="form-control" id="editGambar<?= $articleId ?>" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
              <div class="form-text">Gambar lama: <?= htmlspecialchars($imageName, ENT_QUOTES, "UTF-8") ?></div>
            </div>
            <div class="mb-0">
              <label class="form-label" for="editTanggal<?= $articleId ?>">Tanggal</label>
              <input class="form-control" id="editTanggal<?= $articleId ?>" name="tanggal" type="datetime-local" value="<?= date("Y-m-d\TH:i", strtotime($article["tanggal"])) ?>" required>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-warning" type="submit">Perbarui</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalHapus<?= $articleId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="index.php?page=article">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $articleId ?>">
          <input type="hidden" name="gambar" value="<?= htmlspecialchars($imageName, ENT_QUOTES, "UTF-8") ?>">
          <div class="modal-header">
            <h2 class="modal-title fs-5">Konfirmasi Hapus</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            Hapus artikel <strong><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></strong>?
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-danger" type="submit">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
