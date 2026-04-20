<?php
// views/stagiaires/renouveler.php
$renouvellement  = stagiaire_peut_renouveler($stagiaire);
$peut_renouveler = $renouvellement['peut'];
$max_r           = isset($stagiaire['contrat_renouvellements_max']) ? (int)$stagiaire['contrat_renouvellements_max'] : null;
$actuel_r        = (int)($stagiaire['nb_renouvellements'] ?? 0);

$fin_actuelle = $stagiaire['date_fin']
    ? (new DateTime($stagiaire['date_fin']))->format('d/m/Y')
    : '—';
$fin_min = $stagiaire['date_fin']
    ? (new DateTime($stagiaire['date_fin']))->modify('+1 day')->format('Y-m-d')
    : (new DateTime())->format('Y-m-d');
$nouveau_debut = $stagiaire['date_fin']
    ? (new DateTime($stagiaire['date_fin']))->modify('+1 day')->format('d/m/Y')
    : (new DateTime())->format('d/m/Y');
?>

<?php if (!$peut_renouveler): ?>
<!-- Renouvellement bloqué -->
<div class="max-w-xl fade-up">
    <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-8 text-center">
        <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i data-lucide="x-circle" class="w-7 h-7 text-red-500"></i>
        </div>
        <h2 class="font-display font-700 text-gray-900 text-lg mb-2">Renouvellement impossible</h2>
        <p class="text-sm text-gray-500 mb-1"><?= htmlspecialchars($renouvellement['message']) ?></p>
        <p class="text-xs text-gray-400 mb-6">
            <?= htmlspecialchars($stagiaire['contrat_libelle'] ?? '') ?>
            · <?= $actuel_r ?>/<?= $max_r ?? '∞' ?> renouvellement<?= $actuel_r > 1 ? 's' : '' ?> utilisé<?= $actuel_r > 1 ? 's' : '' ?>
        </p>
        <a href="index.php?page=stagiaires&action=detail&id=<?= $stagiaire['id'] ?>"
           class="inline-flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-500 px-5 py-2.5 rounded-xl transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Retour au dossier
        </a>
    </div>
</div>

<?php else: ?>
<!-- Formulaire renouvellement -->
<?php if (!empty($erreurs)): ?>
<div class="max-w-xl bg-red-50 border border-red-100 rounded-2xl p-5 mb-6 fade-up">
    <div class="flex items-center gap-2 mb-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-red-500"></i>
        <p class="text-sm font-700 text-red-700">Erreur</p>
    </div>
    <?php foreach ($erreurs as $e): ?>
    <p class="text-sm text-red-600 flex items-center gap-2">
        <span class="w-1 h-1 bg-red-400 rounded-full"></span>
        <?= htmlspecialchars($e) ?>
    </p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="max-w-xl fade-up fade-up-1">

    <!-- Info stagiaire -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-5">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-display font-700 text-base shadow-sm flex-shrink-0">
                <?= strtoupper(substr($stagiaire['prenom'],0,1).substr($stagiaire['nom'],0,1)) ?>
            </div>
            <div>
                <p class="font-display font-700 text-gray-900">
                    <?= htmlspecialchars($stagiaire['prenom'].' '.$stagiaire['nom']) ?>
                </p>
                <p class="text-sm text-gray-400"><?= htmlspecialchars($stagiaire['matricule'] ?? '—') ?></p>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-50 grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xs text-gray-400 uppercase tracking-widest font-700 mb-1">Contrat actuel</p>
                <p class="text-sm text-gray-800 font-500">
                    <?= htmlspecialchars($stagiaire['contrat_libelle'] ?? '—') ?>
                </p>
            </div>
            <div class="bg-red-50 rounded-xl p-3">
                <p class="text-xs text-red-400 uppercase tracking-widest font-700 mb-1">Date de fin actuelle</p>
                <p class="text-sm text-red-700 font-700"><?= $fin_actuelle ?></p>
            </div>
        </div>

        <!-- Compteur renouvellements si limite définie -->
        <?php if ($max_r !== null): ?>
        <div class="mt-3 pt-3 border-t border-gray-50">
            <p class="text-xs text-gray-400 uppercase tracking-widest font-700 mb-2">Renouvellements</p>
            <div class="flex items-center gap-2">
                <?php for ($i = 0; $i < $max_r; $i++): ?>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-700
                     <?= $i < $actuel_r ? 'bg-emerald-500 text-white' : ($i === $actuel_r ? 'bg-amber-400 text-white' : 'bg-gray-200 text-gray-400') ?>">
                    <?= $i + 1 ?>
                </div>
                <?php endfor; ?>
                <span class="text-xs text-gray-400 ml-1">
                    <?= $actuel_r ?>/<?= $max_r ?> — il reste <?= $max_r - $actuel_r ?> renouvellement<?= ($max_r - $actuel_r) > 1 ? 's' : '' ?>
                </span>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Formulaire -->
    <form method="POST" action="" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Nouveau contrat</h2>
                <p class="text-xs text-gray-400">
                    La nouvelle date de début sera le <?= $nouveau_debut ?>
                </p>
            </div>
        </div>

        <div class="p-6 space-y-5">

            <!-- Nouvelle date de fin -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Nouvelle date de fin <span class="text-red-400">*</span>
                </label>
                <input type="date" name="nouvelle_date_fin"
                    min="<?= $fin_min ?>"
                    required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
                <p class="text-xs text-gray-400 mt-1.5">Doit être après le <?= $fin_actuelle ?></p>
            </div>

            <!-- Nouveau type de contrat -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Nouveau type de contrat
                    <span class="text-gray-300 font-400 normal-case tracking-normal ml-1">(laisser vide pour garder le même)</span>
                </label>
                <select name="type_contrat_id"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="">— Garder : <?= htmlspecialchars($stagiaire['contrat_libelle'] ?? 'actuel') ?> —</option>
                    <?php foreach ($contrats as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Résumé visuel -->
            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
                <p class="text-xs text-emerald-600 uppercase tracking-widest font-700 mb-2">Résumé du renouvellement</p>
                <div class="flex items-center gap-3 text-sm">
                    <div class="text-center">
                        <p class="text-xs text-gray-400">Ancienne fin</p>
                        <p class="font-700 text-red-500"><?= $fin_actuelle ?></p>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-emerald-400 flex-shrink-0"></i>
                    <div class="text-center">
                        <p class="text-xs text-gray-400">Nouveau début</p>
                        <p class="font-700 text-emerald-700"><?= $nouveau_debut ?></p>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-emerald-400 flex-shrink-0"></i>
                    <div class="text-center">
                        <p class="text-xs text-gray-400">Nouvelle fin</p>
                        <p class="font-700 text-emerald-700" id="preview-fin">—</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex items-center justify-end gap-3 px-6 pb-6">
            <a href="index.php?page=stagiaires&action=detail&id=<?= $stagiaire['id'] ?>"
               class="flex items-center gap-2 px-5 py-2.5 text-sm font-500 text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition">
                <i data-lucide="x" class="w-4 h-4"></i> Annuler
            </a>
            <button type="submit"
                class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 px-6 py-2.5 rounded-xl transition shadow-sm shadow-emerald-500/25">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                Confirmer le renouvellement
            </button>
        </div>

    </form>
</div>

<script>
document.querySelector('input[name="nouvelle_date_fin"]').addEventListener('change', function() {
    const el = document.getElementById('preview-fin');
    if (this.value) {
        const d = new Date(this.value);
        el.textContent = d.toLocaleDateString('fr-FR', {day:'2-digit', month:'2-digit', year:'numeric'});
    } else {
        el.textContent = '—';
    }
});
</script>

<?php endif; ?>