// Main JavaScript file for GeScope Maintenance

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Form validation for phone number
    const phoneInput = document.getElementById('client_phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            // Remove all non-digit characters
            let phone = e.target.value.replace(/\D/g, '');
            // Format as 10 digits
            if (phone.length > 10) {
                phone = phone.substring(0, 10);
            }
            e.target.value = phone;
        });
    }

    // Set minimum date for intervention date picker
    const dateInput = document.getElementById('intervention_date');
    if (dateInput) {
        const now = new Date();
        // Format the date and time in the format expected by datetime-local input
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        
        const minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
        dateInput.min = minDateTime;
        
        // If the current value is before now, update it to now
        if (dateInput.value && new Date(dateInput.value) < now) {
            dateInput.value = minDateTime;
        }
    }

    // Confirm before changing status
    const statusForms = document.querySelectorAll('form[action*="/status/"]');
    statusForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir modifier le statut de cette intervention ?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-submit filter form when select changes
    const filterSelects = document.querySelectorAll('#filters select');
    filterSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Initialize datepickers
    const datepickers = document.querySelectorAll('[data-provide="datepicker"]');
    if (datepickers.length > 0 && typeof $.fn.datepicker !== 'undefined') {
        $(datepickers).datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true,
            language: 'fr',
            weekStart: 1
        });
    }

    // Add animation to status changes
    const statusBadges = document.querySelectorAll('.status-badge');
    statusBadges.forEach(function(badge) {
        badge.addEventListener('click', function() {
            this.style.transform = 'scale(1.1)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    });

    // Print button functionality
    const printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            window.print();
        });
    });
});

// Function to show loading state on form submission
function showLoading(button) {
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> En cours...';
    return originalText;
}

// Function to reset button state
function resetButton(button, originalText) {
    button.disabled = false;
    button.innerHTML = originalText;
}
