<?php 
require_once 'db.php'; 

$success_message = false;
$error_message = "";

try {
    $queryClients = $pdo->query("SELECT id, nom FROM utilisateurs WHERE role = 'client' ORDER BY nom ASC");
    $clients = $queryClients->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Erreur lors du chargement des clients : " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientId = $_POST['client'] ?? '';
    $nomProjet = trim($_POST['titre'] ?? '');
    $description = $_POST['description'] ?? '';
    $enveloppe = $_POST['enveloppe'] ?? 0;

    if (!empty($clientId) && !empty($nomProjet) && $enveloppe > 0) {
        try {
            $sql = "INSERT INTO projets (client_id, nom, description, enveloppe_heures, consomme_heures) 
                    VALUES (:cid, :nom, :descr, :env, 0)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'cid'   => $clientId,
                'nom'   => $nomProjet,
                'descr' => $description,
                'env'   => $enveloppe
            ]);

            $success_message = true;
            
            $nomProjet = $description = "";
            $clientId = "";
            $enveloppe = "";
            
        } catch (PDOException $e) {
            $error_message = "Erreur SQL : " . $e->getMessage();
        }
    } else {
        $error_message = "Veuillez remplir tous les champs obligatoires (Client, Nom et Enveloppe).";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Projet - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
    <style>
        .titanic { display: none; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; }
    </style>
</head>
<body>
    <header>
        <h1>Créer un Projet</h1>
        <nav><a href="projets.php" class="button-link btn-back">← Retour aux projets</a></nav>
    </header>

    <main>
        <?php if (!empty($error_message)): ?>
            <div style="max-width: 500px; margin: 20px auto; background: #dc3545; color: white; padding: 10px; border-radius: 4px; text-align: center;">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form id="submitform" method="POST" action="create-projets.php" class="case" style="max-width: 500px; margin: 40px auto; text-align: left;">
            
            <label for="client">Client responsable</label>
            <select id="client" name="client">
                <option value="">-- Choisir un client --</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?php echo $c['id']; ?>" 
                        <?php echo (isset($clientId) && $clientId == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="titre">Nom du projet</label>
            <input type="text" id="titre" name="titre" placeholder="Ex: Refonte Site E-commerce" 
                   value="<?php echo htmlspecialchars($nomProjet ?? ''); ?>">

            <label for="description">Description / Contexte</label>
            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description ?? ''); ?></textarea>

            <label for="enveloppe">Enveloppe d'heures incluses</label>
            <input type="number" id="enveloppe" name="enveloppe" placeholder="Ex: 100" 
                   value="<?php echo htmlspecialchars($enveloppe ?? ''); ?>">

            <button type="submit" id="submit-btn" style="margin-top: 25px; width: 100%; background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                Enregistrer le projet
            </button>

            <div id="success" class="<?php echo $success_message ? '' : 'titanic'; ?>" 
                 style="margin-top: 15px; background: #28a745; color: white; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold;">
                ✓ Projet créé avec succès en base de données !
            </div>
        </form>
    </main>
</body>
</html>