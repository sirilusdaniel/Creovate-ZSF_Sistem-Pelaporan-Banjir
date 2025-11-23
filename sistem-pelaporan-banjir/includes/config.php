<?php

// Data koneksi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistem_pelaporan_banjir');

// URL dasar aplikasi
define('BASE_URL', 'http://localhost/sistem-pelaporan-banjir');

// Lokasi penyimpanan file unggahan
define('UPLOAD_PROFILE',   'assets/images/uploads/profil/');
define('UPLOAD_LAPORAN',   'assets/images/uploads/laporan/');
define('UPLOAD_TANGGAPAN', 'assets/images/uploads/tanggapan/');
define('UPLOAD_INFORMASI', 'assets/images/uploads/informasi/');

// Mengambil parameter cookie bawaan
$cookie = session_get_cookie_params();

// Mengatur cookie session agar lebih aman
session_set_cookie_params([
    'lifetime' => $cookie['lifetime'],
    'path'     => $cookie['path'],
    'domain'   => $cookie['domain'],
    'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Menjalankan session setelah cookie diatur
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Membuat koneksi database
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );

} catch (PDOException $e) {
    // Tidak menampilkan error detail untuk keamanan
    die("Gagal konek database");
}

// Memuat fungsi
require_once __DIR__ . '/functions/user.php';
require_once __DIR__ . '/functions/laporan.php';
require_once __DIR__ . '/functions/informasi.php';
require_once __DIR__ . '/functions/faq.php';

?>