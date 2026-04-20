<?php
// =============================================================
//  index.php — Point d'entrée UNIQUE de l'application
//  Toutes les URLs passent par ici.
//  Ex: index.php?page=stagiaires&action=liste
// =============================================================

// Démarre la session — doit être la toute première instruction
session_start();

// Charge la connexion BDD — disponible partout après ça
require_once 'config/database.php';
require_once 'config/mailer.php';

// Charge tous les models (fonctions qui parlent à la BDD)
require_once 'models/stagiaire_model.php';
require_once 'models/contrat_model.php';
require_once 'models/notification_model.php';
require_once 'models/maitre_model.php';

// Charge tous les controllers (fonctions qui orchestrent)
require_once 'controllers/auth_controller.php';
require_once 'controllers/dashboard_controller.php';
require_once 'controllers/stagiaire_controller.php';
require_once 'controllers/notification_controller.php';
require_once 'controllers/parametres_controller.php';
require_once 'controllers/maitre_controller.php';

// =============================================================
//  FONCTIONS UTILITAIRES
// =============================================================

// require_super_admin()
// Vérifie que l'utilisateur connecté est super_admin
// Sinon → redirection vers dashboard avec message d'erreur
function require_super_admin(): void {
    $role = $_SESSION['admin_role'] ?? 'maitre';
    if ($role !== 'super_admin') {
        $_SESSION['erreur'] = "Accès refusé — vous n'avez pas les permissions nécessaires.";
        header('Location: index.php?page=dashboard');
        exit;
    }
}
//  À chaque chargement, on vérifie si des stages sont expirés
//  et on les passe automatiquement à 'termine'
//  Sauf si l'utilisateur n'est pas encore connecté
// =============================================================
if (!empty($_SESSION['admin_id'])) {
    // 1. Passer automatiquement les stages expirés à 'termine'
    stagiaire_auto_terminer();

    // 2. Générer les notifications SEULEMENT si l'utilisateur
    //    n'a pas supprimé les notifications aujourd'hui
    $supprimees_le = $_SESSION['notifs_supprimees_le'] ?? '';
    if ($supprimees_le !== date('Y-m-d')) {
        notification_generer_tous();
    }
}

// =============================================================
//  LECTURE DE L'URL
//  ?page=stagiaires&action=liste
//  Si absent → valeurs par défaut
// =============================================================
$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'liste';

// Nettoyage basique — on n'accepte que des lettres, chiffres et underscores
$page   = preg_replace('/[^a-zA-Z0-9_]/', '', $page);
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

// =============================================================
//  GARDIEN DE SÉCURITÉ
//  Toutes les pages sauf "auth" nécessitent d'être connecté
//  $_SESSION['admin_id'] est défini lors de la connexion
// =============================================================
if ($page !== 'auth' && empty($_SESSION['admin_id'])) {
    header('Location: index.php?page=auth&action=login');
    exit; // Toujours exit après header Location
}

// =============================================================
//  ROUTEUR — appelle la bonne fonction selon l'URL
// =============================================================
switch ($page) {

    case 'auth':
        if ($action === 'login')  auth_login();
        if ($action === 'logout') auth_logout();        elseif ($action === 'register')  auth_register();        break;

    case 'dashboard':
        dashboard_index();
        break;

    case 'maitres':
        if ($action === 'liste')      maitre_liste();
        elseif ($action === 'ajouter')    maitre_ajouter();
        elseif ($action === 'modifier')   maitre_modifier((int)($_GET['id'] ?? 0));
        elseif ($action === 'supprimer')  maitre_supprimer((int)($_GET['id'] ?? 0));
        break;

    case 'stagiaires':
        if ($action === 'liste')     stagiaire_liste();
        if ($action === 'ajouter')   stagiaire_ajouter();
        if ($action === 'modifier')  stagiaire_modifier();
        if ($action === 'supprimer') stagiaire_supprimer();
        if ($action === 'detail')    stagiaire_detail();
        if ($action === 'renouveler') stagiaire_renouveler_action();
        break;
    case 'notifications':
        if ($action === 'marquer_lu')      notification_marquer_lu();
        if ($action === 'tout_marquer')    notification_tout_marquer();
        if ($action === 'supprimer')       notification_supprimer_action();
        if ($action === 'tout_supprimer')  notification_tout_supprimer();
        notification_index();
        break;

    case 'parametres':
        parametres_index();
        break;

    default:
        // Page inconnue → dashboard
        header('Location: index.php?page=dashboard');
        exit;
}