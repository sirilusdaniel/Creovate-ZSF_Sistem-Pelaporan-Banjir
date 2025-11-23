<?php

// membersihkan teks agar tidak membawa tag html berbahaya
function cleanFaqText($value) {
    return trim(strip_tags($value));
}

// mengambil semua data faq
function getAllFAQs() {
    global $pdo;

    $stmt = $pdo->query("
        SELECT * 
        FROM faq 
        ORDER BY dibuat_pada DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// menambahkan data faq baru
function createFAQ($pertanyaan, $jawaban) {
    global $pdo;

    // membersihkan input agar aman
    $safePertanyaan = cleanFaqText($pertanyaan);
    $safeJawaban    = cleanFaqText($jawaban);

    $stmt = $pdo->prepare("
        INSERT INTO faq (pertanyaan, jawaban) 
        VALUES (?, ?)
    ");

    return $stmt->execute([$safePertanyaan, $safeJawaban]);
}

// memperbarui faq tertentu
function updateFAQ($faqId, $pertanyaan, $jawaban) {
    global $pdo;

    // memastikan id angka agar aman
    $faqId = intval($faqId);

    // membersihkan input
    $safePertanyaan = cleanFaqText($pertanyaan);
    $safeJawaban    = cleanFaqText($jawaban);

    $stmt = $pdo->prepare("
        UPDATE faq 
        SET pertanyaan = ?, jawaban = ? 
        WHERE id_faq = ?
    ");

    return $stmt->execute([$safePertanyaan, $safeJawaban, $faqId]);
}

// menghapus faq berdasarkan id
function deleteFAQ($faqId) {
    global $pdo;

    // memastikan id adalah angka
    $faqId = intval($faqId);

    $stmt = $pdo->prepare("
        DELETE FROM faq 
        WHERE id_faq = ?
    ");

    return $stmt->execute([$faqId]);
}
?>