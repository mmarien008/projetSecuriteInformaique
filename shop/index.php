<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = shop_db();
$stmt = $pdo->query(
    'SELECT p.id, p.title, p.description, p.price, p.image_url, p.created_at, u.full_name
     FROM products p
     INNER JOIN users u ON u.id = p.user_id
     ORDER BY p.created_at DESC'
);
$products = $stmt->fetchAll();

render_head('MiniShop - Accueil');
?>
<section class="mb-8">
    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Vendez et achetez en quelques clics</h1>
    <p class="mt-2 text-slate-600 max-w-2xl">Mini site e-commerce en PHP avec authentification, creation de compte et espace vendeur pour publier des produits.</p>
</section>

<?php if (count($products) === 0): ?>
    <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
        <h2 class="text-xl font-semibold">Aucun produit pour le moment</h2>
        <p class="mt-2 text-slate-600">Connectez-vous puis ajoutez votre premier produit depuis l'espace vendeur.</p>
    </div>
<?php else: ?>
    <section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($products as $product): ?>
            <article class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <?php if (!empty($product['image_url'])): ?>
                    <img
                        src="<?= htmlspecialchars((string) $product['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Image produit"
                        class="w-full h-48 object-cover"
                    >
                <?php else: ?>
                    <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">Pas d'image</div>
                <?php endif; ?>

                <div class="p-4">
                    <h3 class="text-lg font-semibold text-slate-900"><?= htmlspecialchars((string) $product['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3"><?= htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-2xl font-bold text-slate-900"><?= number_format((float) $product['price'], 2, '.', ' ') ?> EUR</span>
                        <span class="text-xs text-slate-500">Vendeur: <?= htmlspecialchars((string) $product['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php render_footer();
