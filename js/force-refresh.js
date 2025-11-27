// Force refresh after delete
document.addEventListener('DOMContentLoaded', function() {
    // Check if we need to refresh
    const urlParams = new URLSearchParams(window.location.search);
    
    // If there's any parameter indicating a change, refresh
    if(urlParams.toString().length > 0) {
        // Clear URL parameters
        window.history.replaceState({}, document.title, window.location.pathname);
        
        // Force reload from server
        setTimeout(() => {
            window.location.reload(true);
        }, 500);
    }
});

// Override delete function to force refresh
function deleteArticle(articleId, articleTitle) {
    if(!confirm('Apakah Anda yakin ingin menghapus artikel "' + articleTitle + '"?\n\nTindakan ini tidak dapat dibatalkan.')) {
        return;
    }
    
    // Add timestamp to force refresh
    const timestamp = new Date().getTime();
    
    // Determine correct path
    const currentPath = window.location.pathname;
    let deletePath;
    
    if(currentPath.includes('/pages/')) {
        deletePath = 'delete_artikel_simple.php?id=' + articleId + '&t=' + timestamp;
    } else {
        deletePath = 'pages/delete_artikel_simple.php?id=' + articleId + '&t=' + timestamp;
    }
    
    window.location.href = deletePath;
}