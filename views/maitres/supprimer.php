<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-red-50 to-pink-50">
        <div class="flex items-center">
            <a href="?page=maitres&action=liste" class="mr-4 p-2 text-gray-600 hover:text-red-600 hover:bg-white/50 rounded-xl transition-colors duration-200">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Supprimer un maître de stage</h1>
                <p class="text-sm text-gray-600 mt-1">Confirmer la suppression de ce maître de stage</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        <!-- Messages -->
        <?php if (!empty($erreur)): ?>
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-3"></i>
                <p class="text-red-800 font-medium"><?= htmlspecialchars($erreur) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Confirmation -->
        <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
            <div class="flex items-start">
                <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600 mr-4 mt-0.5"></i>
                <div>
                    <h3 class="text-lg font-semibold text-red-900 mb-2">Attention : Action irréversible</h3>
                    <p class="text-red-800 mb-4">
                        Êtes-vous sûr de vouloir supprimer le maître de stage <strong><?= htmlspecialchars($maitre['prenom'] . ' ' . $maitre['nom']) ?></strong> ?
                    </p>
                    <div class="bg-white rounded-lg p-4 border border-red-300">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-700">Nom :</span>
                                <span class="text-gray-900"><?= htmlspecialchars($maitre['nom']) ?></span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Prénom :</span>
                                <span class="text-gray-900"><?= htmlspecialchars($maitre['prenom']) ?></span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Email :</span>
                                <span class="text-gray-900"><?= htmlspecialchars($maitre['email']) ?></span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Département :</span>
                                <span class="text-gray-900"><?= htmlspecialchars($maitre['departement'] ?: 'Non spécifié') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <?php
        $stats = maitre_compter_stagiaires($maitre['id']);
        if ($stats['total'] > 0):
        ?>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-6">
            <div class="flex items-start">
                <i data-lucide="users" class="w-6 h-6 text-amber-600 mr-4 mt-0.5"></i>
                <div>
                    <h3 class="text-lg font-semibold text-amber-900 mb-2">Stagiaires assignés</h3>
                    <p class="text-amber-800 mb-4">
                        Ce maître de stage a encore <strong><?= $stats['total'] ?> stagiaire(s)</strong> assigné(s).
                        Vous devez les réassigner à un autre maître avant de pouvoir supprimer ce compte.
                    </p>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-white rounded-lg p-3 text-center border border-amber-300">
                            <div class="text-2xl font-bold text-amber-600"><?= $stats['total'] ?></div>
                            <div class="text-sm text-amber-800">Total</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 text-center border border-amber-300">
                            <div class="text-2xl font-bold text-emerald-600"><?= $stats['en_cours'] ?></div>
                            <div class="text-sm text-amber-800">En cours</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 text-center border border-amber-300">
                            <div class="text-2xl font-bold text-blue-600"><?= $stats['termines'] ?></div>
                            <div class="text-sm text-amber-800">Terminés</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
            <a href="?page=maitres&action=liste"
               class="px-6 py-3 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition-colors duration-200">
                Annuler
            </a>
            <?php if ($stats['total'] == 0): ?>
            <form method="POST" class="inline">
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-colors duration-200 flex items-center"
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce maître de stage ? Cette action est irréversible.')">
                    <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i>
                    Supprimer définitivement
                </button>
            </form>
            <?php else: ?>
            <button type="button" class="px-6 py-3 bg-gray-400 text-white rounded-xl font-medium cursor-not-allowed flex items-center" disabled>
                <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                Suppression impossible
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>