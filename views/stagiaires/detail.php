<?php
// views/stagiaires/detail.php
$debut   = $stagiaire['date_debut'] ? new DateTime($stagiaire['date_debut']) : null;
$fin     = $stagiaire['date_fin']   ? new DateTime($stagiaire['date_fin'])   : null;
$auj     = new DateTime();
$duree   = ($debut && $fin) ? $debut->diff($fin) : null;
$mois    = $duree ? ($duree->m + $duree->y * 12) : 0;
$depasse = $fin && $fin < $auj;
$restant = ($fin && !$depasse && $stagiaire['statut'] === 'en_cours') ? $auj->diff($fin) : null;
$mois_restants = $restant ? ($restant->m + $restant->y * 12) : 0;
$fin_proche    = $restant && $mois_restants <= 1;

// Renouvellement
$renouvellement     = stagiaire_peut_renouveler($stagiaire);
$peut_renouveler    = $renouvellement['peut'];
$msg_renouvellement = $renouvellement['message'];
$max_r              = isset($stagiaire['contrat_renouvellements_max'])
                        ? $stagiaire['contrat_renouvellements_max']
                        : null;
$actuel_r           = (int)($stagiaire['nb_renouvellements'] ?? 0);
?>

<!-- ══ TOAST SUCCÈS ══ -->
<?php if (!empty($_GET['succes'])): ?>
<div id="toast-succes"
     class="flex items-center gap-3 bg-white border border-emerald-100 shadow-md text-emerald-700 text-sm rounded-2xl px-5 py-3.5 mb-6 fade-up"
     style="transition: opacity .6s ease, transform .6s ease;">
    <div class="w-7 h-7 bg-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
    </div>
    <span class="flex-1">
        <?php
        $msgs = [
            'modif'     => 'Dossier mis à jour avec succès.',
            'renouvele' => 'Contrat renouvelé avec succès — statut repassé à En cours.',
            '1'         => 'Stagiaire enregistré avec succès.',
        ];
        echo $msgs[$_GET['succes']] ?? 'Action effectuée avec succès.';
        ?>
    </span>
    <button onclick="dismissToast()" class="text-gray-300 hover:text-gray-500 transition">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
<script>
function dismissToast() {
    const t = document.getElementById('toast-succes');
    if (!t) return;
    t.style.opacity = '0';
    t.style.transform = 'translateY(-8px)';
    setTimeout(() => t.remove(), 600);
}
setTimeout(dismissToast, 5000);
</script>
<?php endif; ?>

<!-- ══ BANNIÈRE ALERTE CONTRAT ══ -->
<?php if ($depasse || $fin_proche): ?>
<div class="flex items-center justify-between
     <?= $depasse ? 'bg-red-50 border-red-100' : 'bg-amber-50 border-amber-100' ?>
     border rounded-2xl px-5 py-4 mb-6 fade-up">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0
             <?= $depasse ? 'bg-red-100' : 'bg-amber-100' ?>">
            <i data-lucide="<?= $depasse ? 'alert-circle' : 'clock' ?>"
               class="w-4 h-4 <?= $depasse ? 'text-red-500' : 'text-amber-500' ?>"></i>
        </div>
        <div>
            <p class="text-sm font-700 <?= $depasse ? 'text-red-700' : 'text-amber-700' ?>">
                <?= $depasse ? 'Contrat expiré' : 'Fin de contrat imminente' ?>
            </p>
            <p class="text-xs <?= $depasse ? 'text-red-400' : 'text-amber-500' ?> mt-0.5">
                <?= $depasse
                    ? 'Stage terminé depuis ' . $fin->diff($auj)->days . ' jours'
                    : 'Il reste ' . $restant->days . ' jour(s) avant la fin' ?>
            </p>
        </div>
    </div>
    <?php if ($peut_renouveler): ?>
    <a href="index.php?page=stagiaires&action=renouveler&id=<?= $stagiaire['id'] ?>"
       class="flex items-center gap-2 px-4 py-2 text-sm font-600
              <?= $depasse ? 'bg-red-500 hover:bg-red-600' : 'bg-amber-500 hover:bg-amber-600' ?>
              text-white rounded-xl transition flex-shrink-0 shadow-sm">
        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
        Renouveler le contrat
    </a>
    <?php else: ?>
    <div class="flex items-center gap-2 px-4 py-2 text-sm font-500 bg-gray-100 text-gray-400 rounded-xl flex-shrink-0">
        <i data-lucide="x-circle" class="w-4 h-4"></i>
        Non renouvelable
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-3 gap-6">

    <!-- ══ COLONNE GAUCHE ══ -->
    <div class="col-span-2 space-y-5">

        <!-- Carte identité -->
        <div class="fade-up fade-up-1 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-display font-700 text-xl shadow-md shadow-emerald-500/20 flex-shrink-0">
                        <?= strtoupper(substr($stagiaire['prenom'],0,1).substr($stagiaire['nom'],0,1)) ?>
                    </div>
                    <div>
                        <h2 class="font-display font-800 text-gray-900 text-xl leading-tight">
                            <?= htmlspecialchars($stagiaire['prenom'].' '.$stagiaire['nom']) ?>
                        </h2>
                        <p class="text-sm text-gray-400 mt-0.5">
                            <?= htmlspecialchars($stagiaire['matricule'] ?? 'Pas de matricule') ?>
                        </p>
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            <?php if ($stagiaire['statut'] === 'en_cours'): ?>
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-500 px-3 py-1 rounded-lg border border-emerald-100">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> En cours
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 text-xs font-500 px-3 py-1 rounded-lg">
                                <i data-lucide="check" class="w-3 h-3"></i> Terminé
                            </span>
                            <?php endif; ?>
                            <?php if ($stagiaire['contrat_libelle']): ?>
                            <span class="bg-violet-50 text-violet-600 text-xs font-500 px-3 py-1 rounded-lg border border-violet-100">
                                <?= htmlspecialchars($stagiaire['contrat_libelle']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($depasse): ?>
                            <span class="bg-red-50 text-red-500 text-xs font-500 px-3 py-1 rounded-lg border border-red-100">
                                Expiré
                            </span>
                            <?php elseif ($fin_proche): ?>
                            <span class="bg-amber-50 text-amber-600 text-xs font-500 px-3 py-1 rounded-lg border border-amber-100">
                                Fin proche
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <a href="index.php?page=stagiaires&action=modifier&id=<?= $stagiaire['id'] ?>"
                   class="flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-500 px-4 py-2 rounded-xl transition flex-shrink-0">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Modifier
                </a>
            </div>

            <!-- Grille infos -->
            <div class="grid grid-cols-2 gap-3">
                <?php
                function detail_field($icon, $label, $value) {
                    if (empty($value)) $value = '—';
                    echo "
                    <div class='flex items-start gap-3 p-3 bg-gray-50 rounded-xl'>
                        <div class='w-7 h-7 bg-white rounded-lg flex items-center justify-center flex-shrink-0 shadow-sm border border-gray-100 mt-0.5'>
                            <i data-lucide='{$icon}' class='w-3.5 h-3.5 text-gray-500'></i>
                        </div>
                        <div class='min-w-0'>
                            <p class='text-xs text-gray-400 uppercase tracking-widest font-700 mb-0.5'>{$label}</p>
                            <p class='text-sm text-gray-800 font-500 break-words'>" . htmlspecialchars($value) . "</p>
                        </div>
                    </div>";
                }
                ?>
                <?php detail_field('mail',      'Email',            $stagiaire['email']                ?? '') ?>
                <?php detail_field('phone',      'Téléphone',        $stagiaire['telephone']            ?? '') ?>
                <?php detail_field('book-open',  'Filière',          $stagiaire['filiere']              ?? '') ?>
                <?php detail_field('layers',     'Niveau',           $stagiaire['niveau']               ?? '') ?>
                <?php detail_field('building-2', 'Établissement',    $stagiaire['etablissement_origine']?? '') ?>
                <?php detail_field('activity',   'Activité actuelle',$stagiaire['activite_actuelle']    ?? '') ?>
            </div>

            <?php if (!empty($stagiaire['sujet_stage'])): ?>
            <div class="mt-4 p-4 bg-violet-50 border border-violet-100 rounded-xl">
                <p class="text-xs text-violet-500 uppercase tracking-widest font-700 mb-1">Sujet du stage</p>
                <p class="text-sm text-gray-800"><?= htmlspecialchars($stagiaire['sujet_stage']) ?></p>
            </div>
            <?php endif; ?>

            <?php if (!empty($stagiaire['observations'])): ?>
            <div class="mt-3 p-4 bg-amber-50 border border-amber-100 rounded-xl">
                <p class="text-xs text-amber-600 uppercase tracking-widest font-700 mb-1">Observations</p>
                <p class="text-sm text-gray-700"><?= nl2br(htmlspecialchars($stagiaire['observations'])) ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Notifications -->
        <?php if (!empty($notifs_stagiaire)): ?>
        <div class="fade-up fade-up-3 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
                <i data-lucide="bell" class="w-4 h-4 text-gray-400"></i>
                <h3 class="font-display font-700 text-gray-900 text-sm">Historique des notifications</h3>
            </div>
            <div class="divide-y divide-gray-50">
                <?php foreach ($notifs_stagiaire as $n): ?>
                <div class="flex items-start gap-3 px-6 py-4 <?= !$n['lu'] ? 'bg-blue-50/30' : '' ?>">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5
                        <?= $n['type']==='fin_proche' ? 'bg-red-50' : ($n['type']==='stage_termine' ? 'bg-gray-100' : 'bg-blue-50') ?>">
                        <i data-lucide="bell" class="w-3.5 h-3.5
                            <?= $n['type']==='fin_proche' ? 'text-red-500' : ($n['type']==='stage_termine' ? 'text-gray-400' : 'text-blue-500') ?>"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-700"><?= htmlspecialchars($n['message']) ?></p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            <?= (new DateTime($n['created_at']))->format('d/m/Y à H:i') ?>
                        </p>
                    </div>
                    <?php if (!$n['lu']): ?>
                    <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1.5"></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- ══ COLONNE DROITE ══ -->
    <div class="space-y-5">

        <!-- Période -->
        <div class="fade-up fade-up-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                <h3 class="font-display font-700 text-gray-900 text-sm">Période du stage</h3>
            </div>
            <?php if ($debut && $fin):
                $total_jours = max(1, $debut->diff($fin)->days);
                $ecoule      = min($debut->diff($auj)->days, $total_jours);
                $pct         = max(0, min(100, round(($ecoule / $total_jours) * 100)));
            ?>
            <div class="space-y-3">
                <div class="flex justify-between text-xs text-gray-500 font-500">
                    <span><?= $debut->format('d/m/Y') ?></span>
                    <span><?= $fin->format('d/m/Y') ?></span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all
                         <?= $depasse ? 'bg-red-400' : ($fin_proche ? 'bg-amber-400' : 'bg-emerald-400') ?>"
                         style="width:<?= $pct ?>%"></div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-400"><?= $pct ?>% écoulé</span>
                    <span class="font-display font-700 text-gray-800 text-sm"><?= $mois ?> mois</span>
                </div>
                <?php if ($restant && !$depasse): ?>
                <div class="<?= $fin_proche ? 'bg-amber-50 border-amber-100' : 'bg-emerald-50 border-emerald-100' ?> border rounded-xl p-3 text-center">
                    <p class="text-xs font-500 <?= $fin_proche ? 'text-amber-600' : 'text-emerald-600' ?>">Temps restant</p>
                    <p class="font-display font-800 <?= $fin_proche ? 'text-amber-700' : 'text-emerald-700' ?> text-2xl mt-0.5">
                        <?= $mois_restants > 0 ? $mois_restants . ' mois' : $restant->days . ' j.' ?>
                    </p>
                    <?php if ($mois_restants > 0): ?>
                    <p class="text-xs <?= $fin_proche ? 'text-amber-400' : 'text-emerald-400' ?>"><?= $restant->days ?> jours</p>
                    <?php endif; ?>
                </div>
                <?php elseif ($depasse): ?>
                <div class="bg-red-50 border border-red-100 rounded-xl p-3 text-center">
                    <p class="text-xs text-red-500 font-500">Terminé depuis</p>
                    <p class="font-display font-800 text-red-600 text-2xl mt-0.5"><?= $fin->diff($auj)->days ?> jours</p>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Contrat + Renouvellement -->
        <div class="fade-up fade-up-3 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="refresh-cw" class="w-4 h-4 text-gray-400"></i>
                <h3 class="font-display font-700 text-gray-900 text-sm">Contrat</h3>
            </div>

            <!-- Type actuel -->
            <div class="bg-gray-50 rounded-xl p-3 mb-3">
                <p class="text-xs text-gray-400 uppercase tracking-widest font-700 mb-1">Type actuel</p>
                <p class="text-sm text-gray-800 font-500">
                    <?= htmlspecialchars($stagiaire['contrat_libelle'] ?? 'Non défini') ?>
                </p>
            </div>

            <!-- Dates -->
            <?php if ($debut && $fin): ?>
            <div class="grid grid-cols-2 gap-2 mb-3">
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Début</p>
                    <p class="text-sm font-700 text-gray-800"><?= $debut->format('d/m/Y') ?></p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Fin</p>
                    <p class="text-sm font-700 <?= $depasse ? 'text-red-500' : 'text-gray-800' ?>">
                        <?= $fin->format('d/m/Y') ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Compteur visuel renouvellements -->
            <?php if ($max_r !== null): ?>
            <div class="bg-gray-50 rounded-xl p-3 mb-3">
                <p class="text-xs text-gray-400 uppercase tracking-widest font-700 mb-2">Renouvellements</p>
                <div class="flex items-center gap-2 flex-wrap">
                    <?php for ($i = 0; $i < (int)$max_r; $i++): ?>
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-700
                         <?= $i < $actuel_r ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-400' ?>">
                        <?= $i + 1 ?>
                    </div>
                    <?php endfor; ?>
                    <span class="text-xs text-gray-400">
                        <?= $actuel_r ?>/<?= $max_r ?> utilisé<?= $actuel_r > 1 ? 's' : '' ?>
                    </span>
                </div>
                <?php if (!$peut_renouveler && (int)$max_r > 0): ?>
                <p class="text-xs text-red-500 mt-2 font-500 flex items-center gap-1">
                    <i data-lucide="x-circle" class="w-3 h-3"></i> Limite atteinte
                </p>
                <?php elseif (!empty($msg_renouvellement)): ?>
                <p class="text-xs text-emerald-600 mt-2"><?= htmlspecialchars($msg_renouvellement) ?></p>
                <?php endif; ?>
            </div>
            <?php elseif ($max_r === null && $stagiaire['type_contrat_id']): ?>
            <div class="flex items-center gap-2 bg-blue-50 border border-blue-100 rounded-xl px-3 py-2 mb-3">
                <i data-lucide="infinity" class="w-4 h-4 text-blue-400 flex-shrink-0"></i>
                <p class="text-xs text-blue-600">Renouvellements illimités</p>
            </div>
            <?php endif; ?>

            <!-- Statut contrat -->
            <?php if ($depasse): ?>
            <div class="flex items-center gap-2 bg-red-50 border border-red-100 rounded-xl px-3 py-2 mb-3">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 flex-shrink-0"></i>
                <p class="text-xs text-red-600 font-500">Ce contrat est expiré</p>
            </div>
            <?php elseif ($fin_proche): ?>
            <div class="flex items-center gap-2 bg-amber-50 border border-amber-100 rounded-xl px-3 py-2 mb-3">
                <i data-lucide="clock" class="w-4 h-4 text-amber-500 flex-shrink-0"></i>
                <p class="text-xs text-amber-600 font-500">Expire dans <?= $restant->days ?> jour(s)</p>
            </div>
            <?php else: ?>
            <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2 mb-3">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 flex-shrink-0"></i>
                <p class="text-xs text-emerald-600 font-500">Contrat actif</p>
            </div>
            <?php endif; ?>

            <!-- Bouton renouveler -->
            <?php if ($peut_renouveler): ?>
            <a href="index.php?page=stagiaires&action=renouveler&id=<?= $stagiaire['id'] ?>"
               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-sm font-500
                      <?= ($depasse || $fin_proche) ? 'bg-gray-900 hover:bg-black text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-600' ?>
                      rounded-xl transition">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                <?= ($depasse || $fin_proche) ? 'Renouveler le contrat' : 'Modifier le contrat' ?>
            </a>
            <?php else: ?>
            <div class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-sm font-500 bg-red-50 text-red-400 rounded-xl border border-red-100 cursor-not-allowed">
                <i data-lucide="x-circle" class="w-4 h-4"></i>
                Renouvellement impossible
            </div>
            <?php endif; ?>
        </div>

        <!-- Actions rapides -->
        <div class="fade-up fade-up-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-display font-700 text-gray-900 text-sm mb-3">Actions rapides</h3>
            <div class="space-y-2">
                <a href="index.php?page=stagiaires&action=modifier&id=<?= $stagiaire['id'] ?>"
                   class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-xl transition">
                    <i data-lucide="pencil" class="w-4 h-4 text-gray-400"></i>
                    Modifier le dossier
                </a>
                <button onclick="confirmerSuppression(<?= $stagiaire['id'] ?>, '<?= htmlspecialchars($stagiaire['prenom'].' '.$stagiaire['nom'], ENT_QUOTES) ?>')"
                   class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-500 bg-red-50 hover:bg-red-100 rounded-xl transition">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    Supprimer ce dossier
                </button>
            </div>
        </div>

    </div>
</div>

<!-- Modal suppression -->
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
                <i data-lucide="trash-2" class="w-4 h-4"></i> Supprimer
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
document.getElementById('modal-suppression').addEventListener('click', function(e) {
    if (e.target === this) fermerModal();
});
</script>