<?php
require_once __DIR__ . '/../config/database.php';

use App\Config\Database;

$db = Database::getInstance();
$products = [];

try {
    $stmt = $db->query("SELECT * FROM prodotti_registrati ORDER BY codice_identificativo_prodotto ASC");
    $products = $stmt->fetchAll();
} catch (\Exception $e) {
    error_log("Catalog retrieval error: " . $e->getMessage());
}

$page_title = "Shop - Snackify Catalog";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-5 text-center">
    <h2 class="fw-bold text-primary">Discover Our Products</h2>
    <p class="text-muted">Premium snacks and beverages for every taste.</p>
</div>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    <?php if (empty($products)): ?>
        <div class="col-12 text-center">
            <p class="text-muted">No products available in the catalog at the moment.</p>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0" style="cursor: pointer;" onclick="window.location.href='/product_detail.php?id=<?= urlencode($product['codice_identificativo_prodotto']) ?>'">
                    
                    <img src="/assets/placeholder.svg" class="card-img-top p-4" alt="<?= htmlspecialchars($product['nome_prodotto']) ?>" style="height: 200px; object-fit: contain;">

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
                            
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'client'): ?>
                                <a href="/product.php?id=<?= urlencode($product['codice_identificativo_prodotto']) ?>" class="btn btn-sm btn-primary px-3 rounded-pill fw-bold shadow-sm" onclick="event.stopPropagation();">
                                    <i class="fas fa-cart-plus me-1"></i> Add
                                </a>
                            <?php elseif (!isset($_SESSION['role'])): ?>
                                <a href="/login.php" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="event.stopPropagation();">Login to Buy</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>