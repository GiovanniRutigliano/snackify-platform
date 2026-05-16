<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\get_csrf_token;
use function App\Includes\verify_csrf_token;

require_role('client');

// Kick user back if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: /cart.php"); 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { 
        die("Security Error. Invalid token."); 
    }

    $db = Database::getInstance();
    $userId = $_SESSION['user_id'];
    $date = date('Y-m-d');

    try {
        // Begin database transaction to ensure integrity
        $db->beginTransaction();
        
        foreach ($_SESSION['cart'] as $pId => $qty) {
            $stmt = $db->prepare("SELECT prezzo_prodotto_€ FROM prodotti_registrati WHERE codice_identificativo_prodotto = :id");
            $stmt->execute([':id' => $pId]);
            $price = $stmt->fetchColumn();
            
            if ($price !== false) {
                $total = (float)$price * $qty;
                // Generate simulated unique purchase ID
                $purchaseId = 'A' . mt_rand(10000, 99999); 
                
                $insert = $db->prepare("INSERT INTO lista_acquisti (codice_identificativo_acquisto, data_acquisto, codice_identificativo_utente, codice_identificativo_prodotto, quantita_prodotto, prezzo_totale_€) VALUES (:aid, :d, :uid, :pid, :qty, :tot)");
                $insert->execute([
                    ':aid' => $purchaseId, 
                    ':d' => $date, 
                    ':uid' => $userId,
                    ':pid' => $pId, 
                    ':qty' => $qty, 
                    ':tot' => $total
                ]);
            }
        }
        
        $db->commit();
        // Clear cart session upon successful database storage
        $_SESSION['cart'] = []; 
        header("Location: /profile.php?checkout=success");
        exit();
    } catch (\Exception $e) {
        $db->rollBack();
        error_log("Checkout fault: " . $e->getMessage());
        die("System Error during checkout processing.");
    }
}

$page_title = "Secure Checkout";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 bg-light p-4 border-end">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <ul class="list-group list-group-flush mb-3 bg-transparent">
                        <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                            <span>Total Items:</span>
                            <strong><?= array_sum($_SESSION['cart']) ?></strong>
                        </li>
                        <li class="list-group-item bg-transparent px-0 text-muted small">
                            Items are securely locked in your session. You can return to your cart to modify quantities without losing data.
                        </li>
                    </ul>
                    <a href="/cart.php" class="btn btn-sm btn-outline-secondary w-100 rounded-pill"><i class="fas fa-arrow-left me-1"></i> Edit Cart</a>
                </div>

                <div class="col-md-7 p-5 bg-white">
                    <h4 class="fw-bold mb-2">Payment Details</h4>
                    <p class="small text-muted mb-4"><i class="fas fa-lock text-success me-1"></i> 256-bit Secure Encrypted Connection (DEMO)</p>
                    
                    <form action="/checkout.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Cardholder Name</label>
                            <input type="text" class="form-control bg-light" value="ENTERPRISE DEMO USER" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Credit Card Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fab fa-cc-visa text-primary fs-5"></i></span>
                                <input type="text" class="form-control bg-light border-start-0" value="**** **** **** 4242" readonly>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Expiry Date</label>
                                <input type="text" class="form-control bg-light text-center" value="12/28" readonly>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">CVV</label>
                                <input type="password" class="form-control bg-light text-center" value="123" readonly>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow-sm">
                            <i class="fas fa-check-circle me-2"></i> Complete Purchase
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>