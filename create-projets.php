<?php 
// 1. CONNEXION À LA BDD
require_once 'db.php'; 

$success_message = false;
$error_message = "";

// 2. RÉCUPÉRATION DES CLIENTS (Pour remplir le menu déroulant)
try {
    $queryClients = $pdo->query("SELECT id, nom_entreprise FROM clients ORDER BY nom_entreprise ASC");
    $clients = $queryClients->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Erreur lors du chargement des clients : " . $e->getMessage();
}

// 3. LOGIQUE DE TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientId = $_POST['client'] ?? '';
    $nomProjet = trim($_POST['titre'] ?? '');
    $description = $_POST['description'] ?? '';
    $enveloppe = $_POST['enveloppe'] ?? 0;

    // Validation minimale
    if (!empty($clientId) && !empty($nomProjet) && $enveloppe > 0) {
        try {
            // REQUÊTE PRÉPARÉE : On insère dans la table 'projets'
            $sql = "INSERT INTO projets (client_id, nom, description, enveloppe_heures, consomme_heures) 
                    VALUES (:cid, :nom, :descr, :env, 0)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'cid' => $clientId,
                'nom' => $nomProjet,
                'descr' => $description,
                'env' => $enveloppe
            ]);

            $success_message = true;
            
            // On réinitialise les champs pour éviter de renvoyer le même projet
            $_POST = array(); 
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
</head>
<body>
    <header>
        <h1>Créer un Projet</h1>
        <nav><a href="projets.php" class="button-link btn-back">Annuler</a></nav>
    </header>

    <main>
        <?php if (!empty($error_message)): ?>
            <div style="max-width: 500px; margin: 20px auto; background: #dc3545; color: white; padding: 10px; border-radius: 4px; text-align: center;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form id="submitform" method="POST" action="create-projets.php" class="case" style="max-width: 500px; margin: 40px auto; text-align: left;">
            
            <label for="client">Client</label>
            <select id="client" name="client" required>
                <option value="">-- Sélectionner un client --</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?php echo $c['id']; ?>" 
                        <?php echo (isset($_POST['client']) && $_POST['client'] == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['nom_entreprise']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span id="client_error" class="titanic error">⚠ Veuillez choisir un client</span>

            <label for="titre">Nom du projet</label>
            <input type="text" id="titre" name="titre" placeholder="Nom du projet" 
                   value="<?php echo htmlspecialchars($_POST['titre'] ?? ''); ?>" required>
            <span id="titre_error" class="titanic error">⚠ Le nom du projet est obligatoire</span>

            <label for="description">Description / Contexte</label>
            <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

            <label for="enveloppe">Enveloppe d'heures incluses</label>
            <input type="number" id="enveloppe" name="enveloppe" placeholder="Ex: 50" 
                   value="<?php echo htmlspecialchars($_POST['enveloppe'] ?? ''); ?>" required>
            <span id="enveloppe_error" class="titanic error">⚠ Indiquez un nombre d'heures</span>

            <button type="submit" id="submit-btn" style="margin-top: 20px; width: 100%; background-color: #007bff; color: white; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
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