<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\get_csrf_token;
use function App\Includes\verify_csrf_token;

// Restrict access to authenticated clients
require_role('client');

$message = '';
$status = '';
$userId = $_SESSION['user_id'];

// Initialize DB globally for the page to prevent scope warnings
$db = Database::getInstance();

// Fetch user data to pre-fill the name
try {
    $stmt = $db->prepare("SELECT nome, cognome FROM clienti_registrati WHERE codice_identificativo_utente = :uid");
    $stmt->execute([':uid' => $userId]);
    $user = $stmt->fetch();
    $nominativo = strtoupper($user['nome'] . ' ' . $user['cognome']);
} catch (\Exception $e) {
    $nominativo = 'CLIENTE #' . $userId;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $status = 'danger';
        $message = 'Security verification failed. Please try again.';
    } else {
        $description = filter_input(INPUT_POST, 'descrizione_prenotazione', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (empty($description)) {
            $status = 'warning';
            $message = 'Please provide details for your reservation.';
        } else {
            try {
                $stmt = $db->prepare("INSERT INTO prenotazioni (codice_identificativo_utente, nominativo_prenotazione, descrizione_prenotazione) VALUES (:uid, :nom, :desc)");
                $stmt->execute([
                    ':uid' => $userId,
                    ':nom' => $nominativo,
                    ':desc' => $description
                ]);
                $status = 'success';
                $message = 'Reservation securely logged into the system.';
            } catch (\Exception $e) {
                error_log("Reservation submission fault: " . $e->getMessage());
                $status = 'danger';
                $message = 'Database integration fault during processing.';
            }
        }
    }
}

$page_title = "Special Reservations - Snackify";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto border-0 mt-4" style="max-width: 600px;">
    <div class="card-body p-4 bg-light rounded">
        <h4 class="text-center fw-bold mb-3"><i class="fas fa-calendar-check text-warning me-2"></i> Request a Reservation</h4>
        <p class="text-muted text-center small mb-4">Use this form for special event bulk orders or specific product requests.</p>

        <?php if ($message): ?>
            <div class="alert alert-<?= $status ?> small text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form action="/reservation.php" method="POST" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
            
            <div class="col-12">
                <label class="form-label small fw-bold">Client Name (Auto-filled)</label>
                <input type="text" class="form-control bg-white" value="<?= htmlspecialchars($nominativo) ?>" readonly>
            </div>

            <div class="col-12">
                <label class="form-label small fw-bold">Reservation Details *</label>
                <textarea name="descrizione_prenotazione" class="form-control" rows="5" placeholder="E.g., I would like to order 5 units of Sprite for a birthday party next week..." required></textarea>
            </div>

            <div class="col-12 text-center mt-4">
                <button type="submit" class="btn btn-warning px-5 fw-bold text-dark"><i class="fas fa-paper-plane me-2"></i> Submit Request</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>