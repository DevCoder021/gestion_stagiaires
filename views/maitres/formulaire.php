<?php // views/maitres/formulaire.php ?>

<!-- En-tête page -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 fade-up fade-up-1">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-teal-50">
        <div class="flex items-center">
            <a href="?page=maitres&action=liste" class="mr-4 p-2 text-gray-600 hover:text-emerald-600 hover:bg-white/50 rounded-xl transition-colors duration-200">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-xl font-semibold text-gray-900"><?= isset($maitre) ? 'Modifier un maître de stage' : 'Ajouter un maître de stage' ?></h1>
                <p class="text-sm text-gray-600 mt-1"><?= isset($maitre) ? 'Modifiez les informations du maître de stage' : 'Créez un nouveau compte maître de stage' ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Formulaire -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up fade-up-2">
    <div class="p-6">
        <?php if (!empty($erreur)): ?>
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 fade-up fade-up-3">
                <div class="flex items-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mr-3"></i>
                    <p class="text-red-800 font-medium"><?= htmlspecialchars($erreur) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($succes)): ?>
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4 fade-up fade-up-3">
                <div class="flex items-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-green-600 mr-3"></i>
                    <p class="text-green-800 font-medium"><?= htmlspecialchars($succes) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="fade-up fade-up-4">
                    <label for="prenom" class="block text-sm font-medium text-gray-700 mb-2">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($maitre['prenom'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200" placeholder="Ex: Jean" required>
                </div>
                <div class="fade-up fade-up-4">
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($maitre['nom'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200" placeholder="Ex: Dupont" required>
                </div>

                <div class="md:col-span-2 fade-up fade-up-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($maitre['email'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200" placeholder="exemple@uao.edu.ci" required>
                    <p class="text-xs text-gray-500 mt-1">Un compte utilisateur sera créé automatiquement avec cet email</p>
                </div>

                <div class="fade-up fade-up-6">
                    <label for="departement" class="block text-sm font-medium text-gray-700 mb-2">Département</label>
                    <select id="departement" name="departement" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200">
                        <option value="">Sélectionner un département</option>
                        <option value="Informatique" <?= ($maitre['departement'] ?? '') === 'Informatique' ? 'selected' : '' ?>>Informatique</option>
                        <option value="Gestion" <?= ($maitre['departement'] ?? '') === 'Gestion' ? 'selected' : '' ?>>Gestion</option>
                        <option value="Économie" <?= ($maitre['departement'] ?? '') === 'Économie' ? 'selected' : '' ?>>Économie</option>
                        <option value="Droit" <?= ($maitre['departement'] ?? '') === 'Droit' ? 'selected' : '' ?>>Droit</option>
                        <option value="Lettres" <?= ($maitre['departement'] ?? '') === 'Lettres' ? 'selected' : '' ?>>Lettres</option>
                        <option value="Sciences" <?= ($maitre['departement'] ?? '') === 'Sciences' ? 'selected' : '' ?>>Sciences</option>
                        <option value="Autre" <?= ($maitre['departement'] ?? '') === 'Autre' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>

                <div class="fade-up fade-up-6">
                    <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($maitre['telephone'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-200" placeholder="+225 XX XX XX XX">
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100 fade-up fade-up-7">
                <a href="?page=maitres&action=liste" class="px-6 py-3 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition duration-200">Annuler</a>
                <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-medium flex items-center gap-2 transition duration-200">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <?= isset($maitre) ? 'Modifier' : 'Créer le maître' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', function() {
        const toasts = document.querySelectorAll('.toast, .bg-red-50, .bg-green-50');
        toasts.forEach(function(toast) {
            setTimeout(function() {
                toast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';
                setTimeout(function() { toast.remove(); }, 500);
            }, 5000);
        });
    });
</script>
