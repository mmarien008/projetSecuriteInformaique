<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

require_auth();

$pdo = app_db();
$totalLogs = (int) $pdo->query('SELECT COUNT(*) FROM event_logs')->fetchColumn();
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalSql = (int) $pdo->query("SELECT COUNT(*) FROM event_logs WHERE scenario = 'sql_injection'")->fetchColumn();
$totalXss = (int) $pdo->query("SELECT COUNT(*) FROM event_logs WHERE scenario = 'xss'")->fetchColumn();
$totalBrute = (int) $pdo->query("SELECT COUNT(*) FROM event_logs WHERE scenario = 'bruteforce'")->fetchColumn();

render_head('Dashboard');
?>
<section class="mb-8">
    <h1 class="text-3xl font-black">Dashboard Cyber Range</h1>
    <p class="text-slate-400 mt-1">Vue d'ensemble des simulations enregistrees.</p>
</section>

<section class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <article class="rounded-xl bg-slate-900 border border-slate-800 p-4"><p class="text-xs text-slate-400">Utilisateurs</p><p class="text-2xl font-bold mt-1"><?= $totalUsers ?></p></article>
    <article class="rounded-xl bg-slate-900 border border-slate-800 p-4"><p class="text-xs text-slate-400">Evenements</p><p class="text-2xl font-bold mt-1"><?= $totalLogs ?></p></article>
    <article class="rounded-xl bg-slate-900 border border-slate-800 p-4"><p class="text-xs text-slate-400">SQLi</p><p class="text-2xl font-bold mt-1"><?= $totalSql ?></p></article>
    <article class="rounded-xl bg-slate-900 border border-slate-800 p-4"><p class="text-xs text-slate-400">XSS</p><p class="text-2xl font-bold mt-1"><?= $totalXss ?></p></article>
    <article class="rounded-xl bg-slate-900 border border-slate-800 p-4"><p class="text-xs text-slate-400">Force brute</p><p class="text-2xl font-bold mt-1"><?= $totalBrute ?></p></article>
</section>

<section class="mt-8 grid md:grid-cols-2 gap-4">
    <a href="simulate.php" class="rounded-xl border border-cyan-600 bg-cyan-500/10 p-5 hover:bg-cyan-500/20 transition">
        <h2 class="font-bold text-cyan-300">Lancer une simulation</h2>
        <p class="text-slate-300 text-sm mt-1">Executer un scenario SQL Injection, XSS ou force brute.</p>
    </a>
    <a href="logs.php" class="rounded-xl border border-slate-700 bg-slate-900 p-5 hover:bg-slate-800 transition">
        <h2 class="font-bold">Consulter les journaux</h2>
        <p class="text-slate-300 text-sm mt-1">Analyser les entrees, resultats et horodatages.</p>
    </a>
</section>
<?php render_footer();
