<?php // views/dashboard/index.php ?>

<!-- ══ 4 CARTES STATS ══ -->
<div class="grid grid-cols-4 gap-5 mb-8">

    <!-- Total -->
    <div class="stat-card fade-up fade-up-1 bg-white rounded-2xl border border-gray-100 p-5 shadow-sm relative overflow-hidden">
        <div class="absolute -top-5 -right-5 w-20 h-20 bg-gray-50 rounded-full"></div>
        <div class="relative">
            <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
                <i data-lucide="users" class="w-4 h-4 text-gray-500"></i>
            </div>
            <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-1">Total</p>
            <p class="font-display text-3xl font-800 text-gray-900"><?= $total ?></p>
            <p class="text-xs text-gray-300 mt-1">Stagiaires</p>
        </div>
    </div>

    <!-- En cours -->
    <div class="stat-card fade-up fade-up-2 bg-white rounded-2xl border border-gray-100 p-5 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-t-2xl"></div>
        <div class="absolute -top-5 -right-5 w-20 h-20 bg-emerald-50 rounded-full"></div>
        <div class="relative">
            <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center mb-3">
                <i data-lucide="zap" class="w-4 h-4 text-emerald-500"></i>
            </div>
            <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-1">En cours</p>
            <p class="font-display text-3xl font-800 text-emerald-600"><?= $en_cours ?></p>
            <div class="flex items-center gap-1 mt-1">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                <p class="text-xs text-emerald-500">Actifs</p>
            </div>
        </div>
    </div>

    <!-- Terminés -->
    <div class="stat-card fade-up fade-up-3 bg-white rounded-2xl border border-gray-100 p-5 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-t-2xl"></div>
        <div class="absolute -top-5 -right-5 w-20 h-20 bg-blue-50 rounded-full"></div>
        <div class="relative">
            <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500"></i>
            </div>
            <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-1">Terminés</p>
            <p class="font-display text-3xl font-800 text-blue-500"><?= $termines ?></p>
            <p class="text-xs text-gray-300 mt-1">Clôturés</p>
        </div>
    </div>

    <!-- Expirent bientôt -->
    <div class="stat-card fade-up fade-up-4 bg-white rounded-2xl border border-gray-100 p-5 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-orange-400 rounded-t-2xl"></div>
        <div class="absolute -top-5 -right-5 w-20 h-20 bg-amber-50 rounded-full"></div>
        <div class="relative">
            <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center mb-3">
                <i data-lucide="clock" class="w-4 h-4 text-amber-500"></i>
            </div>
            <p class="text-xs font-700 text-gray-400 uppercase tracking-widest mb-1">Expirent</p>
            <p class="font-display text-3xl font-800 text-amber-500"><?= $expirent_bientot ?></p>
            <p class="text-xs text-amber-400 mt-1">Dans 30 jours</p>
        </div>
    </div>

</div>

<div class="grid grid-cols-3 gap-6">

    <!-- ══ TABLEAU RÉCENTS (2/3) ══ -->
    <div class="col-span-2 fade-up fade-up-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-50">
            <div>
                <h2 class="font-display font-700 text-gray-900 text-base">Stagiaires récents</h2>
                <p class="text-xs text-gray-400 mt-0.5">Les 5 derniers dossiers</p>
            </div>
            <a href="index.php?page=stagiaires&action=liste"
               class="flex items-center gap-1.5 text-xs font-500 text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition">
                Voir tous <i data-lucide="arrow-right" class="w-3 h-3"></i>
            </a>
        </div>

        <?php if (empty($recents)): ?>
        <div class="flex flex-col items-center justify-center py-14 text-center">
            <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-100 mb-3">
                <i data-lucide="users" class="w-5 h-5 text-gray-300"></i>
            </div>
            <p class="text-sm text-gray-400 mb-4">Aucun stagiaire pour l'instant</p>
            <a href="index.php?page=stagiaires&action=ajouter"
               class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-500 px-4 py-2 rounded-xl transition">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Ajouter
            </a>
        </div>
        <?php else: ?>
        <div class="divide-y divide-gray-50">
            <?php foreach ($recents as $s): ?>
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50/60 transition">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0 shadow-sm">
                    <?= strtoupper(substr($s['prenom'],0,1).substr($s['nom'],0,1)) ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-500 text-gray-800 truncate">
                        <?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?>
                    </p>
                    <p class="text-xs text-gray-400 truncate">
                        <?= htmlspecialchars($s['filiere'] ?? '—') ?>
                        <?php if ($s['date_fin']): ?>
                        · fin <?= (new DateTime($s['date_fin']))->format('d/m/Y') ?>
                        <?php endif; ?>
                    </p>
                </div>
                <?php if ($s['statut'] === 'en_cours'): ?>
                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs font-500 px-2.5 py-1 rounded-lg border border-emerald-100 flex-shrink-0">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> En cours
                </span>
                <?php else: ?>
                <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 text-xs font-500 px-2.5 py-1 rounded-lg flex-shrink-0">
                    <i data-lucide="check" class="w-3 h-3"></i> Terminé
                </span>
                <?php endif; ?>
                <a href="index.php?page=stagiaires&action=detail&id=<?= $s['id'] ?>"
                   class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-300 hover:text-emerald-500 hover:bg-emerald-50 transition flex-shrink-0">
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- ══ COLONNE DROITE (1/3) ══ -->
    <div class="space-y-5">

        <!-- Alertes urgentes -->
        <div class="fade-up fade-up-3 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-50">
                <div class="w-7 h-7 bg-amber-50 rounded-lg flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-amber-500"></i>
                </div>
                <h3 class="font-display font-700 text-gray-900 text-sm">Fins imminentes</h3>
            </div>
            <?php if (empty($urgents)): ?>
            <div class="px-5 py-8 text-center">
                <i data-lucide="check-circle-2" class="w-8 h-8 text-emerald-300 mx-auto mb-2"></i>
                <p class="text-xs text-gray-400">Aucun contrat n'expire dans les 30 prochains jours</p>
            </div>
            <?php else: ?>
            <div class="divide-y divide-gray-50">
                <?php foreach ($urgents as $u):
                    $fin  = new DateTime($u['date_fin']);
                    $auj  = new DateTime();
                    $days = (int) $auj->diff($fin)->days;
                ?>
                <div class="flex items-center gap-3 px-5 py-3.5">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0">
                        <?= strtoupper(substr($u['prenom'],0,1).substr($u['nom'],0,1)) ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-500 text-gray-800 truncate">
                            <?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?>
                        </p>
                        <p class="text-xs text-amber-500 font-500">
                            <?= $days <= 7 ? 'Dans '.$days.' j.' : 'Dans '.$days.' jours' ?>
                        </p>
                    </div>
                    <a href="index.php?page=stagiaires&action=detail&id=<?= $u['id'] ?>"
                       class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-300 hover:text-amber-500 hover:bg-amber-50 transition flex-shrink-0">
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Raccourcis rapides -->
        <div class="fade-up fade-up-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-display font-700 text-gray-900 text-sm mb-4">Accès rapide</h3>
            <div class="space-y-2">
                <a href="index.php?page=stagiaires&action=ajouter"
                   class="flex items-center gap-3 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 rounded-xl transition shadow-sm shadow-emerald-500/20">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    Nouveau stagiaire
                </a>
                <a href="index.php?page=stagiaires&action=liste&statut=en_cours"
                   class="flex items-center gap-3 px-4 py-2.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-sm font-500 rounded-xl transition">
                    <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                    Stages en cours
                </a>
                <a href="index.php?page=notifications"
                   class="flex items-center gap-3 px-4 py-2.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-sm font-500 rounded-xl transition">
                    <i data-lucide="bell" class="w-4 h-4 text-gray-400"></i>
                    Notifications
                    <?php if ($nb_notifs > 0): ?>
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-700">
                        <?= $nb_notifs ?>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

    </div>
</div>