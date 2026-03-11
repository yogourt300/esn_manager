<?php
session_start();
require_once 'db.php';

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['id'] ?? '');
    $password = $_POST['mdp'] ?? '';

    if (!empty($identifiant) && !empty($password)) {
        
        // On cherche soit sur le NOM, soit sur l'EMAIL
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom = :id OR email = :id");
        $stmt->execute(['id' => $identifiant]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérification avec password_verify car le mdp est haché
        if ($user && password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = "Identifiant ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
</head>
<body class="login-page">

    <form id="loginForm" method="POST" action="login.php" novalidate>
        <h1>Connexion</h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="error" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 15px; border: 1px solid #f5c6cb;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="id">Identifiant (Nom ou Email)</label>
            <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($_POST['id'] ?? ''); ?>"> 
            <span id="err_id" style="color:red; display:none; font-size:0.8em; font-weight:bold;">⚠ Identifiant requis</span>
        </div>

        <div class="form-group">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp"> 
            <span id="err_mdp" style="color:red; display:none; font-size:0.8em; font-weight:bold;">⚠ Mot de passe requis</span>
        </div>

        <button type="submit" id="submit-btn">Se connecter</button>
        
        <div class="form-footer" style="text-align: center; margin-top: 15px;">
            <a href="inscription.php">S'inscrire</a>
            <a href="mdpoublie.php">Mot de passe oublié</a>
        </div>
    </form>
    
    <script src="login.js"></script>
</body>
</html>