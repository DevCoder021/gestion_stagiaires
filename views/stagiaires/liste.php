<?php // views/stagiaires/liste.php ?>

<!-- Message succès suppression -->
<?php if (($_GET['succes'] ?? '') === 'supprime'): ?>
<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-6">
    <i data-lucide="check-circle-2" class="w-4 h-4 flex-shrink-0"></i>
    Stagiaire supprimé avec succès.
</div>
<?php endif; ?>

<!-- Barre filtres -->
<form method="GET" action="index.php" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6 fade-up fade-up-1">
    <input type="hidden" name="page" value="stagiaires">
    <input type="hidden" name="action" value="liste">

    <div class="grid grid-cols-4 gap-3">

        <!-- Recherche texte -->
        <div class="col-span-2 relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
            </div>
            <input type="text" name="search" value="<?= htmlspecialchars($filtres['search']) ?>"
                placeholder="Rechercher un stagiaire..."
                class="w-full border border-gray-200 bg-gray-50 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
        </div>

        <!-- Filtre statut -->
        <select name="statut"
            class="border border-gray-200 bg-gray-50 rounded-xl px-3 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
            <option value="">Tous les statuts</option>
            <option value="en_cours" <?= $filtres['statut']==='en_cours' ? 'selected':'' ?>>En cours</option>
            <option value="termine"  <?= $filtres['statut']==='termine'  ? 'selected':'' ?>>Terminé</option>
        </select>

        <!-- Filtre type établissement -->
        <select name="type_etablissement"
            class="border border-gray-200 bg-gray-50 rounded-xl px-3 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
            <option value="">Tous établissements</option>
            <option value="universite_publique" <?= $filtres['type_etablissement']==='universite_publique' ? 'selected':'' ?>>Université publique</option>
            <option value="universite_privee"   <?= $filtres['type_etablissement']==='universite_privee'   ? 'selected':'' ?>>Université privée</option>
        </select>

    </div>

    <div class="flex items-center justify-between mt-3">
        <p class="text-xs text-gray-400">
            <span class="font-700 text-gray-700"><?= count($stagiaires) ?></span> stagiaire<?= count($stagiaires) > 1 ? 's' : '' ?> trouvé<?= count($stagiaires) > 1 ? 's' : '' ?>
        </p>
        <div class="flex gap-2">
            <?php if (array_filter($filtres)): ?>
            <a href="index.php?page=stagiaires&action=liste"
               class="flex items-center gap-1.5 text-xs text-gray-400 hover:text-gray-600 px-3 py-1.5 rounded-lg hover:bg-gray-100 transition">
                <i data-lucide="x" class="w-3 h-3"></i> Réinitialiser
            </a>
            <?php endif; ?>
            <button type="submit"
                class="flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-500 px-4 py-1.5 rounded-lg transition">
                <i data-lucide="filter" class="w-3 h-3"></i> Filtrer
            </button>
            <!-- Exports -->
            <a href="exports/export_excel.php?<?= http_build_query(array_filter($filtres)) ?>"
               class="flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-500 px-4 py-1.5 rounded-lg transition border border-emerald-100">
                <i data-lucide="table-2" class="w-3 h-3"></i> Excel
            </a>
            <a href="exports/export_pdf.php?<?= http_build_query(array_filter($filtres)) ?>" target="_blank"
               class="flex items-center gap-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-500 px-4 py-1.5 rounded-lg transition border border-blue-100">
                <i data-lucide="file-text" class="w-3 h-3"></i> PDF
            </a>
        </div>
    </div>
</form>

<!-- Tableau -->
<div class="fade-up fade-up-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    <?php if (empty($stagiaires)): ?>
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center border border-gray-100 mb-4">
                <i data-lucide="users" class="w-7 h-7 text-gray-300"></i>
            </div>
            <p class="font-display font-700 text-gray-800 text-base mb-1">Aucun résultat</p>
            <p class="text-sm text-gray-400 mb-6">
                <?= array_filter($filtres) ? 'Essayez de modifier vos filtres' : 'Ajoutez votre premier stagiaire' ?>
            </p>
            <?php if (!array_filter($filtres)): ?>
            <a href="index.php?page=stagiaires&action=ajouter"
               class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 px-5 py-2.5 rounded-xl transition shadow-sm shadow-emerald-500/20">
                <i data-lucide="plus" class="w-4 h-4"></i> Ajouter un stagiaire
            </a>
            <?php endif; ?>
        </div>

    <?php else: ?>
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-50">
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Stagiaire</th>
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Établissement</th>
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Propriétaire</th>
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Encadrant</th>
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Période</th>
                <th class="text-left px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest">Statut</th>
                <th class="px-6 py-3.5 text-xs font-700 text-gray-400 uppercase tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stagiaires as $s): ?>
            <tr class="table-row border-b border-gray-50/80 hover:bg-gray-50/60">

                <!-- Stagiaire -->
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0 shadow-sm">
                            <?= strtoupper(substr($s['prenom'],0,1).substr($s['nom'],0,1)) ?>
                        </div>
                        <div>
                            <p class="font-500 text-gray-800 leading-tight">
                                <?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?>
                            </p>
                            <p class="text-xs text-gray-400"><?= htmlspecialchars($s['matricule'] ?? '—') ?></p>
                        </div>
                    </div>
                </td>

                <!-- Établissement -->
                <td class="px-6 py-4">
                    <p class="text-gray-700 text-sm"><?= htmlspecialchars($s['etablissement_origine'] ?? '—') ?></p>
                    <?php if (!empty($s['type_etablissement'])): ?>
                    <?php
                        $labels = ['universite_publique'=>'Univ. publique','universite_privee'=>'Univ. privée'];
                        $colors = ['universite_publique'=>'bg-blue-50 text-blue-600','universite_privee'=>'bg-violet-50 text-violet-600'];
                        $t = $s['type_etablissement'];
                    ?>
                    <span class="inline-block text-xs px-2 py-0.5 rounded-md mt-1 font-500 <?= $colors[$t] ?? 'bg-gray-100 text-gray-500' ?>">
                        <?= $labels[$t] ?? $t ?>
                    </span>
                    <?php endif; ?>
                </td>

                <!-- Propriétaire -->
                <td class="px-6 py-4">
                    <?php if (!empty($s['maitre_stage_nom'])): ?>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0">
                                <?= strtoupper(substr($s['maitre_stage_nom'],0,1)) ?>
                            </div>
                            <span class="text-sm text-gray-700 font-500">
                                <?= htmlspecialchars($s['maitre_stage_nom']) ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <span class="text-gray-300 text-sm">—</span>
                    <?php endif; ?>
                </td>

                <!-- Encadrant -->
                <td class="px-6 py-4">
                    <?php if (!empty($s['maitre_encadrant_nom'])): ?>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0">
                                <?= strtoupper(substr($s['maitre_encadrant_nom'],0,1)) ?>
                            </div>
                            <span class="text-sm text-gray-700 font-500">
                                <?= htmlspecialchars($s['maitre_encadrant_nom']) ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <span class="text-gray-300 text-sm">—</span>
                    <?php endif; ?>
                </td>
<!-- Période -->
                <td class="px-6 py-4">
                    <?php if ($s['date_debut'] && $s['date_fin']):
                        $debut = new DateTime($s['date_debut']);
                        $fin   = new DateTime($s['date_fin']);
                        $duree = $debut->diff($fin);
                        $mois  = $duree->m + ($duree->y * 12);
                    ?>
                    <p class="text-sm text-gray-700 font-500">
                        <?= $debut->format('d/m/Y') ?> → <?= $fin->format('d/m/Y') ?>
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <?= $mois ?> mois
                        <?php if ($s['contrat_libelle']): ?>
                        · <span class="text-violet-500"><?= htmlspecialchars($s['contrat_libelle']) ?></span>
                        <?php endif; ?>
                    </p>
                    <?php else: ?>
                    <span class="text-gray-300">—</span>
                    <?php endif; ?>
                </td>

                <!-- Statut -->
                <td class="px-6 py-4">
                    <?php if ($s['statut'] === 'en_cours'): ?>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-500 px-3 py-1.5 rounded-lg border border-emerald-100">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                            En cours
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 text-xs font-500 px-3 py-1.5 rounded-lg">
                            <i data-lucide="check" class="w-3 h-3"></i>
                            Terminé
                        </span>
                    <?php endif; ?>
                </td>

                <!-- Actions -->
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-1">
                        <!-- Voir -->
                        <a href="index.php?page=stagiaires&action=detail&id=<?= $s['id'] ?>"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition"
                           title="Voir la fiche">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </a>
                        <!-- Modifier -->
                        <a href="index.php?page=stagiaires&action=modifier&id=<?= $s['id'] ?>"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition"
                           title="Modifier">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        <!-- Supprimer -->
                        <button
                           onclick="confirmerSuppression(<?= $s['id'] ?>, '<?= htmlspecialchars($s['prenom'].' '.$s['nom'], ENT_QUOTES) ?>')"
                           class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition"
                           title="Supprimer">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

</div>

<!-- Modal confirmation suppression -->
<div id="modal-suppression" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 fade-up">
        <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="trash-2" class="w-5 h-5 text-red-500"></i>
        </div>
        <h3 class="font-display font-700 text-gray-900 text-lg mb-2">Confirmer la suppression</h3>
        <p class="text-sm text-gray-500 mb-6">
            Vous êtes sur le point de supprimer le dossier de
            <span id="nom-a-supprimer" class="font-600 text-gray-800"></span>.
            Cette action est irréversible.
        </p>
        <div class="flex gap-3">
            <button onclick="fermerModal()"
                class="flex-1 px-4 py-2.5 text-sm font-500 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                Annuler
            </button>
            <a id="lien-suppression" href="#"
                class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-500 text-white bg-red-500 hover:bg-red-600 rounded-xl transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                Supprimer
            </a>
        </div>
    </div>
</div>

<script>
function confirmerSuppression(id, nom) {
    document.getElementById('nom-a-supprimer').textContent = nom;
    document.getElementById('lien-suppression').href =
        'index.php?page=stagiaires&action=supprimer&id=' + id;
    document.getElementById('modal-suppression').classList.remove('hidden');
    lucide.createIcons();
}
function fermerModal() {
    document.getElementById('modal-suppression').classList.add('hidden');
}
// Fermer en cliquant en dehors
document.getElementById('modal-suppression').addEventListener('click', function(e) {
    if (e.target === this) fermerModal();
});
</script>