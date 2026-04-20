<?php
// controllers/parametres_controller.php

function parametres_index(): void {

    $pdo     = get_pdo();
    $admin   = $pdo->query("SELECT * FROM utilisateurs WHERE actif = 1 LIMIT 1")->fetch();
    $erreur_mdp = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $action = $_POST['action'] ?? '';

        // Mise à jour profil (nom + email)
        if ($action === 'profil') {
            $nom   = trim($_POST['nom']   ?? '');
            $email = trim($_POST['email'] ?? '');

            if (!empty($nom) && !empty($email)) {
                $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = :nom, email = :email WHERE id = :id");
                $stmt->execute([':nom' => $nom, ':email' => $email, ':id' => $admin['id']]);
                $_SESSION['admin_nom'] = $nom;
                header('Location: index.php?page=parametres&succes=1');
                exit;
            }
        }

        // Changement mot de passe
        if ($action === 'password') {
            $nouveau  = trim($_POST['nouveau_mdp']  ?? '');
            $confirme = trim($_POST['confirm_mdp']  ?? '');

            if (!empty($nouveau)) {
                if ($nouveau !== $confirme) {
                    $erreur_mdp = 'Les mots de passe ne correspondent pas.';
                } elseif (strlen($nouveau) < 6) {
                    $erreur_mdp = 'Le mot de passe doit contenir au moins 6 caractères.';
                } else {
                    $hash = password_hash($nouveau, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = :mdp WHERE id = :id");
                    $stmt->execute([':mdp' => $hash, ':id' => $admin['id']]);
                    header('Location: index.php?page=parametres&succes=1');
                    exit;
                }
            }
        }

        // Recharger l'admin après modification
        $admin = $pdo->query("SELECT * FROM utilisateurs WHERE actif = 1 LIMIT 1")->fetch();
    }

    // Test email réaliste avec vrai nom de l'admin
    if (($_GET['action'] ?? '') === 'test_email') {

        $nom_admin_test = $admin['nom'] ?? 'Administrateur';
        $message_test   = "Kelly Jovien Auriole DION a épuisé 2 mois — il lui reste 1 mois pour terminer son stage de fin d'études. Veuillez prendre les dispositions nécessaires concernant le renouvellement ou la clôture de son contrat.";

        $html     = email_notification_html('Kelly Jovien Auriole DION', $message_test, 'fin_proche', $nom_admin_test, false);
        $resultat = envoyer_email('⚠️ Fin de contrat imminente — Kelly Jovien Auriole DION', $html);

        header('Location: index.php?page=parametres&test_email=' . ($resultat ? 'ok' : 'erreur'));
        exit;
    }

    $nb_notifs   = notification_compter_non_lues();
    $page_titre  = 'Paramètres';
    $page_active = 'parametres';

    require 'views/layout/header.php';
    require 'views/parametres/index.php';
    require 'views/layout/footer.php';
}