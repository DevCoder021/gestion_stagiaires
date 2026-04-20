<?php
// exports/export_pdf.php
// Export HTML → impression PDF via le navigateur
// Pas de librairie — HTML stylé avec CSS print

session_start();
require_once '../config/database.php';
require_once '../models/stagiaire_model.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../index.php?page=auth&action=login');
    exit;
}

$filtres = [
    'search'             => trim($_GET['search']             ?? ''),
    'statut'             => trim($_GET['statut']             ?? ''),
    'contrat_id'         => trim($_GET['contrat_id']         ?? ''),
    'type_etablissement' => trim($_GET['type_etablissement'] ?? ''),
];

$stagiaires = stagiaire_get_all($filtres);
$date_export = (new DateTime())->format('d/m/Y à H:i');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des stagiaires — <?= date('d/m/Y') ?></title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #1a1a1a; }

    .header { padding: 20px 24px 16px; border-bottom: 3px solid #10b981; margin-bottom: 20px; }
    .header h1 { font-size: 20px; font-weight: 700; color: #0f172a; }
    .header p  { font-size: 11px; color: #6b7280; margin-top: 4px; }

    table { width: 100%; border-collapse: collapse; font-size: 11px; }
    thead th {
        background: #0f172a; color: #fff;
        padding: 8px 10px; text-align: left;
        font-size: 10px; text-transform: uppercase; letter-spacing: .05em;
    }
    tbody tr:nth-child(even) { background: #f9fafb; }
    tbody tr:nth-child(odd)  { background: #fff; }
    td { padding: 8px 10px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }

    .badge-cours  { background:#d1fae5; color:#065f46; padding:2px 8px; border-radius:20px; font-size:10px; font-weight:600; }
    .badge-term   { background:#f3f4f6; color:#6b7280; padding:2px 8px; border-radius:20px; font-size:10px; font-weight:600; }

    .footer { margin-top: 20px; padding-top: 12px; border-top: 1px solid #e5e7eb; font-size: 10px; color: #9ca3af; text-align: center; }

    .no-print { display: block; }
    .print-btn {
        margin: 16px 24px;
        padding: 10px 20px;
        background: #10b981; color: #fff;
        border: none; border-radius: 8px;
        font-size: 13px; cursor: pointer; font-weight: 600;
    }

    @media print {
        .no-print { display: none !important; }
        @page { margin: 1cm; size: A4 landscape; }
    }
</style>
</head>
<body>

<div class="no-print" style="background:#f9fafb;padding:12px 24px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;gap:12px;">
    <button class="print-btn" onclick="window.print()">🖨️ Imprimer / Sauvegarder en PDF</button>
    <a href="../index.php?page=stagiaires&action=liste" style="font-size:13px;color:#6b7280;text-decoration:none;">← Retour à la liste</a>
</div>

<div class="header">
    <h1>Liste des Stagiaires — UAO Bouaké</h1>
    <p>Exporté le <?= $date_export ?> · <?= count($stagiaires) ?> stagiaire<?= count($stagiaires) > 1 ? 's' : '' ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>Prénom &amp; Nom</th>
            <th>Filière / Niveau</th>
            <th>Établissement</th>
            <th>Type de contrat</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Durée</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stagiaires as $s):
            $debut = $s['date_debut'] ? new DateTime($s['date_debut']) : null;
            $fin   = $s['date_fin']   ? new DateTime($s['date_fin'])   : null;
            $mois  = ($debut && $fin) ? ($debut->diff($fin)->m + $debut->diff($fin)->y * 12) . ' mois' : '—';
        ?>
        <tr>
            <td><strong><?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?></strong><br>
                <span style="color:#9ca3af;font-size:10px"><?= htmlspecialchars($s['matricule'] ?? '') ?></span>
            </td>
            <td><?= htmlspecialchars($s['filiere'] ?? '—') ?><br>
                <span style="color:#9ca3af"><?= htmlspecialchars($s['niveau'] ?? '') ?></span>
            </td>
            <td><?= htmlspecialchars($s['etablissement_origine'] ?? '—') ?></td>
            <td><?= htmlspecialchars($s['contrat_libelle'] ?? '—') ?></td>
            <td><?= $debut ? $debut->format('d/m/Y') : '—' ?></td>
            <td><?= $fin   ? $fin->format('d/m/Y')   : '—' ?></td>
            <td><?= $mois ?></td>
            <td>
                <?php if ($s['statut'] === 'en_cours'): ?>
                    <span class="badge-cours">En cours</span>
                <?php else: ?>
                    <span class="badge-term">Terminé</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="footer">
    Université Alassane Ouattara de Bouaké — Application de Stagium — <?= $date_export ?>
</div>

</body>
</html>