<?php
require_once __DIR__ . '/auth.php';
\App\Includes\require_secure_session();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Snackify - Enterprise Vending') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/styles.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <a class="visually-hidden-focusable skip-link" href="#main-content">Skip to content</a>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="/index.php">
                <i class="fas fa-cookie-bite text-warning me-2"></i>SNACKIFY
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (isset($_SESSION['role'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'admin.php' ? 'active' : '' ?>" href="/admin.php"><i class="fas fa-tools me-1"></i> Admin Desk</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="/index.php"><i class="fas fa-store me-1"></i> Shop</a></li>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'cart.php' ? 'active' : '' ?>" href="/cart.php"><i class="fas fa-shopping-cart me-1"></i> Cart</a></li>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'reservation.php' ? 'active' : '' ?>" href="/reservation.php"><i class="fas fa-calendar-alt me-1"></i> Special Orders</a></li>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'feedback.php' ? 'active' : '' ?>" href="/feedback.php"><i class="fas fa-comment-dots me-1"></i> Feedback</a></li>
                            <li class="nav-item"><a class="nav-link <?= $current_page === 'profile.php' ? 'active' : '' ?>" href="/profile.php"><i class="fas fa-user-circle me-1"></i> Profile</a></li>
                        <?php endif; ?>
                        <li class="nav-item ms-lg-3"><form action="/login.php" method="post" class="m-0">
                        <input type="hidden" name="action" value="logout">
                        <input type="hidden" name="csrf_token" value="<?= \App\Includes\get_csrf_token() ?>">
                        <button class="btn btn-sm btn-outline-light" type="submit">Sign out</button>
                    </form></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="/index.php"><i class="fas fa-home me-1"></i> Home</a></li>
                        <li class="nav-item"><a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="/contact.php"><i class="fas fa-envelope me-1"></i> Contact</a></li>
                        <li class="nav-item ms-lg-3"><a class="btn btn-warning btn-sm text-dark fw-bold px-4 rounded-pill shadow-sm" href="/login.php"><i class="fas fa-lock me-1"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main id="main-content" tabindex="-1" class="container my-5 flex-grow-1">