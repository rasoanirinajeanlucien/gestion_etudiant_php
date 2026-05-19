<?php
// profil_etudiant.php - Fiche détaillée d'un étudiant
require_once 'config.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

// Récupérer l'ID de l'étudiant
$etudiant_id = $_GET['id'] ?? 0;

// Récupérer les infos de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$etudiant_id]);
$etudiant = $stmt->fetch();

// Si l'étudiant n'existe pas
if (!$etudiant) {
    header('Location: index.php');
    exit();
}

$current_user = getCurrentUser($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - <?php echo htmlspecialchars($etudiant['nom']); ?> - Fitantanana Mpianatra</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .profil-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .profil-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            padding: 40px;
            color: white;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .profil-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .profil-avatar {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .profil-header h1 {
            font-size: 32px;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        
        .profil-header .niveau-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            padding: 6px 20px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 500;
            backdrop-filter: blur(4px);
            position: relative;
            z-index: 1;
        }
        
        .profil-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .info-card .info-icon {
            font-size: 36px;
            margin-bottom: 12px;
        }
        
        .info-card .info-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        
        .info-card .info-value {
            font-size: 18px;
            color: #1f2937;
            font-weight: 600;
        }
        
        .bio-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .bio-card h3 {
            color: #1f2937;
            font-size: 20px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .bio-card p {
            color: #4b5563;
            line-height: 1.8;
            font-size: 15px;
        }
        
        .btn-retour {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-retour:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }
        
        .info-complete {
            grid-column: 1 / -1;
        }
        
        @media (max-width: 768px) {
            .profil-grid {
                grid-template-columns: 1fr;
            }
            
            .profil-header {
                padding: 24px;
            }
            
            .profil-avatar {
                width: 140px;
                height: 140px;
            }
            
            .profil-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <h2>🎓 Fitantanana Mpianatra</h2>
        </div>
        <div class="user-info">
            <img src="uploads/<?php echo htmlspecialchars($current_user['photo']); ?>" class="avatar" onerror="this.src='uploads/default.png'" alt="Avatar">
            <span><?php echo htmlspecialchars($current_user['nom']); ?></span>
            <a href="parametres.php" class="btn-settings">⚙️ Paramètres</a>
            <a href="logout.php" class="btn-logout">🚪 Déconnexion</a>
        </div>
    </nav>
    
    <div class="profil-container">
        <!-- En-tête profil -->
        <div class="profil-header">
            <img src="uploads/<?php echo htmlspecialchars($etudiant['photo']); ?>" class="profil-avatar" onerror="this.src='uploads/default.png'" alt="Photo">
            <h1><?php echo htmlspecialchars($etudiant['nom']); ?></h1>
            <?php if ($etudiant['niveau']): ?>
                <span class="niveau-badge">🎓 <?php echo htmlspecialchars($etudiant['niveau']); ?></span>
            <?php endif; ?>
            <?php if ($etudiant['id'] == $current_user['id']): ?>
                <br><span class="niveau-badge" style="margin-top: 8px; background: rgba(255,255,255,0.4);">👤 C'est vous !</span>
            <?php endif; ?>
        </div>
        
        <!-- Grille d'informations -->
        <div class="profil-grid">
            <!-- Email -->
            <div class="info-card">
                <div class="info-icon">📧</div>
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo htmlspecialchars($etudiant['email']); ?></div>
            </div>
            
            <!-- Téléphone -->
            <div class="info-card">
                <div class="info-icon">📱</div>
                <div class="info-label">Téléphone</div>
                <div class="info-value"><?php echo htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné'); ?></div>
            </div>
            
            <!-- Filière -->
            <div class="info-card">
                <div class="info-icon">📚</div>
                <div class="info-label">Filière</div>
                <div class="info-value"><?php echo htmlspecialchars($etudiant['filiere'] ?? 'Non renseignée'); ?></div>
            </div>
            
            <!-- Niveau -->
            <div class="info-card">
                <div class="info-icon">🎓</div>
                <div class="info-label">Niveau d'études</div>
                <div class="info-value"><?php echo htmlspecialchars($etudiant['niveau'] ?? 'Non renseigné'); ?></div>
            </div>
            
            <!-- Date de naissance -->
            <div class="info-card">
                <div class="info-icon">🎂</div>
                <div class="info-label">Date de naissance</div>
                <div class="info-value">
                    <?php 
                    if ($etudiant['date_naissance']) {
                        $date = new DateTime($etudiant['date_naissance']);
                        echo $date->format('d/m/Y') . ' (' . $date->diff(new DateTime())->y . ' ans)';
                    } else {
                        echo 'Non renseignée';
                    }
                    ?>
                </div>
            </div>
            
            <!-- Adresse -->
            <div class="info-card">
                <div class="info-icon">📍</div>
                <div class="info-label">Adresse</div>
                <div class="info-value"><?php echo htmlspecialchars($etudiant['adresse'] ?? 'Non renseignée'); ?></div>
            </div>
            
            <!-- Date d'inscription -->
            <div class="info-card">
                <div class="info-icon">📅</div>
                <div class="info-label">Inscrit depuis</div>
                <div class="info-value">
                    <?php 
                    $date_inscription = new DateTime($etudiant['date_inscription']);
                    echo $date_inscription->format('d/m/Y');
                    ?>
                </div>
            </div>
            
            <!-- Statut -->
            <div class="info-card">
                <div class="info-icon">🟢</div>
                <div class="info-label">Statut</div>
                <div class="info-value" style="text-transform: capitalize;">
                    <?php echo htmlspecialchars($etudiant['statut'] ?? 'actif'); ?>
                </div>
            </div>
        </div>
        
        <!-- Bio -->
        <?php if ($etudiant['bio']): ?>
        <div class="bio-card">
            <h3>📝 À propos</h3>
            <p><?php echo nl2br(htmlspecialchars($etudiant['bio'])); ?></p>
        </div>
        <?php endif; ?>
        
        <!-- Bouton retour -->
        <div style="text-align: center;">
            <a href="index.php" class="btn-retour">← Retour au tableau de bord</a>
            <?php if ($etudiant['id'] == $current_user['id']): ?>
                <a href="parametres.php" class="btn-retour" style="margin-left: 12px;">⚙️ Modifier mon profil</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>