<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\get_csrf_token;

$db = Database::getInstance();
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

try {
    $stmt = $db->prepare("SELECT * FROM prodotti_registrati WHERE codice_identificativo_prodotto = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
    if (!$product) { header("Location: /index.php"); exit(); }
} catch (\Exception $e) { die("System Error."); }

$page_title = $product['nome_prodotto'] . " - Purchase Details";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-10">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6 bg-white d-flex align-items-center justify-content-center p-5">
                    <?php require __DIR__ . '/../includes/product-visual.php'; ?>
                </div>
                
                <div class="col-md-6 p-5 bg-light border-start">
                    <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['nome_prodotto']) ?></h2>
                    <p class="text-muted mb-4"><?= htmlspecialchars($product['descrizione_prodotto']) ?></p>
                    
                    <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label for="qtyDisplay" class="text-muted fw-bold">Quantity</label>
                            <div class="input-group" style="max-width: 130px;">
                                <button class="btn btn-outline-primary fw-bold" id="minus" type="button" aria-label="Decrease quantity">-</button>
                                <input type="number" id="qtyDisplay" class="form-control text-center fw-bold" value="1" readonly>
                                <button class="btn btn-outline-primary fw-bold" id="plus" type="button" aria-label="Increase quantity">+</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <span class="h5 fw-bold mb-0">Total</span>
                            <span class="h3 fw-bold text-success mb-0">€ <span id="totalDisplay"><?= number_format((float)$product['prezzo_prodotto_€'], 2) ?></span></span>
                        </div>
                    </div>

                    <?php if ((int)$product['disponibilita'] === 0): ?>
                        <p class="alert alert-warning">This product is sold out.</p>
                    <?php elseif (($_SESSION['role'] ?? null) === 'client'): ?>
                        <form action="/add_to_cart.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                            <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['codice_identificativo_prodotto']) ?>">
                            <input type="hidden" name="quantity" id="hiddenQty" value="1">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm">
                                <i class="fas fa-cart-plus me-2"></i> Add to Cart
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="/login.php" class="btn btn-outline-primary w-100 py-3 rounded-pill fw-bold">Login to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Dynamic price calculator
    const price = <?= (float)$product['prezzo_prodotto_€'] ?>;
    const qtyDisplay = document.getElementById('qtyDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const hiddenQty = document.getElementById('hiddenQty');

    const updateUI = () => {
        const q = parseInt(qtyDisplay.value);
        totalDisplay.innerText = (price * q).toFixed(2);
        if (hiddenQty) hiddenQty.value = q; // Sync hidden input for POST submission
    };

    document.getElementById('plus').addEventListener('click', () => {
        qtyDisplay.value = Math.min(<?= min(99, (int)$product['disponibilita']) ?> || 1, Number(qtyDisplay.value) + 1);
        updateUI();
    });

    document.getElementById('minus').addEventListener('click', () => {
        if(parseInt(qtyDisplay.value) > 1) {
            qtyDisplay.value = parseInt(qtyDisplay.value) - 1;
            updateUI();
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>