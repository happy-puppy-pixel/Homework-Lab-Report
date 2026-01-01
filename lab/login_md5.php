<?php
// login_md5.php - Authentification avec MD5
session_start();

// Hash MD5 du mot de passe "password123"
$valid_username = "admin";
$valid_password_hash = "482c811da5d5b4bc6d497ffa98491e38"; // MD5 de "password123"

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password_hash = md5($password);
    
    // Log pour démonstration
    error_log("MD5 Login Attempt - Username: $username, Password Hash: $password_hash");
    
    if ($username === $valid_username && $password_hash === $valid_password_hash) {
        $_SESSION['user'] = $username;
        $_SESSION['auth_method'] = 'MD5';
        header("Location: success.php");
        exit();
    } else {
        header("Location: index_md5.html?error=1");
        exit();
    }
}
?>