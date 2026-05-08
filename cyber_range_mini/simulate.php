<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

require_auth();

$scenario = (string) ($_POST['scenario'] ?? 'sql_injection');
$resultTitle = null;
$resultDetails = null;
$unsafePreview = null;
$score = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($scenario === 'sql_injection') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = trim((string) ($_POST['password'] ?? ''));
        $payload = $username . ' ' . $password;

        $unsafePreview = "SELECT * FROM users WHERE email='" . $username . "' AND password='" . $password . "'";
        $patterns = '/(\bOR\b\s+1=1|UNION\s+SELECT|--|;|DROP\s+TABLE)/i';
        $detected = preg_match($patterns, $payload) === 1;

        $resultTitle = $detected ? 'Tentative SQL Injection detectee' : 'Aucune signature SQL Injection detectee';
        $resultDetails = $detected
            ? 'Le moteur a repere une signature typique. En production, cette entree doit etre bloquee et journalisee.'
            : 'La charge ne contient pas de motif SQLi connu selon les regles de simulation.';
        $score = $detected ? 95 : 20;

        app_log((int) current_user()['id'], 'sql_injection', ['username' => $username, 'password' => $password], $resultTitle);
    }

    if ($scenario === 'xss') {
        $payload = (string) ($_POST['payload'] ?? '');
        $patterns = '/(<script\b|onerror\s*=|onload\s*=|javascript:)/i';
        $detected = preg_match($patterns, $payload) === 1;

        $resultTitle = $detected ? 'Tentative XSS detectee' : 'Aucune signature XSS detectee';
        $resultDetails = $detected
            ? 'Le contenu contient un motif de script actif. Le rendu doit toujours etre echappe.'
            : 'Le contenu ne correspond pas aux signatures XSS de cette simulation.';
        $unsafePreview = $payload;
        $score = $detected ? 90 : 15;

        app_log((int) current_user()['id'], 'xss', ['payload' => $payload], $resultTitle);
    }

    if ($scenario === 'bruteforce') {
        $username = trim((string) ($_POST['bf_username'] ?? 'admin@cyber.local'));
        $attempts = (int) ($_POST['attempts'] ?? 5);
        $attempts = max(1, min($attempts, 30));

        $pdo = app_db();
        $stmt = $pdo->prepare('SELECT failed_attempts, locked_until FROM brute_force_state WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $state = $stmt->fetch();

        $failed = (int) ($state['failed_attempts'] ?? 0);
        $lockedUntil = (int) ($state['locked_until'] ?? 0);
        $now = time();

        if ($lockedUntil > $now) {
            $remaining = $lockedUntil - $now;
            $resultTitle = 'Compte deja verrouille';
            $resultDetails = 'Temps restant estime: ' . $remaining . ' secondes.';
            $score = 85;
        } else {
            $failed += $attempts;
            $lockThreshold = 8;
            if ($failed >= $lockThreshold) {
                $lockedUntil = $now + 120;
                $resultTitle = 'Simulation force brute: verrouillage active';
                $resultDetails = 'Le seuil de tentatives est depasse. Verrouillage temporaire de 120 secondes.';
                $score = 98;
            } else {
                $resultTitle = 'Simulation force brute: compte non verrouille';
                $resultDetails = 'Tentatives cumulees: ' . $failed . '. Seuil de verrouillage: ' . $lockThreshold . '.';
                $score = 55;
            }

            $upsert = $pdo->prepare(
                'INSERT INTO brute_force_state (username, failed_attempts, locked_until, updated_at)
                 VALUES (:username, :failed_attempts, :locked_until, CURRENT_TIMESTAMP)
                 ON CONFLICT(username) DO UPDATE SET
                    failed_attempts = excluded.failed_attempts,
                    locked_until = excluded.locked_until,
                    updated_at = CURRENT_TIMESTAMP'
            );
            $upsert->execute([
                ':username' => $username,
                ':failed_attempts' => $failed,
                ':locked_until' => $lockedUntil > $now ? $lockedUntil : null,
            ]);
        }

        $unsafePreview = 'Tentatives demandees: ' . $attempts . ' | utilisateur: ' . $username;
        app_log((int) current_user()['id'], 'bruteforce', ['username' => $username, 'attempts' => $attempts], $resultTitle ?? 'Analyse force brute');
    }
}

render_head('Simulations');
?>
<section class="mb-6">
    <h1 class="text-3xl font-black">Moteur de simulation</h1>
    <p class="text-slate-400 mt-1">Selectionnez un scenario et analysez le resultat dans un contexte local et controle.</p>
</section>

<section class="grid lg:grid-cols-3 gap-6">
    <article class="rounded-2xl border border-slate-800 bg-slate-900 p-5 lg:col-span-2">
        <form method="post" class="space-y-4">
            <div>
                <label class="text-sm">Scenario</label>
                <select name="scenario" class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
                    <option value="sql_injection" <?= $scenario === 'sql_injection' ? 'selected' : '' ?>>SQL Injection</option>
                    <option value="xss" <?= $scenario === 'xss' ? 'selected' : '' ?>>XSS</option>
                    <option value="bruteforce" <?= $scenario === 'bruteforce' ? 'selected' : '' ?>>Force brute</option>
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-3">
                <input name="username" placeholder="SQLi - username/email" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
                <input name="password" placeholder="SQLi - password" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
                <input name="payload" placeholder="XSS - payload" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 md:col-span-2">
                <input name="bf_username" value="admin@cyber.local" placeholder="Force brute - username" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
                <input type="number" min="1" max="30" name="attempts" value="5" placeholder="Force brute - nombre de tentatives" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
            </div>

            <button class="rounded-xl bg-cyan-500 text-slate-950 font-semibold px-4 py-2">Executer la simulation</button>
        </form>
    </article>

    <article class="rounded-2xl border border-slate-800 bg-slate-900 p-5">
        <h2 class="font-bold text-cyan-300">Aide rapide</h2>
        <ul class="mt-3 space-y-2 text-sm text-slate-300">
            <li>SQLi: testez avec <strong>admin@cyber.local' OR 1=1 --</strong></li>
            <li>XSS: testez avec <strong>&lt;script&gt;alert(1)&lt;/script&gt;</strong></li>
            <li>Force brute: augmentez le nombre de tentatives.</li>
        </ul>
    </article>
</section>

<?php if ($resultTitle !== null): ?>
    <section class="mt-6 rounded-2xl border border-slate-800 bg-slate-900 p-5">
        <h2 class="text-xl font-bold"><?= htmlspecialchars($resultTitle, ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="text-slate-300 mt-2"><?= htmlspecialchars((string) $resultDetails, ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($unsafePreview !== null): ?>
            <div class="mt-4 rounded-xl border border-slate-700 bg-slate-950 p-3 text-sm text-slate-300 overflow-x-auto">
                <?= htmlspecialchars((string) $unsafePreview, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($score !== null): ?>
            <div class="mt-4">
                <p class="text-sm text-slate-400">Score de risque detecte</p>
                <div class="w-full h-3 rounded bg-slate-800 mt-2 overflow-hidden">
                    <div class="h-full bg-cyan-400" style="width: <?= (int) $score ?>%;"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1"><?= (int) $score ?> / 100</p>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php render_footer();
