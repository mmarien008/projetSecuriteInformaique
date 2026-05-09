<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

redirect_if_auth();

$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'];

    if ($fullName === '') {
        $errors[] = 'Le nom complet est obligatoire.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse email invalide.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caracteres.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'La confirmation du mot de passe ne correspond pas.';
    }

    if (count($errors) === 0) {
        try {
            $pdo = shop_db();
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
            if ($e->getCode() === '23000') {
                $errors[] = 'Cette adresse email est deja utilisee.';
            } else {
                $errors[] = 'Erreur serveur, reessayez.';
            }
        }
    }
}

render_head('Creer un compte');
?>
<section class="max-w-xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 md:p-8">
    <h1 class="text-2xl font-bold">Creer un compte vendeur</h1>
    <p class="mt-1 text-slate-600 text-sm">Inscrivez-vous pour publier vos produits.</p>

    <?php if (count($errors) > 0): ?>
        <div class="mt-4 p-4 bg-red-100 text-red-800 rounded-xl border border-red-200">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="mt-6 space-y-4">
        <div>
            <label class="text-sm font-medium">Nom complet</label>
            <input name="full_name"  class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm font-medium">Email</label>
            <input  name="email"  class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm font-medium">Mot de passe</label>
            <input type="password" name="password" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm font-medium">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
        </div>
        <button class="w-full bg-slate-900 text-white rounded-xl py-2.5 font-semibold">Creer mon compte</button>
    </form>
</section>


<?php render_footer();
