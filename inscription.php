<?php 
// 1. LOGIQUE DE TRAITEMENT SERVEUR
require_once 'data.php'; 

$error_message = "";
$success_message = false;

// On vérifie si le formulaire est envoyé en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    // Validation minimale côté serveur
    if (strlen($nom) >= 3 && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($role) && strlen($mdp) >= 8) {
        $success_message = true;
        // Simulation de création de compte : on redirige après un court délai ou directement
        // Pour le TP, on utilise la redirection PHP
        header('Location: login.php?registered=success');
        exit();
    } else {
        $error_message = "Veuillez remplir tous les champs correctement.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inscription - ESN Manager</title>
        <link rel="stylesheet" href="tp1.css"> 
    </head>
    <body class="login-page">
        <form id="registerForm" method="POST" action="inscription.php" style="display: flex; flex-direction: column; gap: 5px;">
            <h1 style="margin-top: 50px;">Inscription</h1>
            
            <?php if (!empty($error_message)): ?>
                <div class="error" style="text-align: center; margin-bottom: 10px;">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="nom">Identifiant</label>
                <input type="text" id="nom" name="nom" placeholder="Identifiant" 
                       value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                <span id="nom_error" class="titanic error">⚠ 3 caractères minimum</span>
            </div>

            <div class="form-group">
                <label for="email">Email professionnel</label>
                <input type="email" id="email" name="email" placeholder="email@esn.fr" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                <span id="email_error" class="titanic error">⚠ Email invalide (min 5 car. et @)</span>
            </div>

            <div class="form-group">
                <label for="role">Vous êtes :</label>
                <select id="role" name="role" style="width: 100%; padding: 10px;">
                    <option value="">-- Sélectionner un role --</option>
                    <option value="client" <?php echo (isset($_POST['role']) && $_POST['role'] === 'client') ? 'selected' : ''; ?>>Client</option>
                    <option value="collab" <?php echo (isset($_POST['role']) && $_POST['role'] === 'collab') ? 'selected' : ''; ?>>Collaborateur</option>
                    <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Administrateur</option>
                </select>
                <span id="role_error" class="titanic error">⚠ Veuillez choisir un rôle</span>
            </div>

            <div class="form-group">
                <label for="new-mdp">Mot de passe</label>
                <input type="password" id="new-mdp" name="mdp" placeholder="********">
                <span id="mdp_error" class="titanic error">⚠ 8 car., 1 Maj, 1 Chiffre, 1 Spécial</span>
            </div>

            <div class="form-group">
                <label for="confirm-mdp">Confirmer le mot de passe</label>
                <input type="password" id="confirm-mdp" name="confirm-mdp" placeholder="********">
                <span id="confirm_error" class="titanic error">⚠ Les mots de passe ne correspondent pas</span>
            </div>

            <button type="submit" id="submit-btn" style="margin-top: 15px; padding: 12px; cursor: pointer; font-weight: bold;">
                Créer mon compte
            </button>

            <div id="success" class="<?php echo $success_message ? '' : 'titanic'; ?>" style="margin-top: 10px; background: #28a745; color: white; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold;">
                Compte créé avec succès ! Redirection...
            </div>
            
            <div class="form-footer">
                <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
            </div>
        </form>

        <script src="inscription.js"></script>
    </body>
</html>