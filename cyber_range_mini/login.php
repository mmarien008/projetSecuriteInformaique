<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

redirect_if_auth();

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $pdo = app_db();
    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user !== false && password_verify($password, (string) $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'full_name' => (string) $user['full_name'],
            'email' => (string) $user['email'],
        ];
        set_flash('success', 'Connexion reussie.');
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Email ou mot de passe invalide.';
}

render_head('Connexion');
?>
<section class="max-w-xl mx-auto border border-slate-800 bg-slate-900 rounded-2xl p-6">
    <h1 class="text-2xl font-bold">Connexion</h1>
    <p class="text-sm text-slate-400 mt-1">Entrez vos identifiants pour acceder au laboratoire.</p>

    <?php if ($error !== null): ?>
        <div class="mt-4 border border-red-700 bg-red-900/40 text-red-200 rounded-xl p-3">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="post" class="mt-5 space-y-4">
        <div>
            <label class="text-sm">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Mot de passe</label>
            <input type="password" name="password" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <button class="w-full rounded-xl bg-cyan-500 text-slate-950 font-semibold py-2.5">Se connecter</button>
    </form>

    <p class="mt-4 text-xs text-slate-400">Compte de test: admin@cyber.local / Admin@123</p>
</section>
<?php render_footer();
