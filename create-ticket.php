<?php 
// 1. CONNEXION À LA BDD
require_once 'db.php'; 

$success_message = false;
$error_message = "";

// 2. RÉCUPÉRATION DES PROJETS POUR LE MENU DÉROULANT
try {
    $queryProjets = $pdo->query("SELECT id, nom FROM projets ORDER BY nom ASC");
    $projets = $queryProjets->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Erreur lors du chargement des projets : " . $e->getMessage();
}

// 3. LOGIQUE DE TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $projetId = $_POST['projet'] ?? ''; 
    $description = $_POST['description'] ?? '';
    $type = $_POST['type'] ?? 'inclus';
    $priorite = $_POST['priorite'] ?? 'moyenne';
    $temps_estime = $_POST['temps_estime'] ?? 0; // On récupère le temps

    // Validation : le titre et le projet sont obligatoires
    if (!empty($titre) && !empty($projetId)) {
        try {
            // REQUÊTE PRÉPARÉE : Ajout de temps_estime dans les colonnes et les valeurs
            $sql = "INSERT INTO tickets (projet_id, titre, description, statut, priorite, type, temps_estime) 
                    VALUES (:pid, :titre, :descr, 'Nouveau', :prio, :type, :temps)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'pid'   => $projetId,
                'titre' => $titre,
                'descr' => $description,
                'prio'  => $priorite,
                'type'  => $type,
                'temps' => $temps_estime // On lie la valeur
            ]);

            $success_message = true;
            
            // On vide les variables pour le formulaire
            $titre = $description = "";
            $projetId = "";
            $temps_estime = "";
            
        } catch (PDOException $e) {
            $error_message = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    } else {
        $error_message = "Le titre et le projet sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Ticket - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
</head>
<body>
    <header>
        <h1>Créer un Ticket</h1>
        <nav>
            <a href="tickets.php" class="button-link btn-back">← Retour aux tickets</a>
        </nav>
    </header>

    <main>
        <?php if (!empty($error_message)): ?>
            <div style="max-width: 500px; margin: 20px auto; background: #dc3545; color: white; padding: 10px; border-radius: 4px; text-align: center;">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form id="submitform" method="POST" action="create-ticket.php" class="case" style="max-width: 500px; margin: 40px auto; text-align: left;">
            
            <label for="titre">Titre du ticket</label>
            <input type="text" id="titre" name="titre" placeholder="Ex: Problème accès VPN" 
                   value="<?php echo htmlspecialchars($titre ?? ''); ?>">

            <label for="projet" style="margin-top: 15px;">Rattacher à un projet</label>
            <select id="projet" name="projet" style="margin-bottom: 15px; width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #747474;">
                <option value="">-- Choisir un projet --</option>
                <?php foreach ($projets as $p): ?>
                    <option value="<?php echo $p['id']; ?>" 
                        <?php echo (isset($projetId) && $projetId == $p['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description ?? ''); ?></textarea>

            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <div style="flex: 1;">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="inclus" <?php echo (isset($type) && $type === 'inclus') ? 'selected' : ''; ?>>Inclus</option>
                        <option value="facturable" <?php echo (isset($type) && $type === 'facturable') ? 'selected' : ''; ?>>Facturable</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label for="priorite">Priorité</label>
                    <select id="priorite" name="priorite">
                        <option value="forte" <?php echo (isset($priorite) && $priorite === 'forte') ? 'selected' : ''; ?>>Forte</option>
                        <option value="moyenne" <?php echo (!isset($priorite) || $priorite === 'moyenne') ? 'selected' : ''; ?>>Moyenne</option>
                        <option value="faible" <?php echo (isset($priorite) && $priorite === 'faible') ? 'selected' : ''; ?>>Faible</option>
                    </select>
                </div>
            </div>

            <label for="temps_estime" style="margin-top: 15px;">Temps estimé (en heures)</label>
            <input type="number" id="temps_estime" name="temps_estime" placeholder="Ex: 5" 
                   value="<?php echo htmlspecialchars($temps_estime ?? ''); ?>">

            <button type="submit" id="submit-btn" style="margin-top: 25px; width: 100%; background-color: #007bff; border: none; padding: 12px; border-radius: 4px; color: white; font-weight: bold; cursor: pointer;">
                Enregistrer le ticket
            </button>

            <div id="success" class="<?php echo $success_message ? '' : 'titanic'; ?>" 
                 style="margin-top: 15px; background: #28a745; color: white; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold;">
                ✓ Ticket enregistré en base de données !
            </div>
        </form>
    </main>
</body>
</html>