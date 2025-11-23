<?php

// mengambil data pengguna berdasarkan id
function getUserById($userId) {
    global $pdo;

    // memastikan id berupa angka
    $userId = intval($userId);

    // mengambil data user secara aman
    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE id_pengguna = ?");
    $stmt->execute([$userId]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// memperbarui password user
function updateUserPassword($userId, $newPassword) {
    global $pdo;

    // memastikan id angka
    $userId = intval($userId);

    // membuat hash password baru
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // memperbarui password
    $stmt = $pdo->prepare("UPDATE pengguna SET kata_sandi = ? WHERE id_pengguna = ?");
    return $stmt->execute([$hashedPassword, $userId]);
}

// mengambil jumlah total user
function getTotalUsers() {
    global $pdo;

    // mengambil jumlah user
    $stmt = $pdo->query("SELECT COUNT(*) FROM pengguna");
    return $stmt->fetchColumn();
}

// mengambil beberapa user terbaru
function getRecentUsers($limit = 5) {
    global $pdo;

    // memastikan batas angka
    $limit = intval($limit);

    // mengambil data user terbaru
    $stmt = $pdo->prepare("SELECT * FROM pengguna ORDER BY dibuat_pada DESC LIMIT ?");
    $stmt->execute([$limit]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// mengambil semua user
function getAllUsers() {
    global $pdo;

    // mengambil semua data user
    $stmt = $pdo->query("SELECT * FROM pengguna ORDER BY dibuat_pada DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// menghapus user secara aman
function deleteUser($userId) {
    global $pdo;

    // memastikan id benar benar angka
    if (!ctype_digit((string)$userId)) {
        $_SESSION['last_error'] = "ID pengguna tidak valid.";
        return false;
    }

    $userId = intval($userId);

    // mulai transaksi database
    $pdo->beginTransaction();

    try {
        // menghapus komentar milik user
        $stmt = $pdo->prepare("DELETE FROM komentar WHERE id_pengguna = ?");
        $stmt->execute([$userId]);

        // menghapus laporan milik user
        $stmt = $pdo->prepare("DELETE FROM laporan WHERE id_pengguna = ?");
        $stmt->execute([$userId]);

        // menghapus tanggapan yang dibuat user
        $stmt = $pdo->prepare("DELETE FROM tanggapan WHERE id_pengguna = ?");
        $stmt->execute([$userId]);

        // menghapus informasi yang dibuat user
        $stmt = $pdo->prepare("DELETE FROM informasi WHERE id_pengguna = ?");
        $stmt->execute([$userId]);

        // menghapus data user utama
        $stmt = $pdo->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
        $stmt->execute([$userId]);

        // menyelesaikan transaksi
        $pdo->commit();
        return true;

    } catch (Exception $e) {
        // membatalkan transaksi apabila gagal
        $pdo->rollBack();
        $_SESSION['last_error'] = $e->getMessage();
        return false;
    }
}

// mengambil jumlah total informasi
function getTotalInformations() {
    global $pdo;

    // mengambil jumlah informasi
    $stmt = $pdo->query("SELECT COUNT(*) FROM informasi");
    return $stmt->fetchColumn();
}

// mengambil beberapa laporan terbaru
function getRecentReports($limit = 5) {
    global $pdo;

    // memastikan angka
    $limit = intval($limit);

    // mengambil laporan terbaru
    $stmt = $pdo->prepare("SELECT * FROM laporan ORDER BY dibuat_pada DESC LIMIT ?");
    $stmt->execute([$limit]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>