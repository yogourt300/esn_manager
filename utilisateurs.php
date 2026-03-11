<?php 
// 1. Chargement des données
require_once 'data.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mon Profil - ESN Manager</title>
        <link rel="stylesheet" href="tp1.css?v=<?php echo time(); ?>">
    </head>
    <body>
        <header>
            <h1>Mon Profil</h1>
            <nav class="nav-profile">
                <a href="dashboard.php" class="button-link btn-back">← Retour</a>
                <a href="login.php" class="button-link btn-logout">Déconnexion</a>
            </nav>
        </header>

        <main class="profile-container">
            <div class="case profile-card">
                <h2>Mes Informations</h2>
                
                <p><strong>Identifiant :</strong> <?php echo htmlspecialchars($stats['nom_utilisateur']); ?></p> 
                <hr>
                
                <p><strong>Email professionnel :</strong> <?php echo htmlspecialchars(strtolower($stats['nom_utilisateur'])); ?>@esn.fr</p>
                <hr>
                
                <p><strong>Rôle :</strong> Administrateur</p> 

                <div class="profile-actions">
                    <a href="mdpoublie.php">Changer mon mot de passe</a>
                </div>
            </div>
        </main>
    </body>
</html>