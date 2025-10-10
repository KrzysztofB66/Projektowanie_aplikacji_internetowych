<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // jeśli nie ma zalogowanego użytkownika
    $_SESSION['role'] = 'guest'; // gość
}
?>