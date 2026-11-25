// Snackify Professional Engine

// --- BFCache & State Enforcement ---
// Forces the browser to re-request the page from the server on back navigation.
// This ensures RBAC/Session checks are re-evaluated.
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});

// Toast notification for added products
document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('status') === 'added') {
        console.log('Cart state updated successfully.');
        // Optionally inject a Bootstrap Toast here
    }
});
