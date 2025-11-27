// Delete article functionality
function deleteArticle(articleId, articleTitle) {
    if(!confirm('Apakah Anda yakin ingin menghapus artikel "' + articleTitle + '"?\n\nTindakan ini tidak dapat dibatalkan.')) {
        return;
    }
    
    // Find and hide the article element immediately
    const articleElement = document.querySelector(`[data-artikel-id="${articleId}"]`);
    if(articleElement) {
        const postCard = articleElement.closest('.post-card, .post-item, tr');
        if(postCard) {
            postCard.style.opacity = '0.5';
            postCard.style.pointerEvents = 'none';
        }
    }
    
    // Determine correct path based on current location
    const currentPath = window.location.pathname;
    let deletePath;
    
    if(currentPath.includes('/pages/')) {
        // We're in pages directory (admin dashboard)
        deletePath = 'delete_artikel_simple.php?id=' + articleId;
    } else {
        // We're in root directory
        deletePath = 'pages/delete_artikel_simple.php?id=' + articleId;
    }
    
    window.location.href = deletePath;
}