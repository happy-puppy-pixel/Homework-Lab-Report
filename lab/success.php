<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}

$username = $_SESSION['user'];
$auth_method = $_SESSION['auth_method'] ?? 'Unknown';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Réussie</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .success-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
        }
        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h1 {
            color: #28a745;
            margin-bottom: 20px;
        }
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon"></div>
        <h1>Connexion Réussie!</h1>
        <div class="user-info">
            <div class="info-row">
                <span class="label">Utilisateur:</span>
                <span class="value"><?php echo htmlspecialchars($username); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Méthode:</span>
                <span class="value"><?php echo htmlspecialchars($auth_method); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Heure:</span>
                <span class="value"><?php echo date('H:i:s'); ?></span>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</body>
</html>