<?php
session_start();

if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";

if (!isset($_SESSION['registered_users'])) {
    $_SESSION['registered_users'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "password123") {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } elseif (isset($_SESSION['registered_users'][$username]) && password_verify($password, $_SESSION['registered_users'][$username])) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $success = "Pendaftaran berhasil. Silakan login menggunakan akun baru Anda.";
} else {
    $success = "";
}
?>
<?php include 'components/header.php'; ?>

<section class="login-page container">
    <div class="login-box">
        <h2>Login Pelanggan</h2>
        <p>Masuk untuk mendapatkan info promo tas lokal terbaru</p>
        
        <?php if (!isset($success) || $success === "") : ?>
            <?php if (!empty($error)): ?>
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Gunakan: admin atau akun terdaftar" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Gunakan: password123" required>
            </div>
            <button type="submit" class="btn btn-block">Masuk</button>
        </form>

        <div class="form-switch">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>