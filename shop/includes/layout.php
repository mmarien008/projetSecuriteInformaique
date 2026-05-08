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
    echo '<body class="bg-slate-50 text-slate-900">';
    echo '<header class="bg-white border-b border-slate-200">';
    echo '<nav class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">';
    echo '<a href="index.php" class="font-bold text-xl text-slate-800">MiniShop</a>';
    echo '<div class="flex items-center gap-3">';

    if (is_logged_in()) {
        $name = htmlspecialchars((string) current_user()['full_name'], ENT_QUOTES, 'UTF-8');
        echo '<span class="text-sm text-slate-600">Bonjour, ' . $name . '</span>';
        echo '<a href="dashboard.php" class="px-3 py-2 rounded-lg bg-slate-900 text-white text-sm">Espace vendeur</a>';
        echo '<a href="logout.php" class="px-3 py-2 rounded-lg border border-slate-300 text-sm">Deconnexion</a>';
    } else {
        echo '<a href="login.php" class="px-3 py-2 rounded-lg border border-slate-300 text-sm">Connexion</a>';
        echo '<a href="register.php" class="px-3 py-2 rounded-lg bg-slate-900 text-white text-sm">Creer un compte</a>';
    }

    echo '</div>';
    echo '</nav>';
    echo '</header>';
    echo '<main class="max-w-6xl mx-auto px-4 py-8">';

    $flash = get_flash();
    if ($flash !== null) {
        $type = $flash['type'] === 'error' ? 'bg-red-100 text-red-800 border-red-200' : 'bg-emerald-100 text-emerald-800 border-emerald-200';
        $msg = htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');
        echo '<div class="mb-6 p-4 rounded-xl border ' . $type . '">' . $msg . '</div>';
    }
}

function render_footer(): void
{
    echo '</main>';
    echo '<footer class="border-t border-slate-200 bg-white">';
    echo '<div class="max-w-6xl mx-auto px-4 py-6 text-sm text-slate-500">MiniShop en PHP + SQLite + Tailwind CSS</div>';
    echo '</footer>';
    echo '</body>';
    echo '</html>';
}
