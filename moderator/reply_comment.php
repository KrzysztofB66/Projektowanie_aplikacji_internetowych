<?php
session_start();
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include ROOT_PATH . '/db.php';
include ROOT_PATH . '/includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu.</div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_id = (int)$_POST['comment_id'];
    $reply_content = trim($_POST['reply_content']);
    $moderator_id = $_SESSION['user_id'];

    if ($reply_content === '') {
        header("Location: " . BASE_URL . "/moderator/comments.php");
        exit;
    }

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
        // dodaj odpowiedź jako nowy komentarz
        $insert = $conn->prepare("INSERT INTO comments (game_id, user_id, content, status) VALUES (?, ?, ?, 'approved')");
        $insert->bind_param("iis", $data['game_id'], $moderator_id, $reply_content);
        $insert->execute();

        // powiadom autora
        $msg = "Moderator odpowiedział na Twój komentarz do gry '{$data['title']}'.";
        $type = "comment_reply";
        $ins_event = $conn->prepare("INSERT INTO events (user_id, actor_id, type, object_id, message) VALUES (?, ?, ?, ?, ?)");
        $ins_event->bind_param("iisis", $data['user_id'], $moderator_id, $type, $comment_id, $msg);
        $ins_event->execute();
    }
}

header("Location: " . BASE_URL . "/moderator/comments.php");
exit;
