<?php
require_once '../config.php';
require_once '../auth.php';
requireLogin();

// fungsi untuk memeriksa apakah role punya izin
function canManageInformation() {
    // hanya pemerintah dan admin yang boleh membuat atau mengubah informasi
    return in_array($_SESSION['user_role'], ['pemerintah', 'admin']);
}

// fungsi untuk membersihkan input teks
function cleanText($value) {
    // mencegah script dan karakter aneh masuk
    return trim(strip_tags($value));
}

// memastikan hanya request POST yang diproses
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// mengambil aksi dengan aman
$action = cleanText($_POST['action'] ?? '');

if ($action === 'create_information' && canManageInformation()) {

    $judul  = cleanText($_POST['judul'] ?? '');
    $konten = cleanText($_POST['konten'] ?? '');
    $foto   = $_FILES['foto'] ?? null;

    // validasi input wajib
    if ($judul === '' || $konten === '') {
        $_SESSION['error_message'] = "Judul dan konten tidak boleh kosong";
        header('Location: ../pages/pemerintah/informasi.php');
        exit();
    }

    // memproses data dan memanggil fungsi createInformation
    if (createInformation($_SESSION['user_id'], $judul, $konten, $foto)) {
        $_SESSION['success_message'] = "Informasi berhasil dipublikasikan";
    } else {
        $_SESSION['error_message'] = "Gagal mempublikasikan informasi";
    }

    header('Location: ../pages/pemerintah/informasi.php');
    exit();
}

if ($action === 'update_information' && canManageInformation()) {

    $infoId      = intval($_POST['id_informasi'] ?? 0); // memastikan angka
    $judul       = cleanText($_POST['judul'] ?? '');
    $konten      = cleanText($_POST['konten'] ?? '');
    $currentFoto = cleanText($_POST['current_foto'] ?? '');
    $foto        = $_FILES['foto'] ?? null;

    // validasi dasar
    if ($infoId <= 0 || $judul === '' || $konten === '') {
        $_SESSION['error_message'] = "Semua field wajib diisi";
        header("Location: ../pages/pemerintah/informasi.php");
        exit();
    }

    // proses update
    if (updateInformation($infoId, $judul, $konten, $foto, $currentFoto)) {
        $_SESSION['success_message'] = "Informasi berhasil diperbarui";
    } else {
        $_SESSION['error_message'] = "Gagal memperbarui informasi";
    }

    header('Location: ../pages/pemerintah/informasi.php');
    exit();
}

if ($action === 'delete_information' && canManageInformation()) {

    $infoId = intval($_POST['id_informasi'] ?? 0);

    if ($infoId <= 0) {
        $_SESSION['error_message'] = "ID informasi tidak valid";
        header('Location: ../pages/pemerintah/informasi.php');
        exit();
    }

    if (deleteInformation($infoId)) {
        $_SESSION['success_message'] = "Informasi berhasil dihapus";
    } else {
        $_SESSION['error_message'] = "Gagal menghapus informasi";
    }

    header('Location: ../pages/pemerintah/informasi.php');
    exit();
}

if ($action === 'add_comment') {

    $infoId   = intval($_POST['id_informasi'] ?? 0); // memastikan integer
    $komentar = cleanText($_POST['komentar'] ?? '');

    // validasi komentar
    if ($infoId <= 0 || $komentar === '') {
        $_SESSION['error_message'] = "Komentar tidak boleh kosong";
        header("Location: ../pages/masyarakat/informasi.php#info-$infoId");
        exit();
    }

    // menyimpan komentar
    if (addComment($_SESSION['user_id'], $infoId, $komentar)) {
        $_SESSION['success_message'] = "Komentar berhasil dikirim";
    } else {
        $_SESSION['error_message'] = "Gagal mengirim komentar";
    }

    header("Location: ../pages/masyarakat/informasi.php#info-$infoId");
    exit();
}
$_SESSION['error_message'] = "Aksi tidak dikenali";
header('Location: ../index.php');
exit();