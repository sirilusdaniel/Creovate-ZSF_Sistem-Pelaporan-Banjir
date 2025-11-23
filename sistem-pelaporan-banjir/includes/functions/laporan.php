<?php

function getTotalReports() {
    global $pdo;
    // mengambil jumlah semua laporan
    $stmt = $pdo->query("SELECT COUNT(*) FROM laporan");
    return $stmt->fetchColumn();
}

function getRespondedReports() {
    global $pdo;
    // mengambil jumlah laporan yang sudah ditanggapi
    $stmt = $pdo->query("SELECT COUNT(*) FROM laporan WHERE status != 'menunggu'");
    return $stmt->fetchColumn();
}

function getPendingReports() {
    global $pdo;
    // mengambil jumlah laporan yang belum diproses
    $stmt = $pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'menunggu'");
    return $stmt->fetchColumn();
}

function getTotalReportsByUser($userId) {
    global $pdo;
    // memastikan id user berupa angka
    $userId = intval($userId);

    // mengambil total laporan milik user
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM laporan WHERE id_pengguna = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

function getRespondedReportsByUser($userId) {
    global $pdo;
    // memastikan angka benar
    $userId = intval($userId);

    // mengambil laporan yang sudah ditanggapi oleh user
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM laporan WHERE id_pengguna = ? AND status != 'menunggu'");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

function getPendingReportsByUser($userId) {
    global $pdo;
    // memastikan data numeric
    $userId = intval($userId);

    // mengambil jumlah laporan yang masih menunggu
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM laporan WHERE id_pengguna = ? AND status = 'menunggu'");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

function getRecentReportsByUser($userId, $limit = 5) {
    global $pdo;
    // memastikan dua data numeric
    $userId = intval($userId);
    $limit  = intval($limit);

    // mengambil beberapa laporan terbaru milik user
    $stmt = $pdo->prepare("SELECT * FROM laporan WHERE id_pengguna = ? ORDER BY dibuat_pada DESC LIMIT ?");
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRecentPendingReports($limit = 5) {
    global $pdo;
    // memastikan data numeric
    $limit = intval($limit);

    // mengambil laporan terbaru yang belum diproses
    $stmt = $pdo->prepare("SELECT * FROM laporan WHERE status = 'menunggu' ORDER BY dibuat_pada DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRecentResponses($limit = 3) {
    global $pdo;
    // memastikan batas angka
    $limit = intval($limit);

    // mengambil tanggapan terbaru
    $stmt = $pdo->prepare("
        SELECT t.* 
        FROM tanggapan t 
        JOIN laporan l ON t.id_laporan = l.id_laporan 
        ORDER BY t.dibuat_pada DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getReportById($reportId) {
    global $pdo;
    // memastikan id valid
    $reportId = intval($reportId);

    // mengambil data laporan berdasarkan id
    $stmt = $pdo->prepare("SELECT * FROM laporan WHERE id_laporan = ?");
    $stmt->execute([$reportId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getResponseForReport($reportId) {
    global $pdo;
    // memastikan id valid
    $reportId = intval($reportId);

    // mengambil tanggapan dari laporan
    $stmt = $pdo->prepare("SELECT * FROM tanggapan WHERE id_laporan = ?");
    $stmt->execute([$reportId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function respondToReport($userId, $reportId, $status, $deskripsi, $foto = null) {
    global $pdo;

    // memastikan id berbentuk angka
    $userId   = intval($userId);
    $reportId = intval($reportId);

    // membersihkan deskripsi untuk mencegah script
    $deskripsi = trim($deskripsi);

    // menyiapkan nama foto awal
    $pathFoto = null;

    // memproses foto jika ada
    if ($foto && $foto['error'] === UPLOAD_ERR_OK) {

        // memastikan ekstensi aman
        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

        // memastikan tidak ada injeksi path file
        if (preg_match('/^[a-z0-9]+$/i', $ext)) {

            $filename = 'response_' . $userId . '_' . time() . '.' . $ext;
            $targetPath = UPLOAD_TANGGAPAN . $filename;

            // memastikan tipe file sesuai
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($foto['type'], $allowedTypes)) {
                if ($foto['size'] <= 2 * 1024 * 1024) {
                    move_uploaded_file($foto['tmp_name'], $targetPath);
                    $pathFoto = $filename;
                }
            }
        }
    }

    // mulai transaksi
    $pdo->beginTransaction();

    try {

        // menyimpan tanggapan ke database
        $stmt = $pdo->prepare("
            INSERT INTO tanggapan (id_laporan, id_pengguna, status, deskripsi, path_foto) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$reportId, $userId, $status, $deskripsi, $pathFoto]);

        // memperbarui status laporan
        $stmt = $pdo->prepare("UPDATE laporan SET status = ? WHERE id_laporan = ?");
        $stmt->execute([$status, $reportId]);

        // menyelesaikan transaksi
        $pdo->commit();
        return true;

    } catch (Exception $e) {

        // membatalkan transaksi jika ada kesalahan
        $pdo->rollBack();
        return false;
    }
}

function createReport($userId, $judul, $latitude, $longitude, $deskripsi, $foto = null) {
    global $pdo;

    // membersihkan input untuk keamanan XSS
    $judul     = trim($judul);
    $deskripsi = trim($deskripsi);

    // memastikan id numeric
    $userId = intval($userId);

    // memproses file foto
    $pathFoto = null;

    if ($foto && $foto['error'] === UPLOAD_ERR_OK) {

        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

        // memastikan nama file tidak mengandung karakter berbahaya
        if (preg_match('/^[a-z0-9]+$/i', $ext)) {

            $filename = 'report_' . $userId . '_' . time() . '.' . $ext;
            $targetPath = UPLOAD_LAPORAN . $filename;

            // memeriksa tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($foto['type'], $allowedTypes) && $foto['size'] <= 2 * 1024 * 1024) {

                if (move_uploaded_file($foto['tmp_name'], $targetPath)) {
                    $pathFoto = $filename;
                }
            }
        }
    }

    try {

        // memasukkan laporan baru
        $stmt = $pdo->prepare("
            INSERT INTO laporan (id_pengguna, judul, latitude, longitude, deskripsi, path_foto)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $userId,
            $judul,
            $latitude,
            $longitude,
            $deskripsi,
            $pathFoto
        ]);

    } catch (PDOException $e) {

        // mencatat kesalahan database
        error_log("Error creating report: " . $e->getMessage());
        return false;
    }
}

?>