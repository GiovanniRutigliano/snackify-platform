<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use App\Config\Database;

// Redirect if already logged in
if (isset($_SESSION['role'])) {
    header("Location: /index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $data_nascita = trim($_POST['data_nascita'] ?? '');
    $indirizzo = trim($_POST['indirizzo_domicilio'] ?? '');
    $telefono = trim($_POST['numero_telefono'] ?? '');
    $email = trim($_POST['indirizzo_mail'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic structural validation
    if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($data_nascita) || empty($indirizzo)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            $db = Database::getInstance();
            
            // Check for existing email to prevent duplicates
            $checkStmt = $db->prepare("SELECT codice_identificativo_utente FROM clienti_registrati WHERE indirizzo_mail = :email");
            $checkStmt->execute([':email' => $email]);
            
            if ($checkStmt->fetch()) {
                $error = "An account with this email address is already registered.";
            } else {
                // Insert new client
                // Note: password_hash() should be used in production instead of plaintext
                $insertSql = "INSERT INTO clienti_registrati (nome, cognome, data_nascita, indirizzo_domicilio, numero_telefono, indirizzo_mail, password) 
                              VALUES (:nome, :cognome, :data, :indirizzo, :tel, :email, :pass)";
                
                $stmt = $db->prepare($insertSql);
                $stmt->execute([
                    ':nome' => $nome,
                    ':cognome' => $cognome,
                    ':data' => $data_nascita,
                    ':indirizzo' => $indirizzo,
                    ':tel' => empty($telefono) ? null : $telefono,
                    ':email' => $email,
                    ':pass' => $password // Legacy plaintext matching
                ]);

                $success = "Account created successfully! You can now authenticate.";
            }
        } catch (\Exception $e) {
            error_log("Registration fault: " . $e->getMessage());
            $error = "System fault during registration process.";
        }
    }
}

$page_title = "Client Registration";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card shadow-sm mx-auto mt-4" style="max-width: 600px;">
    <div class="card-body p-4 bg-light rounded">
        <h4 class="text-center fw-bold mb-4"><i class="fas fa-user-plus text-primary me-2"></i> Client Registration</h4>
        
        <?php if ($error): ?>
            <div class="alert alert-danger small text-center"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="alert alert-success small text-center">
                <?= htmlspecialchars($success) ?> <br> <a href="/login.php" class="fw-bold">Proceed to Login</a>
            </div>
        <?php endif; ?>

        <form action="/register.php" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold">First Name *</label>
                <input type="text" name="nome" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Last Name *</label>
                <input type="text" name="cognome" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Date of Birth *</label>
                <input type="date" name="data_nascita" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Phone Number</label>
                <input type="text" name="numero_telefono" class="form-control" placeholder="+39...">
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Home Address *</label>
                <input type="text" name="indirizzo_domicilio" class="form-control" placeholder="Via Roma 1, City" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Email Address *</label>
                <input type="email" name="indirizzo_mail" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Password *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-12 text-center mt-4">
                <button type="submit" class="btn btn-success w-100 fw-bold">Create Account</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>