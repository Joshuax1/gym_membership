<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Cek di tabel users (Admin)
    $sql_admin = "SELECT id, username, password, nama_lengkap FROM users WHERE username = '$username'";
    $result_admin = $conn->query($sql_admin);

    if ($result_admin->num_rows > 0) {
        $row = $result_admin->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = 'admin'; // Set role as admin
            header("Location: ../dashboard.php");
            exit;
        }
    }

    // Jika tidak ketemu di admin, cek di tabel members
    $sql_member = "SELECT id, username, password, nama, kode_member FROM members WHERE username = '$username'";
    $result_member = $conn->query($sql_member);

    if ($result_member->num_rows > 0) {
        $row = $result_member->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama'];
            $_SESSION['kode_member'] = $row['kode_member'];
            $_SESSION['role'] = 'member'; // Set role as member
            header("Location: ../member_dashboard.php");
            exit;
        } else {
             header("Location: ../index.php?error=Password salah!");
             exit;
        }
    }

    // Jika username tidak ditemukan di kedua tabel
    header("Location: ../index.php?error=Username tidak ditemukan!");
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
?>
