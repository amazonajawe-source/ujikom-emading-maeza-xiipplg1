// Like functionality
document.addEventListener('DOMContentLoaded', function() {
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const artikelId = this.getAttribute('data-artikel-id');
            const likeCountSpan = this.querySelector('.like-count');
            const heartIcon = this.querySelector('i');
            
            // Add loading state
            this.style.opacity = '0.6';
            this.style.pointerEvents = 'none';
            
            // Determine the correct path for like_handler.php
            const currentPath = window.location.pathname;
            const handlerPath = currentPath.includes('/pages/') ? 'like_handler.php' : 'pages/like_handler.php';
            
            fetch(handlerPath, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ artikel_id: artikelId })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if(data.success) {
                    likeCountSpan.textContent = data.total_likes;
                    
                    // Update localStorage for anonymous users
                    if(data.is_anonymous) {
                        let localLikes = JSON.parse(localStorage.getItem('article_likes') || '[]');
                        if(data.liked) {
                            if(!localLikes.includes(artikelId)) {
                                localLikes.push(artikelId);
                            }
                        } else {
                            localLikes = localLikes.filter(id => id !== artikelId);
                        }
                        localStorage.setItem('article_likes', JSON.stringify(localLikes));
                    }
                    
                    if(data.liked) {
                        heartIcon.style.color = '#e74c3c';
                        this.classList.add('liked');
                        // Add animation
                        heartIcon.style.transform = 'scale(1.2)';
                        setTimeout(() => {
                            heartIcon.style.transform = 'scale(1)';
                        }, 200);
                    } else {
                        heartIcon.style.color = '#7f8c8d';
                        this.classList.remove('liked');
                    }
                } else {
                    console.error('Server error:', data.message);
                    alert('Terjadi kesalahan: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi. Silakan coba lagi.');
            })
            .finally(() => {
                // Remove loading state
                this.style.opacity = '1';
                this.style.pointerEvents = 'auto';
            });
        });
    });
    
    // Initialize like button states
    initializeLikeStates();
});

// Function to initialize like button states
function initializeLikeStates() {
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(button => {
        const artikelId = button.getAttribute('data-artikel-id');
        
        // Check localStorage for anonymous likes
        const localLikes = JSON.parse(localStorage.getItem('article_likes') || '[]');
        if (localLikes.includes(artikelId)) {
            const heartIcon = button.querySelector('i');
            heartIcon.style.color = '#e74c3c';
            button.classList.add('liked');
        }
        
        // Determine the correct path for check_like_status.php
        const currentPath = window.location.pathname;
        const statusPath = currentPath.includes('/pages/') ? 'check_like_status.php' : 'pages/check_like_status.php';
        
        // Also check server-side status
        fetch(statusPath, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ artikel_id: artikelId })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if(data.success && data.liked) {
                const heartIcon = button.querySelector('i');
                heartIcon.style.color = '#e74c3c';
                button.classList.add('liked');
            }
        })
        .catch(error => {
            console.log('Could not check like status:', error);
        });
    });
}