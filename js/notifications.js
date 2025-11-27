// Notification system
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is logged in
    const userMenu = document.querySelector('.user-menu');
    if (userMenu) {
        loadNotifications();
        // Check for new notifications every 30 seconds
        setInterval(loadNotifications, 30000);
    }
});

function loadNotifications() {
    const currentPath = window.location.pathname;
    const notificationPath = currentPath.includes('/pages/') ? 'get_notifications.php' : 'pages/get_notifications.php';
    
    fetch(notificationPath)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateNotificationBell(data.unread_count);
            updateNotificationList(data.notifications);
        }
    })
    .catch(error => {
        console.log('Could not load notifications:', error);
    });
}

function updateNotificationBell(count) {
    const notificationCount = document.getElementById('notificationCount');
    if (notificationCount) {
        if (count > 0) {
            notificationCount.textContent = count;
            notificationCount.style.display = 'block';
        } else {
            notificationCount.style.display = 'none';
        }
    }
}

function updateNotificationList(notifications) {
    const notificationList = document.getElementById('notificationList');
    if (!notificationList) return;
    
    if (notifications.length === 0) {
        notificationList.innerHTML = '<div class="no-notifications">Tidak ada notifikasi</div>';
        return;
    }
    
    let html = '';
    notifications.forEach(notification => {
        const date = new Date(notification.created_at).toLocaleDateString('id-ID');
        html += `
            <div class="notification-item ${notification.is_read ? 'read' : 'unread'}" 
                 onclick="markAsRead(${notification.id_notification})">
                <div class="notification-message">${notification.message}</div>
                <div class="notification-date">${date}</div>
            </div>
        `;
    });
    
    notificationList.innerHTML = html;
}

function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    if (dropdown) {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }
}

function markAsRead(notificationId) {
    const currentPath = window.location.pathname;
    const markReadPath = currentPath.includes('/pages/') ? 'mark_notification_read.php' : 'pages/mark_notification_read.php';
    
    fetch(markReadPath, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ notification_id: notificationId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications(); // Reload notifications
        }
    })
    .catch(error => {
        console.log('Could not mark notification as read:', error);
    });
}

function markAllAsRead() {
    // Mark all notifications as read
    const notifications = document.querySelectorAll('.notification-item.unread');
    notifications.forEach(item => {
        const onclick = item.getAttribute('onclick');
        if (onclick) {
            const notificationId = onclick.match(/\d+/)[0];
            markAsRead(parseInt(notificationId));
        }
    });
}

// Close notification dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('notificationDropdown');
    const bell = document.querySelector('.notification-bell');
    
    if (dropdown && bell && !dropdown.contains(event.target) && !bell.contains(event.target)) {
        dropdown.style.display = 'none';
    }
});