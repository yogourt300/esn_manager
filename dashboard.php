<?php 
session_start(); 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'db.php'; 

$nomUtilisateur = $_SESSION['user_nom'] ?? "Utilisateur";

$countTickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE statut != 'Terminé' AND statut != 'Annulé'")->fetchColumn();
$countUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$countProjets = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();
$totalHeures = $pdo->query("SELECT SUM(temps_passe) FROM tickets")->fetchColumn() ?? 0;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="tp1.css?v=<?php echo time(); ?>">
    <title>Tableau de bord - ESN Manager</title>
</head>
<body>
    <header>
        <h1>Tableau de bord</h1>
        <?php include 'header.php'; ?>
    </header>
    
    <main>
        <div class="header-actions">
            <a href="parametres.php" class="settings-btn" title="Paramètres">⚙</a>
            <a href="utilisateurs.php" class="admin-btn" title="Mon Profil">P</a>
        </div>
        

        <h2>Bienvenue, <?php echo htmlspecialchars($nomUtilisateur); ?></h2>
        
        <div class="stats">
            <div class="case">
                <h3>Tickets ouverts</h3>
                <p><?php echo htmlspecialchars($countTickets); ?></p>
            </div>
            <div class="case">
                <h3>Projets actifs</h3>
                <p><?php echo htmlspecialchars($countProjets); ?></p>
            </div>
            <div class="case">
                <h3>Total Heures Équipe</h3>
                <p><?php echo htmlspecialchars($totalHeures); ?> h</p>
            </div>
            <div class="case">
                <h3>Collaborateurs</h3>
                <p><?php echo htmlspecialchars($countUsers); ?></p>
            </div>
        </div>
    </main>
</body>
</html>