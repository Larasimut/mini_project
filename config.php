<?php
// config.php
$host = 'localhost';
$user = 'root';
$pass = '';      // isi jika kamu punya password MySQL
$db   = 'min-project';

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
