<?php // views/maitres/liste.php ?>

<!-- Messages status -->
<?php if (isset($_GET['supprime']) || isset($_GET['ajoute']) || isset($_GET['modifie'])): ?>
    <?php if (isset($_GET['supprime'])): ?>
        <div class="toast flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-6 fade-up">
            <i data-lucide="check-circle-2" class="w-4 h-4 flex-shrink-0"></i>
            Maître de stage supprimé avec succès.
        </div>
    <?php elseif (isset($_GET['ajoute'])): ?>
        <div class="toast flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-6 fade-up">
            <i data-lucide="check-circle-2" class="w-4 h-4 flex-shrink-0"></i>
            Maître de stage ajouté avec succès.
        </div>
    <?php elseif (isset($_GET['modifie'])): ?>
        <div class="toast flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-6 fade-up">
            <i data-lucide="check-circle-2" class="w-4 h-4 flex-shrink-0"></i>
            Maître de stage modifié avec succès.
        </div>
    <?php endif; ?>
<?php endif; ?>

<script>
    window.addEventListener('DOMContentLoaded', function() {
        const toasts = document.querySelectorAll('.toast');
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

<!-- En-tête page -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 fade-up fade-up-1">
  <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-teal-50">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-xl font-semibold text-gray-900">Maîtres de stage</h1>
        <p class="text-sm text-gray-600 mt-1">Gestion des encadrants et de leurs stagiaires</p>
      </div>
      <a href="?page=maitres&action=ajouter" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition duration-200">
        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Nouveau maître
      </a>
    </div>
  </div>
</div>

<!-- Liste des maîtres -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden fade-up fade-up-2">
  <div class="p-6">
    <?php if (!empty($maitres)): ?>
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Maître</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Contact</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Département</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Stagiaires</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($maitres as $maitre): ?>
              <tr class="hover:bg-gray-50 transition duration-150">
                <td class="px-4 py-3">
                  <div class="font-semibold text-gray-900"><?= htmlspecialchars($maitre['prenom'] . ' ' . $maitre['nom']) ?></div>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-gray-700"><?= htmlspecialchars($maitre['email']) ?></div>
                  <?php if (!empty($maitre['telephone'])): ?>
                    <div class="text-sm text-gray-500"><?= htmlspecialchars($maitre['telephone']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="px-4 py-3"><span class="text-sm text-gray-700"><?= htmlspecialchars($maitre['departement'] ?: 'Non indiqué') ?></span></td>
                <td class="px-4 py-3">
                  <div class="text-sm text-gray-700">Total: <?= (int)$maitre['nb_stagiaires'] ?></div>
                  <div class="text-xs text-green-600">En cours: <?= (int)$maitre['nb_en_cours'] ?></div>
                  <div class="text-xs text-blue-600">Terminés: <?= (int)$maitre['nb_termines'] ?></div>
                </td>
                <td class="px-4 py-3">
                  <div class="flex gap-2">
                    <a href="?page=maitres&action=modifier&id=<?= (int)$maitre['id'] ?>" class="text-emerald-600 hover:text-emerald-800 transition duration-150" title="Modifier">
                      <i data-lucide="edit" class="w-4 h-4"></i>
                    </a>
                    <a href="?page=maitres&action=supprimer&id=<?= (int)$maitre['id'] ?>" class="text-red-600 hover:text-red-800 transition duration-150" title="Supprimer" onclick="return confirm('Supprimer ce maître de stage ?');">
                      <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="text-center py-12">
        <i data-lucide="user-check" class="w-14 h-14 text-gray-300 mx-auto mb-3"></i>
        <p class="text-lg font-semibold text-gray-800">Aucun maître de stage trouvé</p>
        <p class="text-sm text-gray-500 mb-4">Ajoutez un maître pour commencer</p>
        <a href="?page=maitres&action=ajouter" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-xl transition duration-200">Ajouter un maître</a>
      </div>
    <?php endif; ?>
  </div>
</div>
