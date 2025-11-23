<?php
// mengatur error agar terlihat saat proses pengembangan
error_reporting(E_ALL);
ini_set('display_errors', 1);

// memastikan tidak ada output sebelum JSON
if (ob_get_level() > 0) {
    ob_end_clean();
}

// memuat file penting
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// memastikan respons selalu berbentuk JSON
header('Content-Type: application/json');

// memblokir user yang sudah login agar tidak bisa register lagi
requireGuest();

try {

    // memastikan hanya metode POST yang diizinkan
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'errors'  => ['Metode request tidak valid']
        ]);
        exit;
    }

    // mengambil input dan membersihkan spasinya
    $input = [
        'nama_lengkap'      => trim($_POST['nama_lengkap'] ?? ''),
        'username'          => trim($_POST['username'] ?? ''),
        'email'             => trim($_POST['email'] ?? ''),
        'password'          => $_POST['password'] ?? '',
        'confirm_password'  => $_POST['confirm_password'] ?? ''
    ];

    // menampung pesan error validasi
    $errors = [];

    // validasi data wajib diisi
    foreach ($input as $key => $val) {
        if ($val === '') {
            $errors[] = ucfirst(str_replace('_', ' ', $key)) . " tidak boleh kosong";
        }
    }

    // validasi format email
    if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }

    // validasi panjang username
    if ($input['username'] !== '' && strlen($input['username']) < 5) {
        $errors[] = "Username minimal 5 karakter";
    }

    // validasi password minimal 8 karakter
    if ($input['password'] !== '' && strlen($input['password']) < 8) {
        $errors[] = "Password minimal 8 karakter";
    }

    // validasi konfirmasi password
    if ($input['password'] !== '' && $input['password'] !== $input['confirm_password']) {
        $errors[] = "Konfirmasi password tidak cocok";
    }

    // jika ada error validasi langsung kirim respons
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'errors'  => $errors
        ]);
        exit;
    }

    // mengecek apakah username atau email sudah digunakan
    // query memakai prepared statement agar aman
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pengguna WHERE nama_pengguna = ? OR email = ?");
    $stmt->execute([$input['username'], $input['email']]);

    if ($stmt->fetchColumn() > 0) {
        echo json_encode([
            'success' => false,
            'errors'  => ["Username atau email sudah terdaftar"]
        ]);
        exit;
    }

    // melakukan hashing password agar aman
    $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);

    // menyimpan data pengguna baru ke database
    $stmt = $pdo->prepare("
        INSERT INTO pengguna (nama_lengkap, nama_pengguna, email, kata_sandi, peran)
        VALUES (?, ?, ?, ?, ?)
    ");

    $saved = $stmt->execute([
        $input['nama_lengkap'],
        $input['username'],
        $input['email'],
        $hashedPassword,
        'masyarakat'
    ]);

    // jika berhasil menyimpan, kirim respons sukses
    if ($saved) {
        echo json_encode([
            'success' => true,
            'message' => 'Registrasi berhasil. Silakan login'
        ]);
        exit;
    }

    // kondisi gagal menyimpan data
    echo json_encode([
        'success' => false,
        'errors'  => ['Gagal menyimpan data pengguna']
    ]);
    exit;

} catch (PDOException $e) {

    // mencatat error database tanpa memperlihatkannya ke user
    error_log("PDOException register: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'errors'  => ['Terjadi kesalahan pada database']
    ]);
    exit;

} catch (Exception $e) {

    // mencatat error umum
    error_log("Exception register: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'errors'  => [$e->getMessage()]
    ]);
    exit;
}