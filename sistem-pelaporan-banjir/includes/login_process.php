<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Memastikan request hanya diproses melalui metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak valid'
    ]);
    exit;
}

// Mengambil input dari pengguna dan membersihkan spasi berlebih
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input dasar agar tidak ada nilai kosong
// Validasi ini dilakukan untuk mengurangi kemungkinan brute force acak
if ($username === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Nama pengguna dan kata sandi wajib diisi'
    ]);
    exit;
}

// Mengambil data pengguna berdasarkan username atau email
// Query menggunakan prepared statement agar aman dari serangan SQL injection
$stmt = $pdo->prepare("SELECT * FROM pengguna WHERE nama_pengguna = ? OR email = ? LIMIT 1");
$stmt->execute([$username, $username]);
$user = $stmt->fetch();

// Mengecek apakah pengguna ditemukan dan password cocok
// Password divalidasi memakai password_verify agar aman
if ($user && password_verify($password, $user['kata_sandi'])) {

    // Membuat session baru untuk menghindari session fixation
    session_regenerate_id(true);

    // Menyimpan data penting user ke dalam session
    $_SESSION['user_id']   = $user['id_pengguna'];
    $_SESSION['user_role'] = $user['peran'];
    $_SESSION['username']  = $user['nama_pengguna'];

    echo json_encode([
        'success'  => true,
        'redirect' => getRedirectUrl($user['peran'])
    ]);
    exit;
}

// Jika login gagal maka tampilkan pesan umum
// Pesan dibuat umum agar tidak membocorkan apakah username valid atau tidak
echo json_encode([
    'success' => false,
    'message' => 'Nama pengguna atau kata sandi salah'
]);
exit;

// Fungsi menentukan halaman tujuan sesuai role pengguna
function getRedirectUrl($role) {
    switch ($role) {
        case 'admin':
            return 'pages/admin/dashboard.php';
        case 'pemerintah':
            return 'pages/pemerintah/home.php';
        default:
            return 'pages/masyarakat/home.php';
    }
}
?>