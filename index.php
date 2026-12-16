<?php
$pageTitle   = 'Poké Card Corner | Pokémon TCG Shop';
$shopName    = 'Poké Card Corner';
$shopTagline = 'Gotta collect \'em all!';

function formatPrice(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

function getCatalogSummary(array $items): array
{
    $totalProducts = count($items);
    $totalUnits = 0;
    $inventoryValue = 0;
    $outOfStock = 0;

    foreach ($items as $item) {
        $totalUnits += $item['stock'];
        $inventoryValue += $item['price'] * $item['stock'];

        if ($item['stock'] === 0) {
            $outOfStock++;
        }
    }

    return [
        'products'       => $totalProducts,
        'units'          => $totalUnits,
        'inventoryValue' => $inventoryValue,
        'outOfStock'     => $outOfStock,
    ];
}

$products = [
    [
        'name'     => 'Booster Pack',
        'category' => 'Booster Packs',
        'price'    => 280.00,
        'stock'    => 48,
        'image'    => 'images/booster-pack.png',
    ],
    [
        'name'     => 'Booster Bundle (6 Packs)',
        'category' => 'Booster Packs',
        'price'    => 1499.00,
        'stock'    => 5,
        'image'    => 'images/booster-bundle.png',
    ],
    [
        'name'     => 'Elite Trainer Box',
        'category' => 'Boxes',
        'price'    => 2499.75,
        'stock'    => 9,
        'image'    => 'images/elite-trainer-box.png',
    ],
    [
        'name'     => 'Charizard ex Holo Card',
        'category' => 'Single Cards',
        'price'    => 2850.00,
        'stock'    => 3,
        'image'    => 'images/charizard-ex.png',
    ],
    [
        'name'     => 'Pikachu VMAX Holo Card',
        'category' => 'Single Cards',
        'price'    => 1650.00,
        'stock'    => 2,
        'image'    => 'images/pikachu-vmax.png',
    ],
    [
        'name'     => 'Mewtwo Battle Starter Deck',
        'category' => 'Decks',
        'price'    => 1350.00,
        'stock'    => 0,
        'image'    => 'images/mewtwo-starter-deck.png',
    ],
    [
        'name'     => 'Pink Pokemon Binder',
        'category' => 'Accessories',
        'price'    => 899.00,
        'stock'    => 14,
        'image'    => 'images/pink-pokemon-binder.png',
    ],
    [
        'name'     => 'Card Sleeves (100 pcs)',
        'category' => 'Accessories',
        'price'    => 250.00,
        'stock'    => 40,
        'image'    => 'images/card-sleeves.png',
    ],
];

$summary = getCatalogSummary($products);

require __DIR__ . '/header.php';
?>

        <section id="summary" class="mb-12">
            <h2 class="mb-4 text-2xl font-extrabold">Catalog Summary</h2>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border-t-8 border-poke-blue bg-white p-5 shadow">
                    <p class="text-sm font-medium text-slate-500">Total Products</p>
                    <p class="mt-1 text-3xl font-extrabold text-poke-blue"><?= $summary['products'] ?></p>
                </div>
                <div class="rounded-2xl border-t-8 border-poke-yellow bg-white p-5 shadow">
                    <p class="text-sm font-medium text-slate-500">Available Items</p>
                    <p class="mt-1 text-3xl font-extrabold text-poke-ink"><?= $summary['units'] ?></p>
                </div>
                <div class="rounded-2xl border-t-8 border-poke-red bg-white p-5 shadow">
                    <p class="text-sm font-medium text-slate-500">Inventory Value</p>
                    <p class="mt-1 text-2xl font-extrabold text-poke-red sm:text-3xl"><?= formatPrice($summary['inventoryValue']) ?></p>
                </div>
                <div class="rounded-2xl border-t-8 border-poke-ink bg-white p-5 shadow">
                    <p class="text-sm font-medium text-slate-500">Out of Stock</p>
                    <p class="mt-1 text-3xl font-extrabold text-poke-darkred"><?= $summary['outOfStock'] ?></p>
                </div>
            </div>
        </section>

        <section id="catalog">
            <h2 class="mb-4 text-2xl font-extrabold">Our Products</h2>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php foreach ($products as $product): ?>
                    <?php
                    $stock = $product['stock'];
                    $image = $product['image'];

                    if (!file_exists(__DIR__ . '/' . $image)) {
                        $image = 'images/placeholder.svg';
                    }

                    if ($stock === 0) {
                        $badgeText  = 'Out of Stock';
                        $badgeClass = 'bg-red-100 text-red-700 ring-red-300';
                    } elseif ($stock <= 5) {
                        $badgeText  = 'Low Stock';
                        $badgeClass = 'bg-amber-100 text-amber-800 ring-amber-300';
                    } else {
                        $badgeText  = 'In Stock';
                        $badgeClass = 'bg-green-100 text-green-700 ring-green-300';
                    }
                    ?>
                    <article class="flex flex-col rounded-2xl border-2 border-transparent bg-white p-5 shadow transition hover:-translate-y-1 hover:border-poke-yellow hover:shadow-xl <?= $stock === 0 ? 'opacity-60' : '' ?>">
                        <div class="rounded-xl bg-gradient-to-br from-poke-yellow/40 to-poke-blue/20 p-3">
                            <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-56 w-full object-contain">
                        </div>

                        <span class="mt-4 w-fit rounded-full bg-poke-blue px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                            <?= htmlspecialchars($product['category']) ?>
                        </span>
                        <h3 class="mt-2 text-lg font-bold"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="mt-1 text-2xl font-extrabold text-poke-red"><?= formatPrice($product['price']) ?></p>

                        <div class="mt-3 flex items-center justify-between">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 <?= $badgeClass ?>"><?= $badgeText ?></span>
                            <span class="text-sm text-slate-500"><?= $stock ?> left</span>
                        </div>

                        <button type="button"
                                class="mt-5 rounded-full bg-poke-yellow px-5 py-2 text-sm font-bold text-poke-ink transition hover:bg-yellow-400 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500"
                                <?= $stock === 0 ? 'disabled' : '' ?>>
                            <?= $stock === 0 ? 'Unavailable' : 'Add to Cart' ?>
                        </button>
                    </article>
                <?php endforeach; ?>

            </div>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
