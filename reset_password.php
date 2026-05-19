<?php
// reset_password.php - Réinitialiser le mot de passe
require_once 'config.php';

$error = '';
$success = '';

// Vérifier le token
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Lien invalide. Aucun token fourni.");
}

// Vérifier si le token existe et n'a pas expiré
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_expire > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Lien invalide ou expiré. Veuillez faire une nouvelle demande.");
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    if (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        // Hasher le nouveau mot de passe
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        // Mettre à jour et effacer le token
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expire = NULL WHERE id = ?");
        $stmt->execute([$hashed, $user['id']]);
        
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe - Fitantanana Mpianatra</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">
                <h1>🔐 Nouveau mot de passe</h1>
                <p>Pour : <?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert success">
                    ✅ Mot de passe modifié avec succès !<br>
                    <a href="auth.php" style="color: white; font-weight: bold;">→ Se connecter</a>
                </div>
            <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>🔒 Nouveau mot de passe (min 6 caractères)</label>
                    <input type="password" name="password" class="form-control" required 
                           placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>🔒 Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" class="form-control" required 
                           placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary">
                    🔐 Modifier le mot de passe
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>