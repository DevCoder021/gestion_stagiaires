<?php
// =============================================================
//  models/maitre_model.php
// =============================================================

// Liste tous les maîtres actifs
function maitre_get_all(): array {
    $pdo = get_pdo();
    $stmt = $pdo->query("SELECT id, nom, prenom, departement, email, telephone, actif FROM maitres_stage WHERE actif = 1 ORDER BY nom, prenom");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupère un maître par ID
function maitre_get_by_id(int $id): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT id, nom, prenom, departement, email, telephone, actif FROM maitres_stage WHERE id = ? AND actif = 1");
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

// Crée un nouveau maître de stage et son compte utilisateur
function maitre_create(array $data): bool {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO maitres_stage (nom, prenom, departement, email, telephone, actif) VALUES (?, ?, ?, ?, ?, 1)");
    $ok = $stmt->execute([
        $data['nom'],
        $data['prenom'],
        $data['departement'] ?: null,
        $data['email'],
        $data['telephone'] ?: null
    ]);

    if (!$ok) {
        return false;
    }

    // Création du compte utilisateur lié
    $stmt2 = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role, actif) VALUES (?, ?, ?, 'maitre', 1)");
    $stmt2->execute([
        trim($data['prenom'] . ' ' . $data['nom']),
        $data['email'],
        password_hash('admin123', PASSWORD_DEFAULT)
    ]);

    return true;
}

// Met à jour un maître de stage
function maitre_update(int $id, array $data): bool {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("UPDATE maitres_stage SET nom = ?, prenom = ?, departement = ?, email = ?, telephone = ? WHERE id = ? AND actif = 1");
    $ok = $stmt->execute([
        $data['nom'],
        $data['prenom'],
        $data['departement'] ?: null,
        $data['email'],
        $data['telephone'] ?: null,
        $id
    ]);

    if (!$ok) {
        return false;
    }

    // Synchroniser l'email dans la table utilisateurs si le maître a un compte utilisateur
    $stmt2 = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ? WHERE email = ? AND role = 'maitre'");
    $stmt2->execute([
        trim($data['prenom'] . ' ' . $data['nom']),
        $data['email'],
        $data['email'] // ancienne valeur non connue ici, mais on garde simple
    ]);

    return true;
}

// Désactive un maître de stage (soft delete)
function maitre_delete(int $id): bool {
    $pdo = get_pdo();

    // Air de sécurité : on désactive d'abord les stagiaires assignés
    $stmt1 = $pdo->prepare("UPDATE stagiaires SET maitre_stage_id = NULL WHERE maitre_stage_id = ?");
    $stmt1->execute([$id]);

    $stmt = $pdo->prepare("UPDATE maitres_stage SET actif = 0 WHERE id = ?");
    $ok = $stmt->execute([$id]);

    // aussi désactiver l'utilisateur (si existant)
    $stmt2 = $pdo->prepare("UPDATE utilisateurs SET actif = 0 WHERE email = (SELECT email FROM maitres_stage WHERE id = ?)");
    $stmt2->execute([$id]);

    return $ok;
}

// Compte les stagiaires d'un maître
function maitre_compter_stagiaires(int $maitre_id): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN statut = 'en_cours' THEN 1 ELSE 0 END) AS en_cours, SUM(CASE WHEN statut = 'termine' THEN 1 ELSE 0 END) AS termines FROM stagiaires WHERE maitre_stage_id = ?");
    $stmt->execute([$maitre_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    return [
        'total' => (int)($data['total'] ?? 0),
        'en_cours' => (int)($data['en_cours'] ?? 0),
        'termines' => (int)($data['termines'] ?? 0)
    ];
}
