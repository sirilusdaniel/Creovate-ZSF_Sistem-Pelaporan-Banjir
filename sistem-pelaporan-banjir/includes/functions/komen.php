<?php

// membersihkan output agar tidak mengganggu json
ob_start();

// mengambil config dan auth
require_once '../config.php';
require_once '../auth.php';

// header json
header('Content-Type: application/json; charset=utf-8');

// inisialisasi respons
$response = [];

// menangani eksekusi utama
try {

    // mulai session sebelum dipakai
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // memastikan user sudah login
    if (empty($_SESSION['user_id'])) {
        throw new Exception('Anda harus login terlebih dahulu');
    }

    // memastikan action dikirim
    if (empty($_POST['action'])) {
        throw new Exception('Action tidak ditemukan');
    }

    // memastikan action berupa teks aman
    $action = trim($_POST['action']);

    // menangani aksi tambah komentar
    if ($action === 'add_comment') {

        // memastikan data penting tidak kosong
        if (empty($_POST['id_informasi']) || empty($_POST['komentar'])) {
            throw new Exception('Data tidak lengkap');
        }

        // memastikan id informasi berupa angka
        $id_informasi = intval($_POST['id_informasi']);

        // sanitasi komentar agar aman
        $komentar = trim($_POST['komentar']);

        // mengambil id user saat ini
        $id_pengguna = intval($_SESSION['user_id']);

        // memastikan komentar tidak terlalu pendek
        if (strlen($komentar) < 3) {
            throw new Exception('Komentar terlalu pendek minimal tiga karakter');
        }

        // memastikan komentar tidak terlalu panjang
        if (strlen($komentar) > 500) {
            throw new Exception('Komentar terlalu panjang maksimal lima ratus karakter');
        }

        // memastikan komentar tidak mengandung script
        $komentar = htmlspecialchars($komentar, ENT_QUOTES, 'UTF-8');

        // memastikan informasi tujuan benar benar ada
        $stmt = $pdo->prepare("SELECT id_informasi FROM informasi WHERE id_informasi = ?");
        $stmt->execute([$id_informasi]);
        if (!$stmt->fetch()) {
            throw new Exception('Informasi tidak ditemukan');
        }

        // menyimpan komentar secara aman
        $stmt = $pdo->prepare("
            INSERT INTO komentar (id_informasi, id_pengguna, konten, dibuat_pada)
            VALUES (?, ?, ?, NOW())
        ");

        $result = $stmt->execute([
            $id_informasi,
            $id_pengguna,
            $komentar
        ]);

        // memastikan komentar berhasil disimpan
        if ($result) {
            $response = [
                'success' => true,
                'message' => 'Komentar berhasil ditambahkan'
            ];
        } else {
            throw new Exception('Gagal menyimpan komentar');
        }

    } else {

        // jika action tidak dikenal
        throw new Exception('Action tidak valid');
    }

} catch (Exception $e) {

    // menampilkan pesan kesalahan umum
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];

} catch (PDOException $e) {

    // menangani kesalahan database
    $response = [
        'success' => false,
        'message' => 'Terjadi kesalahan pada database'
    ];

    // mencatat error untuk proses debugging
    error_log("Database Error in komen.php: " . $e->getMessage());
}

// membersihkan sisa output
ob_end_clean();

// mengirim respons json
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
?>