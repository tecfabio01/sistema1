<?php
// config.php
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // ajuste conforme seu MySQL
$DB_NAME = 'vulnerable_app';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("Falha na conexão: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>
