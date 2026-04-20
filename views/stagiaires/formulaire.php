<?php
// views/stagiaires/formulaire.php
$est_modif = ($mode === 'modifier');

function val($donnees, $cle, $defaut = '') {
    return htmlspecialchars($donnees[$cle] ?? $defaut);
}
function sel($donnees, $cle, $valeur) {
    return ($donnees[$cle] ?? '') == $valeur ? 'selected' : '';
}
?>

<!-- Erreurs -->
<?php if (!empty($erreurs)): ?>
<div class="bg-red-50 border border-red-100 rounded-2xl p-5 mb-6 fade-up">
    <div class="flex items-center gap-2 mb-3">
        <i data-lucide="alert-circle" class="w-4 h-4 text-red-500"></i>
        <p class="text-sm font-700 text-red-700">Veuillez corriger les erreurs suivantes :</p>
    </div>
    <ul class="space-y-1">
        <?php foreach ($erreurs as $e): ?>
        <li class="text-sm text-red-600 flex items-center gap-2">
            <span class="w-1 h-1 bg-red-400 rounded-full flex-shrink-0"></span>
            <?= htmlspecialchars($e) ?>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" action="" class="space-y-6 fade-up fade-up-1">

    <!-- ══ INFOS PERSONNELLES ══ -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i data-lucide="user" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Informations personnelles</h2>
                <p class="text-xs text-gray-400">Identité du stagiaire</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-2 gap-5">

            <!-- Prénom -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Prénom <span class="text-red-400">*</span>
                </label>
                <input type="text" name="prenom" value="<?= val($donnees,'prenom') ?>"
                    placeholder="Ex : Koné" required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Nom -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Nom <span class="text-red-400">*</span>
                </label>
                <input type="text" name="nom" value="<?= val($donnees,'nom') ?>"
                    placeholder="Ex : Mariam" required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="<?= val($donnees,'email') ?>"
                    placeholder="stagiaire@email.com"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Téléphone -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Téléphone</label>
                <input type="tel" name="telephone" value="<?= val($donnees,'telephone') ?>"
                    placeholder="+225 07 00 00 00 00"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Matricule -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Matricule</label>
                <input type="text" name="matricule" value="<?= val($donnees,'matricule') ?>"
                    placeholder="Ex : UAO2024-0101"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Filière — champ texte libre -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Filière</label>
                <input type="text" name="filiere" value="<?= val($donnees,'filiere') ?>"
                    placeholder="Ex : Informatique, Gestion, Droit..."
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Niveau — champ texte libre -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Niveau</label>
                <input type="text" name="niveau" value="<?= val($donnees,'niveau') ?>"
                    placeholder="Ex : Licence 3, Master 2, BTS 2..."
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

        </div>
    </div>

    <!-- ══ ORIGINE ══ -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                <i data-lucide="building-2" class="w-4 h-4 text-blue-500"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Origine & Activité</h2>
                <p class="text-xs text-gray-400">Établissement d'origine et situation actuelle</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-2 gap-5">

            <!-- Établissement d'origine — texte libre -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Établissement d'origine
                </label>
                <input type="text" name="etablissement_origine"
                    value="<?= val($donnees,'etablissement_origine') ?>"
                    placeholder="Ex : UAO Bouaké, ISTC Abidjan, PIGIER..."
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Type établissement — Université publique / privée uniquement -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Type d'établissement
                </label>
                <select name="type_etablissement"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="">— Choisir —</option>
                    <option value="universite_publique"  <?= sel($donnees,'type_etablissement','universite_publique') ?>>
                        Université publique
                    </option>
                    <option value="universite_privee"    <?= sel($donnees,'type_etablissement','universite_privee') ?>>
                        Université privée
                    </option>
                </select>
            </div>

            <!-- Activité actuelle -->
            <div class="col-span-2">
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Activité actuelle
                </label>
                <select name="activite_actuelle"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="">— Choisir —</option>
                    <option value="En cours de scolarité"        <?= sel($donnees,'activite_actuelle','En cours de scolarité') ?>>En cours de scolarité</option>
                    <option value="Temps plein en entreprise"    <?= sel($donnees,'activite_actuelle','Temps plein en entreprise') ?>>Temps plein en entreprise</option>
                    <option value="Alternance entreprise/école"  <?= sel($donnees,'activite_actuelle','Alternance entreprise/école') ?>>Alternance entreprise / école</option>
                    <option value="Fin d'études"                 <?= sel($donnees,'activite_actuelle',"Fin d'études") ?>>Fin d'études</option>
                    <option value="Autre"                        <?= sel($donnees,'activite_actuelle','Autre') ?>>Autre</option>
                </select>
            </div>

        </div>
    </div>

    <!-- ══ INFOS DU STAGE ══ -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-violet-50 rounded-lg flex items-center justify-center">
                <i data-lucide="briefcase" class="w-4 h-4 text-violet-500"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Informations du stage</h2>
                <p class="text-xs text-gray-400">Type de contrat, dates et sujet</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-2 gap-5">

            <!-- Type de contrat -->
            <div class="col-span-2">
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Type de contrat de stage
                </label>
                <select name="type_contrat_id"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="">— Choisir un type de contrat —</option>
                    <?php foreach ($contrats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= sel($donnees,'type_contrat_id',$c['id']) ?>>
                        <?= htmlspecialchars($c['libelle']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Maître assigné -->
            <div class="col-span-2">
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Maître de stage assigné
                </label>
                <select name="maitre_stage_id"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="">— Aucun maître assigné —</option>
                    <?php foreach ($maitres as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= sel($donnees,'maitre_stage_id',$m['id']) ?>>
                        <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?> (<?= htmlspecialchars($m['departement'] ?: 'Sans département') ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-1">Le maître de stage qui encadre ce stagiaire</p>
            </div>

            <!-- Date début -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Date de début <span class="text-red-400">*</span>
                </label>
                <input type="date" name="date_debut" value="<?= val($donnees,'date_debut') ?>" required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Date fin -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Date de fin <span class="text-red-400">*</span>
                </label>
                <input type="date" name="date_fin" value="<?= val($donnees,'date_fin') ?>" required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Statut -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Statut</label>
                <select name="statut"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-emerald-400 transition">
                    <option value="en_cours" <?= sel($donnees,'statut','en_cours') ?>>En cours</option>
                    <option value="termine"  <?= sel($donnees,'statut','termine')  ?>>Terminé</option>
                </select>
            </div>

            <!-- Sujet -->
            <div class="col-span-2">
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Sujet du stage</label>
                <input type="text" name="sujet_stage" value="<?= val($donnees,'sujet_stage') ?>"
                    placeholder="Ex : Développement d'une application web de gestion..."
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <!-- Observations -->
            <div class="col-span-2">
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Observations</label>
                <textarea name="observations" rows="3"
                    placeholder="Notes ou remarques supplémentaires..."
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition resize-none"
                ><?= val($donnees,'observations') ?></textarea>
            </div>

        </div>
    </div>

    <!-- ══ MAÎTRES DE STAGE ══ -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                <i data-lucide="user-check" class="w-4 h-4 text-blue-600"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Maîtres de stage</h2>
                <p class="text-xs text-gray-400">Assignation des encadrants</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-2 gap-5">

            <!-- Maître propriétaire (celui qui enregistre) -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Maître propriétaire <span class="text-red-400">*</span>
                </label>
                <select name="maitre_stage_id" class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
                    <option value="">Sélectionner un maître</option>
                    <?php
                    $pdo = get_pdo();
                    $stmt = $pdo->query("SELECT id, nom, prenom FROM maitres_stage WHERE actif = 1 ORDER BY nom, prenom");
                    $maitres = $stmt->fetchAll();
                    foreach ($maitres as $maitre):
                    ?>
                        <option value="<?= $maitre['id'] ?>" <?= sel($donnees, 'maitre_stage_id', $maitre['id']) ?>>
                            <?= htmlspecialchars($maitre['nom'] . ' ' . $maitre['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-1">Le maître qui enregistre et gère ce stagiaire</p>
            </div>

            <!-- Maître encadrant (optionnel) -->
            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Maître encadrant
                </label>
                <select name="maitre_encadrant_id" class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
                    <option value="">Aucun encadrant assigné</option>
                    <?php foreach ($maitres as $maitre): ?>
                        <option value="<?= $maitre['id'] ?>" <?= sel($donnees, 'maitre_encadrant_id', $maitre['id']) ?>>
                            <?= htmlspecialchars($maitre['nom'] . ' ' . $maitre['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-1">Encadrant supplémentaire (optionnel)</p>
            </div>

        </div>
    </div>

    <!-- Boutons -->
    <div class="flex items-center justify-end gap-3">
        <a href="index.php?page=stagiaires&action=liste"
           class="flex items-center gap-2 px-5 py-2.5 text-sm font-500 text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition">
            <i data-lucide="x" class="w-4 h-4"></i>
            Annuler
        </a>
        <button type="submit"
            class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 px-6 py-2.5 rounded-xl transition shadow-sm shadow-emerald-500/25">
            <i data-lucide="<?= $est_modif ? 'save' : 'plus' ?>" class="w-4 h-4"></i>
            <?= $est_modif ? 'Enregistrer les modifications' : 'Créer le stagiaire' ?>
        </button>
    </div>

</form>