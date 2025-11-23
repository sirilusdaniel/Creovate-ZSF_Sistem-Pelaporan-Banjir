<?php

// fungsi membersihkan teks agar tidak ada script berbahaya
function cleanChatText($value) {
    // membersihkan tag html dan spasi berlebih
    return trim(strip_tags($value));
}

// menyimpan pertanyaan chat
function saveChatQuestion($userId, $question) {
    global $pdo;

    // membersihkan input dari karakter berbahaya
    $safeQuestion = cleanChatText($question);

    // memastikan user id adalah angka
    $userId = intval($userId);

    $stmt = $pdo->prepare("
        INSERT INTO chat_ai (id_pengguna, pertanyaan) 
        VALUES (?, ?)
    ");

    return $stmt->execute([$userId, $safeQuestion]);
}

// menyimpan jawaban chat
function saveChatAnswer($chatId, $answer) {
    global $pdo;

    // membersihkan jawaban agar tidak ada script
    $safeAnswer = cleanChatText($answer);

    // memastikan chat id adalah angka
    $chatId = intval($chatId);

    $stmt = $pdo->prepare("
        UPDATE chat_ai 
        SET jawaban = ? 
        WHERE id_chat = ?
    ");

    return $stmt->execute([$safeAnswer, $chatId]);
}

// mengambil riwayat chat
function getChatHistory($userId, $limit = 10) {
    global $pdo;

    // memastikan user id adalah angka
    $userId = intval($userId);

    // memastikan limit adalah angka agar tidak bisa disalahgunakan
    $limit = intval($limit);
    if ($limit <= 0) {
        $limit = 10;
    }

    // query tanpa parameter untuk LIMIT karena PDO tidak menerima binding di posisi itu
    $query = "
        SELECT * 
        FROM chat_ai 
        WHERE id_pengguna = ? 
        ORDER BY dibuat_pada DESC 
        LIMIT $limit
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
