<?php
// 1. LOGIQUE DE TRAITEMENT
require_once 'data.php';

$success = false;

// Vérification de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ici, on récupère les données envoyées
    $langue = $_POST['lang'] ?? 'fr';
    $theme = $_POST['theme'] ?? 'light';
    $notif = isset($_POST['notif']) ? 'On' : 'Off';

    // Simulation de sauvegarde
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
    <style>
        input[type="checkbox"] {
            accent-color: #007bff;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header>
        <h1>Paramètres système</h1>
        <nav class="nav-profile" style="width: 100%;">
            <a href="dashboard.php" class="button-link btn-back">← Retour</a>
            <a href="login.php" class="button-link btn-logout">Déconnexion</a>
        </nav>
    </header>

    <main class="profile-container" style="display: flex; justify-content: center; align-items: flex-start; min-height: 80vh; padding-top: 40px;">
        <div class="case profile-card" style="width: 100%; max-width: 500px; padding: 40px;">
            
            <h2 style="text-align: center; border-bottom: 2px solid #007bff; padding-bottom: 15px; margin-bottom: 30px;">
                ⚙ Réglages Généraux
            </h2>
            
            <form id="settingsForm" method="POST" action="parametres.php" style="width: 100%; box-shadow: none; padding: 0;">
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="margin-bottom: 10px;">🔔 Notifications</label>
                    <label for="notif" style="display: flex; justify-content: space-between; align-items: center; background: #fdfdfd; padding: 15px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-weight: normal;">
                        <span>Recevoir des alertes email</span>
                        <input type="checkbox" id="notif" name="notif" <?php echo (!isset($_POST['notif']) || $_POST['notif']) ? 'checked' : ''; ?>>
                    </label>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="lang" style="margin-bottom: 10px;">🌍 Langue de l'interface</label>
                    <select id="lang" name="lang" style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #747474;">
                        <option value="fr" <?php echo (isset($_POST['lang']) && $_POST['lang'] === 'fr') ? 'selected' : ''; ?>>Français</option>
                        <option value="en" <?php echo (isset($_POST['lang']) && $_POST['lang'] === 'en') ? 'selected' : ''; ?>>Anglais</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label for="theme_select" style="margin-bottom: 10px;">🎨 Personnalisation</label>
                    <select id="theme_select" name="theme" style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #747474;">
                        <option value="light" <?php echo (isset($_POST['theme']) && $_POST['theme'] === 'light') ? 'selected' : ''; ?>>Thème Clair (Par défaut)</option>
                        <option value="dark" <?php echo (isset($_POST['theme']) && $_POST['theme'] === 'dark') ? 'selected' : ''; ?>>Thème Sombre</option>
                    </select>
                </div>

                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <button type="submit" id="submit-btn" style="background-color: #28a745; width: 100%; padding: 14px; font-size: 1rem;">
                        Enregistrer les modifications
                    </button>

                    <div id="success" class="<?php echo $success ? '' : 'titanic'; ?>" style="background: #28a745; color: white; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold;">
                        ✓ Préférences mises à jour
                    </div>
                    
                    <div style="text-align: center; margin-top: 10px;">
                        <a href="mdpoublie.php" style="font-size: 0.9rem; color: #007bff; text-decoration: none;">Modifier mon mot de passe</a>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script src="parametres.js"></script>
</body>
</html>