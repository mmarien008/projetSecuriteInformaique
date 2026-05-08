<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

render_head('Cyber Range Mini');
?>
<section class="grid lg:grid-cols-2 gap-8 items-center">
    <div>
        <h1 class="text-4xl md:text-5xl font-black leading-tight">Apprenez la cybersecurite en mode laboratoire</h1>
        <p class="mt-4 text-slate-300">Cyber Range Mini permet de simuler des scenarios d'injection SQL, XSS et force brute dans un environnement local controle.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <?php if (is_logged_in()): ?>
                <a href="simulate.php" class="px-4 py-2 rounded-xl bg-cyan-500 text-slate-950 font-semibold">Lancer une simulation</a>
                <a href="logs.php" class="px-4 py-2 rounded-xl border border-slate-700">Voir les journaux</a>
            <?php else: ?>
                <a href="register.php" class="px-4 py-2 rounded-xl bg-cyan-500 text-slate-950 font-semibold">Creer un compte</a>
                <a href="login.php" class="px-4 py-2 rounded-xl border border-slate-700">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
        <h2 class="text-xl font-bold text-cyan-300">Scenarios disponibles</h2>
        <ul class="mt-4 space-y-3 text-slate-300">
            <li><span class="text-cyan-300 font-semibold">SQL Injection</span> : analyse d'une requete vulnerable vs requete preparee.</li>
            <li><span class="text-cyan-300 font-semibold">XSS</span> : comparaison entre sortie brute et sortie echappee.</li>
            <li><span class="text-cyan-300 font-semibold">Force brute</span> : simulation de tentatives multiples et verrouillage.</li>
        </ul>
    </div>
</section>
<?php render_footer();
