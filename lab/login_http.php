<?php
// login_http.php - Authentification en texte clair
session_start();

// Credentials en dur (pour démonstration)
$valid_username = "admin";
$valid_password = "password123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Log pour démonstration
    error_log("HTTP Login Attempt - Username: $username, Password: $password");
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['user'] = $username;
        $_SESSION['auth_method'] = 'HTTP';
        header("Location: success.php");
        exit();
    } else {
        header("Location: index.html?error=1");
        exit();
    }
}
?>