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

    $pdo = shop_db();
    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        $error = 'Email ou mot de passe incorrect.';
    } else {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'full_name' => (string) $user['full_name'],
            'email' => (string) $user['email'],
        ];

        set_flash('success', 'Connexion reussie.');
        header('Location: dashboard.php');
        exit;
    }
}

render_head('Connexion');
?>
<section class="max-w-xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 md:p-8">
    <h1 class="text-2xl font-bold">Connexion</h1>
    <p class="mt-1 text-slate-600 text-sm">Accedez a votre espace vendeur.</p>

    <?php if ($error !== null): ?>
        <div class="mt-4 p-4 bg-red-100 text-red-800 rounded-xl border border-red-200">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="post" class="mt-6 space-y-4">
        <div>
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm font-medium">Mot de passe</label>
            <input type="password" name="password" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <button class="w-full bg-slate-900 text-white rounded-xl py-2.5 font-semibold">Se connecter</button>
    </form>
</section>
<?php render_footer();
