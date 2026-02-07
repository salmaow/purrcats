/**
 * =============================================
 * PURRCATS E-COMMERCE - MAIN JAVASCRIPT
 * Optional: Fungsi tambahan untuk interaktivitas
 * =============================================
 */

// =============================================
// DOM Ready
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🐾 Purrcats E-Commerce loaded!');
    
    // Initialize all functions
    initBackToTop();
    initImagePreview();
    initFormValidation();
    initAlerts();
    initSmoothScroll();
});

// =============================================
// Back to Top Button
// =============================================
function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTop');
    if (!backToTopBtn) return;
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'block';
            backToTopBtn.style.opacity = '1';
        } else {
            backToTopBtn.style.opacity = '0';
            setTimeout(() => {
                backToTopBtn.style.display = 'none';
            }, 300);
        }
    });
    
    backToTopBtn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// =============================================
// Image Preview for File Upload
// =============================================
function initImagePreview() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            // Check file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('⚠️ Ukuran file terlalu besar! Maksimal 5MB');
                e.target.value = '';
                return;
            }
            
            // Check file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('⚠️ Format file tidak valid! Hanya JPG, PNG, GIF');
                e.target.value = '';
                return;
            }
            
            // Preview image
            const reader = new FileReader();
            reader.onload = function(event) {
                const previewId = e.target.id + 'Preview';
                let preview = document.getElementById(previewId);
                
                if (!preview) {
                    preview = document.createElement('div');
                    preview.id = previewId;
                    preview.style.marginTop = '1rem';
                    e.target.parentNode.appendChild(preview);
                }
                
                preview.innerHTML = `
                    <img src="${event.target.result}" 
                         style="max-width: 300px; border-radius: 15px; box-shadow: 0 3px 15px rgba(0,0,0,0.1);" 
                         alt="Preview">
                    <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #4CAF50;">
                        ✅ File siap diupload: ${file.name}
                    </p>
                `;
            };
            reader.readAsDataURL(file);
        });
    });
}

// =============================================
// Form Validation
// =============================================
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#F44336';
                    
                    // Add error message
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                        const error = document.createElement('small');
                        error.className = 'error-message';
                        error.style.color = '#F44336';
                        error.style.display = 'block';
                        error.style.marginTop = '0.3rem';
                        error.textContent = 'Field ini wajib diisi!';
                        field.parentNode.appendChild(error);
                    }
                } else {
                    field.style.borderColor = '#FFE5CC';
                    const errorMsg = field.parentNode.querySelector('.error-message');
                    if (errorMsg) errorMsg.remove();
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('⚠️ Mohon lengkapi semua field yang wajib diisi!');
            }
        });
        
        // Remove error on input
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '#FFE5CC';
                const errorMsg = this.parentNode.querySelector('.error-message');
                if (errorMsg) errorMsg.remove();
            });
        });
    });
}

// =============================================
// Auto-hide Alerts
// =============================================
function initAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        // Add close button
        const closeBtn = document.createElement('span');
        closeBtn.innerHTML = '×';
        closeBtn.style.cssText = 'float: right; font-size: 1.5rem; cursor: pointer; margin-left: 1rem;';
        closeBtn.onclick = function() {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        };
        alert.insertBefore(closeBtn, alert.firstChild);
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

// =============================================
// Smooth Scroll for Anchor Links
// =============================================
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// =============================================
// Format Currency (Rupiah)
// =============================================
function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

// =============================================
// Confirm Delete
// =============================================
function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
    return confirm(message);
}

// =============================================
// Loading Spinner
// =============================================
function showLoading() {
    const overlay = document.createElement('div');
    overlay.id = 'loadingOverlay';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    
    const spinner = document.createElement('div');
    spinner.className = 'spinner';
    spinner.style.cssText = `
        border: 4px solid rgba(255, 138, 60, 0.1);
        border-left-color: #FF8A3C;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    `;
    
    overlay.appendChild(spinner);
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.remove();
}

// =============================================
// Toast Notification
// =============================================
function showToast(message, type = 'info') {
    const colors = {
        success: '#4CAF50',
        error: '#F44336',
        warning: '#FF9800',
        info: '#2196F3'
    };
    
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: ${colors[type] || colors.info};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
    `;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// =============================================
// Search Filter (Real-time)
// =============================================
function initSearchFilter() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;
    
    const items = document.querySelectorAll('.searchable-item');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

// =============================================
// Local Storage Helper
// =============================================
const Storage = {
    set: function(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch (e) {
            console.error('Storage error:', e);
            return false;
        }
    },
    
    get: function(key) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : null;
        } catch (e) {
            console.error('Storage error:', e);
            return null;
        }
    },
    
    remove: function(key) {
        try {
            localStorage.removeItem(key);
            return true;
        } catch (e) {
            console.error('Storage error:', e);
            return false;
        }
    }
};

// =============================================
// Export Functions (if using modules)
// =============================================
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        formatRupiah,
        confirmDelete,
        showLoading,
        hideLoading,
        showToast,
        Storage
    };
}