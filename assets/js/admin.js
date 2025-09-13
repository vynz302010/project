// X PPLG 1 Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Attach form submission listeners
    const forms = document.querySelectorAll('form.admin-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Find the submit button that was clicked
            const submitButton = e.submitter;
            if (submitButton) {
                // Show loading state on the button
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
        });
    });

    // Auto-hide success messages after 5 seconds
    const successAlerts = document.querySelectorAll('.alert-success');
    successAlerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});