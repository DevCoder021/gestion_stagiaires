<?php
function dashboard_index(): void {
    $pdo     = get_pdo();
    $role    = $_SESSION['admin_role'] ?? 'maitre';

    // Filtre selon le rôle
    $where_clause = '';
    $and_clause = '';
    $params = [];
    if ($role === 'maitre') {
        $where_clause = 'WHERE s.maitre_encadrant_id = :maitre_id';
        $and_clause = 'AND s.maitre_encadrant_id = :maitre_id';
        $params[':maitre_id'] = $_SESSION['admin_id'];
    }

    // Statistiques filtrées
    $totaux = stagiaire_compter_par_statut($where_clause, $params);
    $total    = $totaux['total'];
    $en_cours = $totaux['en_cours'];
    $termines = $totaux['termine'];

    // Contrats qui expirent dans les 30 prochains jours
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM stagiaires s
        WHERE s.statut = 'en_cours'
        AND s.date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        $and_clause
    ");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $expirent_bientot = (int) $stmt->fetchColumn();

    // Nombre de maîtres de stage (seulement pour super_admin)
    $nb_maitres = 0;
    if ($role === 'super_admin') {
        $nb_maitres = (int) $pdo->query("SELECT COUNT(*) FROM maitres_stage WHERE actif = 1")->fetchColumn();
    }

    // Notifications non lues
    $nb_notifs = notification_compter_non_lues();

    // 5 stagiaires récents (filtrés)
    $filtres = [];
    if ($role === 'maitre') {
        $filtres['maitre_encadrant_id'] = $_SESSION['admin_id'];
    }
    $recents = stagiaire_get_all($filtres);
    $recents = array_slice($recents, 0, 5);

    // Stagiaires dont le contrat expire bientôt (détail, filtrés)
    $stmt = $pdo->prepare("
        SELECT s.*, tc.libelle AS contrat_libelle
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        WHERE s.statut = 'en_cours'
        AND s.date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        $and_clause
        ORDER BY s.date_fin ASC
        LIMIT 3
    ");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $urgents = $stmt->fetchAll();

    $page_titre  = 'Tableau de bord';
    $page_active = 'dashboard';

    require 'views/layout/header.php';
    require 'views/dashboard/index.php';
    require 'views/layout/footer.php';
}