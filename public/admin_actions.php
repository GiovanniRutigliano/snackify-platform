<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\verify_csrf_token;

// Enforce strict administrative boundary
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate anti-CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { 
        die("Security Error. Invalid token."); 
    }

    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $db = Database::getInstance();
    
    // Default fallback tab
    $targetTab = 'p-tab'; 

    try {
        // Route the requested administrative action and assign the corresponding tab
        if ($action === 'delete_reservation') {
            $stmt = $db->prepare("DELETE FROM prenotazioni WHERE codice_identificativo_prenotazione = :id");
            $stmt->execute([':id' => $id]);
            $targetTab = 'r-tab'; // Return to Reservations tab
            
        } elseif ($action === 'delete_feedback') {
            $stmt = $db->prepare("DELETE FROM feedback_generali WHERE codice_identificativo_feedback = :id");
            $stmt->execute([':id' => $id]);
            $targetTab = 'f-tab'; // Return to Feedback tab
            
        } elseif ($action === 'delete_client') {
            $stmt = $db->prepare("DELETE FROM clienti_registrati WHERE codice_identificativo_utente = :id");
            $stmt->execute([':id' => $id]);
            $targetTab = 'c-tab'; // Return to Clients tab
            
        } elseif ($action === 'delete_product') {
            $stmt = $db->prepare("DELETE FROM prodotti_registrati WHERE codice_identificativo_prodotto = :id");
            $stmt->execute([':id' => $id]);
            $targetTab = 'p-tab'; // Return to Products tab
        }
        
        // Redirect with success flag and the specific target tab state
        header("Location: /admin.php?success=1&tab=" . $targetTab);
        exit();
        
    } catch (\Exception $e) { 
        // Catch constraint violations and redirect to the specific tab showing the error
        error_log("Admin action fault: " . $e->getMessage());
        header("Location: /admin.php?error=1&tab=" . $targetTab); 
        exit(); 
    }
} else {
    // Redirect direct GET requests back to dashboard
    header("Location: /admin.php");
    exit();
}