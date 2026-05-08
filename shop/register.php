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
            <input type="email" name="email"  class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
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

<section class="max-w-xl mx-auto mt-6 bg-white border border-slate-200 rounded-2xl p-6 md:p-8">
    <h2 class="text-xl font-bold">Test XSS (simulation pedagogique)</h2>
    <p class="text-sm text-slate-600 mt-1">Entrez un payload pour voir la difference entre affichage brut (dangereux) et affichage securise.</p>

    <form method="get" class="mt-4 space-y-3">
        <div>
            <label class="text-sm font-medium">Payload XSS de test</label>
            <input name="xss_test" value="<?= htmlspecialchars((string) ($_GET['xss_test'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" placeholder="Ex: &lt;script&gt;alert(1)&lt;/script&gt;">
        </div>
        <button type="submit" class="rounded-xl bg-amber-500 text-white px-4 py-2 text-sm font-semibold">Tester le payload</button>
    </form>

    <?php if (isset($_GET['xss_test']) && $_GET['xss_test'] !== ''): ?>
        <?php $xss_payload = (string) $_GET['xss_test']; ?>
        <div class="mt-5 space-y-4">
            <div class="p-4 rounded-xl border border-red-300 bg-red-50">
                <p class="text-sm font-semibold text-red-800">❌ Affichage brut (NON execute, montre comme code)</p>
                <pre class="mt-2 text-xs text-red-900 overflow-x-auto bg-white p-2 rounded border border-red-200"><?= htmlspecialchars($xss_payload, ENT_QUOTES, 'UTF-8') ?></pre>
                <p class="text-xs text-red-700 mt-2">Si ce code etait affiche directement en HTML, il s'executerait.</p>
            </div>

            <div class="p-4 rounded-xl border border-emerald-300 bg-emerald-50">
                <p class="text-sm font-semibold text-emerald-800">✓ Affichage securise (echappement HTML)</p>
                <p class="mt-2 text-sm text-emerald-900"><?= htmlspecialchars($xss_payload, ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-xs text-emerald-700 mt-2">Grace a htmlspecialchars(), le contenu est affiche comme du texte brut.</p>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php render_footer();
