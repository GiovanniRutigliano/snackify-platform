<?php
require_once __DIR__ . '/../includes/auth.php';

use function App\Includes\require_role;
use function App\Includes\verify_csrf_token;

// RBAC: Strict Client boundary
require_role('client');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate anti-CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        die("CSRF Security Violation.");
    }

    $pid = filter_input(INPUT_POST, 'product_id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $qty = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    // Process valid cart additions
    if ($pid && $qty > 0) {
        // Initialize session cart array if empty
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Aggregate quantity if product already exists in cart, otherwise set new
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] += $qty;
        } else {
            $_SESSION['cart'][$pid] = $qty;
        }
    }
}

// Redirect to the Cart UI for confirmation
header("Location: /cart.php");
exit();