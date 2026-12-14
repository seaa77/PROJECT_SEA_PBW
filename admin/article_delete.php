<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php?page=article");
    exit;
}

require dirname(__DIR__) . "/koneksi.php";

$id = (int) ($_POST["id"] ?? 0);
if ($id > 0) {
    $statement = $dbConnection->prepare("DELETE FROM article WHERE id = ?");
    $statement->bind_param("i", $id);
    $statement->execute();
    $statement->close();
}

header("Location: index.php?page=article&message=" . urlencode("Article berhasil dihapus."));
exit;
