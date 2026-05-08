<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

require_auth();

$errors = [];
$title = '';
$description = '';
$price = '';
$imageUrl = '';
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $price = trim((string) ($_POST['price'] ?? ''));
    $imageUrl = trim((string) ($_POST['image_url'] ?? ''));

    if ($title === '') {
        $errors[] = 'Le titre du produit est obligatoire.';
    }

    if ($description === '') {
        $errors[] = 'La description du produit est obligatoire.';
    }

    if (!is_numeric($price) || (float) $price <= 0) {
        $errors[] = 'Le prix doit etre un nombre positif.';
    }

    if ($imageUrl !== '' && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $errors[] = 'L URL de l image est invalide.';
    }

    if (count($errors) === 0) {
        $pdo = shop_db();
        $stmt = $pdo->prepare(
            'INSERT INTO products (user_id, title, description, price, image_url)
             VALUES (:user_id, :title, :description, :price, :image_url)'
        );

        $stmt->execute([
            ':user_id' => (int) $user['id'],
            ':title' => $title,
            ':description' => $description,
            ':price' => (float) $price,
            ':image_url' => $imageUrl === '' ? null : $imageUrl,
        ]);

        set_flash('success', 'Produit publie avec succes.');
        header('Location: dashboard.php');
        exit;
    }
}

$pdo = shop_db();
$listStmt = $pdo->prepare(
    'SELECT id, title, description, price, image_url, created_at
     FROM products
     WHERE user_id = :user_id
     ORDER BY created_at DESC'
);
$listStmt->execute([':user_id' => (int) $user['id']]);
$myProducts = $listStmt->fetchAll();

render_head('Espace vendeur');
?>
<section class="grid lg:grid-cols-2 gap-6">
    <article class="bg-white border border-slate-200 rounded-2xl p-6">
        <h1 class="text-2xl font-bold">Publier un produit</h1>
        <p class="mt-1 text-slate-600 text-sm">Ajoutez un produit pour le mettre en vente.</p>

        <?php if (count($errors) > 0): ?>
            <div class="mt-4 p-4 bg-red-100 text-red-800 rounded-xl border border-red-200 space-y-1">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <div>
                <label class="text-sm font-medium">Titre</label>
                <input name="title" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
            </div>
            <div>
                <label class="text-sm font-medium">Description</label>
                <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div>
                <label class="text-sm font-medium">Prix (EUR)</label>
                <input name="price" type="number" step="0.01" min="0.01" value="<?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required>
            </div>
            <div>
                <label class="text-sm font-medium">URL image (optionnel)</label>
                <input name="image_url" value="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" placeholder="https://...">
            </div>
            <button class="w-full bg-slate-900 text-white rounded-xl py-2.5 font-semibold">Publier</button>
        </form>
    </article>

    <article class="bg-white border border-slate-200 rounded-2xl p-6">
        <h2 class="text-xl font-bold">Mes produits</h2>
        <p class="mt-1 text-sm text-slate-600"><?= count($myProducts) ?> produit(s) en ligne.</p>

        <?php if (count($myProducts) === 0): ?>
            <p class="mt-4 text-slate-500">Aucun produit ajoute pour le moment.</p>
        <?php else: ?>
            <div class="mt-4 space-y-3">
                <?php foreach ($myProducts as $product): ?>
                    <div class="border border-slate-200 rounded-xl p-3">
                        <p class="font-semibold"><?= htmlspecialchars((string) $product['title'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="text-sm text-slate-600 mt-1"><?= htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="text-sm font-bold mt-2"><?= number_format((float) $product['price'], 2, '.', ' ') ?> EUR</p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </article>
</section>
<?php render_footer();
