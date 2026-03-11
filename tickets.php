<?php 
require_once 'db.php'; 

$query = $pdo->query("
    SELECT t.*, p.nom as projet 
    FROM tickets t
    LEFT JOIN projets p ON t.projet_id = p.id
    ORDER BY t.id DESC
");
$tickets = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tickets - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">  
</head>
<body>
    <header>
        <h1>Gestion des Tickets</h1>
        <?php include 'header.php'; ?>
    </header>

    <main>
        <div class="header-actions">
            <a href="parametres.php" class="settings-btn" title="Paramètres">⚙</a>
            <a href="utilisateurs.php" class="admin-btn" title="Mon Profil">P</a>
        </div>

        <div class="filters">
            <span style="font-weight: bold;">Filtrer par priorité :</span>
            <button onclick="filterPriority('all')">Tous</button>
            <button onclick="filterPriority('forte')" class="btn-forte">Forte</button>
            <button onclick="filterPriority('moyenne')" class="btn-moyenne">Moyenne</button>
            <button onclick="filterPriority('faible')" class="btn-faible">Faible</button>
            
            <a href="create-ticket.php" class="button-link push-right">+ Nouveau ticket</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Projet</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Priorité</th>
                    </tr>
                </thead>
                <tbody id="ticket-list">
                    <?php 
                    // Boucle de génération dynamique depuis la BDD
                    foreach ($tickets as $t): 
                    ?>
                        <tr class="ticket-row" data-priority="<?php echo htmlspecialchars($t['priorite']); ?>">
                            <td><?php echo htmlspecialchars($t['id']); ?></td>
                            <td>
                                <a href="detail-ticket.php?id=<?php echo htmlspecialchars($t['id']); ?>">
                                    <?php echo htmlspecialchars($t['titre']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($t['projet']); ?></td>
                            <td><?php echo htmlspecialchars($t['type']); ?></td> 
                            <td><?php echo htmlspecialchars($t['statut']); ?></td>
                            <td>
                                <span class="btn-<?php echo htmlspecialchars($t['priorite']); ?>" style="padding: 5px 10px; border-radius: 4px; color: white; display: inline-block; min-width: 80px; text-align: center;">
                                    <?php echo ucfirst(htmlspecialchars($t['priorite'])); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 20px;">Aucun ticket trouvé dans la base de données.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="tickets.js"></script>
</body>
</html>