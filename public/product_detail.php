<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;

// Initialize database singleton abstraction and capture the sanitized product identifier
$db = Database::getInstance();
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

try {
    // Query the database architecture for the specific product instance record
    $stmt = $db->prepare("SELECT * FROM prodotti_registrati WHERE codice_identificativo_prodotto = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
    
    // Safety fallback: redirect back to catalog if the parameter matches zero records
    if (!$product) { 
        header("Location: /index.php"); 
        exit(); 
    }
} catch (\Exception $e) { 
    error_log("Product detail structural fetch fault: " . $e->getMessage());
    die("System Error. Unable to retrieve the requested product specifications."); 
}

$page_title = $product['nome_prodotto'] . " - Overview";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6 bg-white d-flex align-items-center justify-content-center p-5">
                    <img src="/assets/placeholder.svg" class="img-fluid" style="max-height: 400px;" alt="Product View">
                </div>
                
                <div class="col-md-6 p-5 bg-light border-start d-flex flex-column">
                    <span class="badge bg-secondary mb-3 align-self-start text-uppercase tracking-wide">
                        <?= htmlspecialchars($product['tipologia_prodotto']) ?>
                    </span>
                    <h2 class="fw-bold mb-3 display-6 text-dark">
                        <?= htmlspecialchars($product['nome_prodotto']) ?>
                    </h2>
                    <h3 class="text-success fw-bold mb-4">
                        € <?= number_format((float)$product['prezzo_prodotto_€'], 2) ?>
                    </h3>
                    
                    <div class="mb-4 flex-grow-1">
                        <h5 class="fw-bold mb-3 text-secondary">Product Description</h5>
                        <p class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                            <?= nl2br(htmlspecialchars($product['descrizione_prodotto'])) ?>
                        </p>
                    </div>
                    
                    <div class="d-flex gap-3 mt-auto">
                        <a href="/index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i> Catalog
                        </a>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'client'): ?>
                            <a href="/product.php?id=<?= urlencode($product['codice_identificativo_prodotto']) ?>" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm flex-grow-1">
                                <i class="fas fa-sliders-h me-2"></i> Purchase Options
                            </a>
                        <?php else: ?>
                            <a href="/login.php" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm flex-grow-1">
                                <i class="fas fa-sign-in-alt me-2"></i> Login to Purchase
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>