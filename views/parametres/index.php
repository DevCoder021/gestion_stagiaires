<?php // views/parametres/index.php ?>

<?php if (!empty($_GET['succes'])): ?>
<div id="toast-succes"
     class="flex items-center gap-3 bg-white border border-emerald-100 shadow-md text-emerald-700 text-sm rounded-2xl px-5 py-3.5 mb-6 fade-up"
     style="transition: opacity .6s ease, transform .6s ease;">
    <div class="w-7 h-7 bg-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
    </div>
    <span class="flex-1">Paramètres mis à jour avec succès.</span>
    <button onclick="this.closest('div').remove()" class="text-gray-300 hover:text-gray-500">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
<script>setTimeout(() => document.getElementById('toast-succes')?.remove(), 5000);</script>
<?php endif; ?>

<div class="max-w-xl fade-up fade-up-1 space-y-6">

    <!-- Profil admin -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i data-lucide="user" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Mon profil</h2>
                <p class="text-xs text-gray-400">Informations du maître de stage</p>
            </div>
        </div>

        <form method="POST" action="" class="p-6 space-y-4">
            <input type="hidden" name="action" value="profil">

            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Nom complet</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($admin['nom'] ?? '') ?>"
                    required
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                    Email <span class="text-red-400">*</span>
                    <span class="text-gray-300 font-400 normal-case tracking-normal ml-1">— les notifications seront envoyées ici</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                    </div>
                    <input type="email" name="email" value="<?= htmlspecialchars($admin['email'] ?? '') ?>"
                        required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
                </div>
                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                    <i data-lucide="info" class="w-3 h-3"></i>
                    C'est cet email qui recevra toutes les alertes de suivi des stagiaires
                </p>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                    class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 px-6 py-2.5 rounded-xl transition shadow-sm shadow-emerald-500/25">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- Changer mot de passe -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                <i data-lucide="lock" class="w-4 h-4 text-blue-500"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Changer le mot de passe</h2>
                <p class="text-xs text-gray-400">Laissez vide pour ne pas modifier</p>
            </div>
        </div>

        <form method="POST" action="" class="p-6 space-y-4">
            <input type="hidden" name="action" value="password">

            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Nouveau mot de passe</label>
                <input type="password" name="nouveau_mdp"
                    placeholder="••••••••"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <div>
                <label class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">Confirmer le mot de passe</label>
                <input type="password" name="confirm_mdp"
                    placeholder="••••••••"
                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-400 focus:ring-1 focus:ring-emerald-400 transition">
            </div>

            <?php if (!empty($erreur_mdp)): ?>
            <p class="text-xs text-red-500 flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                <?= htmlspecialchars($erreur_mdp) ?>
            </p>
            <?php endif; ?>

            <div class="flex justify-end pt-2">
                <button type="submit"
                    class="flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-sm font-500 px-6 py-2.5 rounded-xl transition">
                    <i data-lucide="key" class="w-4 h-4"></i>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    <!-- Tester l'envoi email -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-50">
            <div class="w-8 h-8 bg-violet-50 rounded-lg flex items-center justify-center">
                <i data-lucide="send" class="w-4 h-4 text-violet-500"></i>
            </div>
            <div>
                <h2 class="font-display font-700 text-gray-900 text-sm">Tester les notifications email</h2>
                <p class="text-xs text-gray-400">Envoie un email de test à ton adresse</p>
            </div>
        </div>
        <div class="p-6">
            <?php if (!empty($_GET['test_email'])): ?>
            <div class="flex items-center gap-2 bg-<?= $_GET['test_email']==='ok' ? 'emerald' : 'red' ?>-50 border border-<?= $_GET['test_email']==='ok' ? 'emerald' : 'red' ?>-100 rounded-xl px-4 py-3 mb-4">
                <i data-lucide="<?= $_GET['test_email']==='ok' ? 'check-circle-2' : 'x-circle' ?>"
                   class="w-4 h-4 text-<?= $_GET['test_email']==='ok' ? 'emerald' : 'red' ?>-500"></i>
                <p class="text-sm text-<?= $_GET['test_email']==='ok' ? 'emerald' : 'red' ?>-700 font-500">
                    <?= $_GET['test_email']==='ok' ? 'Email envoyé avec succès ! Vérifie ta boîte mail.' : "Erreur d'envoi. Vérifie la configuration SMTP." ?>
                </p>
            </div>
            <?php endif; ?>
            <p class="text-sm text-gray-500 mb-4">
                Un email de test sera envoyé à <strong><?= htmlspecialchars($admin['email'] ?? '—') ?></strong>
            </p>
            <a href="index.php?page=parametres&action=test_email"
               class="flex items-center gap-2 bg-violet-500 hover:bg-violet-600 text-white text-sm font-500 px-5 py-2.5 rounded-xl transition shadow-sm shadow-violet-500/20 w-fit">
                <i data-lucide="send" class="w-4 h-4"></i>
                Envoyer un email test
            </a>
        </div>
    </div>

</div>