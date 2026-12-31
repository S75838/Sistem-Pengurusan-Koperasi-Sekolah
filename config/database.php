
<?php

$host = "localhost";
$username = "root";
$password = "admin";
$database = "koperasi_sekolah";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
