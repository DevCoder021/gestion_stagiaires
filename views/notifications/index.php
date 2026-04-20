<?php
$non_lues = array_filter($notifications, fn($n) => !$n['lu']);
$lues     = array_filter($notifications, fn($n) =>  $n['lu']);

$type_labels = [
    'mois_ecoule'   => 'Mois écoulé',
    'fin_proche'    => 'Fin imminente',
    'stage_termine' => 'Stage terminé',
];
$type_colors = [
    'mois_ecoule'   => 'bg-blue-50 text-blue-600 border-blue-100',
    'fin_proche'    => 'bg-red-50 text-red-600 border-red-100',
    'stage_termine' => 'bg-gray-100 text-gray-500 border-gray-200',
];
$type_icons = [
    'mois_ecoule'   => 'clock',
    'fin_proche'    => 'alert-circle',
    'stage_termine' => 'check-circle-2',
];
?>

<!-- Topbar -->
<div class="flex items-center justify-between mb-6 fade-up fade-up-1">
    <p class="text-sm text-gray-500">
        <span class="font-700 text-gray-800"><?= count($non_lues) ?></span> non lue<?= count($non_lues) > 1 ? 's' : '' ?>
        · <span class="font-700 text-gray-800"><?= count($notifications) ?></span> au total
    </p>
    <div class="flex items-center gap-2">
        <?php if (count($non_lues) > 0): ?>
        <a href="index.php?page=notifications&action=tout_marquer"
           class="flex items-center gap-2 text-sm font-500 text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 px-4 py-2 rounded-xl transition">
            <i data-lucide="check-check" class="w-4 h-4"></i>
            Tout marquer lu
        </a>
        <?php endif; ?>
        <?php if (count($notifications) > 0): ?>
        <button onclick="confirmerToutSupprimer()"
           class="flex items-center gap-2 text-sm font-500 text-red-500 bg-red-50 border border-red-100 hover:bg-red-100 px-4 py-2 rounded-xl transition">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
            Tout supprimer
        </button>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($notifications)): ?>
<div class="fade-up fade-up-2 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center py-20 text-center">
    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center border border-gray-100 mb-4">
        <i data-lucide="bell-off" class="w-7 h-7 text-gray-300"></i>
    </div>
    <p class="font-display font-700 text-gray-800 text-base mb-1">Aucune notification</p>
    <p class="text-sm text-gray-400">Les alertes de suivi des stages apparaîtront ici</p>
</div>

<?php else: ?>

<!-- Non lues -->
<?php if (count($non_lues) > 0): ?>
<div class="fade-up fade-up-2 mb-6">
    <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-3">
        Non lues — <?= count($non_lues) ?>
    </p>
    <div class="space-y-3">
        <?php foreach ($non_lues as $n): ?>
        <div class="bg-white border border-blue-100 rounded-2xl p-5 shadow-sm flex items-start gap-4">

            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5
                <?= $type_colors[$n['type']] ?? 'bg-gray-100 text-gray-500 border-gray-200' ?> border">
                <i data-lucide="<?= $type_icons[$n['type']] ?? 'bell' ?>" class="w-4 h-4"></i>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-700 px-2 py-0.5 rounded-lg border
                        <?= $type_colors[$n['type']] ?? 'bg-gray-100 text-gray-500 border-gray-200' ?>">
                        <?= $type_labels[$n['type']] ?? $n['type'] ?>
                    </span>
                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                    <span class="text-xs text-gray-400">
                        <?= (new DateTime($n['created_at']))->format('d/m/Y à H:i') ?>
                    </span>
                </div>
                <p class="text-sm text-gray-800 font-500"><?= htmlspecialchars($n['message']) ?></p>
                <a href="index.php?page=stagiaires&action=detail&id=<?= $n['stagiaire_id'] ?>"
                   class="text-xs text-emerald-600 hover:underline font-500 flex items-center gap-1 mt-2 w-fit">
                    <i data-lucide="user" class="w-3 h-3"></i>
                    Voir le dossier de <?= htmlspecialchars($n['prenom'].' '.$n['nom']) ?>
                </a>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1 flex-shrink-0">
                <!-- Marquer lu -->
                <a href="index.php?page=notifications&action=marquer_lu&id=<?= $n['id'] ?>"
                   class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-emerald-500 hover:bg-emerald-50 transition"
                   title="Marquer comme lu">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </a>
                <!-- Supprimer -->
                <a href="index.php?page=notifications&action=supprimer&id=<?= $n['id'] ?>"
                   onclick="return confirm('Supprimer cette notification ?')"
                   class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition"
                   title="Supprimer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
            </div>

        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Lues -->
<?php if (count($lues) > 0): ?>
<div class="fade-up fade-up-3">
    <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-3">
        Lues — <?= count($lues) ?>
    </p>
    <div class="space-y-2">
        <?php foreach ($lues as $n): ?>
        <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm flex items-start gap-4 opacity-70 hover:opacity-100 transition">

            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 bg-gray-50 text-gray-400 border border-gray-100">
                <i data-lucide="<?= $type_icons[$n['type']] ?? 'bell' ?>" class="w-4 h-4"></i>
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-sm text-gray-600"><?= htmlspecialchars($n['message']) ?></p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-gray-400">
                        <?= (new DateTime($n['created_at']))->format('d/m/Y à H:i') ?>
                    </span>
                    <a href="index.php?page=stagiaires&action=detail&id=<?= $n['stagiaire_id'] ?>"
                       class="text-xs text-gray-400 hover:text-emerald-600 transition flex items-center gap-1">
                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        Voir le dossier
                    </a>
                </div>
            </div>

            <!-- Supprimer -->
            <a href="index.php?page=notifications&action=supprimer&id=<?= $n['id'] ?>"
               onclick="return confirm('Supprimer cette notification ?')"
               class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 hover:text-red-500 hover:bg-red-50 transition flex-shrink-0"
               title="Supprimer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </a>

        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

<!-- Modal tout supprimer -->
<div id="modal-tout-supprimer" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
        <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="trash-2" class="w-5 h-5 text-red-500"></i>
        </div>
        <h3 class="font-display font-700 text-gray-900 text-lg mb-2">Tout supprimer ?</h3>
        <p class="text-sm text-gray-500 mb-6">
            Toutes les notifications seront supprimées définitivement. Cette action est irréversible.
        </p>
        <div class="flex gap-3">
            <button onclick="document.getElementById('modal-tout-supprimer').classList.add('hidden')"
                class="flex-1 px-4 py-2.5 text-sm font-500 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                Annuler
            </button>
            <a href="index.php?page=notifications&action=tout_supprimer"
               class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-500 text-white bg-red-500 hover:bg-red-600 rounded-xl transition">
                <i data-lucide="trash-2" class="w-4 h-4"></i> Supprimer
            </a>
        </div>
    </div>
</div>

<script>
function confirmerToutSupprimer() {
    document.getElementById('modal-tout-supprimer').classList.remove('hidden');
    lucide.createIcons();
}
document.getElementById('modal-tout-supprimer').addEventListener('click', function(e) {
    if (e.target === this) this.classList.add('hidden');
});
</script>