<?php
require_once '../config.php';
require_once '../auth.php';
requireLogin();

// fungsi membersihkan input teks
function cleanText($value) {
    return trim(strip_tags($value));
}

// memastikan hanya request POST yang diterima
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// mengambil aksi yang diminta
$action = cleanText($_POST['action'] ?? '');

if ($action === 'create_report' && $_SESSION['user_role'] === 'masyarakat') {

    $judul     = cleanText($_POST['judul'] ?? '');
    $latitude  = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';
    $deskripsi = cleanText($_POST['deskripsi'] ?? '');
    $foto      = $_FILES['foto'] ?? null;

    // validasi field wajib
    if ($judul === '' || $deskripsi === '') {
        $_SESSION['error_message'] = "Judul dan deskripsi tidak boleh kosong";
        header('Location: ../pages/masyarakat/lapor.php');
        exit();
    }

    // validasi koordinat agar bukan input aneh
    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        $_SESSION['error_message'] = "Koordinat lokasi tidak valid";
        header('Location: ../pages/masyarakat/lapor.php');
        exit();
    }

    // memproses laporan
    if (createReport($_SESSION['user_id'], $judul, $latitude, $longitude, $deskripsi, $foto)) {
        $_SESSION['success_message'] = "Laporan berhasil dikirim";
        header('Location: ../pages/masyarakat/home.php');
        exit();
    }

    $_SESSION['error_message'] = "Gagal mengirim laporan";
    header('Location: ../pages/masyarakat/lapor.php');
    exit();
}

if ($action === 'respond_report' && $_SESSION['user_role'] === 'pemerintah') {

    $reportId  = intval($_POST['id_laporan'] ?? 0);
    $status    = cleanText($_POST['status'] ?? '');
    $deskripsi = cleanText($_POST['deskripsi'] ?? '');
    $foto      = $_FILES['foto'] ?? null;

    // validasi ID laporan
    if ($reportId <= 0) {
        $_SESSION['error_message'] = "ID laporan tidak valid";
        header('Location: ../pages/pemerintah/home.php');
        exit();
    }

    // validasi deskripsi
    if ($deskripsi === '') {
        $_SESSION['error_message'] = "Deskripsi tanggapan tidak boleh kosong";
        header("Location: ../pages/pemerintah/tanggapi.php?id=$reportId");
        exit();
    }

    // validasi status
    $allowedStatus = ['ditanggapi', 'fiktif', 'valid'];
    if (!in_array($status, $allowedStatus)) {
        $_SESSION['error_message'] = "Status tanggapan tidak valid";
        header("Location: ../pages/pemerintah/tanggapi.php?id=$reportId");
        exit();
    }

    // memproses tanggapan
    if (respondToReport($_SESSION['user_id'], $reportId, $status, $deskripsi, $foto)) {
        $_SESSION['success_message'] = "Tanggapan berhasil dikirim";
        header('Location: ../pages/pemerintah/home.php');
        exit();
    }

    $_SESSION['error_message'] = "Gagal mengirim tanggapan";
    header("Location: ../pages/pemerintah/tanggapi.php?id=$reportId");
    exit();
}

$_SESSION['error_message'] = "Aksi tidak dikenal";
header('Location: ../index.php');
exit();