// Modern JavaScript for Flavor.uz
document.addEventListener('DOMContentLoaded', function() {
    
    // Header scroll effect
    const header = document.querySelector('header');
    let lastScrollY = window.scrollY;
    
    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        
        if (currentScrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScrollY = currentScrollY;
    });
    
    // Language dropdown
    const langBtn = document.querySelector('.lang-btn');
    const langDropdown = document.querySelector('.lang-dropdown');
    
    if (langBtn && langDropdown) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            langDropdown.classList.toggle('show');
        });
        
        document.addEventListener('click', () => {
            langDropdown.classList.remove('show');
        });
    }
    
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeInUp');
            }
        });
    }, observerOptions);
    
    // Observe all cards and sections
    document.querySelectorAll('.card, .product-card, .stat-card').forEach(el => {
        observer.observe(el);
    });
    
    // Add to cart animation
    function addToCartAnimation(button) {
        const cartIcon = document.querySelector('.cart-link i');
        const cartBadge = document.querySelector('.cart-badge');
        
        // Create flying item
        const flyingItem = document.createElement('div');
        flyingItem.style.cssText = `
            position: fixed;
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            z-index: 10000;
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        `;
        
        const buttonRect = button.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();
        
        flyingItem.style.left = buttonRect.left + buttonRect.width / 2 + 'px';
        flyingItem.style.top = buttonRect.top + buttonRect.height / 2 + 'px';
        
        document.body.appendChild(flyingItem);
        
        // Animate to cart
        setTimeout(() => {
            flyingItem.style.left = cartRect.left + cartRect.width / 2 + 'px';
            flyingItem.style.top = cartRect.top + cartRect.height / 2 + 'px';
            flyingItem.style.transform = 'scale(0)';
        }, 10);
        
        // Remove element and update badge
        setTimeout(() => {
            document.body.removeChild(flyingItem);
            if (cartBadge) {
                cartBadge.classList.add('animate-bounce');
                setTimeout(() => cartBadge.classList.remove('animate-bounce'), 1000);
            }
        }, 500);
    }
    
    // Handle add to cart buttons
    document.addEventListener('click', (e) => {
        if (e.target.closest('.add-to-cart')) {
            e.preventDefault();
            const button = e.target.closest('.add-to-cart');
            const productId = button.dataset.productId;
            
            if (productId) {
                // Add to cart via AJAX
                fetch('/flavor.uz/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${productId}&quantity=1`
                })
                .then(response => response.text())
                .then(() => {
                    addToCartAnimation(button);
                    showToast('Mahsulot savatga qo\'shildi!', 'success');
                    updateCartBadge();
                })
                .catch(() => {
                    showToast('Xatolik yuz berdi!', 'error');
                });
            }
        }
    });
    
    // Toast notification system
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
            </div>
            <div class="toast-message">${message}</div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => toast.classList.add('show'), 100);
        
        // Auto remove
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Modal system
    function openModal(content) {
        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Modal Title</h3>
                    <button class="modal-close" onclick="this.closest('.modal').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    ${content}
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        setTimeout(() => modal.classList.add('show'), 10);
        
        // Close on backdrop click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('show');
                setTimeout(() => modal.remove(), 300);
            }
        });
    }
    
    // Loading states
    function showLoading(element) {
        const spinner = document.createElement('div');
        spinner.className = 'spinner';
        element.appendChild(spinner);
        element.style.opacity = '0.6';
    }
    
    function hideLoading(element) {
        const spinner = element.querySelector('.spinner');
        if (spinner) spinner.remove();
        element.style.opacity = '1';
    }
    
    // Form validation
    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = 'var(--danger)';
                isValid = false;
            } else {
                input.style.borderColor = 'var(--gray-200)';
            }
        });
        
        return isValid;
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Product card hover effects
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Search functionality
    function initSearch() {
        const searchInput = document.querySelector('#search');
        if (!searchInput) return;
        
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                const title = product.querySelector('.product-title')?.textContent.toLowerCase() || '';
                const description = product.querySelector('.product-description')?.textContent.toLowerCase() || '';
                
                if (title.includes(query) || description.includes(query)) {
                    product.style.display = 'block';
                    product.classList.add('animate-fadeInUp');
                } else {
                    product.style.display = 'none';
                }
            });
        });
    }
    
    initSearch();
    
    // Update cart badge
    function updateCartBadge() {
        fetch('/flavor.uz/cart/count')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.cart-badge');
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count;
                        badge.style.display = 'flex';
                    } else {
                        // Create badge if it doesn't exist
                        const cartLink = document.querySelector('.cart-link');
                        if (cartLink) {
                            const newBadge = document.createElement('span');
                            newBadge.className = 'cart-badge';
                            newBadge.textContent = data.count;
                            cartLink.appendChild(newBadge);
                        }
                    }
                } else {
                    if (badge) badge.style.display = 'none';
                }
            })
            .catch(() => {
                // Ignore errors
            });
    }

    // Quantity controls
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('qty-increase')) {
            const productId = e.target.dataset.productId;
            const qtyValue = e.target.parentElement.querySelector('.qty-value');
            const currentQty = parseInt(qtyValue.textContent);
            qtyValue.textContent = currentQty + 1;
            
            // Update cart
            updateCartQuantity(productId, currentQty + 1);
        }
        
        if (e.target.classList.contains('qty-decrease')) {
            const productId = e.target.dataset.productId;
            const qtyValue = e.target.parentElement.querySelector('.qty-value');
            const currentQty = parseInt(qtyValue.textContent);
            
            if (currentQty > 1) {
                qtyValue.textContent = currentQty - 1;
                updateCartQuantity(productId, currentQty - 1);
            }
        }
    });

    // Update cart quantity
    function updateCartQuantity(productId, quantity) {
        fetch('/flavor.uz/cart/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(() => {
            updateCartBadge();
            // Reload page to update totals
            setTimeout(() => location.reload(), 500);
        })
        .catch(() => {
            showToast('Xatolik yuz berdi!', 'error');
        });
    }
    
    // Admin panel sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const main = document.querySelector('.admin-main');
    
    if (sidebarToggle && sidebar && main) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            main.classList.toggle('sidebar-collapsed');
        });
    }
    
    // Initialize tooltips
    function initTooltips() {
        document.querySelectorAll('[data-tooltip]').forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip';
                tooltip.textContent = this.dataset.tooltip;
                tooltip.style.cssText = `
                    position: absolute;
                    background: var(--gray-900);
                    color: white;
                    padding: 0.5rem;
                    border-radius: var(--radius);
                    font-size: 0.875rem;
                    z-index: 1000;
                    pointer-events: none;
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
                tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
            });
            
            element.addEventListener('mouseleave', function() {
                const tooltip = document.querySelector('.tooltip');
                if (tooltip) tooltip.remove();
            });
        });
    }
    
    initTooltips();
    
    // Performance optimization: Debounce scroll events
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
    
    // Apply debounced scroll handler
    window.addEventListener('scroll', debounce(() => {
        // Additional scroll-based animations can be added here
    }, 10));
    
    console.log('🚀 Flavor.uz modern UI loaded successfully!');
});
