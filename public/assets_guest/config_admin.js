// ============================================
// CONFIGURATION PAGE JAVASCRIPT
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    console.log('%c Configuration Page Loaded! ', 'background: #667eea; color: white; padding: 8px; font-weight: bold;');
    
    // ============================================
    // COMPANY INFORMATION FORM
    // ============================================
    
    const companyInfoForm = document.getElementById('companyInfoForm');
    if (companyInfoForm) {
        companyInfoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (this.checkValidity()) {
                const formData = {
                    companyName: document.getElementById('companyName').value,
                    companyTagline: document.getElementById('companyTagline').value,
                    companyEmail: document.getElementById('companyEmail').value,
                    companyPhone: document.getElementById('companyPhone').value,
                    companyWebsite: document.getElementById('companyWebsite').value,
                    companyYear: document.getElementById('companyYear').value,
                    companyDescription: document.getElementById('companyDescription').value,
                    companyAddress: document.getElementById('companyAddress').value
                };
                
                console.log('Company Information:', formData);
                
                // Simulate saving (replace with actual API call)
                saveConfiguration('company-info', formData);
            } else {
                this.classList.add('was-validated');
                showNotification('Please fill in all required fields!', 'error');
            }
        });
    }
    
    // ============================================
    // LOGO UPLOAD PREVIEW
    // ============================================
    
    const logoInput = document.getElementById('companyLogo');
    const logoPreviewImg = document.getElementById('logoPreviewImg');
    
    if (logoInput && logoPreviewImg) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size exceeds 2MB. Please choose a smaller file.');
                    this.value = '';
                    return;
                }
                
                // Check file type
                if (!file.type.match('image.*')) {
                    alert('Please select an image file (PNG, JPG, or SVG).');
                    this.value = '';
                    return;
                }
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(event) {
                    logoPreviewImg.src = event.target.result;
                };
                reader.readAsDataURL(file);
                
                console.log('Logo uploaded:', file.name);
            }
        });
    }
    
    // ============================================
    // SOCIAL MEDIA FORM
    // ============================================
    
    const socialMediaForm = document.getElementById('socialMediaForm');
    if (socialMediaForm) {
        socialMediaForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                facebook: document.getElementById('socialFacebook').value,
                instagram: document.getElementById('socialInstagram').value,
                twitter: document.getElementById('socialTwitter').value,
                linkedin: document.getElementById('socialLinkedin').value,
                youtube: document.getElementById('socialYoutube').value,
                tiktok: document.getElementById('socialTiktok').value,
                whatsapp: document.getElementById('socialWhatsapp').value,
                telegram: document.getElementById('socialTelegram').value
            };
            
            console.log('Social Media Links:', formData);
            
            // Simulate saving
            saveConfiguration('social-media', formData);
        });
    }
    
    // ============================================
    // SEO FORM
    // ============================================
    
    const seoForm = document.getElementById('seoForm');
    if (seoForm) {
        seoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (this.checkValidity()) {
                const formData = {
                    metaTitle: document.getElementById('metaTitle').value,
                    metaDescription: document.getElementById('metaDescription').value,
                    metaKeywords: document.getElementById('metaKeywords').value,
                    googleAnalytics: document.getElementById('googleAnalytics').value,
                    googleSearchConsole: document.getElementById('googleSearchConsole').value
                };
                
                console.log('SEO Settings:', formData);
                
                // Simulate saving
                saveConfiguration('seo', formData);
            } else {
                this.classList.add('was-validated');
                showNotification('Please fill in all required fields!', 'error');
            }
        });
        
        // Character counter for meta title
        const metaTitle = document.getElementById('metaTitle');
        const metaDescription = document.getElementById('metaDescription');
        
        if (metaTitle) {
            metaTitle.addEventListener('input', function() {
                updateCharCounter(this, 60);
            });
        }
        
        if (metaDescription) {
            metaDescription.addEventListener('input', function() {
                updateCharCounter(this, 160);
            });
        }
    }
    
    // ============================================
    // CONTACT FORM
    // ============================================
    
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                supportEmail: document.getElementById('supportEmail').value,
                salesEmail: document.getElementById('salesEmail').value,
                phoneAlt: document.getElementById('phoneAlt').value,
                companyFax: document.getElementById('companyFax').value,
                businessHours: document.getElementById('businessHours').value,
                googleMapsEmbed: document.getElementById('googleMapsEmbed').value
            };
            
            console.log('Contact Information:', formData);
            
            // Simulate saving
            saveConfiguration('contact', formData);
        });
    }
    
    // ============================================
    // HELPER FUNCTIONS
    // ============================================
    
    function saveConfiguration(section, data) {
        // Show loading state
        const submitBtn = event.target.querySelector('button[type="submit"]');
        const originalHTML = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
        
        // Simulate API call
        setTimeout(() => {
            // Success
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHTML;
            showNotification('Configuration saved successfully!', 'success');
            
            // Here you would make actual API call
            // fetch('/api/config/' + section, {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify(data)
            // });
        }, 1500);
    }
    
    function showNotification(message, type = 'success') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} notification-toast`;
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            padding: 1rem 1.25rem;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideInRight 0.3s ease;
        `;
        
        const icon = type === 'success' 
            ? '<span class="material-symbols-outlined" style="color: #10b981;">check_circle</span>'
            : '<span class="material-symbols-outlined" style="color: #ef4444;">error</span>';
        
        notification.innerHTML = `
            ${icon}
            <span style="flex: 1;">${message}</span>
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    function updateCharCounter(input, maxLength) {
        const currentLength = input.value.length;
        const small = input.nextElementSibling;
        
        if (small && small.classList.contains('text-muted')) {
            const remaining = maxLength - currentLength;
            const color = remaining < 10 ? 'text-danger' : remaining < 20 ? 'text-warning' : 'text-muted';
            small.className = color;
            small.textContent = `${currentLength}/${maxLength} characters`;
        }
    }
    
    // ============================================
    // FORM RESET HANDLERS
    // ============================================
    
    const allForms = document.querySelectorAll('form');
    allForms.forEach(form => {
        const resetBtn = form.querySelector('button[type="reset"]');
        if (resetBtn) {
            resetBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to reset this form?')) {
                    form.reset();
                    form.classList.remove('was-validated');
                    showNotification('Form has been reset', 'success');
                }
            });
        }
    });
    
    // ============================================
    // AUTO-SAVE (OPTIONAL)
    // ============================================
    
    let autoSaveTimeout;
    const formInputs = document.querySelectorAll('.config-section-body input, .config-section-body textarea, .config-section-body select');
    
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimeout);
            
            // Show "unsaved changes" indicator
            const indicator = document.querySelector('.unsaved-indicator');
            if (indicator) {
                indicator.style.display = 'inline-block';
            }
            
            // Auto-save after 2 seconds of no typing
            autoSaveTimeout = setTimeout(() => {
                console.log('Auto-saving...');
                // Implement auto-save logic here
            }, 2000);
        });
    });
    
});

// ============================================
// ANIMATION KEYFRAMES (Add to CSS if needed)
// ============================================

const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .notification-toast {
        font-size: 0.875rem;
        font-weight: 500;
    }
`;
document.head.appendChild(style);
