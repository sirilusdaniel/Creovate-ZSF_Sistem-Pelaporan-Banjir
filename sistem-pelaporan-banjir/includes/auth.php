<?php
require_once __DIR__ . '/config.php';

// Fungsi untuk memastikan pengguna sudah login
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

// Fungsi untuk mencegah pengguna login mengakses halaman tamu
function requireGuest() {
    if (!empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit();
    }
}

// Fungsi untuk memastikan pengguna memiliki peran yang benar
function requireRole($role) {
    requireLogin();
    if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        header('Location: index.php');
        exit();
    }
}

// Mengambil data pengguna yang sedang login
function currentUser() {
    global $pdo;

    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $userId = intval($_SESSION['user_id']);
    if ($userId <= 0) {
        return null;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT id_pengguna, nama_pengguna, email, nama_lengkap, peran, foto_profil, nomor_telepon, alamat 
            FROM pengguna 
            WHERE id_pengguna = :id 
            LIMIT 1
        ");
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ?: null;

    } catch (Exception $e) {
        $_SESSION['last_error'] = "Gagal mengambil data pengguna";
        return null;
    }
}

// Membuat token CSRF baru
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Mengecek apakah token CSRF valid
function verifyCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Fungsi login pengguna
function loginUser($userId, $role) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = intval($userId);
    $_SESSION['user_role'] = $role;
    generateCsrfToken();
}

// Fungsi logout
function logout() {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, 
            $params["path"], $params["domain"], 
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
    header("Location: login.php");
    exit();
}
?>