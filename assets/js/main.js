/**
 * Main JavaScript functionality
 */

// DOM Content Loaded Event
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize the application
function initializeApp() {
    // Initialize navigation
    initializeNavigation();
    
    // Initialize forms
    initializeForms();
    
    // Initialize tooltips and dropdowns
    initializeDropdowns();
    
    // Initialize AJAX functionality
    initializeAjax();
}

/**
 * Navigation functionality
 */
function initializeNavigation() {
    const navbarToggle = document.querySelector('.toggle-btn');
    const navbarMenu = document.querySelector('.navbar-menu');
    
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = navbarMenu.contains(event.target) || navbarToggle.contains(event.target);
        
        if (!isClickInsideNav && navbarMenu.classList.contains('active')) {
            navbarMenu.classList.remove('active');
        }
    });
}

/**
 * Form handling
 */
function initializeForms() {
    // Handle form submissions
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            // Add CSRF token if available
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfField = form.querySelector('input[name="csrf_token"]');
                if (csrfField) {
                    csrfField.value = csrfToken.getAttribute('content');
                }
            }
        });
    });
    
    // Handle delete confirmations
    const deleteButtons = document.querySelectorAll('[data-confirm]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            const message = this.getAttribute('data-confirm') || 'Are you sure?';
            
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

/**
 * Dropdown functionality
 */
function initializeDropdowns() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggles.forEach(toggle => {
        const dropdown = toggle.closest('.nav-dropdown');
        
        if (dropdown) {
            dropdown.addEventListener('mouseenter', function() {
                this.classList.add('show');
            });
            
            dropdown.addEventListener('mouseleave', function() {
                this.classList.remove('show');
            });
        }
    });
}

/**
 * AJAX functionality
 */
function initializeAjax() {
    // CSRF token for AJAX requests
    window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    // Make AJAX requests with CSRF protection
    window.ajaxRequest = function(url, options = {}) {
        options.headers = options.headers || {};
        
        if (window.csrfToken) {
            options.headers['X-CSRF-TOKEN'] = window.csrfToken;
        }
        
        return fetch(url, options);
    };
}

/**
 * Utility functions
 */

// Show loading state
function showLoading(element) {
    if (element) {
        element.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        element.disabled = true;
    }
}

// Hide loading state
function hideLoading(element, originalText) {
    if (element) {
        element.innerHTML = originalText;
        element.disabled = false;
    }
}

// Show success message
function showSuccess(message) {
    showAlert(message, 'success');
}

// Show error message
function showError(message) {
    showAlert(message, 'danger');
}

// Show alert message
function showAlert(message, type = 'info') {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertAdjacentHTML('afterbegin', alertHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = container.querySelector('.alert');
            if (alert) {
                alert.remove();
            }
        }, 5000);
    }
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Validate email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Debounce function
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

// API helper functions
const API = {
    // Get users
    getUsers: async function() {
        try {
            const response = await ajaxRequest('/api/users');
            const data = await response.json();
            return data.data || [];
        } catch (error) {
            console.error('Error fetching users:', error);
            return [];
        }
    },
    
    // Get rides
    getRides: async function() {
        try {
            const response = await ajaxRequest('/api/rides');
            const data = await response.json();
            return data.data || [];
        } catch (error) {
            console.error('Error fetching rides:', error);
            return [];
        }
    },
    
    // Get vehicles
    getVehicles: async function() {
        try {
            const response = await ajaxRequest('/api/vehicles');
            const data = await response.json();
            return data.data || [];
        } catch (error) {
            console.error('Error fetching vehicles:', error);
            return [];
        }
    }
};

// Search functionality
function initializeSearch() {
    const searchInputs = document.querySelectorAll('[data-search]');
    
    searchInputs.forEach(input => {
        const target = document.querySelector(input.getAttribute('data-search'));
        
        if (target) {
            input.addEventListener('input', debounce(function() {
                const query = this.value.toLowerCase();
                const rows = target.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                });
            }, 300));
        }
    });
}

// Data table functionality
function initializeDataTable() {
    const tables = document.querySelectorAll('[data-table]');
    
    tables.forEach(tableElement => {
        const table = tableElement;
        const pagination = tableElement.nextElementSibling;
        
        if (pagination && pagination.hasAttribute('data-pagination')) {
            initializePagination(table, pagination);
        }
    });
}

// Pagination functionality
function initializePagination(table, paginationElement) {
    const rows = table.querySelectorAll('tbody tr');
    const rowsPerPage = 10;
    let currentPage = 1;
    
    function showPage(page) {
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        rows.forEach((row, index) => {
            row.style.display = index >= start && index < end ? '' : 'none';
        });
        
        updatePaginationUI();
    }
    
    function updatePaginationUI() {
        const totalPages = Math.ceil(rows.length / rowsPerPage);
        
        paginationElement.innerHTML = '';
        
        if (totalPages > 1) {
            // Previous button
            const prevBtn = document.createElement('button');
            prevBtn.textContent = 'Previous';
            prevBtn.disabled = currentPage === 1;
            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    showPage(currentPage);
                }
            });
            paginationElement.appendChild(prevBtn);
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.textContent = i;
                pageBtn.className = i === currentPage ? 'active' : '';
                pageBtn.addEventListener('click', () => {
                    currentPage = i;
                    showPage(currentPage);
                });
                paginationElement.appendChild(pageBtn);
            }
            
            // Next button
            const nextBtn = document.createElement('button');
            nextBtn.textContent = 'Next';
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.addEventListener('click', () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    showPage(currentPage);
                }
            });
            paginationElement.appendChild(nextBtn);
        }
    }
    
    // Initialize
    showPage(1);
}