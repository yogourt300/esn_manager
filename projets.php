<?php 
// 1. Connexion à la base de données
require_once 'db.php'; 

// 2. Récupération des projets avec une jointure pour avoir le nom du client
$query = $pdo->query("
    SELECT p.*, c.nom_entreprise AS client_nom 
    FROM projets p
    LEFT JOIN clients c ON p.client_id = c.id
    ORDER BY p.nom ASC
");
$projets = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des projets - ESN Manager</title>
    <link rel="stylesheet" href="tp1.css">
</head>
<body>
    <header>
        <h1>Gestion des projets</h1>
        <?php include 'header.php'; ?>
    </header>

    <main>
        <div class="header-actions">
            <a href="parametres.php" class="settings-btn" title="Paramètres">⚙</a>
            <a href="utilisateurs.php" class="admin-btn" title="Mon Profil">P</a>
        </div>

        <div class="filters">
            <span style="font-weight: bold;">Contrats :</span>
            <button onclick="filterProjects('all')">Tous</button>
            <button onclick="filterProjects('actif')" class="btn-faible">Actif</button>
            <button onclick="filterProjects('alerte')" class="btn-moyenne">Alerte</button>
            <button onclick="filterProjects('termine')" class="btn-forte">Terminé</button>
            
            <a href="create-projets.php" class="button-link push-right"> + Créer un nouveau projet</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nom du Projet</th>
                    <th>Client</th>
                    <th>Enveloppe (h)</th>
                    <th>Consommé (h)</th>
                    <th>Statut Contrat</th>
                </tr>
            </thead>
            <tbody id="project-list">
                <?php 
                foreach ($projets as $p): 
                    // Logique pour calculer le statut dynamiquement
                    $ratio = ($p['enveloppe_heures'] > 0) ? ($p['consomme_heures'] / $p['enveloppe_heures']) : 0;
                    
                    if ($ratio >= 1) {
                        $statut_class = "termine";
                        $statut_label = "Consommé";
                    } elseif ($ratio >= 0.8) {
                        $statut_class = "alerte";
                        $statut_label = "Alerte (80%)";
                    } else {
                        $statut_class = "actif";
                        $statut_label = "Sous contrôle";
                    }
                ?>
                <tr class="project-row" data-status="<?php echo $statut_class; ?>">
                    <td>
                        <a href="detail-projets.php?id=<?php echo htmlspecialchars($p['id']); ?>">
                            <?php echo htmlspecialchars($p['nom']); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($p['client_nom']); ?></td>
                    <td><?php echo htmlspecialchars($p['enveloppe_heures']); ?> h</td>
                    <td><?php echo htmlspecialchars($p['consomme_heures']); ?> h</td>
                    <td>
                        <span class="btn-<?php echo ($statut_class == 'actif') ? 'faible' : (($statut_class == 'alerte') ? 'moyenne' : 'forte'); ?>" 
                              style="padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.8em;">
                            <?php echo $statut_label; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($projets)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 20px;">Aucun projet trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <script src="projets_filter.js"></script>
</body>
</html>