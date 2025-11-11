<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$street = trim($_POST['street']);
$house_number = trim($_POST['house_number']);
$city = trim($_POST['city']);
$postal_code = trim($_POST['postal_code']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];

if (!empty($password)) {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET username=?, email=?, street=?, house_number=?, city=?, postal_code=?, phone=?, password_hash=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $username, $email, $street, $house_number, $city, $postal_code, $phone, $password_hash, $user_id);
} else {
    $sql = "UPDATE users SET username=?, email=?, street=?, house_number=?, city=?, postal_code=?, phone=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $username, $email, $street, $house_number, $city, $postal_code, $phone, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['username'] = $username;
    header("Location: profile.php?updated=1");
    exit;
} else {
    echo "<div class='container mt-5 text-danger'>❌ Błąd przy aktualizacji danych.</div>";
}
