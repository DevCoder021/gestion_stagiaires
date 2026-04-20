<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Maître de stage — Stagium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Syne', sans-serif; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up   { animation: fadeUp .4s ease both; }
        .fade-up-1 { animation-delay: .05s; }
        .fade-up-2 { animation-delay: .10s; }
        .fade-up-3 { animation-delay: .15s; }
        .fade-up-4 { animation-delay: .22s; }
        .fade-up-5 { animation-delay: .28s; }
        .fade-up-6 { animation-delay: .34s; }
        .fade-up-7 { animation-delay: .40s; }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-teal-50 min-h-screen flex items-center justify-center p-4">

    <!-- Container principal -->
    <div class="w-full max-w-md fade-up">

        <!-- Logo et titre -->
        <div class="text-center mb-8 fade-up-1">
            <img src="assets/stagium.png" alt="Stagium" class="w-16 h-16 mx-auto mb-4">
            <h1 class="text-2xl font-display font-800 text-gray-900 mb-2">Stagium</h1>
            <p class="text-gray-600 text-sm">Inscription Maître de stage</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white rounded-2xl shadow-xl p-8 fade-up-2">

            <!-- Message d'erreur -->
            <?php if (!empty($erreur)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm fade-up-3">
                    <i data-lucide="alert-circle" class="w-4 h-4 inline mr-2"></i>
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <!-- Message de succès -->
            <?php if (!empty($succes)): ?>
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm fade-up-3">
                    <i data-lucide="check-circle" class="w-4 h-4 inline mr-2"></i>
                    <?= htmlspecialchars($succes) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">

                <!-- Nom et Prénom -->
                <div class="grid grid-cols-2 gap-4 fade-up-4">
                    <div>
                        <label class="block text-sm font-600 text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="nom" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                               placeholder="Votre nom">
                    </div>
                    <div>
                        <label class="block text-sm font-600 text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="prenom" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                               placeholder="Votre prénom">
                    </div>
                </div>

                <!-- Email -->
                <div class="fade-up-5">
                    <label class="block text-sm font-600 text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                           placeholder="votre.email@exemple.com">
                </div>

                <!-- Département -->
                <div class="fade-up-6">
                    <label class="block text-sm font-600 text-gray-700 mb-2">Département</label>
                    <input type="text" name="departement"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                           placeholder="Ex: Informatique, Biologie...">
                </div>

                <!-- Téléphone -->
                <div class="fade-up-6">
                    <label class="block text-sm font-600 text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" name="telephone"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                           placeholder="+225 XX XX XX XX">
                </div>

                <!-- Mot de passe -->
                <div class="fade-up-7">
                    <label class="block text-sm font-600 text-gray-700 mb-2">Mot de passe *</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                           placeholder="Minimum 6 caractères">
                </div>

                <!-- Confirmation mot de passe -->
                <div class="fade-up-7">
                    <label class="block text-sm font-600 text-gray-700 mb-2">Confirmer le mot de passe *</label>
                    <input type="password" name="password2" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                           placeholder="Retapez votre mot de passe">
                </div>

                <!-- Bouton -->
                <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-600 py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] fade-up-7">
                    Créer mon compte
                </button>

            </form>

            <!-- Lien retour login -->
            <div class="mt-6 text-center fade-up-7">
                <a href="index.php?page=auth&action=login"
                   class="text-emerald-600 hover:text-emerald-700 text-sm font-500 transition-colors">
                    ← Déjà un compte ? Se connecter
                </a>
            </div>

        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-gray-500 text-xs fade-up-7">
            Stagium — Université Alassane Ouattara · Bouaké
        </div>

    </div>

    <script>
        lucide.createIcons();

        // Auto-hide messages après 5 secondes
        document.addEventListener('DOMContentLoaded', function() {
            const messages = document.querySelectorAll('.bg-red-50, .bg-green-50');
            messages.forEach(msg => {
                setTimeout(() => {
                    msg.style.transition = 'opacity 0.5s ease';
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500);
                }, 5000);
            });
        });
    </script>

</body>
</html>