<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/orders.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\require_csrf_token;
use const App\Includes\MAX_LINE_QUANTITY;

require_role('client');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_token($_POST['csrf_token'] ?? null);
    $id = filter_input(INPUT_POST, 'product_id');
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    if (is_string($id) && is_int($quantity) && $quantity > 0 && $quantity <= MAX_LINE_QUANTITY) {
        $query = Database::getInstance()->prepare(
            'SELECT disponibilita FROM prodotti_registrati WHERE codice_identificativo_prodotto = ?'
        );
        $query->execute([$id]);
        $stock = $query->fetchColumn();
        $total = ($_SESSION['cart'][$id] ?? 0) + $quantity;
        if ($stock !== false && $total <= min(MAX_LINE_QUANTITY, (int)$stock)) {
            $_SESSION['cart'][$id] = $total;
        } else {
            $_SESSION['cart_message'] = 'That quantity is unavailable.';
        }
    } else {
        $_SESSION['cart_message'] = 'Choose a valid quantity.';
    }
}
header('Location: /cart.php', true, 303);
exit;
