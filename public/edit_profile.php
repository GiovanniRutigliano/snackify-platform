<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\get_csrf_token;
use function App\Includes\verify_csrf_token;

require_role('client');
$db = Database::getInstance();
$userId = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        die("Security verification failed.");
    }

    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $indirizzo = trim($_POST['indirizzo_domicilio'] ?? '');
    $telefono = trim($_POST['numero_telefono'] ?? '');

    try {
        $stmt = $db->prepare("UPDATE clienti_registrati SET nome = :n, cognome = :c, indirizzo_domicilio = :i, numero_telefono = :t WHERE codice_identificativo_utente = :uid");
        $stmt->execute([':n' => $nome, ':c' => $cognome, ':i' => $indirizzo, ':t' => $telefono, ':uid' => $userId]);
        header("Location: /profile.php?updated=1");
        exit();
    } catch (\Exception $e) {
        error_log("Profile update fault: " . $e->getMessage());
        $message = "Error updating profile details.";
    }
}

// Fetch current data
$stmt = $db->prepare("SELECT * FROM clienti_registrati WHERE codice_identificativo_utente = :uid");
$stmt->execute([':uid' => $userId]);
$user = $stmt->fetch();

$page_title = "Edit Profile - Snackify";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto border-0 mt-4" style="max-width: 600px;">
    <div class="card-body p-4 bg-light rounded-4">
        <h4 class="fw-bold mb-4"><i class="fas fa-user-edit text-primary me-2"></i> Edit Your Details</h4>
        <?php if ($message): ?>
            <div class="alert alert-danger small"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form action="/edit_profile.php" method="POST" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
            <div class="col-md-6">
                <label class="form-label small fw-bold">First Name</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($user['nome']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Last Name</label>
                <input type="text" name="cognome" class="form-control" value="<?= htmlspecialchars($user['cognome']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Home Address</label>
                <input type="text" name="indirizzo_domicilio" class="form-control" value="<?= htmlspecialchars($user['indirizzo_domicilio']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Phone Number</label>
                <input type="text" name="numero_telefono" class="form-control" value="<?= htmlspecialchars($user['numero_telefono'] ?? '') ?>">
            </div>
            <div class="col-12 text-end mt-4">
                <a href="/profile.php" class="btn btn-outline-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>