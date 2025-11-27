// Admin Actions JavaScript - Fungsi untuk tombol approve, reject, delete

// Utility function untuk menampilkan loading state
function setButtonLoading(button, isLoading = true) {
    if (isLoading) {
        button.dataset.originalHtml = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
    } else {
        button.innerHTML = button.dataset.originalHtml || button.innerHTML;
        button.disabled = false;
    }
}

// Error handling function
function handleActionError(button, error) {
    setButtonLoading(button, false);
    console.error('Action error:', error);
    alert('Terjadi kesalahan. Silakan coba lagi.');
}

// Approve article function
function approveArticle(articleId) {
    if (!confirm('Setujui artikel ini untuk dipublikasi?')) return;
    
    const btn = event.target.closest('button');
    if (!btn) return;
    
    try {
        setButtonLoading(btn, true);
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = './approve_article.php';
        form.innerHTML = `<input type="hidden" name="article_id" value="${articleId}">`;
        document.body.appendChild(form);
        form.submit();
    } catch (error) {
        handleActionError(btn, error);
    }
}

// Reject article function
function rejectArticle(articleId, articleTitle) {
    const comment = prompt(`Berikan alasan penolakan untuk artikel "${articleTitle}":`);
    if (!comment || !comment.trim()) {
        alert('Alasan penolakan harus diisi!');
        return;
    }
    
    const btn = event.target.closest('button');
    if (!btn) return;
    
    try {
        setButtonLoading(btn, true);
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = './reject_article.php';
        form.innerHTML = `
            <input type="hidden" name="article_id" value="${articleId}">
            <input type="hidden" name="comment" value="${comment.trim()}">
        `;
        document.body.appendChild(form);
        form.submit();
    } catch (error) {
        handleActionError(btn, error);
    }
}

// Delete article function
function deleteArticle(articleId, articleTitle) {
    if (!confirm(`Yakin ingin menghapus artikel "${articleTitle}"?\n\nTindakan ini tidak dapat dibatalkan!`)) return;
    
    const btn = event.target.closest('button');
    if (!btn) return;
    
    try {
        setButtonLoading(btn, true);
        window.location.href = `./delete_artikel_simple.php?id=${articleId}`;
    } catch (error) {
        handleActionError(btn, error);
    }
}

// Delete category function
function deleteCategory(categoryId) {
    if (!confirm('Yakin ingin menghapus kategori ini?\n\nKategori yang memiliki artikel tidak dapat dihapus.')) return;
    
    const btn = event.target.closest('button');
    if (!btn) return;
    
    try {
        setButtonLoading(btn, true);
        window.location.href = `./delete_category.php?id=${categoryId}`;
    } catch (error) {
        handleActionError(btn, error);
    }
}

// Delete user function
function deleteUser(userId) {
    if (!confirm('Yakin ingin menghapus pengguna ini?\n\nSemua artikel dan data terkait akan ikut terhapus!')) return;
    
    const btn = event.target.closest('button');
    if (!btn) return;
    
    try {
        setButtonLoading(btn, true);
        window.location.href = `./delete_user.php?id=${userId}`;
    } catch (error) {
        handleActionError(btn, error);
    }
}

// Filter posts functionality
function filterPosts(status) {
    const rows = document.querySelectorAll('#postsTableBody tr');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    
    // Find and activate the clicked button
    buttons.forEach(btn => {
        if (btn.textContent.includes('Semua') && status === 'all') btn.classList.add('active');
        if (btn.textContent.includes('Menunggu') && status === 'draft') btn.classList.add('active');
        if (btn.textContent.includes('Dipublikasi') && status === 'published') btn.classList.add('active');
        if (btn.textContent.includes('Ditolak') && status === 'rejected') btn.classList.add('active');
    });
    
    // Filter rows
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Enhanced confirmation dialogs
function showConfirmDialog(title, message, onConfirm) {
    if (confirm(`${title}\n\n${message}`)) {
        onConfirm();
    }
}

// Bulk actions (future enhancement)
function selectAllPosts() {
    const checkboxes = document.querySelectorAll('.post-checkbox');
    const selectAll = document.getElementById('selectAllPosts');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function bulkDeletePosts() {
    const selectedPosts = document.querySelectorAll('.post-checkbox:checked');
    if (selectedPosts.length === 0) {
        alert('Pilih artikel yang ingin dihapus');
        return;
    }
    
    if (confirm(`Hapus ${selectedPosts.length} artikel yang dipilih?`)) {
        const ids = Array.from(selectedPosts).map(cb => cb.value);
        // Implementation for bulk delete
        console.log('Bulk delete:', ids);
    }
}

// Initialize admin actions
document.addEventListener('DOMContentLoaded', function() {
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+A for select all (in posts section)
        if (e.ctrlKey && e.key === 'a' && document.getElementById('posts').classList.contains('active')) {
            e.preventDefault();
            const selectAll = document.getElementById('selectAllPosts');
            if (selectAll) {
                selectAll.checked = !selectAll.checked;
                selectAllPosts();
            }
        }
    });
    
    // Add tooltips to buttons
    const buttons = document.querySelectorAll('.btn-approve, .btn-reject, .btn-delete');
    buttons.forEach(btn => {
        if (!btn.title) {
            if (btn.classList.contains('btn-approve')) btn.title = 'Setujui artikel';
            if (btn.classList.contains('btn-reject')) btn.title = 'Tolak artikel';
            if (btn.classList.contains('btn-delete')) btn.title = 'Hapus';
        }
    });
});