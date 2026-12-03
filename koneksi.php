<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = "127.0.0.1";
$dbName = "webdailyjournal";
$dbUser = "root";
$dbPassword = "";

$dbConnection = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
$dbConnection->set_charset("utf8mb4");
