<?php
// parametres.php - Paramètres du profil
require_once 'config.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

$user = getCurrentUser($pdo);
$success = '';
$error = '';

// Mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['change_password'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $telephone = htmlspecialchars($_POST['telephone'] ?? '');
    $bio = htmlspecialchars($_POST['bio'] ?? '');
    $filiere = htmlspecialchars($_POST['filiere'] ?? '');
    $niveau = $_POST['niveau'] ?? null;
    $adresse = htmlspecialchars($_POST['adresse'] ?? '');
    
    $photo = $user['photo'];
    
    // Gestion upload photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if ($photo != 'default.png') {
                @unlink('uploads/' . $photo);
            }
            $photo = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
        }
    }
    
    $stmt = $pdo->prepare("UPDATE users SET nom=?, telephone=?, bio=?, filiere=?, niveau=?, adresse=?, photo=? WHERE id=?");
    if ($stmt->execute([$nom, $telephone, $bio, $filiere, $niveau, $adresse, $photo, $_SESSION['user_id']])) {
        $_SESSION['user_nom'] = $nom;
        $_SESSION['user_photo'] = $photo;
        $success = "Profil mis à jour avec succès !";
        $user = getCurrentUser($pdo);
    } else {
        $error = "Erreur lors de la mise à jour";
    }
}

// Changement de mot de passe
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_new_password'];
    
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hashed, $_SESSION['user_id']]);
                $success = "Mot de passe modifié avec succès !";
            } else {
                $error = "Le mot de passe doit contenir au moins 6 caractères";
            }
        } else {
            $error = "Les mots de passe ne correspondent pas";
        }
    } else {
        $error = "Mot de passe actuel incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Fitantanana Mpianatra</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .settings-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .settings-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .settings-card h2 {
            color: #1f2937;
            margin-bottom: 24px;
            font-size: 20px;
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>🎓 Fitantanana Mpianatra</h2>
        </div>
        <div class="user-info">
            <img src="uploads/<?php echo htmlspecialchars($user['photo']); ?>" class="avatar" onerror="this.src='uploads/default.png'">
            <span><?php echo htmlspecialchars($user['nom']); ?></span>
            <a href="index.php" class="btn-settings">🏠 Accueil</a>
            <a href="logout.php" class="btn-logout">🚪 Déconnexion</a>
        </div>
    </nav>
    
    <div class="settings-container">
        <?php if ($success): ?>
            <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Photo de profil -->
        <div class="settings-card">
            <h2>🖼️ Photo de profil</h2>
            <form method="POST" enctype="multipart/form-data">
                <center>
                    <img src="uploads/<?php echo htmlspecialchars($user['photo']); ?>" class="profile-photo" onerror="this.src='uploads/default.png'">
                </center>
                <div class="form-group">
                    <label>Changer la photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary">📸 Mettre à jour la photo</button>
            </form>
        </div>
        
        <!-- Informations personnelles -->
        <div class="settings-card">
            <h2>👤 Informations personnelles</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                </div>
                <div class="form-group">
                    <label>📧 Email</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>
                <div class="form-group">
                    <label>📱 Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="<?php echo htmlspecialchars($user['telephone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>📚 Filière</label>
                    <input type="text" name="filiere" class="form-control" value="<?php echo htmlspecialchars($user['filiere'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>🎓 Niveau</label>
                    <select name="niveau" class="form-control">
                        <option value="">Sélectionner...</option>
                        <?php 
                        $niveaux = ['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat'];
                        foreach ($niveaux as $n): 
                        ?>
                            <option value="<?php echo $n; ?>" <?php echo ($user['niveau'] ?? '') == $n ? 'selected' : ''; ?>><?php echo $n; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>📍 Adresse</label>
                    <input type="text" name="adresse" class="form-control" value="<?php echo htmlspecialchars($user['adresse'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>📝 Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
            </form>
        </div>
        
        <!-- Changement de mot de passe -->
        <div class="settings-card">
            <h2>🔒 Changer le mot de passe</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le nouveau mot de passe</label>
                    <input type="password" name="confirm_new_password" class="form-control" required>
                </div>
                <button type="submit" name="change_password" class="btn btn-primary">🔐 Modifier le mot de passe</button>
            </form>
        </div>
    </div>
</body>
</html>