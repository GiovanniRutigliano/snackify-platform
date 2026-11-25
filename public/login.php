<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;
use function App\Includes\require_secure_session;

require_secure_session();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    \App\Includes\require_csrf_token($_POST['csrf_token'] ?? null);
    \App\Includes\end_session();
    header('Location: /login.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \App\Includes\require_csrf_token($_POST['csrf_token'] ?? null);
    $identifier = trim(filter_input(INPUT_POST, 'email') ?? ''); // Using email as identifier
    $password = filter_input(INPUT_POST, 'password') ?? '';

    if ($identifier !== '' && $password !== '') {
        try {
            $db = Database::getInstance();
            
            // 1. Check Administrators (Legacy username login)
            $stmt = $db->prepare("SELECT codice_identificativo_amministratore as id, password FROM amministratori_accesso WHERE username = :u");
            $stmt->execute([':u' => $identifier]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION = [];
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['role'] = 'admin';
                $_SESSION['username'] = $identifier;
                header("Location: /admin.php");
                exit();
            }

            // 2. Check Clients (Primary email login)
            $stmt = $db->prepare("SELECT codice_identificativo_utente as id, password FROM clienti_registrati WHERE indirizzo_mail = :u");
            $stmt->execute([':u' => $identifier]);
            $client = $stmt->fetch();

            if ($client && password_verify($password, $client['password'])) {
                session_regenerate_id(true);
                $_SESSION = [];
                $_SESSION['user_id'] = $client['id'];
                $_SESSION['role'] = 'client';
                $_SESSION['username'] = $identifier;
                header("Location: /index.php");
                exit();
            }

            $error = "Invalid credentials. Check your email and password.";
        } catch (\Exception $e) {
            error_log("Login fault: " . $e->getMessage());
            $error = "Authentication service unavailable.";
        }
    }
}

$page_title = "Staff & Client Login";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto mt-5" style="max-width: 400px;">
    <div class="card-body p-4 bg-white rounded-4">
        <h4 class="text-center fw-bold mb-4">Snackify Authentication</h4>
        <?php if ($error): ?>
            <div class="alert alert-danger small text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="/login.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
            <div class="mb-3">
                <label class="form-label small fw-bold">Email or Username</label>
                <input type="text" name="email" class="form-control bg-light" placeholder="email@example.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control bg-light" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Login <i class="fas fa-sign-in-alt ms-2"></i></button>
        </form>
        <div class="text-center mt-4 small">
            New to Snackify? <a href="/register.php" class="text-decoration-none fw-bold">Create an account</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>