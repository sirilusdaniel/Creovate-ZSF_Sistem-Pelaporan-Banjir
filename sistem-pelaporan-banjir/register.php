<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireGuest(); // // memastikan user belum login

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // // membersihkan input agar aman
    $namaLengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $role = 'masyarakat'; // // role bawaan masyarakat

    // // menampung pesan kesalahan
    $errors = [];

    // // validasi nama lengkap agar tidak kosong
    if (empty($namaLengkap)) {
        $errors[] = "Nama lengkap harus diisi";
    }

    // // validasi username agar tidak terlalu pendek
    if (empty($username)) {
        $errors[] = "Nama pengguna harus diisi";
    } elseif (strlen($username) < 5) {
        $errors[] = "Nama pengguna minimal 5 karakter";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Nama pengguna hanya boleh berisi huruf, angka, dan underscore";
    }

    // // validasi email agar sesuai format
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }

    // // validasi password agar kuat
    if (strlen($password) < 8) {
        $errors[] = "Kata sandi minimal 8 karakter";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Konfirmasi kata sandi tidak cocok";
    }

    // // memastikan username atau email belum dipakai
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pengguna WHERE nama_pengguna = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetchColumn() > 0) {
            $errors[] = "Nama pengguna atau email sudah digunakan";
        }
    }

    // // jika tidak ada error, lanjut simpan user
    if (empty($errors)) {
        
        // // membuat password menjadi hash agar aman
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // // menyimpan user ke database menggunakan prepared statement
        $stmt = $pdo->prepare("
            INSERT INTO pengguna (nama_lengkap, nama_pengguna, email, kata_sandi, peran) 
            VALUES (?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([$namaLengkap, $username, $email, $hashedPassword, $role])) {

            // // menyimpan pesan sukses ke sesi
            $_SESSION['success_message'] = "Pendaftaran berhasil! Silahkan login.";

            // // redirect aman setelah mendaftar
            header('Location: login.php');
            exit;
        } else {
            $errors[] = "Terjadi kesalahan saat mendaftar. Silahkan coba lagi.";
        }
    }
}

$pageTitle = 'Register';

include 'includes/header.php';
?>