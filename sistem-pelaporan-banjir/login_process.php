<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// pastikan respon JSON
header('Content-Type: application/json; charset=utf-8');

// hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Permintaan tidak valid'
    ]);
    exit;
}

// validasi CSRF
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode([
        'success' => false,
        'message' => 'Token CSRF tidak valid'
    ]);
    exit;
}

// ambil input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Nama pengguna/email dan kata sandi harus diisi'
    ]);
    exit;
}

try {
    // cek user berdasarkan username / email
    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE nama_pengguna = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['kata_sandi'])) {

        // set session
        $_SESSION['user_id']  = $user['id_pengguna'];
        $_SESSION['user_role'] = $user['peran'];
        $_SESSION['username']  = $user['nama_pengguna'];

        // tentukan redirect berdasarkan role
        switch ($user['peran']) {
            case 'admin':
                $redirect = BASE_URL . '/pages/admin/dashboard.php';
                break;
            case 'pemerintah':
                $redirect = BASE_URL . '/pages/pemerintah/dashboard.php';
                break;
            case 'masyarakat':
                $redirect = BASE_URL . '/pages/masyarakat/home.php';
                break;
            default:
                $redirect = BASE_URL . '/index.php';
        }

        echo json_encode([
            'success' => true,
            'redirect' => $redirect,
            'message' => 'Login berhasil'
        ]);
        exit;

    } else {
        // salah password atau user tidak ditemukan
        echo json_encode([
            'success' => false,
            'message' => 'Nama pengguna/email atau kata sandi salah'
        ]);
        exit;
    }

} catch (Exception $e) {

    error_log("Login error: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
    exit;
}
?>