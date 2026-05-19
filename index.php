<?php
// index.php - Tableau de bord Fitantanana Mpianatra
require_once 'config.php';

$current_user = getCurrentUser($pdo);

// Rediriger vers auth.php si non connecté
if (!$current_user) {
    header('Location: auth.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitantanana Mpianatra - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <!-- Barre de navigation -->
        <nav class="navbar">
            <div class="logo">
                <h2>🎓 Fitantanana Mpianatra</h2>
            </div>
            <div class="user-info">
                <img src="uploads/<?php echo htmlspecialchars($current_user['photo']); ?>" 
                     class="avatar" 
                     onerror="this.src='uploads/default.png'"
                     alt="Photo de profil">
                <span><?php echo htmlspecialchars($current_user['nom']); ?></span>
                <a href="parametres.php" class="btn-settings">⚙️ Paramètres</a>
                <a href="logout.php" class="btn-logout">🚪 Déconnexion</a>
            </div>
        </nav>
        
        <div class="container">
            <!-- Bannière de bienvenue -->
            <div class="welcome-banner">
                <h1>Bonjour, <?php echo htmlspecialchars($current_user['nom']); ?> ! 👋</h1>
                <p>Bienvenue sur votre espace de gestion étudiante</p>
            </div>
            
            <!-- Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3 id="totalStudents">0</h3>
                        <p>Étudiants</p>
                    </div>
                    <div class="stat-icon">👨‍🎓</div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Cours actifs</p>
                    </div>
                    <div class="stat-icon">📚</div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>85%</h3>
                        <p>Présence moyenne</p>
                    </div>
                    <div class="stat-icon">📊</div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>4.2</h3>
                        <p>Note moyenne</p>
                    </div>
                    <div class="stat-icon">⭐</div>
                </div>
            </div>
            
            <!-- Barre de recherche -->
            <div class="search-section">
                <div class="search-header">
                    <h3>📋 Annuaire des étudiants</h3>
                    <p>Recherchez un étudiant en temps réel - Cliquez sur un étudiant pour voir son profil détaillé</p>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" class="search-input" 
                           placeholder="🔍 Rechercher par nom ou email...">
                </div>
            </div>
            
            <!-- Résultats -->
            <div id="resultsContainer">
                <div class="loading">
                    <div class="spinner"></div>
                    <p>Chargement des étudiants...</p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const searchInput = document.getElementById('searchInput');
        const resultsContainer = document.getElementById('resultsContainer');
        let searchTimeout;
        
        function searchStudents() {
            const query = searchInput.value;
            
            fetch('ajax_search.php?search=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        resultsContainer.innerHTML = '<div class="alert error">Erreur de chargement</div>';
                        return;
                    }
                    
                    document.getElementById('totalStudents').textContent = data.count;
                    
                    if (data.users.length === 0) {
                        resultsContainer.innerHTML = '<div class="empty-state"><div class="empty-icon">😕</div><h3>Aucun résultat</h3><p>Aucun étudiant ne correspond à votre recherche</p></div>';
                        return;
                    }
                    
                    let html = '<div class="students-grid">';
                    data.users.forEach(user => {
                        const isCurrentUser = user.id == <?php echo $current_user['id']; ?>;
                        html += '<a href="profil_etudiant.php?id=' + user.id + '" class="student-card-link">' +
                            '<div class="student-card">' +
                                '<img src="uploads/' + user.photo + '" class="student-avatar" onerror="this.src=\'uploads/default.png\'">' +
                                '<div class="student-info">' +
                                    '<div class="student-name">' + escapeHtml(user.nom) + 
                                    (isCurrentUser ? '<span class="badge">Vous</span>' : '') + '</div>' +
                                    '<div class="student-email">✉️ ' + escapeHtml(user.email) + '</div>' +
                                    '<div class="student-date">📅 Inscrit le ' + formatDate(user.date_inscription) + '</div>' +
                                '</div>' +
                            '</div>' +
                        '</a>';
                    });
                    html += '</div>';
                    resultsContainer.innerHTML = html;
                })
                .catch(error => {
                    resultsContainer.innerHTML = '<div class="alert error">Erreur réseau</div>';
                });
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR');
        }
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(searchStudents, 300);
        });
        
        // Chargement initial
        searchStudents();
    </script>
</body>
</html>