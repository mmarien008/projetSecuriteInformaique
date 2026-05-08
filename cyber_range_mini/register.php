<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

redirect_if_auth();

$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($fullName === '') {
        $errors[] = 'Le nom complet est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse email invalide.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caracteres.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'La confirmation du mot de passe ne correspond pas.';
    }

    if (count($errors) === 0) {
        try {
            $pdo = app_db();
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)');
            $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            $_SESSION['user'] = [
                'id' => (int) $pdo->lastInsertId(),
                'full_name' => $fullName,
                'email' => $email,
            ];

            set_flash('success', 'Compte cree avec succes.');
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'Cette adresse email est deja utilisee.' : 'Erreur serveur, reessayez.';
        }
    }
}

render_head('Creation de compte');
?>
<section class="max-w-xl mx-auto border border-slate-800 bg-slate-900 rounded-2xl p-6">
    <h1 class="text-2xl font-bold">Creer un compte</h1>
    <p class="text-sm text-slate-400 mt-1">Accedez aux simulations et aux journaux de scenarios.</p>

    <?php if (count($errors) > 0): ?>
        <div class="mt-4 border border-red-700 bg-red-900/40 text-red-200 rounded-xl p-3 space-y-1">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="mt-5 space-y-4">
        <div>
            <label class="text-sm">Nom complet</label>
            <input name="full_name" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Mot de passe</label>
            <input type="password" name="password" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Confirmer mot de passe</label>
            <input type="password" name="confirm_password" required class="mt-1 w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2">
        </div>
        <button class="w-full rounded-xl bg-cyan-500 text-slate-950 font-semibold py-2.5">Creer le compte</button>
    </form>
</section>
<?php render_footer();
