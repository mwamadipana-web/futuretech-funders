// FutureTech Funders - Backpack Admin Panel Custom Theme
// JavaScript enhancements for the red, white, and black theme

document.addEventListener('DOMContentLoaded', function() {
    
    // Apply custom classes to existing elements
    applyCustomClasses();
    
    // Enhance form styling
    enhanceForms();
    
    // Enhance table styling
    enhanceTables();
    
    // Add hover effects
    addHoverEffects();
    
    // Custom scrollbar for tables
    customScrollbars();
    
    // Initialize tooltips and popovers with custom styling
    initializeTooltips();
});

function applyCustomClasses() {
    // Add custom classes to forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.classList.add('crud-form');
    });
    
    // Add custom classes to form groups
    const formGroups = document.querySelectorAll('.form-group');
    formGroups.forEach(group => {
        group.classList.add('form-group');
    });
    
    // Add custom classes to tables
    const tables = document.querySelectorAll('.table');
    tables.forEach(table => {
        const tableWrapper = table.closest('.card') || table.parentElement;
        if (tableWrapper) {
            tableWrapper.classList.add('crud-table');
        }
    });
    
    // Add custom classes to alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.classList.add('crud-alert');
    });
    
    // Add custom classes to modals
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.classList.add('crud-modal');
    });
    
    // Add custom classes to pagination
    const paginations = document.querySelectorAll('.pagination-wrapper, .pagination-container');
    paginations.forEach(pagination => {
        pagination.classList.add('crud-pagination');
    });
}

function enhanceForms() {
    // Enhance input fields
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        if (input.type !== 'hidden') {
            input.classList.add('form-control');
        }
    });
    
    // Enhance select2 dropdowns
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({
            theme: 'default',
            width: '100%'
        });
    }
    
    // Add focus effects
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
}

function enhanceTables() {
    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px)';
            this.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
    
    // Enhance action buttons
    const actionButtons = document.querySelectorAll('.btn-group, .action-buttons');
    actionButtons.forEach(buttonGroup => {
        buttonGroup.classList.add('crud-action-buttons');
    });
}

function addHoverEffects() {
    // Add hover effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 1px 3px rgba(0, 0, 0, 0.1)';
        });
    });
    
    // Add hover effects to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px)';
            this.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.15)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
}

function customScrollbars() {
    // Add custom scrollbar styling to tables
    const tables = document.querySelectorAll('.crud-table');
    tables.forEach(table => {
        if (table.scrollWidth > table.clientWidth) {
            table.style.overflowX = 'auto';
        }
    });
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips with custom styling
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                customClass: 'crud-tooltip'
            });
        });
    }
    
    // Initialize Bootstrap popovers with custom styling
    if (typeof bootstrap !== 'undefined' && bootstrap.Popover) {
        const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl, {
                customClass: 'crud-popover'
            });
        });
    }
}

// Function to refresh theme when new content is loaded
function refreshTheme() {
    setTimeout(() => {
        applyCustomClasses();
        enhanceForms();
        enhanceTables();
        addHoverEffects();
        customScrollbars();
        initializeTooltips();
    }, 100);
}

// Listen for AJAX content changes
if (typeof $ !== 'undefined') {
    $(document).on('ajaxComplete', function() {
        refreshTheme();
    });
}

// Listen for dynamic content changes
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
            refreshTheme();
        }
    });
});

// Start observing
observer.observe(document.body, {
    childList: true,
    subtree: true
});

// Export function for manual theme refresh
window.refreshBackpackTheme = refreshTheme;
