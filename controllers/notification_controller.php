<?php
function notification_marquer_lu(): void {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) notification_marquer_lu_par_id($id);
    header('Location: index.php?page=notifications');
    exit;
}
function notification_tout_marquer(): void {
    notification_tout_marquer_lu();
    header('Location: index.php?page=notifications');
    exit;
}
function notification_supprimer_action(): void {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) notification_supprimer($id);
    $_SESSION['notifs_supprimees_le'] = date('Y-m-d');
    header('Location: index.php?page=notifications');
    exit;
}
function notification_tout_supprimer(): void {
    get_pdo()->query("DELETE FROM notifications");
    // Stocker en session la date de suppression pour bloquer la régénération aujourd'hui
    $_SESSION['notifs_supprimees_le'] = date('Y-m-d');
    header('Location: index.php?page=notifications');
    exit;
}
function notification_index(): void {
    $notifications = notification_get_all();
    $nb_notifs     = notification_compter_non_lues();
    $page_titre    = 'Notifications';
    $page_active   = 'notifications';
    require 'views/layout/header.php';
    require 'views/notifications/index.php';
    require 'views/layout/footer.php';
}