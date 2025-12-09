<?php
include 'includes/auth.php'; 
include 'db.php';

if (!$user) {
    header("Location: login.php");
    exit;
}

$user_id = $user['id'];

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
    $user['username'] = $username;
    $user['email'] = $email;
    $user['street'] = $street;
    $user['house_number'] = $house_number;
    $user['city'] = $city;
    $user['postal_code'] = $postal_code;
    $user['phone'] = $phone;
    if (!empty($password)) {
        $user['password_hash'] = $password_hash;
    }

    header("Location: profile.php?updated=1");
    exit;
} else {
    echo "<div class='container mt-5 text-danger'>Błąd przy aktualizacji danych.</div>";
}
?>