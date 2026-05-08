<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function render_head(string $title): void
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html>';
    echo '<html lang="fr">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . $safeTitle . '</title>';
    echo '<script src="https://cdn.tailwindcss.com"></script>';
    echo '</head>';
    echo '<body class="bg-slate-950 text-slate-100 min-h-screen">';
    echo '<header class="border-b border-slate-800 bg-slate-900">';
    echo '<nav class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">';
    echo '<a href="index.php" class="font-extrabold tracking-wide text-cyan-300">Cyber Range Mini</a>';
    echo '<div class="flex items-center gap-3 text-sm">';

    if (is_logged_in()) {
        $name = htmlspecialchars((string) current_user()['full_name'], ENT_QUOTES, 'UTF-8');
        echo '<span class="text-slate-300">' . $name . '</span>';
        echo '<a href="dashboard.php" class="px-3 py-2 rounded-lg bg-cyan-500 text-slate-950 font-semibold">Dashboard</a>';
        echo '<a href="simulate.php" class="px-3 py-2 rounded-lg border border-slate-700">Simulations</a>';
        echo '<a href="logs.php" class="px-3 py-2 rounded-lg border border-slate-700">Journaux</a>';
        echo '<a href="logout.php" class="px-3 py-2 rounded-lg border border-slate-700">Deconnexion</a>';
    } else {
        echo '<a href="login.php" class="px-3 py-2 rounded-lg border border-slate-700">Connexion</a>';
        echo '<a href="register.php" class="px-3 py-2 rounded-lg bg-cyan-500 text-slate-950 font-semibold">Creer un compte</a>';
    }

    echo '</div>';
    echo '</nav>';
    echo '</header>';
    echo '<main class="max-w-6xl mx-auto px-4 py-8">';

    $flash = get_flash();
    if ($flash !== null) {
        $typeClasses = $flash['type'] === 'error'
            ? 'bg-red-900/40 border-red-700 text-red-200'
            : 'bg-emerald-900/30 border-emerald-700 text-emerald-200';
        echo '<div class="mb-6 border rounded-xl p-4 ' . $typeClasses . '">';
        echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');
        echo '</div>';
    }
}

function render_footer(): void
{
    echo '</main>';
    echo '<footer class="border-t border-slate-800 py-5 text-center text-xs text-slate-400">';
    echo 'Plateforme pedagogique locale de cybersecurite';
    echo '</footer>';
    echo '</body>';
    echo '</html>';
}
