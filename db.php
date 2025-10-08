<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portal_gry";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Błąd połączenia z bazą: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>