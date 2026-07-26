<?php
// config/database.php
// Koneksi MySQLi menggunakan database dbcvnela
// Sesuaikan username dan password MySQL sesuai XAMPP lokal Anda

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'dbcvnela';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

// set charset
$mysqli->set_charset('utf8mb4');

// helper function to prepare statements conveniently
function db_prepare($query) {
    global $mysqli;
    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        die('Prepare failed: ' . $mysqli->error);
    }
    return $stmt;
}

?>
