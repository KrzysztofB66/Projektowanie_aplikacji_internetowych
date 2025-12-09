<?php
if (!function_exists('generateToken')) {
    function generateToken() {
        return bin2hex(random_bytes(32));
    }

    function saveUserToken($conn, $userId, $token) {
        $stmt = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
        $stmt->bind_param("si", $token, $userId);
        $stmt->execute();
    }

    function clearUserToken($conn, $token) {
        $stmt = $conn->prepare("UPDATE users SET remember_token = NULL WHERE remember_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
    }

    function getUserByToken($conn, $token) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE remember_token = ? LIMIT 1");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>