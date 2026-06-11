<?php
session_start();

if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if (!isset($_SESSION['registered_users'])) {
    $_SESSION['registered_users'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($username === '' || $password === '' || $confirmPassword === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif ($password !== $confirmPassword) {
        $error = "Password dan konfirmasi password tidak cocok.";
    } elseif (isset($_SESSION['registered_users'][$username]) || $username === 'admin') {
        $error = "Username sudah terdaftar. Silakan pilih username lain.";
    } else {
        $_SESSION['registered_users'][$username] = password_hash($password, PASSWORD_DEFAULT);
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<?php include 'components/header.php'; ?>

<section class="login-page container">
    <div class="login-box">
        <h2>Daftar Akun Baru</h2>
        <p>Buat akun baru untuk memesan tas lokal dan melihat penawaran khusus.</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-block">Daftar</button>
        </form>

        <div class="form-switch">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
