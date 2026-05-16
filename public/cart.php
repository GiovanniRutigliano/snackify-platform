<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;

// Enforce strict RBAC: Only authenticated clients can access the cart
require_role('client');
$db = Database::getInstance();

// Handle specific cart actions (Remove Single Item / Clear Entire Cart)
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'remove' && isset($_GET['id'])) {
        unset($_SESSION['cart'][$_GET['id']]);
    } elseif ($_GET['action'] === 'clear') {
        $_SESSION['cart'] = [];
    }
    // Redirect to prevent URL action persistence on refresh
    header("Location: /cart.php"); 
    exit();
}

// Handle bulk quantity updates from the cart form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $pid => $q) {
        $q = (int)$q;
        if ($q > 0) { 
            $_SESSION['cart'][$pid] = $q; 
        } else { 
            unset($_SESSION['cart'][$pid]); 
        }
    }
    header("Location: /cart.php"); 
    exit();
}

// Initialize rendering variables
$cartItems = []; 
$cartTotal = 0.0;

// Fetch full product data for items currently stored in the session cart
if (!empty($_SESSION['cart'])) {
    // Dynamically generate placeholders for the IN clause based on cart size
    $placeholders = implode(',', array_fill(0, count($_SESSION['cart']), '?'));
    $stmt = $db->prepare("SELECT * FROM prodotti_registrati WHERE codice_identificativo_prodotto IN ($placeholders)");
    $stmt->execute(array_keys($_SESSION['cart']));
    $products = $stmt->fetchAll();

    // Map database results with session quantities and calculate subtotals
    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['codice_identificativo_prodotto']];
        $subtotal = (float)$p['prezzo_prodotto_€'] * $qty;
        $cartTotal += $subtotal;
        
        $p['quantity'] = $qty;
        $p['subtotal'] = $subtotal;
        $cartItems[] = $p;
    }
}

$page_title = "Your Shopping Cart";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto border-0 mt-4 rounded-4" style="max-width: 800px;">
    <div class="card-body p-4">
        <h4 class="fw-bold border-bottom pb-2 mb-4"><i class="fas fa-shopping-cart text-primary me-2"></i> Shopping Cart</h4>
        
        <?php if (empty($cartItems)): ?>
            <div class="text-center my-5">
                <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                <p class="text-muted">Your cart is currently empty.</p>
                <a href="/index.php" class="btn btn-primary rounded-pill px-4 shadow-sm">Browse Catalog</a>
            </div>
        <?php else: ?>
            <form action="/cart.php" method="POST">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th style="width: 120px;">Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($item['nome_prodotto']) ?></td>
                                    <td>€ <?= number_format((float)$item['prezzo_prodotto_€'], 2) ?></td>
                                    <td>
                                        <input type="number" name="qty[<?= htmlspecialchars($item['codice_identificativo_prodotto']) ?>]" class="form-control form-control-sm text-center" value="<?= $item['quantity'] ?>" min="1">
                                    </td>
                                    <td class="fw-bold text-success">€ <?= number_format($item['subtotal'], 2) ?></td>
                                    <td class="text-end">
                                        <a href="/cart.php?action=remove&id=<?= urlencode($item['codice_identificativo_prodotto']) ?>" class="text-danger" title="Remove Item"><i class="fas fa-times-circle fs-5"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mt-3">
                    <button type="submit" name="update_cart" class="btn btn-sm btn-outline-secondary"><i class="fas fa-sync-alt"></i> Update Totals</button>
                    <h4 class="fw-bold m-0 text-success">Total Due: € <?= number_format($cartTotal, 2) ?></h4>
                </div>
            </form>

            <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                <div>
                    <a href="/index.php" class="btn btn-outline-secondary rounded-pill px-4 me-2 shadow-sm"><i class="fas fa-arrow-left me-1"></i> Continue Shopping</a>
                    <a href="/cart.php?action=clear" class="btn btn-outline-danger rounded-pill px-4 shadow-sm">Empty Cart</a>
                </div>
                <a href="/checkout.php" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>