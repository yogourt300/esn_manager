<?php
// data.php - Centralisation des données pour tout le site

$stats = [
    'nom_utilisateur'     => "Coco",
    'tickets_ouverts'     => 12,
    'utilisateurs_actifs' => 4,
    'projets_actifs'      => 3
];

$tickets = [
    [
        'id'          => 1,
        'titre'       => "Bug connexion LDAP",
        'projet'      => "P123",
        'type'        => "Inclus",    
        'statut'      => "En cours",
        'priorite'    => "forte",     
        'temps'       => 5,
        'description' => "Le serveur LDAP ne répond plus depuis la mise à jour système.",
        'assigne'     => "Jean Dupont"
    ],
    [
        'id'          => 2,
        'titre'       => "Installation nouveau poste",
        'projet'      => "P456",
        'type'        => "Facturable",
        'statut'      => "Nouveau",
        'priorite'    => "moyenne",
        'temps'       => 2,
        'description' => "Configuration complète du laptop pour le nouvel arrivant.",
        'assigne'     => "Alice Martin"
    ]
];

$projets = [
    [
        'id' => 1, 'nom' => "Projet Alpha", 'client' => "Client A", 'collab' => "Collaborateur X", 
        'enveloppe' => 50, 'consomme' => 10, 'statut' => "actif", 'statut_label' => "Actif",
        'description' => "Refonte du portail client.", 'equipe' => ["Collaborateur A"]
    ],
    [
        'id' => 2, 'nom' => "Projet Beta", 'client' => "Client B", 'collab' => "Collaborateur Y", 
        'enveloppe' => 20, 'consomme' => 18, 'statut' => "alerte", 'statut_label' => "Alerte",
        'description' => "Maintenance de la base de données.", 'equipe' => ["Collaborateur B"]
    ]
];
?>