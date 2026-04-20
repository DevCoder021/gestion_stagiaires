<?php
// exports/export_excel.php
// Export de la liste des stagiaires en CSV (compatible Excel)
// Pas besoin de librairie externe — PHP natif

session_start();
require_once '../config/database.php';
require_once '../models/stagiaire_model.php';

// Vérification connexion
if (empty($_SESSION['admin_id'])) {
    header('Location: ../index.php?page=auth&action=login');
    exit;
}

// Récupère les filtres depuis l'URL
$filtres = [
    'search'             => trim($_GET['search']             ?? ''),
    'statut'             => trim($_GET['statut']             ?? ''),
    'contrat_id'         => trim($_GET['contrat_id']         ?? ''),
    'type_etablissement' => trim($_GET['type_etablissement'] ?? ''),
];

$stagiaires = stagiaire_get_all($filtres);

// Headers pour téléchargement Excel
$filename = 'stagiaires_' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// BOM UTF-8 pour que Excel affiche les accents correctement
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

// En-têtes colonnes
fputcsv($output, [
    'Prénom', 'Nom', 'Matricule', 'Email', 'Téléphone',
    'Filière', 'Niveau', 'Établissement', 'Type établissement',
    'Activité actuelle', 'Sujet du stage',
    'Type de contrat', 'Date début', 'Date fin', 'Durée (mois)',
    'Statut', 'Date création'
], ';');

// Données
foreach ($stagiaires as $s) {
    $debut = $s['date_debut'] ? new DateTime($s['date_debut']) : null;
    $fin   = $s['date_fin']   ? new DateTime($s['date_fin'])   : null;
    $mois  = ($debut && $fin) ? ($debut->diff($fin)->m + $debut->diff($fin)->y * 12) : '';

    $types = ['universite_publique'=>'Université publique','universite_privee'=>'Université privée'];

    fputcsv($output, [
        $s['prenom'],
        $s['nom'],
        $s['matricule']              ?? '',
        $s['email']                  ?? '',
        $s['telephone']              ?? '',
        $s['filiere']                ?? '',
        $s['niveau']                 ?? '',
        $s['etablissement_origine']  ?? '',
        $types[$s['type_etablissement']] ?? ($s['type_etablissement'] ?? ''),
        $s['activite_actuelle']      ?? '',
        $s['sujet_stage']            ?? '',
        $s['contrat_libelle']        ?? '',
        $debut ? $debut->format('d/m/Y') : '',
        $fin   ? $fin->format('d/m/Y')   : '',
        $mois,
        $s['statut'] === 'en_cours' ? 'En cours' : 'Terminé',
        (new DateTime($s['created_at']))->format('d/m/Y'),
    ], ';');
}

fclose($output);