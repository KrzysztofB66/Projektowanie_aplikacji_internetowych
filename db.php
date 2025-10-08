<?php
$servername = "localhost";
$username = "root";   
$password = "";
$dbname = "galeria_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Błąd połączenia z bazą: " . $conn->connect_error);
}
?>
