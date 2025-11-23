<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Cegah user yang sudah login masuk ke halaman login
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: " . BASE_URL . "/pages/admin/dashboard.php");
        exit;
    }
    if ($_SESSION['user_role'] === 'pemerintah') {
        header("Location: " . BASE_URL . "/pages/pemerintah/home.php");
        exit;
    }
    header("Location: " . BASE_URL . "/pages/masyarakat/home.php");
    exit;
}

// generate CSRF token jika belum ada
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // cek CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Token keamanan tidak valid.";
    } else {

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE nama_pengguna = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['kata_sandi'])) {

            $_SESSION['user_id']  = $user['id_pengguna'];
            $_SESSION['user_role'] = $user['peran'];
            $_SESSION['username']  = $user['nama_pengguna'];

            // redirect berdasarkan role
            switch ($user['peran']) {
                case 'admin':
                    header('Location: ' . BASE_URL . '/pages/admin/dashboard.php');
                    break;
                case 'pemerintah':
                    header('Location: ' . BASE_URL . '/pages/pemerintah/home.php');
                    break;
                default:
                    header('Location: ' . BASE_URL . '/pages/masyarakat/home.php');
            }
            exit;

        } else {
            $error = "Nama pengguna/email atau kata sandi salah.";
        }
    }
}

$pageTitle = "Login";
include 'includes/header.php';
?>

<div class="row justify-content-center animate-on-scroll">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title text-center mb-0">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </h4>
            </div>

            <div class="card-body">

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                    <div class="mb-3">
                        <label for="username" class="form-label">Nama Pengguna atau Email</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>

                <hr>

                <div class="text-center">
                    <p class="mb-1">Belum punya akun? <a href="register.php">Daftar disini</a></p>
                    <p class="mb-0"><a href="#">Lupa kata sandi?</a></p>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>