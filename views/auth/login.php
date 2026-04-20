<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Stagium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Syne', sans-serif; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .5s ease both; }

        /* Motif de fond géométrique */
        .bg-pattern {
            background-color: #0f172a;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(16,185,129,0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(20,184,166,0.06) 0%, transparent 40%),
                radial-gradient(circle at 60% 80%, rgba(16,185,129,0.05) 0%, transparent 40%);
        }

        /* Grille décorative */
        .bg-grid {
            background-image: linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        input:focus { outline: none; }

        .input-field {
            transition: border-color .2s, box-shadow .2s;
        }
        .input-field:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.12);
        }
    </style>
</head>
<body class="bg-pattern bg-grid min-h-screen flex items-center justify-center px-4">

<div class="fade-up w-full max-w-md">

    <!-- Card principale -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- Bande supérieure décorative -->
        <div class="h-1.5 bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500"></div>

        <div class="px-10 py-10">

            <!-- Logo + titre -->
            <div class="text-center mb-8">
                <img src="assets/stagium.png" alt="Stagium" style="width:100px;height:100px;display:block;margin:0 auto 16px;">
                <h1 class="font-display text-2xl font-800 text-gray-900 leading-tight">
                    Stagium
                </h1>
                <p class="text-sm text-gray-400 mt-1.5">
                    Université Alassane Ouattara · Bouaké
                </p>
            </div>

            <!-- Message d'erreur -->
            <?php if (!empty($erreur)): ?>
            <div class="flex items-center gap-3 bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3 mb-6">
                <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                <span><?= htmlspecialchars($erreur) ?></span>
            </div>
            <?php endif; ?>

            <!-- Formulaire -->
            <form action="" method="POST" class="space-y-5">

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                        Adresse email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="admin@uao.ci"
                            required
                            class="input-field w-full border border-gray-200 bg-gray-50 rounded-xl pl-10 pr-4 py-3 text-sm text-gray-800"
                            <?php if (!empty($_POST['email'])): ?>
                                value="<?= htmlspecialchars($_POST['email']) ?>"
                            <?php endif; ?>
                        >
                    </div>
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="password" class="block text-xs font-700 text-gray-500 uppercase tracking-widest mb-2">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="input-field w-full border border-gray-200 bg-gray-50 rounded-xl pl-10 pr-10 py-3 text-sm text-gray-800"
                        >
                        <!-- Bouton afficher/masquer mot de passe -->
                        <button type="button" id="toggle-pwd"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition">
                            <i data-lucide="eye" class="w-4 h-4" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Bouton connexion -->
                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-600 py-3 rounded-xl transition-all shadow-md shadow-emerald-500/25 text-sm mt-2"
                >
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Se connecter
                </button>

                <!-- Lien inscription -->
                <div class="text-center mt-4">
                    <a href="index.php?page=auth&action=register"
                       class="text-emerald-400 hover:text-emerald-300 text-sm font-500 transition-colors">
                        Nouveau maître de stage ? Créer un compte →
                    </a>
                </div>

            </form>

        </div>

        <!-- Footer card -->
        <div class="bg-gray-50 border-t border-gray-100 px-10 py-4 flex items-center justify-center gap-2">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-500"></i>
            <p class="text-xs text-gray-400">Accès sécurisé · Administrateur uniquement</p>
        </div>

    </div>

    <!-- Texte sous la card -->
    <p class="text-center text-xs text-white/20 mt-6">
        © 2026 UAO Bouaké — Stagium
    </p>

</div>

<script>
    // Initialisation de toutes les icônes Lucide sur la page
    lucide.createIcons();

    // Afficher / masquer le mot de passe
    const toggleBtn = document.getElementById('toggle-pwd');
    const pwdInput  = document.getElementById('password');
    const eyeIcon   = document.getElementById('eye-icon');

    toggleBtn.addEventListener('click', () => {
        const isHidden = pwdInput.type === 'password';
        pwdInput.type  = isHidden ? 'text' : 'password';
        // On change l'icône selon l'état
        eyeIcon.setAttribute('data-lucide', isHidden ? 'eye-off' : 'eye');
        lucide.createIcons(); // Re-render pour la nouvelle icône
    });
</script>

</body>
</html>