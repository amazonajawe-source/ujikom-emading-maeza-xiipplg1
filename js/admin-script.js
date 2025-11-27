// Admin Dashboard JavaScript

// Navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.nav-item[data-section]');
    const sections = document.querySelectorAll('.content-section');
    const pageTitle = document.getElementById('page-title');

    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all nav items
            navItems.forEach(nav => nav.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Hide all sections
            sections.forEach(section => section.classList.remove('active'));
            
            // Show target section
            const targetSection = this.getAttribute('data-section');
            const section = document.getElementById(targetSection);
            if (section) {
                section.classList.add('active');
                
                // Update page title
                const sectionTitle = this.querySelector('span').textContent;
                if (pageTitle) {
                    pageTitle.textContent = sectionTitle;
                }
            }
        });
    });
});

// Toggle sidebar for mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('mobile-open');
}

// Post management functions
function editPost(id) {
    window.location.href = `edit_post.php?id=${id}`;
}

function deletePost(id) {
    if (confirm('Yakin ingin menghapus artikel ini?')) {
        fetch('delete_post.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus artikel');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

// Category management functions
function editCategory(id) {
    const newName = prompt('Masukkan nama kategori baru:');
    if (newName && newName.trim()) {
        fetch('edit_category.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id, name: newName.trim() })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengubah kategori');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

function deleteCategory(id) {
    if (confirm('Yakin ingin menghapus kategori ini?')) {
        fetch('delete_category.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus kategori');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

// User management functions
function editUser(id) {
    window.location.href = `edit_user.php?id=${id}`;
}

function deleteUser(id) {
    if (confirm('Yakin ingin menghapus pengguna ini?')) {
        fetch('delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menghapus pengguna');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}