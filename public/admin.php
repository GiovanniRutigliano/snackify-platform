<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;

require_role('admin');
$db = Database::getInstance();

// Initialize arrays to prevent undefined variable warnings
$products = [];
$reservations = [];
$feedback = [];
$clients = [];

try {
    $products = $db->query("SELECT * FROM prodotti_registrati ORDER BY codice_identificativo_prodotto ASC")->fetchAll();
    $reservations = $db->query("SELECT * FROM prenotazioni ORDER BY codice_identificativo_prenotazione DESC")->fetchAll();
    $feedback = $db->query("SELECT * FROM feedback_generali ORDER BY codice_identificativo_feedback DESC")->fetchAll();
    $clients = $db->query("SELECT * FROM clienti_registrati")->fetchAll();
} catch (\Exception $e) { 
    error_log("Admin fetch error: " . $e->getMessage()); 
}

// Determine which tab should be active (defaults to 'p-tab' if none is specified)
$activeTab = filter_input(INPUT_GET, 'tab', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'p-tab';

$page_title = "Admin Control Panel";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold m-0 text-dark"><i class="fas fa-user-shield text-primary me-2"></i> Administrative Control Center</h3>
</div>

<ul class="nav nav-pills mb-4 gap-2" id="adminTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'p-tab' ? 'active' : '' ?> rounded-pill fw-bold px-4" id="p-tab" data-bs-toggle="tab" data-bs-target="#p-content" type="button">Products</button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'r-tab' ? 'active' : '' ?> rounded-pill fw-bold px-4" id="r-tab" data-bs-toggle="tab" data-bs-target="#r-content" type="button">Reservations</button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'f-tab' ? 'active' : '' ?> rounded-pill fw-bold px-4" id="f-tab" data-bs-toggle="tab" data-bs-target="#f-content" type="button">Feedback</button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === 'c-tab' ? 'active' : '' ?> rounded-pill fw-bold px-4" id="c-tab" data-bs-toggle="tab" data-bs-target="#c-content" type="button">Clients</button>
    </li>
</ul>

<div class="tab-content">
    
    <div class="tab-pane fade <?= $activeTab === 'p-tab' ? 'show active' : '' ?>" id="p-content">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Inventory Catalog</h5>
                <a href="/admin_product.php?action=create" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm"><i class="fas fa-plus me-1"></i> New Product</a>
            </div>
            
            <?php if (isset($_GET['success']) && $activeTab === 'p-tab'): ?>
                <div class="alert alert-success small text-center fw-bold shadow-sm"><i class="fas fa-check-circle me-1"></i> Catalog updated successfully.</div>
            <?php elseif (isset($_GET['error']) && $activeTab === 'p-tab'): ?>
                <div class="alert alert-danger small text-center fw-bold shadow-sm">Operation failed.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th class="text-center">Actions</th></tr></thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= htmlspecialchars($p['codice_identificativo_prodotto']) ?></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($p['nome_prodotto']) ?></td>
                            <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($p['tipologia_prodotto']) ?></span></td>
                            <td class="text-success fw-bold">€ <?= number_format($p['prezzo_prodotto_€'], 2) ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="/admin_product.php?action=edit&id=<?= urlencode($p['codice_identificativo_prodotto']) ?>" class="btn btn-sm btn-outline-primary shadow-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="/admin_actions.php" method="POST" class="m-0" onsubmit="return confirm('Permanently delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($p['codice_identificativo_prodotto']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'r-tab' ? 'show active' : '' ?>" id="r-content">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4">Special Reservations & Orders</h5>
            
            <?php if (isset($_GET['success']) && $activeTab === 'r-tab'): ?>
                <div class="alert alert-success small text-center fw-bold shadow-sm"><i class="fas fa-check-circle me-1"></i> Reservation resolved and removed.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light"><tr><th>Res ID</th><th>Client Name</th><th>Request Details</th><th class="text-center">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($reservations as $r): ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= htmlspecialchars($r['codice_identificativo_prenotazione']) ?></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($r['nominativo_prenotazione']) ?></td>
                            <td class="small" style="max-width: 400px;"><?= htmlspecialchars($r['descrizione_prenotazione']) ?></td>
                            <td class="text-center">
                                <form action="/admin_actions.php" method="POST" class="m-0" onsubmit="return confirm('Mark this reservation as resolved and remove it?');">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete_reservation">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($r['codice_identificativo_prenotazione']) ?>">
                                    <button class="btn btn-sm btn-outline-success shadow-sm" title="Resolve"><i class="fas fa-check-double"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'f-tab' ? 'show active' : '' ?>" id="f-content">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4">Customer Feedback</h5>
            
            <?php if (isset($_GET['success']) && $activeTab === 'f-tab'): ?>
                <div class="alert alert-success small text-center fw-bold shadow-sm"><i class="fas fa-check-circle me-1"></i> Feedback successfully dismissed.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light"><tr><th>FB ID</th><th>User ID</th><th>Category</th><th>Description</th><th class="text-center">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($feedback as $f): ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= htmlspecialchars($f['codice_identificativo_feedback']) ?></td>
                            <td><?= htmlspecialchars((string)$f['codice_identificativo_utente']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($f['tipologia_feedback']) ?></span></td>
                            <td class="small" style="max-width: 300px;"><?= htmlspecialchars($f['descrizione_feedback']) ?></td>
                            <td class="text-center">
                                <form action="/admin_actions.php" method="POST" class="m-0" onsubmit="return confirm('Dismiss this feedback?');">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete_feedback">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($f['codice_identificativo_feedback']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary shadow-sm" title="Dismiss"><i class="fas fa-eye-slash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'c-tab' ? 'show active' : '' ?>" id="c-content">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h5 class="fw-bold mb-4">Client Directory</h5>
            
            <?php if (isset($_GET['success']) && $activeTab === 'c-tab'): ?>
                <div class="alert alert-success small text-center fw-bold shadow-sm"><i class="fas fa-check-circle me-1"></i> Client removed from the system.</div>
            <?php elseif (isset($_GET['error']) && $activeTab === 'c-tab'): ?>
                <div class="alert alert-danger small text-center fw-bold shadow-sm">Cannot delete client. Please check for active dependencies.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light"><tr><th>User ID</th><th>Name</th><th>Email Address</th><th>Phone</th><th class="text-center">Action</th></tr></thead>
                    <tbody>
                        <?php foreach($clients as $c): ?>
                        <tr>
                            <td class="fw-bold text-muted"><?= htmlspecialchars((string)$c['codice_identificativo_utente']) ?></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($c['nome'] . ' ' . $c['cognome']) ?></td>
                            <td><a href="mailto:<?= htmlspecialchars($c['indirizzo_mail']) ?>" class="text-decoration-none"><?= htmlspecialchars($c['indirizzo_mail']) ?></a></td>
                            <td class="small"><?= htmlspecialchars($c['numero_telefono'] ?? 'N/A') ?></td>
                            <td class="text-center">
                                <form action="/admin_actions.php" method="POST" class="m-0" onsubmit="return confirm('Remove this client from the system completely?');">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete_client">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars((string)$c['codice_identificativo_utente']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Remove Client"><i class="fas fa-user-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>