<?php 
require_once 'db.php'; 

$ticketId = $_GET['id'] ?? null;
$ticketFound = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addH']) && !empty($_POST['addH'])) {
    $heures = (int)$_POST['addH'];
    
    $stmtTicket = $pdo->prepare("UPDATE tickets SET temps_passe = temps_passe + :h WHERE id = :tid");
    $stmtTicket->execute(['h' => $heures, 'tid' => $ticketId]);

    $stmtProjet = $pdo->prepare("UPDATE projets SET consomme_heures = consomme_heures + :h WHERE id = (SELECT projet_id FROM tickets WHERE id = :tid)");
    $stmtProjet->execute(['h' => $heures, 'tid' => $ticketId]);

    header("Location: detail-ticket.php?id=" . $ticketId);
    exit();
}

if ($ticketId) {
    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = :id");
    $stmt->execute(['id' => $ticketId]);
    $ticketFound = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$ticketFound) {
    die("Erreur : Ticket introuvable. <a href='tickets.php'>Retour à la liste</a>");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail Ticket #<?php echo htmlspecialchars($ticketFound['id']); ?></title>
    <link rel="stylesheet" href="tp1.css">
</head>
<body>
    <header>
        <h1>Ticket #<?php echo htmlspecialchars($ticketFound['id']); ?></h1>
        <nav>
            <a href="tickets.php" class="button-link" style="background-color: #6c757d;">Retour à la liste</a>
        </nav>
    </header>
    
    <main>
        <div class="stats" style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div class="case" style="flex: 2;">
                <h2>Titre</h2>
                <p><?php echo htmlspecialchars($ticketFound['titre']); ?></p>
            </div>
            <div class="case" style="flex: 1;">
                <h2>Temps estimé</h2>
                <p><?php echo htmlspecialchars($ticketFound['temps_estime'] ?? 0); ?> h</p>
            </div>
            <div class="case" style="flex: 1; border: 2px solid #007bff;">
                <h2>Temps passé</h2>
                <p><strong><?php echo htmlspecialchars($ticketFound['temps_passe'] ?? 0); ?> h</strong></p>
            </div>
            <div class="case" style="flex: 1;">
                <h2>Priorité</h2>
                <p>
                    <span class="btn-<?php echo htmlspecialchars($ticketFound['priorite']); ?>" style="padding: 5px 10px; border-radius: 4px; color: white;">
                        <?php echo ucfirst(htmlspecialchars($ticketFound['priorite'])); ?>
                    </span>
                </p>
            </div>
        </div>
        
        <div class="case" style="margin-top:20px; text-align:left;">
            <h2>Description détaillée</h2>
            <div style="background: #fdfdfd; padding: 10px; border: 1px inset #eee;">
                <?php echo nl2br(htmlspecialchars($ticketFound['description'])); ?>
            </div>
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
            
            <h2>Assigné à</h2>
            <p><?php echo htmlspecialchars($ticketFound['assigne'] ?? 'Non assigné'); ?></p>
            
            <form method="POST">
                <label for="addH" style="display:block; margin-top:15px; font-weight:bold;">Enregistrer du temps sur ce ticket</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="number" id="addH" name="addH" placeholder="Ex: 2" style="padding: 8px; width: 80px;">
                    <button type="submit" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Ajouter</button>
                </div>
            </form>
        </div>

        <div class="case" style="border: 2px solid #007bff; margin-top:20px; text-align: center;">
            <h2>Zone de Validation</h2>
            <p>Souhaitez-vous valider la facturation pour ce ticket <strong><?php echo htmlspecialchars($ticketFound['type']); ?></strong> ?</p>
            <div style="display: flex; gap: 10px; justify-content: center; margin-top: 10px;">
                <button type="button" class="button-link" style="background-color:#28a745; border:none; padding: 10px 20px; color: white; cursor: pointer;">Accepter</button>
                <button type="button" class="button-link" style="background-color:#dc3545; border:none; padding: 10px 20px; color: white; cursor: pointer;">Refuser</button>
            </div>
        </div>
    </main>
</body>
</html>