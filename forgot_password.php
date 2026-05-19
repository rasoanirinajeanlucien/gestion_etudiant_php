<?php
// forgot_password.php - Mot de passe oublié
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
    if (!$email) {
        $error = "Email invalide";
    } else {
        $stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($user = $stmt->fetch()) {
            // Générer un token unique
            $token = bin2hex(random_bytes(32));
            $expire = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Sauvegarder le token dans la base
            $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expire = ? WHERE id = ?");
            $stmt->execute([$token, $expire, $user['id']]);
            
            // Créer le lien de réinitialisation
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/gest_etud_php/reset_password.php?token=" . $token;
            
            // En développement : sauvegarder dans un fichier log
            $logMessage = date('Y-m-d H:i:s') . " - " . $user['email'] . " - " . $resetLink . "\n";
            file_put_contents(__DIR__ . '/reset_links.log', $logMessage, FILE_APPEND);
            
            $success = "Un lien de réinitialisation a été envoyé à votre email.<br><small style='color: #666;'>En développement : <a href='" . $resetLink . "'>" . $resetLink . "</a></small>";
        } else {
            $error = "Aucun compte trouvé avec cet email";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Fitantanana Mpianatra</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">
                <h1>🎓 Fitantanana Mpianatra</h1>
                <p>Réinitialisation du mot de passe</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>📧 Votre adresse email</label>
                    <input type="email" name="email" class="form-control" required 
                           placeholder="exemple@email.com" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    📩 Envoyer le lien de réinitialisation
                </button>
            </form>
            <?php endif; ?>
            
            <div class="auth-footer">
                <p><a href="auth.php">← Retour à la connexion</a></p>
            </div>
        </div>
    </div>
</body>
</html>