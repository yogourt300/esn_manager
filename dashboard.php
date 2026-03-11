<?php require_once 'data.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="tp1.css?v=<?php echo time(); ?>">
    <title>Tableau de bord - ESN Manager</title>
</head>
<body>
    <header>
        <h1>Tableau de bord</h1>
        <?php include 'header.php'; ?>
    </header>
    
    <main>
        <div class="header-actions">
            <a href="parametres.php" class="settings-btn" title="Paramètres">⚙</a>
            <a href="utilisateurs.php" class="admin-btn" title="Mon Profil">P</a>
        </div>

        <h2>Bienvenue, <?php echo htmlspecialchars($stats['nom_utilisateur']); ?></h2>
        
        <div class="stats">
            <div class="case">
                <h3>Tickets ouverts</h3>
                <p><?php echo htmlspecialchars($stats['tickets_ouverts']); ?></p>
            </div>
            <div class="case">
                <h3>Utilisateurs actifs</h3>
                <p><?php echo htmlspecialchars($stats['utilisateurs_actifs']); ?></p>
            </div>
            <div class="case">
                <h3>Projets actifs</h3>
                <p><?php echo htmlspecialchars($stats['projets_actifs']); ?></p>
            </div>
        </div>
    </main>
</body>
</html>