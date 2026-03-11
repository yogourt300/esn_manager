<?php
require_once 'data.php';

$error_message = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['id'] ?? '';
    $password = $_POST['mdp'] ?? '';
    if (!empty($identifiant) && !empty($password)) {
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = "Identifiant ou mot de passe requis.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css"> 
</head>
<body class="login-page">

    <form id="loginForm" method="POST" action="login.php">
        <h1>Connexion</h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="error" style="text-align: center; margin-bottom: 10px;">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="id">Identifiant</label>
            <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($_POST['id'] ?? ''); ?>"> 
            <span id="id_error" class="titanic error">⚠ Identifiant obligatoire</span>
        </div>

        <div class="form-group">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp"> 
            <span id="mdp_error" class="titanic error">⚠ Mot de passe invalide (8 car, 1 Maj, 1 Chiffre, 1 Spécial)</span>
        </div>

        <button type="submit" id="submit-btn">Se connecter</button>
        
        <div id="success" class="titanic">Connexion réussie...</div>

        <div class="form-footer">
            <a href="inscription.php">S'inscrire</a>
            <a href="mdpoublie.php">Mot de passe oublié</a>
        </div>
    </form>
    
    <script src="login.js"></script>
</body>
</html>