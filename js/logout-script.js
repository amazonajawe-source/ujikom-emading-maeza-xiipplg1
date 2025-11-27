document.addEventListener('DOMContentLoaded', function() {
    // Add click sound effect
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Add ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
        
        // Add hover sound effect (optional)
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.02)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Add confirmation dialog for logout
    const logoutBtn = document.querySelector('button[name="confirm_logout"]');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            // Add loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Keluar...';
            this.disabled = true;
            
            // Let form submit immediately
        });
    }
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // ESC key to cancel
        if (e.key === 'Escape') {
            const cancelBtn = document.querySelector('button[name="cancel_logout"]');
            if (cancelBtn) {
                cancelBtn.click();
            }
        }
        
        // Enter key to confirm logout
        if (e.key === 'Enter') {
            const logoutBtn = document.querySelector('button[name="confirm_logout"]');
            if (logoutBtn) {
                logoutBtn.click();
            }
        }
    });
    
    // Add card entrance animation
    const card = document.querySelector('.logout-card');
    if (card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(-50px) scale(0.9)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0) scale(1)';
        }, 100);
    }
    
    // Add floating icons animation
    const floatingIcons = document.querySelectorAll('.floating-icon');
    floatingIcons.forEach((icon, index) => {
        icon.style.animationDelay = (index * 1.5) + 's';
        
        // Random position adjustment
        const randomX = Math.random() * 100;
        const randomY = Math.random() * 100;
        icon.style.left = randomX + '%';
        icon.style.top = randomY + '%';
    });
    
    // Add particle effect on hover
    const logoutIcon = document.querySelector('.logout-icon');
    if (logoutIcon) {
        logoutIcon.addEventListener('mouseenter', function() {
            createParticles(this);
        });
    }
    
    function createParticles(element) {
        for (let i = 0; i < 6; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.cssText = `
                position: absolute;
                width: 4px;
                height: 4px;
                background: #e74c3c;
                border-radius: 50%;
                pointer-events: none;
                animation: particleFloat 1s ease-out forwards;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
            `;
            
            const angle = (i * 60) * Math.PI / 180;
            const distance = 50;
            const x = Math.cos(angle) * distance;
            const y = Math.sin(angle) * distance;
            
            particle.style.setProperty('--x', x + 'px');
            particle.style.setProperty('--y', y + 'px');
            
            element.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 1000);
        }
    }
    
    // Add CSS for particles
    const style = document.createElement('style');
    style.textContent = `
        @keyframes particleFloat {
            to {
                transform: translate(calc(-50% + var(--x)), calc(-50% + var(--y)));
                opacity: 0;
            }
        }
        
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: rippleEffect 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes rippleEffect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
});

// Add smooth page transition
window.addEventListener('beforeunload', function() {
    document.body.style.opacity = '0';
    document.body.style.transform = 'scale(0.95)';
});