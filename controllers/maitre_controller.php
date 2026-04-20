<?php
// =============================================================
//  controllers/maitre_controller.php
// =============================================================

function maitre_liste() {
    require_super_admin();
    $maitres = maitre_get_all();
    foreach ($maitres as &$maitre) {
        $stats = maitre_compter_stagiaires((int)$maitre['id']);
        $maitre['nb_stagiaires'] = $stats['total'];
        $maitre['nb_en_cours']   = $stats['en_cours'];
        $maitre['nb_termines']   = $stats['termines'];
    }
    unset($maitre);

    $page_titre  = 'Maîtres de stage';
    $page_active = 'maitres';

    require 'views/layout/header.php';
    require 'views/maitres/liste.php';
    require 'views/layout/footer.php';
}

function maitre_ajouter() {
    require_super_admin();
    $erreur = '';
    $succes = '';
    $maitre = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $maitre = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'departement' => trim($_POST['departement'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? '')
        ];

        if (empty($maitre['nom']) || empty($maitre['prenom']) || empty($maitre['email'])) {
            $erreur = 'Les champs Nom, Prénom et Email sont obligatoires.';
        } elseif (!filter_var($maitre['email'], FILTER_VALIDATE_EMAIL)) {
            $erreur = 'L\'adresse email n\'est pas valide.';
        } else {
            $pdo = get_pdo();
            $stmt = $pdo->prepare("SELECT id FROM maitres_stage WHERE email = ? AND actif = 1");
            $stmt->execute([$maitre['email']]);
            if ($stmt->fetch()) {
                $erreur = 'Cet email est déjà utilisé par un autre maître de stage.';
            } else {
                if (maitre_create($maitre)) {
                    header('Location: ?page=maitres&action=liste&ajoute=1');
                    exit;
                } else {
                    $erreur = 'Erreur lors de la création du maître de stage.';
                }
            }
        }
    }

    $page_titre  = 'Ajouter un maître de stage';
    $page_active = 'maitres';

    require 'views/layout/header.php';
    require 'views/maitres/formulaire.php';
    require 'views/layout/footer.php';
}

function maitre_modifier(int $id) {
    require_super_admin();
    $maitre = maitre_get_by_id($id);
    if (!$maitre) {
        header('Location: ?page=maitres&action=liste');
        exit;
    }

    $erreur = '';
    $succes = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'departement' => trim($_POST['departement'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? '')
        ];

        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email'])) {
            $erreur = 'Les champs Nom, Prénom et Email sont obligatoires.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $erreur = 'L\'adresse email n\'est pas valide.';
        } else {
            $pdo = get_pdo();
            $stmt = $pdo->prepare("SELECT id FROM maitres_stage WHERE email = ? AND id != ? AND actif = 1");
            $stmt->execute([$data['email'], $id]);
            if ($stmt->fetch()) {
                $erreur = 'Cet email est déjà utilisé par un autre maître de stage.';
            } else {
                if (maitre_update($id, $data)) {
                    header('Location: ?page=maitres&action=liste&modifie=1');
                    exit;
                } else {
                    $erreur = 'Erreur lors de la modification du maître de stage.';
                }
            }
        }
    }

    $page_titre  = 'Modifier un maître de stage';
    $page_active = 'maitres';

    require 'views/layout/header.php';
    require 'views/maitres/formulaire.php';
    require 'views/layout/footer.php';
}

function maitre_supprimer(int $id) {
    require_super_admin();
    $maitre = maitre_get_by_id($id);
    if (!$maitre) {
        header('Location: ?page=maitres&action=liste');
        exit;
    }

    $erreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stats = maitre_compter_stagiaires($id);
        if ($stats['total'] > 0) {
            $erreur = 'Impossible de supprimer ce maître : il a encore ' . $stats['total'] . ' stagiaire(s) assigné(s).';
        } else {
            if (maitre_delete($id)) {
                header('Location: ?page=maitres&action=liste&supprime=1');
                exit;
            } else {
                $erreur = 'Erreur lors de la suppression du maître de stage.';
            }
        }
    }

    $page_titre  = 'Supprimer un maître de stage';
    $page_active = 'maitres';

    require 'views/layout/header.php';
    require 'views/maitres/supprimer.php';
    require 'views/layout/footer.php';
}
