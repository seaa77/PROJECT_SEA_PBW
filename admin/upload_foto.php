<?php
function upload_foto(array $file): array
{
    $allowedTypes = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];

    if (!isset($file["tmp_name"], $file["name"], $file["size"], $file["type"])) {
        return ["success" => false, "message" => "File gambar tidak valid."];
    }

    if ($file["error"] !== UPLOAD_ERR_OK) {
        return ["success" => false, "message" => "Gambar gagal diunggah."];
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        return ["success" => false, "message" => "Ukuran gambar maksimal 2 MB."];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file["tmp_name"]);
    if (!isset($allowedTypes[$mimeType])) {
        return ["success" => false, "message" => "Format gambar harus JPG, PNG, atau WebP."];
    }

    $uploadDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . "img";
    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $extension = $allowedTypes[$mimeType];
    $fileName = date("YmdHis") . "_" . bin2hex(random_bytes(4)) . "." . $extension;
    $targetPath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($file["tmp_name"], $targetPath)) {
        return ["success" => false, "message" => "Gambar gagal dipindahkan ke folder img."];
    }

    return ["success" => true, "message" => "img/" . $fileName];
}
