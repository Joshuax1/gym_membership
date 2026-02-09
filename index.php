<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gym Membership</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-header">
            <h2>Gym Membership</h2>
            <p>Silakan login untuk masuk ke sistem</p>
        </div>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert-error">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form action="auth/login_process.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn-login">Login</button>
            <div style="text-align: center; margin-top: 15px; font-size: 0.9em; color: #fff;">
                Belum punya akun? <a href="register.php" style="color: #FFD700; text-decoration: none; font-weight: bold;">Daftar Member</a>
            </div>
        </form>
    </div>
</body>
</html>
