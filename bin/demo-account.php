<?php

declare(strict_types=1);

use App\Config\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$mode = $argv[1] ?? '';
if ($mode === '--hash-existing') {
    $db = Database::getInstance();
    $db->beginTransaction();
    try {
        $accounts = ['amministratori_accesso' => 'codice_identificativo_amministratore', 'clienti_registrati' => 'codice_identificativo_utente'];
        foreach ($accounts as $table => $key) {
            $rows = $db->query("SELECT $key, password FROM $table FOR UPDATE")->fetchAll();
            $update = $db->prepare("UPDATE $table SET password = ? WHERE $key = ?");
            foreach ($rows as $row) {
                if (password_get_info($row['password'])['algo'] === null) {
                    $update->execute([password_hash($row['password'], PASSWORD_DEFAULT), $row[$key]]);
                }
            }
        }
        $db->commit();
        exit(0);
    } catch (Throwable $error) {
        $db->rollBack();
        fwrite(STDERR, "Password migration failed. No rows were committed.\n");
        exit(1);
    }
}

$username = $argv[2] ?? '';
$password = getenv('DEMO_ACCOUNT_PASSWORD');
if (!in_array($mode, ['admin', 'client'], true)
    || !filter_var($username, FILTER_VALIDATE_EMAIL) || strlen($username) > 254
    || !is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, "Provide a role, an email address, and DEMO_ACCOUNT_PASSWORD (12–72 bytes), or use --hash-existing.\n");
    exit(2);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $db = Database::getInstance();
    if ($mode === 'admin') {
        $statement = $db->prepare('INSERT INTO amministratori_accesso (username, password) VALUES (?, ?)');
    } else {
        $statement = $db->prepare(
            "INSERT INTO clienti_registrati
             (nome, cognome, data_nascita, indirizzo_domicilio, indirizzo_mail, password)
             VALUES ('Demo', 'Customer', '1995-01-01', '1 Example Street', ?, ?)"
        );
    }
    $statement->execute([$username, $hash]);
} catch (Throwable $error) {
    fwrite(STDERR, "Account creation failed. Check the database and whether the account already exists.\n");
    exit(1);
}
