// AJAX Delete functionality
function deleteArticleAjax(articleId, articleTitle) {
    if(!confirm('Apakah Anda yakin ingin menghapus artikel "' + articleTitle + '"?\n\nTindakan ini tidak dapat dibatalkan.')) {
        return;
    }
    
    // Find article element
    const articleElement = document.querySelector(`[data-artikel-id="${articleId}"]`);
    let postCard = null;
    
    if(articleElement) {
        postCard = articleElement.closest('.post-card, .post-item, tr');
        if(postCard) {
            postCard.style.opacity = '0.5';
            postCard.style.pointerEvents = 'none';
        }
    }
    
    // Determine correct path
    const currentPath = window.location.pathname;
    const deletePath = currentPath.includes('/pages/') ? 'delete_artikel.php' : 'pages/delete_artikel.php';
    
    fetch(deletePath, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ artikel_id: articleId })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Remove article from DOM
            if(postCard) {
                postCard.style.transition = 'all 0.3s ease';
                postCard.style.transform = 'scale(0)';
                postCard.style.opacity = '0';
                setTimeout(() => {
                    postCard.remove();
                }, 300);
            }
            
            // Show success message
            alert('Artikel berhasil dihapus!');
            
            // Refresh page after short delay
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            // Restore article appearance
            if(postCard) {
                postCard.style.opacity = '1';
                postCard.style.pointerEvents = 'auto';
            }
            alert('Gagal menghapus artikel: ' + data.message);
        }
    })
    .catch(error => {
        // Restore article appearance
        if(postCard) {
            postCard.style.opacity = '1';
            postCard.style.pointerEvents = 'auto';
        }
        alert('Terjadi kesalahan saat menghapus artikel');
        console.error('Error:', error);
    });
}