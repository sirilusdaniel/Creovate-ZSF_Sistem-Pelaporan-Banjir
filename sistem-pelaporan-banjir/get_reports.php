<?php
require_once __DIR__ . '/includes/config.php';

// mengatur tipe konten json untuk memastikan browser membaca data json
header('Content-Type: application/json; charset=utf-8');

// mengizinkan akses lintas domain jika dibutuhkan oleh aplikasi peta
header('Access-Control-Allow-Origin: *');

try {
    // menyiapkan query untuk mengambil data laporan beserta nama pelapor
    $stmt = $pdo->query("
        SELECT l.*, p.nama_lengkap 
        FROM laporan l
        JOIN pengguna p ON l.id_pengguna = p.id_pengguna
        ORDER BY l.dibuat_pada DESC
    ");

    // mengambil seluruh hasil dalam bentuk array asosiatif
    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // jika tidak ada laporan maka kirim pesan kosong
    if (empty($reports)) {
        echo json_encode(['message' => 'No reports found']);
        exit;
    }

    // membersihkan data sebelum dikirim ke frontend
    $result = array_map(function ($report) {

        // mengamankan teks agar tidak bisa menjalankan script di popup peta
        $safeJudul = htmlspecialchars($report['judul'], ENT_QUOTES, 'UTF-8');
        $safeDeskripsi = htmlspecialchars($report['deskripsi'], ENT_QUOTES, 'UTF-8');
        $safeNama = htmlspecialchars($report['nama_lengkap'], ENT_QUOTES, 'UTF-8');

        return [
            'id_laporan' => (int)$report['id_laporan'],
            'latitude' => (float)$report['latitude'],
            'longitude' => (float)$report['longitude'],
            'judul' => $safeJudul,
            'deskripsi' => $safeDeskripsi,
            'status' => $report['status'],
            'path_foto' => $report['path_foto'],
            'dibuat_pada' => $report['dibuat_pada'],
            'nama_lengkap' => $safeNama
        ];
    }, $reports);

    // mengirimkan data dalam format json
    echo json_encode($result, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // mengatur kode error http
    http_response_code(500);

    // mengirim error tanpa membocorkan detail sensitif
    echo json_encode([
        'error' => true,
        'message' => 'Terjadi kesalahan pada database'
    ]);

    // menyimpan log detail error untuk kebutuhan debugging
    error_log("Database error in get_reports.php: " . $e->getMessage());
}
?>