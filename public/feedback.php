<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_role;
use function App\Includes\get_csrf_token;
use function App\Includes\verify_csrf_token;

require_role('client');
$message = ''; 
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $status = 'danger'; 
        $message = 'Security verification failed.';
    } else {
        // Values are now properly captured in English
        $type = filter_input(INPUT_POST, 'tipologia_feedback', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $description = filter_input(INPUT_POST, 'descrizione_feedback', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $userId = $_SESSION['user_id'];

        if (empty($type) || empty($description)) {
            $status = 'warning'; 
            $message = 'Please fill in all required fields.';
        } else {
            try {
                $db = Database::getInstance();
                $stmt = $db->prepare("INSERT INTO feedback_generali (codice_identificativo_utente, tipologia_feedback, descrizione_feedback) VALUES (:uid, :type, :desc)");
                $stmt->execute([
                    ':uid' => $userId, 
                    ':type' => $type, 
                    ':desc' => $description
                ]);
                $status = 'success'; 
                $message = 'Feedback successfully submitted!';
            } catch (\Exception $e) {
                error_log("Feedback fault: " . $e->getMessage());
                $status = 'danger'; 
                $message = 'Error saving feedback. Please try again.';
            }
        }
    }
}

$page_title = "Submit Feedback";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto border-0 mt-4" style="max-width: 600px;">
    <div class="card-body p-4 bg-light rounded-4">
        <h4 class="text-center fw-bold mb-3"><i class="fas fa-comment-dots text-primary me-2"></i> Submit Feedback</h4>
        
        <?php if ($message): ?>
            <div class="alert alert-<?= $status ?> small text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <form action="/feedback.php" method="POST" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
            
            <div class="col-12">
                <label class="form-label small fw-bold">Feedback Category</label>
                <select name="tipologia_feedback" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <option value="PRODUCT REVIEW">Product Review</option>
                    <option value="ISSUE REPORT">Issue Report</option>
                    <option value="GENERAL SUGGESTION">General Suggestion</option>
                </select>
            </div>
            
            <div class="col-12">
                <label class="form-label small fw-bold">Detailed Description</label>
                <textarea name="descrizione_feedback" class="form-control" rows="5" required></textarea>
            </div>
            
            <div class="col-12 text-center mt-4">
                <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">Submit Review</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>