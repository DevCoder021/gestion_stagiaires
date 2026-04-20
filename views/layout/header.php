<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_titre ?? 'Stagium') ?> — UAO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Syne', sans-serif; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up   { animation: fadeUp .4s ease both; }
        .fade-up-1 { animation-delay: .05s; }
        .fade-up-2 { animation-delay: .10s; }
        .fade-up-3 { animation-delay: .15s; }
        .fade-up-4 { animation-delay: .22s; }

        .sidebar-bg {
            background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
        }

        .nav-active {
            background: rgba(16,185,129,0.12);
            color: #10b981;
            border-left: 2px solid #10b981;
        }
        .nav-inactive {
            color: #6b7280;
            border-left: 2px solid transparent;
        }
        .nav-inactive:hover {
            background: rgba(255,255,255,0.04);
            color: #d1d5db;
        }

        @keyframes pulse-ring {
            0%   { transform: scale(1);   opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        .pulse-ring::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: #ef4444;
            animation: pulse-ring 1.5s ease-out infinite;
        }

        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }

        .table-row { transition: background .12s; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex">

<!-- ════════════════════════════
     SIDEBAR
════════════════════════════ -->
<aside class="sidebar-bg w-64 min-h-screen flex flex-col fixed top-0 left-0 z-50 shadow-2xl">

    <!-- Logo -->
    <div class="px-5 py-6 border-b border-white/5">
        <div class="flex items-center gap-2">
            <img src="assets/stagium.png" alt="Stagium" style="width:48px;height:48px;flex-shrink:0;">
            <div class="min-w-0">
                <p class="font-display text-white font-700 text-base leading-none">Stagium</p>
                <p class="text-emerald-400/70 text-xs mt-1 leading-none">UAO · Bouaké</p>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        <?php
        $page_active = $page_active ?? '';
        $nb_notifs   = $nb_notifs   ?? 0;

        function nav_link($label, $icon, $page, $page_active, $badge = 0) {
            $cls = ($page_active === $page) ? 'nav-active' : 'nav-inactive';
            $b = $badge > 0
                ? "<span class='relative ml-auto'><span class='pulse-ring'></span><span class='relative z-10 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-700'>{$badge}</span></span>"
                : '';
            echo "
            <a href='index.php?page={$page}'
               class='flex items-center gap-3 pl-3 pr-3 py-2.5 rounded-r-xl text-sm font-500 transition-all {$cls}'>
                <i data-lucide='{$icon}' class='w-4 h-4 flex-shrink-0'></i>
                <span class='flex-1'>{$label}</span>
                {$b}
            </a>";
        }

        function nav_section($label) {
            echo "<p class='text-xs font-700 text-gray-600 uppercase tracking-widest pl-3 pt-5 pb-1.5 font-display'>{$label}</p>";
        }
        ?>

        <?php nav_section('Principal') ?>
        <?php nav_link('Tableau de bord', 'layout-dashboard',  'dashboard',     $page_active) ?>
        <?php nav_link('Stagiaires',      'users',             'stagiaires',    $page_active) ?>
        <?php if (($_SESSION['admin_role'] ?? '') === 'super_admin'): ?>
            <?php nav_link('Maîtres de stage', 'user-check', 'maitres', $page_active) ?>
        <?php endif; ?>
        <?php nav_section('Système') ?>
        <?php nav_link('Notifications',   'bell',              'notifications', $page_active, $nb_notifs) ?>
        <?php nav_link('Paramètres',       'settings',          'parametres',    $page_active) ?>

    </nav>

    <!-- Divider -->
    <div class="mx-4 h-px bg-gradient-to-r from-transparent via-white/8 to-transparent mb-3"></div>

    <!-- Admin -->
    <div class="px-3 pb-5 space-y-1">
        <div class="flex items-center gap-3 px-3 py-2.5 bg-white/5 rounded-xl">
            <!-- Avatar initiales -->
            <div class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center text-white text-xs font-display font-700 flex-shrink-0">
                <?= strtoupper(substr($_SESSION['admin_nom'] ?? 'AD', 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-white text-sm font-500 leading-none truncate">
                    <?= htmlspecialchars($_SESSION['admin_nom'] ?? 'Administrateur') ?>
                </p>
                <p class="text-gray-500 text-xs mt-1 leading-none"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $_SESSION['admin_role'] ?? 'admin'))) ?></p>
            </div>
            <!-- Indicateur en ligne -->
            <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full flex-shrink-0"></div>
        </div>

        <a href="index.php?page=auth&action=logout"
           class="flex items-center gap-2.5 px-3 py-2.5 text-gray-500 hover:text-red-400 hover:bg-red-500/8 rounded-xl text-sm transition-all group w-full">
            <i data-lucide="log-out" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
            Déconnexion
        </a>
    </div>

</aside>

<!-- ════════════════════════════
     ZONE PRINCIPALE
════════════════════════════ -->
<div class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- Topbar -->
    <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-40">

        <div>
            <p class="text-xs text-gray-400 uppercase tracking-widest font-500 mb-0.5">Stagium</p>
            <h1 class="font-display text-gray-900 text-lg font-700 leading-tight">
                <?= htmlspecialchars($page_titre ?? 'Tableau de bord') ?>
            </h1>
        </div>

        <div class="flex items-center gap-2">

            <?php if (($page_active ?? '') === 'stagiaires'): ?>
            <a href="index.php?page=stagiaires&action=ajouter"
               class="flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-500 px-4 py-2.5 rounded-xl transition shadow-sm shadow-emerald-500/25">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Nouveau stagiaire
            </a>
            <?php endif; ?>

            <!-- Cloche -->
            <a href="index.php?page=notifications"
               class="relative w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-gray-700 transition border border-gray-100">
                <i data-lucide="bell" class="w-4 h-4"></i>
                <?php if ($nb_notifs > 0): ?>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                <?php endif; ?>
            </a>

            <!-- Date -->
            <div class="flex items-center gap-2 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2.5">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400"></i>
                <span class="text-xs text-gray-500 font-500">
                    <?= (new DateTime())->format('d/m/Y') ?>
                </span>
            </div>

        </div>
    </header>

    <!-- Contenu -->
    <main class="flex-1 p-8">