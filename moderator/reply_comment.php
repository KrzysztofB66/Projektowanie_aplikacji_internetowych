<?php
include '../db.php';
include '../includes/auth.php'; 
requireLogin(); 

if ($user['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu.</div>");
}

$moderator_id = $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = (int)($_POST['comment_id'] ?? 0);
    $reply_content = trim($_POST['reply_content'] ?? '');

    if ($reply_content === '') {
        header("Location: " . BASE_URL . "/moderator/comments.php");
        exit;
    }

    // Pobranie komentarza i gry
    $stmt = $conn->prepare("
        SELECT c.game_id, c.user_id, g.title
        FROM comments c
        JOIN games g ON c.game_id = g.id
        WHERE c.id = ?
    ");
    $stmt->bind_param("i", $comment_id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if ($data) {
        // Dodaj odpowiedź jako nowy komentarz zatwierdzony od razu
        $insert = $conn->prepare("
            INSERT INTO comments (game_id, user_id, content, status)
            VALUES (?, ?, ?, 'approved')
        ");
        $insert->bind_param("iis", $data['game_id'], $moderator_id, $reply_content);
        $insert->execute();

        // Powiadom autora komentarza
        $msg = "Moderator odpowiedział na Twój komentarz do gry '{$data['title']}'.";
        $type = "comment_reply";
        $ins_event = $conn->prepare("
            INSERT INTO events (user_id, actor_id, type, object_id, message)
            VALUES (?, ?, ?, ?, ?)
        ");
        $ins_event->bind_param("iisis", $data['user_id'], $moderator_id, $type, $comment_id, $msg);
        $ins_event->execute();
    }
}

header("Location: " . BASE_URL . "/moderator/comments.php");
exit;
