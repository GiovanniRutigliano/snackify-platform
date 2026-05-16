<?php
require_once __DIR__ . '/../includes/auth.php';
\App\Includes\require_secure_session();

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = true;
}

$page_title = "Contact Us - Snackify";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark"><i class="fas fa-headset text-primary me-2"></i> Get in Touch</h2>
            <p class="text-muted">Our dedicated support team is ready to assist with your vending needs.</p>
        </div>

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-5 bg-primary text-white p-5 d-flex flex-column justify-content-center">
                    <h3 class="fw-bold mb-4">Snackify Corporate HQ</h3>
                    
                    <a href="https://maps.google.com/?q=Via+della+Spiga+15,20121,Milano,Italy" target="_blank" class="d-flex align-items-center mb-4 text-white text-decoration-none contact-link">
                        <i class="fas fa-map-marker-alt fs-4 me-3 text-warning"></i>
                        <span>Via della Spiga 15<br>20121 Milano (MI), Italy</span>
                    </a>
                    
                    <a href="tel:+390298765432" class="d-flex align-items-center mb-4 text-white text-decoration-none contact-link">
                        <i class="fas fa-phone-alt fs-4 me-3 text-warning"></i>
                        <span>+39 02 9876 5432</span>
                    </a>
                    
                    <a href="mailto:corporate@snackify.it" class="d-flex align-items-center text-white text-decoration-none contact-link">
                        <i class="fas fa-envelope fs-4 me-3 text-warning"></i>
                        <span>corporate@snackify.it</span>
                    </a>
                    
                    <div class="mt-5 pt-4 border-top border-white-50">
                        <p class="small mb-0 opacity-75">Customer Support Hours:</p>
                        <p class="fw-bold">Mon - Fri: 09:00 - 18:00</p>
                    </div>
                </div>

                <div class="col-md-7 p-5 bg-white">
                    <?php if ($success): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success display-1 mb-3"></i>
                            <h4 class="fw-bold">Message Received</h4>
                            <p class="text-muted">Thank you for reaching out. A representative will contact you shortly.</p>
                            <a href="/index.php" class="btn btn-primary rounded-pill px-4 mt-3">Return Home</a>
                        </div>
                    <?php else: ?>
                        <form action="/contact.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control bg-light" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Email</label>
                                    <input type="email" name="email" class="form-control bg-light" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Subject</label>
                                    <select class="form-select bg-light">
                                        <option>General Inquiry</option>
                                        <option>Technical Support</option>
                                        <option>Bulk Order Request</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Message</label>
                                    <textarea name="message" class="form-control bg-light" rows="4" required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 shadow-sm">Send Secure Message <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>