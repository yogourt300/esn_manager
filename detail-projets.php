<?php 
// 1. CONNEXION À LA BDD
require_once 'db.php'; 

$projetId = $_GET['id'] ?? null;
$projetFound = null;

if ($projetId) {
    // 2. RÉCUPÉRATION DU PROJET + NOM DU CLIENT (Jointure)
    $stmt = $pdo->prepare("
        SELECT p.*, c.nom_entreprise as client_nom 
        FROM projets p
        JOIN clients c ON p.client_id = c.id
        WHERE p.id = :id
    ");
    $stmt->execute(['id' => $projetId]);
    $projetFound = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. RÉCUPÉRATION DES TICKETS LIÉS À CE PROJET
    if ($projetFound) {
        $stmtTickets = $pdo->prepare("SELECT * FROM tickets WHERE projet_id = :pid ORDER BY id DESC");
        $stmtTickets->execute(['pid' => $projetId]);
        $ticketsLies = $stmtTickets->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Si le projet n'existe pas, on arrête
if (!$projetFound) {
    die("Erreur : Projet introuvable. <a href='projets.php'>Retour à la liste</a>");
}

// Calcul automatique du temps restant (avec les colonnes SQL)
$tempsRestant = $projetFound['enveloppe_heures'] - $projetFound['consomme_heures'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail Projet - <?php echo htmlspecialchars($projetFound['nom']); ?></title>
    <link rel="stylesheet" href="tp1.css">
</head>
<body>
    <header>
        <h1>Projet : <?php echo htmlspecialchars($projetFound['nom']); ?></h1>
        <nav>
            <a href="projets.php" class="button-link" style="background-color: #6c757d;">Retour à la liste</a>
        </nav>
    </header>

    <main>
        <div class="stats" style="display: flex; gap: 15px; margin-bottom: 20px;">
            <div class="case" style="flex: 1;">
                <h3>Client</h3>
                <p><strong><?php echo htmlspecialchars($projetFound['client_nom']); ?></strong></p>
            </div>
            <div class="case" style="flex: 1;">
                <h3>Enveloppe Totale</h3>
                <p><?php echo htmlspecialchars($projetFound['enveloppe_heures']); ?> h</p>
            </div>
            <div class="case" style="flex: 1;">
                <h3>Consommé</h3>
                <p><?php echo htmlspecialchars($projetFound['consomme_heures']); ?> h</p>
            </div>
            <div class="case" style="flex: 1; border: 2px solid <?php echo ($tempsRestant < 5) ? '#dc3545' : '#28a745'; ?>;">
                <h3>Restant</h3>
                <p><?php echo htmlspecialchars($tempsRestant); ?> h</p>
            </div>
        </div>

        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div class="case" style="flex: 2; text-align: left;">
                <h3>Description du projet</h3>
                <p><?php echo nl2br(htmlspecialchars($projetFound['description'] ?? 'Aucune description disponible.')); ?></p>
            </div>
            
            <div class="case" style="flex: 1; text-align: left;">
                <h3>Informations Contrat</h3>
                <ul>
                    <li>Statut : Actif</li>
                    <li>Dernière mise à jour : <?php echo date('d/m/Y'); ?></li>
                </ul>
            </div>
        </div>

        <h2 style="margin-top: 30px;">Tickets liés à ce projet</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ticketsLies)): ?>
                    <?php foreach ($ticketsLies as $t): ?>
                    <tr>
                        <td>#<?php echo $t['id']; ?></td>
                        <td>
                            <a href="detail-ticket.php?id=<?php echo $t['id']; ?>">
                                <?php echo htmlspecialchars($t['titre']); ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($t['type']); ?></td>
                        <td><span class="badge"><?php echo htmlspecialchars($t['statut']); ?></span></td>
                        <td>
                            <span class="btn-<?php echo htmlspecialchars($t['priorite']); ?>" style="padding: 4px 8px; border-radius: 4px; color: white; font-size: 0.8em;">
                                <?php echo ucfirst(htmlspecialchars($t['priorite'])); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; padding: 20px;">Aucun ticket lié à ce projet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>