<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "gym_membership";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Definisikan BASE_URL
define('BASE_URL', 'http://localhost/gym_membership/');
?>
