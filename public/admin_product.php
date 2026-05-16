<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\get_csrf_token;
use function App\Includes\verify_csrf_token;

// Strict Admin Boundary
require_role('admin');
$db = Database::getInstance();

$action = $_GET['action'] ?? 'create';
$targetId = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$product = null;
$error = '';

// Load existing data if editing
if ($action === 'edit' && $targetId) {
    try {
        $stmt = $db->prepare("SELECT * FROM prodotti_registrati WHERE codice_identificativo_prodotto = :id");
        $stmt->execute([':id' => $targetId]);
        $product = $stmt->fetch();
        if (!$product) {
            header("Location: /admin.php");
            exit();
        }
    } catch (\Exception $e) {
        error_log("Product fetch error: " . $e->getMessage());
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        die("Security verification failed.");
    }

    $id = filter_input(INPUT_POST, 'codice_identificativo_prodotto', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $nome = filter_input(INPUT_POST, 'nome_prodotto', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $tipo = filter_input(INPUT_POST, 'tipologia_prodotto', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $prezzo = filter_input(INPUT_POST, 'prezzo_prodotto_€', FILTER_VALIDATE_FLOAT);
    $desc = filter_input(INPUT_POST, 'descrizione_prodotto', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (empty($id) || empty($nome) || $prezzo === false) {
        $error = "Please fill out all required fields correctly.";
    } else {
        try {
            if ($action === 'create') {
                $stmt = $db->prepare("INSERT INTO prodotti_registrati (codice_identificativo_prodotto, nome_prodotto, tipologia_prodotto, prezzo_prodotto_€, descrizione_prodotto) VALUES (:id, :n, :t, :p, :d)");
            } else {
                $stmt = $db->prepare("UPDATE prodotti_registrati SET nome_prodotto = :n, tipologia_prodotto = :t, prezzo_prodotto_€ = :p, descrizione_prodotto = :d WHERE codice_identificativo_prodotto = :id");
            }
            $stmt->execute([
                ':id' => $id, ':n' => $nome, ':t' => $tipo, ':p' => $prezzo, ':d' => $desc
            ]);
            header("Location: /admin.php?success=1");
            exit();
        } catch (\Exception $e) {
            error_log("Product save fault: " . $e->getMessage());
            $error = "Database constraint violation (Check if ID already exists).";
        }
    }
}

$page_title = ($action === 'create' ? "Add" : "Edit") . " Product - Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto border-0 mt-4" style="max-width: 700px;">
    <div class="card-body p-4 bg-light rounded">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="fas fa-box-open text-primary me-2"></i> <?= $action === 'create' ? 'Register New Product' : 'Modify Product' ?></h4>
            <a href="/admin.php" class="btn btn-sm btn-outline-secondary">Back to Dashboard</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger small text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/admin_product.php?action=<?= $action ?><?= $targetId ? '&id='.$targetId : '' ?>" method="POST" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
            
            <div class="col-md-4">
                <label class="form-label small fw-bold">Product ID *</label>
                <input type="text" name="codice_identificativo_prodotto" class="form-control" placeholder="e.g. P50" value="<?= htmlspecialchars($product['codice_identificativo_prodotto'] ?? '') ?>" <?= $action === 'edit' ? 'readonly' : 'required' ?>>
            </div>

            <div class="col-md-8">
                <label class="form-label small fw-bold">Product Name *</label>
                <input type="text" name="nome_prodotto" class="form-control" value="<?= htmlspecialchars($product['nome_prodotto'] ?? '') ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold">Category</label>
                <input type="text" name="tipologia_prodotto" class="form-control" placeholder="Snack, Bevanda..." value="<?= htmlspecialchars($product['tipologia_prodotto'] ?? '') ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold">Price (€) *</label>
                <input type="number" step="0.01" name="prezzo_prodotto_€" class="form-control" value="<?= htmlspecialchars((string)($product['prezzo_prodotto_€'] ?? '')) ?>" required>
            </div>

            <div class="col-12">
                <label class="form-label small fw-bold">Detailed Description</label>
                <textarea name="descrizione_prodotto" class="form-control" rows="4"><?= htmlspecialchars($product['descrizione_prodotto'] ?? '') ?></textarea>
            </div>

            <div class="col-12 text-end mt-4">
                <button type="submit" class="btn btn-success px-4 fw-bold"><i class="fas fa-save me-2"></i> Save Product</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>