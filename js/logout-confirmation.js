// Enhanced logout confirmation for dashboard pages
document.addEventListener('DOMContentLoaded', function() {
    // Find all logout buttons/links
    const logoutLinks = document.querySelectorAll('a[href*="logout.php"], .logout-btn');
    
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Create modern confirmation modal
            showLogoutModal(this.href || '../logout.php');
        });
    });
});

function showLogoutModal(logoutUrl) {
    // Create modal overlay
    const overlay = document.createElement('div');
    overlay.className = 'logout-modal-overlay';
    overlay.innerHTML = `
        <div class="logout-modal">
            <div class="logout-modal-header">
                <div class="logout-modal-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3>Konfirmasi Logout</h3>
            </div>
            <div class="logout-modal-body">
                <p>Apakah Anda yakin ingin keluar dari sistem?</p>
                <p class="logout-modal-subtitle">Sesi Anda akan dihapus dengan aman.</p>
            </div>
            <div class="logout-modal-actions">
                <button class="btn-cancel-modal" onclick="closeLogoutModal()">
                    <i class="fas fa-times"></i>
                    Batal
                </button>
                <button class="btn-confirm-modal" onclick="confirmLogout('${logoutUrl}')">
                    <i class="fas fa-sign-out-alt"></i>
                    Ya, Keluar
                </button>
            </div>
        </div>
    `;
    
    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .logout-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.3s ease-out;
        }
        
        .logout-modal {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.3s ease-out;
            text-align: center;
        }
        
        .logout-modal-header {
            margin-bottom: 20px;
        }
        
        .logout-modal-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            animation: pulse 2s infinite;
        }
        
        .logout-modal-icon i {
            font-size: 24px;
            color: white;
        }
        
        .logout-modal-header h3 {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }
        
        .logout-modal-body p {
            color: #555;
            font-size: 16px;
            margin-bottom: 10px;
            line-height: 1.5;
        }
        
        .logout-modal-subtitle {
            color: #7f8c8d;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .logout-modal-subtitle::before {
            content: '\\f3ed';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #27ae60;
        }
        
        .logout-modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }
        
        .btn-cancel-modal, .btn-confirm-modal {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 120px;
            justify-content: center;
        }
        
        .btn-cancel-modal {
            background: #95a5a6;
            color: white;
        }
        
        .btn-cancel-modal:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .btn-confirm-modal {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .btn-confirm-modal:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    `;
    
    document.head.appendChild(style);
    document.body.appendChild(overlay);
    
    // Close on overlay click
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            closeLogoutModal();
        }
    });
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLogoutModal();
        }
    });
}

function closeLogoutModal() {
    const overlay = document.querySelector('.logout-modal-overlay');
    if (overlay) {
        overlay.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => {
            overlay.remove();
        }, 300);
    }
    
    // Add fadeOut animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

function confirmLogout(logoutUrl) {
    const confirmBtn = document.querySelector('.btn-confirm-modal');
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Keluar...';
    confirmBtn.disabled = true;
    
    // Add loading animation
    setTimeout(() => {
        window.location.href = logoutUrl;
    }, 800);
}