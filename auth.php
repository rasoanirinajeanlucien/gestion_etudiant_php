<?php
// auth.php - Page d'authentification unique (connexion + inscription)
require_once 'config.php';

// Rediriger si déjà connecté
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

// TRAITEMENT DE L'INSCRIPTION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $filiere = htmlspecialchars($_POST['filiere'] ?? '');
    $niveau = $_POST['niveau'] ?? null;
    $adresse = htmlspecialchars($_POST['adresse'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? null;
    $bio = htmlspecialchars($_POST['bio'] ?? '');
    
    // Validations
    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs obligatoires (Nom, Email, Mot de passe)";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (!$email) {
        $error = "Email invalide";
    } else {
        // Gestion photo
        $photo = 'default.png';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                    $error = "La photo ne doit pas dépasser 5MB";
                } else {
                    $photo = uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
                }
            } else {
                $error = "Format d'image non autorisé. Utilisez : JPG, PNG, GIF, WEBP";
            }
        }
        
        // Si pas d'erreur, continuer l'inscription
        if (empty($error)) {
            // Vérifier si email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = "Cet email est déjà utilisé";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, photo, telephone, filiere, niveau, adresse, date_naissance, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$nom, $email, $hashed, $photo, $telephone, $filiere, $niveau, $adresse, $date_naissance, $bio])) {
                    $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
                } else {
                    $error = "Erreur lors de l'inscription. Veuillez réessayer.";
                }
            }
        }
    }
}

// TRAITEMENT DE LA CONNEXION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (!$email || empty($password)) {
        $error = "Veuillez remplir tous les champs";
    } elseif ($email) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_photo'] = $user['photo'];
            
            // Mettre à jour la dernière connexion
            $stmt = $pdo->prepare("UPDATE users SET derniere_connexion = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            header('Location: index.php');
            exit();
        } else {
            $error = "Email ou mot de passe incorrect";
        }
    } else {
        $error = "Email invalide";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitantanana Mpianatra - Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">
                <h1>🎓 Fitantanana Mpianatra</h1>
                <p>Plateforme de gestion étudiante</p>
            </div>
            
            <!-- Tabs -->
            <div class="auth-tabs">
                <button class="tab-btn active" onclick="showTab('login')">🔐 Connexion</button>
                <button class="tab-btn" onclick="showTab('register')">📝 Inscription</button>
            </div>
            
            <!-- Formulaire CONNEXION -->
            <div id="login-tab" class="tab-pane active">
                <?php if ($error && isset($_POST['login'])): ?>
                    <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success && !isset($_POST['login'])): ?>
                    <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="login" value="1">
                    <div class="form-group">
                        <label>📧 Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="exemple@email.com">
                    </div>
                    <div class="form-group">
                        <label>🔒 Mot de passe</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                </form>
                <div class="auth-footer">
                    <p><a href="forgot_password.php">Mot de passe oublié ?</a></p>
                    <p>Pas encore de compte ? <a href="#" onclick="showTab('register')">Inscrivez-vous</a></p>
                </div>
            </div>
            
            <!-- Formulaire INSCRIPTION -->
            <div id="register-tab" class="tab-pane">
                <?php if ($error && isset($_POST['register'])): ?>
                    <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success && isset($_POST['register'])): ?>
                    <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="register" value="1">
                    
                    <div class="form-group">
                        <label>👤 Nom complet *</label>
                        <input type="text" name="nom" class="form-control" required placeholder="Jean Dupont">
                    </div>
                    
                    <div class="form-group">
                        <label>📧 Email *</label>
                        <input type="email" name="email" class="form-control" required placeholder="jean@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>📱 Téléphone</label>
                        <input type="text" name="telephone" class="form-control" placeholder="034 XX XXX XX">
                    </div>
                    
                    <div class="form-group">
                        <label>📚 Filière</label>
                        <input type="text" name="filiere" class="form-control" placeholder="Ex: Informatique, Gestion...">
                    </div>
                    
                    <div class="form-group">
                        <label>🎓 Niveau d'études</label>
                        <select name="niveau" class="form-control">
                            <option value="">-- Sélectionner --</option>
                            <option value="L1">L1 - Licence 1</option>
                            <option value="L2">L2 - Licence 2</option>
                            <option value="L3">L3 - Licence 3</option>
                            <option value="M1">M1 - Master 1</option>
                            <option value="M2">M2 - Master 2</option>
                            <option value="Doctorat">Doctorat</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>📍 Adresse</label>
                        <input type="text" name="adresse" class="form-control" placeholder="Votre adresse">
                    </div>
                    
                    <div class="form-group">
                        <label>🎂 Date de naissance</label>
                        <input type="date" name="date_naissance" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>📝 Bio</label>
                        <textarea name="bio" class="form-control" rows="2" placeholder="Parlez-nous un peu de vous..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>🖼️ Photo de profil</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small style="color: rgba(255,255,255,0.7);">Formats : JPG, PNG, GIF, WEBP - Max 5MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>🔒 Mot de passe * (min 6 caractères)</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    
                    <div class="form-group">
                        <label>🔒 Confirmation du mot de passe *</label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="••••••••">
                    </div>
                    
                    <small style="color: rgba(255,255,255,0.7);">* Champs obligatoires</small>
                    
                    <button type="submit" class="btn btn-primary">Créer mon compte</button>
                </form>
                <div class="auth-footer">
                    <p>Déjà un compte ? <a href="#" onclick="showTab('login')">Connectez-vous</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tab) {
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tab + '-tab').classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>