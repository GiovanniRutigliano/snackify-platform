<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;

// Enforce strict RBAC: Only authenticated clients can access the profile
require_role('client');
$db = Database::getInstance();
$userId = $_SESSION['user_id'];

// Initialize data containers to prevent undefined warnings
$user = [];
$purchases = [];
$reservations = [];
$feedbacks = [];

try {
    // Fetch Client personal information
    $stmt = $db->prepare("SELECT * FROM clienti_registrati WHERE codice_identificativo_utente = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();

    // Fetch Purchase History mapped with product names
    $stmtPurchases = $db->prepare("SELECT a.*, p.nome_prodotto FROM lista_acquisti a LEFT JOIN prodotti_registrati p ON a.codice_identificativo_prodotto = p.codice_identificativo_prodotto WHERE a.codice_identificativo_utente = :id ORDER BY a.data_acquisto DESC");
    $stmtPurchases->execute([':id' => $userId]);
    $purchases = $stmtPurchases->fetchAll();

    // Fetch Special Reservations/Inquiries
    $stmtReservations = $db->prepare("SELECT * FROM prenotazioni WHERE codice_identificativo_utente = :id ORDER BY codice_identificativo_prenotazione DESC");
    $stmtReservations->execute([':id' => $userId]);
    $reservations = $stmtReservations->fetchAll();

    // Fetch Submitted Feedback
    $stmtFeedback = $db->prepare("SELECT * FROM feedback_generali WHERE codice_identificativo_utente = :id ORDER BY codice_identificativo_feedback DESC");
    $stmtFeedback->execute([':id' => $userId]);
    $feedbacks = $stmtFeedback->fetchAll();

} catch (\Exception $e) { 
    error_log("Profile data retrieval fault: " . $e->getMessage()); 
}

$page_title = "My Profile Dashboard";
require_once __DIR__ . '/../includes/header.php';
?>

<?php if(isset($_GET['checkout']) && $_GET['checkout'] === 'success'): ?>
    <div class="alert alert-success text-center fw-bold shadow-sm mb-4 rounded-4" style="font-size: 1.1rem;">
        <i class="fas fa-check-circle me-2 fs-4 align-middle"></i> 
        Your enterprise order has been placed successfully!
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100 rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fas fa-id-card text-primary me-2"></i> Account Details</h5>
                
                <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($user['nome'] . ' ' . $user['cognome']) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($user['indirizzo_mail']) ?></p>
                <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($user['numero_telefono'] ?? 'N/A') ?></p>
                <p class="mb-4"><strong>Address:</strong> <?= htmlspecialchars($user['indirizzo_domicilio']) ?></p>
                
                <a href="/edit_profile.php" class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm"><i class="fas fa-user-edit me-1"></i> Edit Profile</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <ul class="nav nav-pills mb-3 gap-2" id="profileTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active rounded-pill fw-bold" data-bs-toggle="tab" data-bs-target="#history">Purchases</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill fw-bold" data-bs-toggle="tab" data-bs-target="#inquiries">Special Orders</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill fw-bold" data-bs-toggle="tab" data-bs-target="#myfeedback">My Feedback</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="history">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <?php if (empty($purchases)): ?> 
                            <p class="text-muted small">No orders found in your history.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead><tr><th>Order ID</th><th>Date</th><th>Item</th><th>Total</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($purchases as $p): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($p['codice_identificativo_acquisto']) ?></td>
                                                <td><?= htmlspecialchars($p['data_acquisto']) ?></td>
                                                <td class="fw-bold"><?= htmlspecialchars($p['nome_prodotto'] ?? 'Unknown Item') ?></td>
                                                <td class="text-success fw-bold">€ <?= number_format((float)$p['prezzo_totale_€'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="inquiries">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <?php if (empty($reservations)): ?> 
                            <p class="text-muted small">No special requests or reservations made.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($reservations as $r): ?>
                                    <li class="list-group-item px-0">
                                        <div class="fw-bold text-primary"><?= htmlspecialchars($r['codice_identificativo_prenotazione']) ?></div>
                                        <p class="mb-0 small text-muted"><?= htmlspecialchars($r['descrizione_prenotazione']) ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="myfeedback">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <?php if (empty($feedbacks)): ?> 
                            <p class="text-muted small">No feedback submitted yet.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($feedbacks as $f): ?>
                                    <li class="list-group-item px-0">
                                        <span class="badge bg-secondary mb-1"><?= htmlspecialchars($f['tipologia_feedback']) ?></span>
                                        <p class="mb-0 small"><?= htmlspecialchars($f['descrizione_feedback']) ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>