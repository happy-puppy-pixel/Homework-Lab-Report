<?php
// login_https.php - Authentification sécurisée HTTPS
session_start();

// Vérifier que la connexion est en HTTPS
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}

// Utilisation de password_hash() (meilleure pratique que MD5)
$valid_username = "admin";
// Hash généré avec: password_hash("password123", PASSWORD_BCRYPT)
$valid_password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Log sécurisé (ne pas logger le mot de passe)
    error_log("HTTPS Login Attempt - Username: $username");
    
    if ($username === $valid_username && password_verify($password, $valid_password_hash)) {
        $_SESSION['user'] = $username;
        $_SESSION['auth_method'] = 'HTTPS';
        header("Location: success.php");
        exit();
    } else {
        header("Location: index_https.html?error=1");
        exit();
    }
}
?>