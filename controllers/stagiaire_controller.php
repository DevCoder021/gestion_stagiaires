<?php
// =============================================================
//  controllers/stagiaire_controller.php
//  Orchestre les actions sur les stagiaires
//  Fait le lien entre le Model (SQL) et la View (HTML)
// =============================================================


// =============================================================
//  stagiaire_liste()
//  Affiche la liste des stagiaires selon le rôle de l'utilisateur
// =============================================================
function stagiaire_liste(): void {

    // On récupère les filtres depuis l'URL (?search=...&statut=...)
    $filtres = [
        'search'             => trim($_GET['search']             ?? ''),
        'statut'             => trim($_GET['statut']             ?? ''),
        'contrat_id'         => trim($_GET['contrat_id']         ?? ''),
        'type_etablissement' => trim($_GET['type_etablissement'] ?? ''),
    ];

    // Ajouter le filtre selon le rôle
    $role = $_SESSION['admin_role'] ?? 'maitre';
    if ($role === 'maitre') {
        // Les maîtres ne voient que leurs stagiaires assignés
        $filtres['maitre_encadrant_id'] = $_SESSION['admin_id'];
    }
    // Le super_admin voit tout (pas de filtre supplémentaire)

    // On appelle le Model avec les filtres
    $stagiaires = stagiaire_get_all($filtres);

    // On récupère les listes pour les selects des filtres
    $contrats = contrat_get_all();

    // Nombre de notifs non lues pour la cloche
    $nb_notifs = notification_compter_non_lues();

    $page_titre  = 'Stagiaires';
    $page_active = 'stagiaires';

    require 'views/layout/header.php';
    require 'views/stagiaires/liste.php';
    require 'views/layout/footer.php';
}


// =============================================================
//  stagiaire_ajouter()
//  GET  → affiche le formulaire vide
//  POST → valide et enregistre, puis redirige
//  Accessible seulement au super_admin
// =============================================================
function stagiaire_ajouter(): void {

    // Vérifier les permissions
    $role = $_SESSION['admin_role'] ?? 'maitre';
    if ($role !== 'super_admin') {
        header('Location: index.php?page=dashboard');
        exit;
    }

    $erreurs = [];
    $donnees = []; // Contiendra les données du formulaire si erreur (pour remplir à nouveau)

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $donnees = _stagiaire_nettoyer_post();
        $erreurs = _stagiaire_valider($donnees);

        if (empty($erreurs)) {
            // Pas d'erreurs → on enregistre
            $id = stagiaire_create($donnees);

            // On génère les notifications initiales pour ce stagiaire
            notification_generer($id);

            // Redirection vers la fiche du stagiaire créé
            // PRG Pattern : Post → Redirect → Get
            // Évite le "voulez-vous renvoyer le formulaire ?" au rechargement
            header('Location: index.php?page=stagiaires&action=detail&id=' . $id . '&succes=1');
            exit;
        }
    }

    // Données pour les selects du formulaire
    $maitres  = maitre_get_all();
    $contrats = contrat_get_all();

    $nb_notifs   = notification_compter_non_lues();
    $page_titre  = 'Nouveau stagiaire';
    $page_active = 'stagiaires';
    $mode        = 'ajouter'; // Indique à la view si on est en ajout ou modification

    require 'views/layout/header.php';
    require 'views/stagiaires/formulaire.php';
    require 'views/layout/footer.php';
}


// =============================================================
//  stagiaire_modifier()
//  GET  → affiche le formulaire pré-rempli
//  POST → valide et met à jour, puis redirige
// =============================================================
function stagiaire_modifier(): void {

    // On récupère l'id depuis l'URL
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    // On charge les données actuelles du stagiaire
    $stagiaire = stagiaire_get_by_id($id);

    if (!$stagiaire) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    // Vérifier les permissions
    $role = $_SESSION['admin_role'] ?? 'maitre';
    if ($role === 'maitre') {
        // Les maîtres ne peuvent modifier que leurs stagiaires assignés
        if (($stagiaire['maitre_encadrant_id'] ?? 0) != $_SESSION['admin_id']) {
            header('Location: index.php?page=dashboard');
            exit;
        }
    }
    // Le super_admin peut tout modifier

    $erreurs = [];
    $donnees = $stagiaire; // Pré-remplit le formulaire avec les données existantes

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $donnees = _stagiaire_nettoyer_post();
        $erreurs = _stagiaire_valider($donnees);

        if (empty($erreurs)) {
            stagiaire_update($id, $donnees);

            // Regénère les notifications après modification
            notification_generer($id);

            header('Location: index.php?page=stagiaires&action=detail&id=' . $id . '&succes=modif');
            exit;
        }
    }

    $maitres  = maitre_get_all();
    $contrats = contrat_get_all();

    $nb_notifs   = notification_compter_non_lues();
    $page_titre  = 'Modifier le stagiaire';
    $page_active = 'stagiaires';
    $mode        = 'modifier';

    require 'views/layout/header.php';
    require 'views/stagiaires/formulaire.php';
    require 'views/layout/footer.php';
}


// =============================================================
//  stagiaire_supprimer()
//  Supprime et redirige vers la liste
// =============================================================
function stagiaire_supprimer(): void {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {
        stagiaire_delete($id);
    }

    header('Location: index.php?page=stagiaires&action=liste&succes=supprime');
    exit;
}


// =============================================================
//  stagiaire_detail()
//  Affiche la fiche complète d'un stagiaire
// =============================================================
function stagiaire_detail(): void {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    $stagiaire = stagiaire_get_by_id($id);

    if (!$stagiaire) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    // Notifications de ce stagiaire spécifiquement
    $notifs_stagiaire = notification_get_by_stagiaire($id);

    $nb_notifs   = notification_compter_non_lues();
    $page_titre  = $stagiaire['prenom'] . ' ' . $stagiaire['nom'];
    $page_active = 'stagiaires';

    require 'views/layout/header.php';
    require 'views/stagiaires/detail.php';
    require 'views/layout/footer.php';
}


// =============================================================
//  Fonctions privées (helpers internes au controller)
//  Le _ devant le nom indique qu'elles sont "privées"
// =============================================================

// Nettoie et structure les données POST du formulaire
function _stagiaire_nettoyer_post(): array {
    return [
        'prenom'                => trim($_POST['prenom']                ?? ''),
        'nom'                   => trim($_POST['nom']                   ?? ''),
        'email'                 => trim($_POST['email']                 ?? ''),
        'telephone'             => trim($_POST['telephone']             ?? ''),
        'matricule'             => trim($_POST['matricule']             ?? ''),
        'filiere'               => trim($_POST['filiere']               ?? ''),
        'niveau'                => trim($_POST['niveau']                ?? ''),
        'etablissement_origine' => trim($_POST['etablissement_origine'] ?? ''),
        'type_etablissement'    => trim($_POST['type_etablissement']    ?? 'universite'),
        'activite_actuelle'     => trim($_POST['activite_actuelle']     ?? ''),
        'entreprise'            => trim($_POST['entreprise']            ?? ''),
        'sujet_stage'           => trim($_POST['sujet_stage']           ?? ''),
        'maitre_stage_id'       => (int) ($_POST['maitre_stage_id']    ?? 0),
        'type_contrat_id'       => (int) ($_POST['type_contrat_id']    ?? 0),
        'date_debut'            => trim($_POST['date_debut']            ?? ''),
        'date_fin'              => trim($_POST['date_fin']              ?? ''),
        'statut'                => trim($_POST['statut']                ?? 'en_cours'),
        'gratification'         => (int) ($_POST['gratification']      ?? 0),
        'observations'          => trim($_POST['observations']          ?? ''),
    ];
}

// Valide les données — retourne un tableau d'erreurs (vide = ok)
function _stagiaire_valider(array $d): array {
    $erreurs = [];

    if (empty($d['prenom']))     $erreurs[] = "Le prénom est obligatoire.";
    if (empty($d['nom']))        $erreurs[] = "Le nom est obligatoire.";
    if (empty($d['date_debut'])) $erreurs[] = "La date de début est obligatoire.";
    if (empty($d['date_fin']))   $erreurs[] = "La date de fin est obligatoire.";

    // Vérification cohérence des dates
    if (!empty($d['date_debut']) && !empty($d['date_fin'])) {
        if (strtotime($d['date_fin']) <= strtotime($d['date_debut'])) {
            $erreurs[] = "La date de fin doit être après la date de début.";
        }
    }

    return $erreurs;
}


// =============================================================
//  stagiaire_renouveler_action()
//  GET  → affiche le formulaire de renouvellement
//  POST → enregistre le renouvellement et redirige
// =============================================================
function stagiaire_renouveler_action(): void {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    $stagiaire = stagiaire_get_by_id($id);
    if (!$stagiaire) {
        header('Location: index.php?page=stagiaires&action=liste');
        exit;
    }

    // Vérification règles de renouvellement AVANT d'afficher le formulaire
    $renouvellement = stagiaire_peut_renouveler($stagiaire);
    if (!$renouvellement['peut']) {
        // Pas autorisé → on redirige avec message d'erreur
        header('Location: index.php?page=stagiaires&action=detail&id=' . $id . '&erreur_renouvellement=1');
        exit;
    }

    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nouvelle_date_fin  = trim($_POST['nouvelle_date_fin']  ?? '');
        $nouveau_contrat_id = (int) ($_POST['type_contrat_id']  ?? 0);

        if (empty($nouvelle_date_fin)) {
            $erreurs[] = "La nouvelle date de fin est obligatoire.";
        } elseif (strtotime($nouvelle_date_fin) <= strtotime($stagiaire['date_fin'])) {
            $erreurs[] = "La nouvelle date de fin doit être après l'ancienne date de fin ("
                . (new DateTime($stagiaire['date_fin']))->format('d/m/Y') . ").";
        }

        // Vérifier une dernière fois côté serveur
        if (empty($erreurs) && !$renouvellement['peut']) {
            $erreurs[] = $renouvellement['message'];
        }

        if (empty($erreurs)) {
            stagiaire_renouveler($id, $nouvelle_date_fin, $nouveau_contrat_id ?: null);
            header('Location: index.php?page=stagiaires&action=detail&id=' . $id . '&succes=renouvele');
            exit;
        }
    }

    $contrats    = contrat_get_all();
    $nb_notifs   = notification_compter_non_lues();
    $page_titre  = 'Renouveler le contrat';
    $page_active = 'stagiaires';

    require 'views/layout/header.php';
    require 'views/stagiaires/renouveler.php';
    require 'views/layout/footer.php';
}