// UK E-Sports League - JavaScript Functions

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling
    initSmoothScroll();
    
    // Add loading animation to buttons
    initButtonLoading();
    
    // Initialize tooltips if Bootstrap tooltips are present
    initTooltips();
    
    // Add animation to cards on scroll
    initScrollAnimations();
    
    // Form validation enhancement
    enhanceFormValidation();
});

// Smooth scrolling for anchor links
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
}

// Add loading state to form submissions
function initButtonLoading() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && this.checkValidity()) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                
                // Create spinner
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                
                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }, 5000);
            }
        });
    });
}

// Initialize Bootstrap tooltips
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Animate elements on scroll
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.gaming-card, .alert').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

// Enhanced form validation
function enhanceFormValidation() {
    const forms = document.querySelectorAll('form[novalidate]');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            // Real-time validation on input
            input.addEventListener('input', function() {
                validateField(this);
            });
            
            // Validation on blur
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

// Validate individual field
function validateField(field) {
    const isValid = field.checkValidity();
    
    if (isValid) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
    } else {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
    }
    
    return isValid;
}

// Email validation helper
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
}

// Name validation helper (letters and spaces only)
function validateName(name) {
    const re = /^[A-Za-z\s]+$/;
    return re.test(name) && name.trim().length >= 2;
}

// Show custom alert
function showAlert(message, type = 'info', duration = 5000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.classList.remove('show');
        setTimeout(() => alertDiv.remove(), 150);
    }, duration);
}

// Confirm delete with custom styling
function confirmDelete(id, name) {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        document.getElementById('deleteId').value = id;
        document.getElementById('participantName').textContent = name;
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }
}

// Format K/D Ratio
function formatKDRatio(kills, deaths) {
    if (deaths === 0) return kills.toString();
    return (kills / deaths).toFixed(2);
}

// Calculate team statistics
function calculateTeamStats(participants) {
    const stats = {
        totalKills: 0,
        totalDeaths: 0,
        kdRatio: 0,
        playerCount: participants.length
    };
    
    participants.forEach(p => {
        stats.totalKills += parseFloat(p.kills) || 0;
        stats.totalDeaths += parseFloat(p.deaths) || 0;
    });
    
    stats.kdRatio = stats.totalDeaths > 0 ? 
        (stats.totalKills / stats.totalDeaths).toFixed(2) : 
        stats.totalKills.toString();
    
    return stats;
}

// Debounce function for search inputs
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Live search functionality
function initLiveSearch(inputId, resultsCallback) {
    const searchInput = document.getElementById(inputId);
    if (searchInput) {
        const debouncedSearch = debounce((value) => {
            if (value.length >= 2) {
                resultsCallback(value);
            }
        }, 300);
        
        searchInput.addEventListener('input', (e) => {
            debouncedSearch(e.target.value);
        });
    }
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('Copied to clipboard!', 'success', 2000);
    }).catch(err => {
        showAlert('Failed to copy', 'danger', 2000);
    });
}

// Format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-GB', options);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Check if user is on mobile
function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

// Add mobile-specific classes
if (isMobileDevice()) {
    document.body.classList.add('mobile-device');
}

// Dark mode toggle (future enhancement)
function toggleDarkMode() {
    document.body.classList.toggle('light-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('light-mode') ? 'false' : 'true');
}

// Initialize dark mode from localStorage
const darkMode = localStorage.getItem('darkMode');
if (darkMode === 'false') {
    document.body.classList.add('light-mode');
}

// Performance optimization: Lazy load images
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Table sorting functionality
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        // Try to compare as numbers
        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return aNum - bNum;
        }
        
        // Compare as strings
        return aValue.localeCompare(bValue);
    });
    
    // Re-append sorted rows
    rows.forEach(row => tbody.appendChild(row));
}

// Export table to CSV
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tr');
    const csv = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => {
            let data = col.textContent.trim();
            // Escape quotes
            data = data.replace(/"/g, '""');
            return `"${data}"`;
        });
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Print functionality
function printSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (!section) return;
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
    printWindow.document.write('<link rel="stylesheet" href="styles.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(section.innerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Session timeout warning
let sessionTimeout;
function initSessionTimeout(minutes = 30) {
    const milliseconds = minutes * 60 * 1000;
    
    clearTimeout(sessionTimeout);
    
    sessionTimeout = setTimeout(() => {
        showAlert('Your session will expire soon. Please save your work.', 'warning', 10000);
    }, milliseconds - 60000); // Warn 1 minute before
}

// Reset session timeout on user activity
function resetSessionTimeout() {
    if (typeof initSessionTimeout === 'function') {
        initSessionTimeout();
    }
}

// Add event listeners for user activity
['click', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
    document.addEventListener(event, debounce(resetSessionTimeout, 1000), true);
});

// Initialize session timeout if user is logged in
if (window.location.pathname.includes('admin_menu') || 
    window.location.pathname.includes('search_form') || 
    window.location.pathname.includes('edit_participant') ||
    window.location.pathname.includes('view_participants')) {
    initSessionTimeout(30);
}

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}

// Add confirmation before leaving page with unsaved changes
let formChanged = false;

document.querySelectorAll('form input, form textarea, form select').forEach(input => {
    input.addEventListener('change', () => {
        formChanged = true;
    });
});

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        formChanged = false;
    });
});

window.addEventListener('beforeunload', (e) => {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

// Console message for developers
console.log('%cUK E-Sports League', 'color: #0d6efd; font-size: 24px; font-weight: bold;');
console.log('%cWeb Application - Admin Portal', 'color: #0dcaf0; font-size: 16px;');
console.log('%c⚠️ Warning: Do not paste any code here unless you know what you are doing!', 'color: #ffc107; font-size: 14px; font-weight: bold;');

// Accessibility: Add keyboard navigation
document.addEventListener('keydown', (e) => {
    // ESC key to close modals
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        });
    }
    
    // Ctrl/Cmd + S to save forms (prevent default save dialog)
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const form = document.querySelector('form');
        if (form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.click();
        }
    }
});

// Add focus styles for accessibility
document.addEventListener('focusin', (e) => {
    if (e.target.matches('input, button, a, select, textarea')) {
        e.target.style.outline = '2px solid #0d6efd';
        e.target.style.outlineOffset = '2px';
    }
});

document.addEventListener('focusout', (e) => {
    if (e.target.matches('input, button, a, select, textarea')) {
        e.target.style.outline = '';
        e.target.style.outlineOffset = '';
    }
});

// Performance monitoring
if (window.performance && window.performance.timing) {
    window.addEventListener('load', () => {
        const timing = window.performance.timing;
        const loadTime = timing.loadEventEnd - timing.navigationStart;
        
        if (loadTime > 3000) {
            console.warn('Page load time is slow:', loadTime + 'ms');
        } else {
            console.log('Page loaded in:', loadTime + 'ms');
        }
    });
}

// Initialize all features
initLazyLoading();