<?php
require_once 'db.php';

$message = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    // La Regex : 8 car., 1 Maj, 1 Chiffre, 1 Spécial
    $regex = "/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";

    if (!empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match($regex, $mdp)) {
        
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, role, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$nom, $email, $role, $hash])) {
            $message = "<p style='color:#28a745; font-weight:bold;'>✅ Compte créé avec succès ! <a href='login.php'>Se connecter</a></p>";
        } else {
            $message = "<p style='color:#dc3545;'>❌ Erreur : Email déjà utilisé ou problème serveur.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
    <style>
        /* Centrage parfait de la page */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f7f6;
            font-family: sans-serif;
        }
        #monForm {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .error-hint { color: #dc3545; font-size: 0.85em; display: none; margin-top: 5px; font-weight: bold; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        h1 { text-align: center; color: #333; }
    </style>
</head>
<body>

    <form id="monForm" method="POST" action="inscription.php" novalidate>
        <h1>Inscription</h1>

        <?php echo $message; ?>

        <div class="form-group">
            <label>Nom d'utilisateur</label>
            <input type="text" id="nom" name="nom" placeholder="Ex: Jean Dupont">
            <span id="err_nom" class="error-hint">⚠ 3 caractères minimum</span>
        </div>

        <div class="form-group">
            <label>Email professionnel</label>
            <input type="email" id="email" name="email" placeholder="nom@entreprise.fr">
            <span id="err_email" class="error-hint">⚠ Email invalide</span>
        </div>

        <div class="form-group">
            <label>Rôle</label>
            <select name="role" id="role">
                <option value="collab">Collaborateur</option>
                <option value="client">Client</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" id="mdp" name="mdp" placeholder="********">
            <span id="err_mdp" class="error-hint">⚠ 8 car., 1 Maj, 1 Chiffre, 1 Spécial</span>
        </div>

        <div class="form-group">
            <label>Confirmation</label>
            <input type="password" id="confirm" placeholder="********">
            <span id="err_confirm" class="error-hint">⚠ Les mots de passe sont différents</span>
        </div>

        <button type="submit">Créer le compte</button>
        
        <p style="text-align:center; margin-top:15px;"><a href="login.php">Retour à la connexion</a></p>
    </form>

    <script src="inscription.js"></script>
</body>
</html>