<?php
require_once __DIR__ . '/../config/database.php';

use App\Config\Database;

$products = [];
$categories = [];
$query = trim(substr(filter_input(INPUT_GET, 'q') ?? '', 0, 160));
$category = trim(substr(filter_input(INPUT_GET, 'category') ?? '', 0, 100));
$error = false;
try {
    $db = Database::getInstance();
    $categories = $db->query('SELECT DISTINCT tipologia_prodotto FROM prodotti_registrati ORDER BY tipologia_prodotto')->fetchAll(PDO::FETCH_COLUMN);
    $sql = 'SELECT * FROM prodotti_registrati';
    $where = [];
    $parameters = [];
    if ($query !== '') {
        $where[] = "(nome_prodotto LIKE ? ESCAPE '!' OR descrizione_prodotto LIKE ? ESCAPE '!')";
        $term = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $parameters = [$term, $term];
    }
    if ($category !== '') {
        $where[] = 'tipologia_prodotto = ?';
        $parameters[] = $category;
    }
    if ($where !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $statement = $db->prepare($sql . ' ORDER BY nome_prodotto, codice_identificativo_prodotto');
    $statement->execute($parameters);
    $products = $statement->fetchAll();
} catch (Throwable $exception) {
    error_log('Catalog lookup failed: ' . $exception->getMessage());
    http_response_code(503);
    $error = true;
}

$page_title = "Shop - Snackify Catalog";
require_once __DIR__ . '/../includes/header.php';
?>

<section class="catalog-intro">
    <h1>Snacks &amp; drinks</h1>
    <p>Browse the Bellifemmine Solutions demo catalog.</p>
    <form method="get" class="catalog-filters" aria-label="Filter products">
        <div><label for="q">Search products</label><input class="form-control" id="q" name="q" value="<?= htmlspecialchars($query) ?>" maxlength="160"></div>
        <div><label for="category">Category</label><select class="form-select" id="category" name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $name): ?>
                <option value="<?= htmlspecialchars($name) ?>" <?= $name === $category ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
            <?php endforeach; ?>
        </select></div>
        <button class="btn btn-primary">Filter</button>
        <?php if ($query !== '' || $category !== ''): ?><a href="/index.php">Clear</a><?php endif; ?>
    </form>
</section>
<p role="status"><?= $error ? 'The catalog is temporarily unavailable.' : count($products) . ' products' ?></p>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    <?php if (empty($products)): ?>
        <div class="col-12 text-center">
            <p class="text-muted">No products match these filters.</p>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card catalog-product h-100">
                    
                    <?php require __DIR__ . '/../includes/product-visual.php'; ?>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold fs-6">
                            <a href="/product_detail.php?id=<?= urlencode($product['codice_identificativo_prodotto']) ?>" class="text-dark text-decoration-none">
                                <?= htmlspecialchars($product['nome_prodotto']) ?>
                            </a>
                        </h5>
                        <span class="badge bg-secondary mb-2 align-self-start"><?= htmlspecialchars($product['tipologia_prodotto']) ?></span>
                        
                        <p class="card-text small text-muted text-truncate" style="max-height: 40px;">
                            <?= htmlspecialchars($product['descrizione_prodotto']) ?>
                        </p>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-success fs-5">€ <?= number_format((float)$product['prezzo_prodotto_€'], 2) ?></span>
                            
                            <?php if ((int)$product['disponibilita'] === 0): ?>
                                <span class="text-muted">Sold out</span>
                            <?php elseif (($_SESSION['role'] ?? null) === 'client'): ?>
                                <a href="/product.php?id=<?= urlencode($product['codice_identificativo_prodotto']) ?>" class="btn btn-sm btn-primary px-3 rounded-pill fw-bold shadow-sm">
                                    <i class="fas fa-cart-plus me-1"></i> Add
                                </a>
                            <?php elseif (!isset($_SESSION['role'])): ?>
                                <a href="/login.php" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">Login to Buy</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
