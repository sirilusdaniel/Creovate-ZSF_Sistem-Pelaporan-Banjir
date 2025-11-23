<?php

// fungsi mengambil semua informasi
function getAllInformations() {
    global $pdo;

    // memastikan query langsung aman karena tidak pakai input pengguna
    $stmt = $pdo->query("SELECT i.*, p.nama_lengkap 
                         FROM informasi i 
                         JOIN pengguna p ON i.id_pengguna = p.id_pengguna 
                         ORDER BY i.dibuat_pada DESC");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fungsi mengambil informasi terbaru
function getRecentInformations($limit = 3) {
    global $pdo;

    // memastikan limit berupa angka untuk mencegah injection
    $limit = intval($limit);

    $stmt = $pdo->prepare("SELECT i.*, p.nama_lengkap 
                           FROM informasi i 
                           JOIN pengguna p ON i.id_pengguna = p.id_pengguna 
                           ORDER BY i.dibuat_pada DESC 
                           LIMIT ?");
    $stmt->execute([$limit]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fungsi mengambil informasi berdasarkan user
function getInformationsByUser($userId) {
    global $pdo;

    // memastikan id berupa angka agar mencegah injection
    $userId = intval($userId);

    $stmt = $pdo->prepare("SELECT * FROM informasi 
                           WHERE id_pengguna = ? 
                           ORDER BY dibuat_pada DESC");
    $stmt->execute([$userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fungsi mengambil detail informasi
function getInformationById($infoId) {
    global $pdo;

    // memastikan id berupa angka
    $infoId = intval($infoId);

    $stmt = $pdo->prepare("SELECT * FROM informasi WHERE id_informasi = ?");
    $stmt->execute([$infoId]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// fungsi membuat informasi baru
function createInformation($userId, $judul, $konten, $foto = null) {
    global $pdo;

    // menghindari path traversal dan memastikan nama file aman
    $pathFoto = null;

    if ($foto && $foto['error'] === UPLOAD_ERR_OK) {

        // memastikan hanya ekstensi aman
        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowedExt)) {

            // memastikan nama file aman
            $filename = 'info_' . intval($userId) . '_' . time() . '.' . $ext;

            $targetPath = UPLOAD_INFORMASI . $filename;

            // cek tipe mime agar tidak bisa upload file berbahaya
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $foto['tmp_name']);
            finfo_close($finfo);

            $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($mime, $allowedMime)) {

                if (move_uploaded_file($foto['tmp_name'], $targetPath)) {
                    $pathFoto = $filename;
                }
            }
        }
    }

    // simpan ke db
    $stmt = $pdo->prepare("INSERT INTO informasi (id_pengguna, judul, konten, path_foto) 
                           VALUES (?, ?, ?, ?)");

    return $stmt->execute([
        intval($userId),
        $judul,
        $konten,
        $pathFoto
    ]);
}

// fungsi update informasi
function updateInformation($infoId, $judul, $konten, $foto = null, $currentFoto = null) {
    global $pdo;

    // memastikan angka aman
    $infoId = intval($infoId);
    $pathFoto = $currentFoto;

    // handle upload foto
    if ($foto && $foto['error'] === UPLOAD_ERR_OK) {

        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowedExt)) {

            $filename = 'info_' . intval($infoId) . '_' . time() . '.' . $ext;

            $targetPath = UPLOAD_INFORMASI . $filename;

            // memastikan mime type aman
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $foto['tmp_name']);
            finfo_close($finfo);

            $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($mime, $allowedMime)) {

                if (move_uploaded_file($foto['tmp_name'], $targetPath)) {

                    // menghapus foto lama secara aman
                    if ($currentFoto && preg_match('/^[a-zA-Z0-9_\-\.]+$/', $currentFoto)) {
                        $oldPath = UPLOAD_INFORMASI . $currentFoto;
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }

                    $pathFoto = $filename;
                }
            }
        }
    }

    // update data
    $stmt = $pdo->prepare("UPDATE informasi 
                           SET judul = ?, konten = ?, path_foto = ?, diperbarui_pada = CURRENT_TIMESTAMP
                           WHERE id_informasi = ?");

    return $stmt->execute([
        $judul,
        $konten,
        $pathFoto,
        $infoId
    ]);
}

// fungsi menghapus informasi
function deleteInformation($infoId) {
    global $pdo;

    $infoId = intval($infoId);

    $pdo->beginTransaction();

    try {
        $info = getInformationById($infoId);

        // hapus komentar lebih dulu
        $stmt = $pdo->prepare("DELETE FROM komentar WHERE id_informasi = ?");
        $stmt->execute([$infoId]);

        // hapus informasi
        $stmt = $pdo->prepare("DELETE FROM informasi WHERE id_informasi = ?");
        $stmt->execute([$infoId]);

        // hapus foto bila ada
        if ($info && $info['path_foto'] && preg_match('/^[a-zA-Z0-9_\-\.]+$/', $info['path_foto'])) {
            $filePath = UPLOAD_INFORMASI . $info['path_foto'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $pdo->commit();
        return true;

    } catch (Exception $e) {

        $pdo->rollBack();
        return false;
    }
}

// fungsi ambil komentar
function getCommentsForInformation($infoId) {
    global $pdo;

    $infoId = intval($infoId);

    $stmt = $pdo->prepare("SELECT k.*, p.nama_lengkap, p.foto_profil 
                           FROM komentar k 
                           JOIN pengguna p ON k.id_pengguna = p.id_pengguna 
                           WHERE k.id_informasi = ? 
                           ORDER BY k.dibuat_pada ASC");
    $stmt->execute([$infoId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// fungsi hitung komentar
function getCommentCountForInformation($infoId) {
    global $pdo;

    $infoId = intval($infoId);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM komentar WHERE id_informasi = ?");
    $stmt->execute([$infoId]);

    return $stmt->fetchColumn();
}

// fungsi tambah komentar
function addComment($userId, $infoId, $konten) {
    global $pdo;

    return $stmt = $pdo->prepare("INSERT INTO komentar (id_informasi, id_pengguna, konten) 
                                  VALUES (?, ?, ?)")
                       ->execute([
                            intval($infoId),
                            intval($userId),
                            $konten
                        ]);
}

?>