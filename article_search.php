<?php
header("Content-Type: text/html; charset=UTF-8");

require __DIR__ . "/koneksi.php";

$keyword = trim($_POST["keyword"] ?? "");

function articleSearchImage(string $imageName): string
{
    if (str_starts_with($imageName, "assets/") || str_starts_with($imageName, "img/")) {
        return $imageName;
    }

    if (is_file(__DIR__ . "/img/" . $imageName)) {
        return "img/" . $imageName;
    }

    return "assets/" . $imageName;
}

try {
    if ($keyword === "") {
        $result = $dbConnection->query(
            "SELECT id, judul, isi, gambar, tanggal, username
             FROM article
             ORDER BY tanggal DESC"
        );
    } else {
        $pattern = "%" . $keyword . "%";
        $statement = $dbConnection->prepare(
            "SELECT id, judul, isi, gambar, tanggal, username
             FROM article
             WHERE judul LIKE ? OR isi LIKE ? OR username LIKE ?
             ORDER BY tanggal DESC"
        );
        $statement->bind_param("sss", $pattern, $pattern, $pattern);
        $statement->execute();
        $result = $statement->get_result();
    }

    $articles = $result->fetch_all(MYSQLI_ASSOC);

    if (count($articles) === 0) {
        echo '<div class="alert alert-secondary text-center">Artikel tidak ditemukan.</div>';
        exit;
    }

    echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
    foreach ($articles as $article) {
        $imagePath = articleSearchImage($article["gambar"]);
        $summary = mb_strimwidth($article["isi"], 0, 150, "...", "UTF-8");
        $date = date("d M Y", strtotime($article["tanggal"]));
        ?>
        <div class="col">
          <article class="story-card">
            <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, "UTF-8") ?>" class="w-100" alt="<?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?>">
            <div class="card-body">
              <span class="tag">ARTIKEL</span>
              <h3><?= htmlspecialchars($article["judul"], ENT_QUOTES, "UTF-8") ?></h3>
              <p><?= htmlspecialchars($summary, ENT_QUOTES, "UTF-8") ?></p>
              <small class="text-secondary"><?= htmlspecialchars($date, ENT_QUOTES, "UTF-8") ?> · <?= htmlspecialchars($article["username"], ENT_QUOTES, "UTF-8") ?></small>
            </div>
          </article>
        </div>
        <?php
    }
    echo "</div>";
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo '<div class="alert alert-danger text-center">Database artikel belum dapat diakses.</div>';
}
