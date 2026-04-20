<?php
// =============================================================
//  models/stagiaire_model.php
// =============================================================

function get_pdo_ref(): PDO { return get_pdo(); }

function stagiaire_get_all(array $filtres = []): array {
    $pdo = get_pdo();

    $has_encadrant = (bool) $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'stagiaires' AND COLUMN_NAME = 'maitre_encadrant_id'")->fetchColumn();

    $sql = "
        SELECT
            s.*,
            tc.libelle AS contrat_libelle,
            tc.nb_renouvellements_max AS contrat_renouvellements_max,
            mp.nom AS maitre_proprietaire_nom,
            mp.prenom AS maitre_proprietaire_prenom";

    if ($has_encadrant) {
        $sql .= ",
            me.nom AS maitre_encadrant_nom,
            me.prenom AS maitre_encadrant_prenom";
    }

    $sql .= "
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        LEFT JOIN maitres_stage mp ON s.maitre_stage_id = mp.id";

    if ($has_encadrant) {
        $sql .= "\n        LEFT JOIN maitres_stage me ON s.maitre_encadrant_id = me.id";
    }

    $sql .= "\n        WHERE 1=1";

    $params = [];

    if (!empty($filtres['statut'])) {
        $sql .= " AND s.statut = :statut";
        $params[':statut'] = $filtres['statut'];
    }

    if (!empty($filtres['contrat_id'])) {
        $sql .= " AND s.type_contrat_id = :contrat_id";
        $params[':contrat_id'] = $filtres['contrat_id'];
    }

    if (!empty($filtres['type_etablissement'])) {
        $sql .= " AND s.type_etablissement = :type_etab";
        $params[':type_etab'] = $filtres['type_etablissement'];
    }

    if (!empty($filtres['search'])) {
        $terme = '%' . $filtres['search'] . '%';
        $sql .= " AND (
            s.nom LIKE :s1 OR
            s.prenom LIKE :s2 OR
            s.matricule LIKE :s3 OR
            s.etablissement_origine LIKE :s4
        )";
        $params[':s1'] = $terme;
        $params[':s2'] = $terme;
        $params[':s3'] = $terme;
        $params[':s4'] = $terme;
    }

    $sql .= " ORDER BY s.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function stagiaire_get_by_id(int $id): array|false {
    $pdo = get_pdo();
    $has_encadrant = (bool) $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'stagiaires' AND COLUMN_NAME = 'maitre_encadrant_id'")->fetchColumn();

    $sql = "
        SELECT
            s.*,
            tc.libelle AS contrat_libelle,
            tc.nb_renouvellements_max AS contrat_renouvellements_max,
            mp.nom AS maitre_proprietaire_nom,
            mp.prenom AS maitre_proprietaire_prenom";

    if ($has_encadrant) {
        $sql .= ", me.nom AS maitre_encadrant_nom, me.prenom AS maitre_encadrant_prenom";
    }

    $sql .= "
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        LEFT JOIN maitres_stage mp ON s.maitre_stage_id = mp.id";

    if ($has_encadrant) {
        $sql .= "\n        LEFT JOIN maitres_stage me ON s.maitre_encadrant_id = me.id";
    }

    $sql .= "\n        WHERE s.id = :id\n        LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function stagiaire_create(array $data): int {
    $pdo  = get_pdo();
    $stmt = $pdo->prepare("\n        INSERT INTO stagiaires (\n            prenom, nom, email, telephone, matricule,\n            filiere, niveau,\n            etablissement_origine, type_etablissement, activite_actuelle,\n            sujet_stage, type_contrat_id,\n            date_debut, date_fin,\n            maitre_stage_id, maitre_encadrant_id,\n            statut, observations\n        ) VALUES (\n            :prenom, :nom, :email, :telephone, :matricule,\n            :filiere, :niveau,\n            :etablissement_origine, :type_etablissement, :activite_actuelle,\n            :sujet_stage, :type_contrat_id,\n            :date_debut, :date_fin,\n            :maitre_stage_id, :maitre_encadrant_id,\n            :statut, :observations\n        )\n    ");

    $stmt->execute([
        ':prenom'                => $data['prenom'],
        ':nom'                   => $data['nom'],
        ':email'                 => $data['email']       ?: null,
        ':telephone'             => $data['telephone']   ?: null,
        ':matricule'             => $data['matricule']   ?: null,
        ':filiere'               => $data['filiere']     ?: null,
        ':niveau'                => $data['niveau']      ?: null,
        ':etablissement_origine' => $data['etablissement_origine'] ?: null,
        ':type_etablissement'    => $data['type_etablissement']    ?: 'universite_publique',
        ':activite_actuelle'     => $data['activite_actuelle']     ?: null,
        ':sujet_stage'           => $data['sujet_stage'] ?: null,
        ':type_contrat_id'       => $data['type_contrat_id']   ?: null,
        ':date_debut'            => $data['date_debut'],
        ':date_fin'              => $data['date_fin'],
        ':maitre_stage_id'       => $data['maitre_stage_id']       ?: null,
        ':maitre_encadrant_id'   => $data['maitre_encadrant_id']   ?? null,
        ':statut'                => $data['statut']      ?? 'en_cours',
        ':observations'          => $data['observations'] ?: null,
    ]);

    return (int) $pdo->lastInsertId();
}

function stagiaire_update(int $id, array $data): void {
    $pdo  = get_pdo();
    $stmt = $pdo->prepare("\n        UPDATE stagiaires SET\n            prenom                = :prenom,\n            nom                   = :nom,\n            email                 = :email,\n            telephone             = :telephone,\n            matricule             = :matricule,\n            filiere               = :filiere,\n            niveau                = :niveau,\n            etablissement_origine = :etablissement_origine,\n            type_etablissement    = :type_etablissement,\n            activite_actuelle     = :activite_actuelle,\n            sujet_stage           = :sujet_stage,\n            type_contrat_id       = :type_contrat_id,\n            date_debut            = :date_debut,\n            date_fin              = :date_fin,\n            maitre_stage_id       = :maitre_stage_id,\n            maitre_encadrant_id   = :maitre_encadrant_id,\n            statut                = :statut,\n            observations          = :observations\n        WHERE id = :id\n    ");

    $stmt->execute([
        ':prenom'                => $data['prenom'],
        ':nom'                   => $data['nom'],
        ':email'                 => $data['email']       ?: null,
        ':telephone'             => $data['telephone']   ?: null,
        ':matricule'             => $data['matricule']   ?: null,
        ':filiere'               => $data['filiere']     ?: null,
        ':niveau'                => $data['niveau']      ?: null,
        ':etablissement_origine' => $data['etablissement_origine'] ?: null,
        ':type_etablissement'    => $data['type_etablissement']    ?: 'universite_publique',
        ':activite_actuelle'     => $data['activite_actuelle']     ?: null,
        ':sujet_stage'           => $data['sujet_stage'] ?: null,
        ':type_contrat_id'       => $data['type_contrat_id']   ?: null,
        ':date_debut'            => $data['date_debut'],
        ':date_fin'              => $data['date_fin'],
        ':maitre_stage_id'       => $data['maitre_stage_id']       ?: null,
        ':maitre_encadrant_id'   => $data['maitre_encadrant_id']   ?? null,
        ':statut'                => $data['statut'],
        ':observations'          => $data['observations'] ?: null,
        ':id'                    => $id,
    ]);
}

function stagiaire_delete(int $id): void {
    $stmt = get_pdo()->prepare("DELETE FROM stagiaires WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

function stagiaire_compter_par_statut(): array {
    $rows = get_pdo()->query("\n        SELECT statut, COUNT(*) AS total\n        FROM stagiaires\n        GROUP BY statut\n    ")->fetchAll();

    $totaux = ['en_cours' => 0, 'termine' => 0];
    foreach ($rows as $row) {
        $totaux[$row['statut']] = (int) $row['total'];
    }
    $totaux['total'] = array_sum($totaux);
    return $totaux;
}

// =============================================================
//  stagiaire_auto_terminer()
//  Passe automatiquement les stages à 'termine' si date_fin < aujourd'hui
// =============================================================
function stagiaire_auto_terminer(): void {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("
        UPDATE stagiaires
        SET statut = 'termine'
        WHERE statut = 'en_cours'
        AND date_fin < CURDATE()
    ");
    $stmt->execute();
}

// =============================================================
//  stagiaire_peut_renouveler(int $id)
//  Vérifie si un stagiaire peut renouveler son contrat
// =============================================================
function stagiaire_peut_renouveler(int $id): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("
        SELECT
            s.nb_renouvellements,
            tc.nb_renouvellements_max
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        WHERE s.id = :id
    ");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch();

    if (!$data) {
        return ['peut' => false, 'message' => 'Stagiaire introuvable'];
    }

    $max = (int) $data['nb_renouvellements_max'];
    $actuel = (int) $data['nb_renouvellements'];

    if ($max === 0) {
        return ['peut' => false, 'message' => 'Ce type de contrat ne peut pas être renouvelé'];
    }

    if ($max > 0 && $actuel >= $max) {
        return ['peut' => false, 'message' => "Nombre maximum de renouvellements atteint ({$actuel}/{$max})"];
    }

    return ['peut' => true, 'message' => "Renouvellement possible ({$actuel}/{$max})"];
}

// =============================================================
//  stagiaire_renouveler(int $id, string $nouvelle_date_fin)
//  Renouvelle le contrat d'un stagiaire
// =============================================================
function stagiaire_renouveler(int $id, string $nouvelle_date_fin): void {
    $pdo = get_pdo();

    // Récupérer la date_fin actuelle pour la nouvelle date_debut
    $stmt_ancien = $pdo->prepare("SELECT date_fin FROM stagiaires WHERE id = :id");
    $stmt_ancien->execute([':id' => $id]);
    $ancien = $stmt_ancien->fetch();

    $date_debut_nouveau = $ancien ? date('Y-m-d', strtotime($ancien['date_fin'] . ' +1 day')) : date('Y-m-d');

    $stmt = $pdo->prepare("
        UPDATE stagiaires
        SET
            date_debut = :date_debut,
            date_fin = :date_fin,
            statut = 'en_cours',
            nb_renouvellements = nb_renouvellements + 1
        WHERE id = :id
    ");

    $stmt->execute([
        ':date_debut' => $date_debut_nouveau,
        ':date_fin'   => $nouvelle_date_fin,
        ':id'         => $id
    ]);
}
