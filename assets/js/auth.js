// Authentication Helper Functions

function checkAuth() {
    const currentPage = window.location.pathname.split('/').pop();
    const publicPages = ['index.html', ''];
    
    if (!publicPages.includes(currentPage)) {
        api.get(API_CONFIG.ENDPOINTS.CHECK_SESSION)
            .then(response => {
                if (!response || !response.authenticated) {
                    window.location.href = 'index.html';
                } else {
                    // Update user info in UI
                    updateUserInfo(response.data);
                }
            })
            .catch(() => {
                window.location.href = 'index.html';
            });
    }
}

function updateUserInfo(userData) {
    const userNameElements = document.querySelectorAll('#userName');
    const userRoleElements = document.querySelectorAll('#userRole');
    
    userNameElements.forEach(el => {
        if (el) el.textContent = userData.full_name;
    });
    
    userRoleElements.forEach(el => {
        if (el) el.textContent = userData.role.charAt(0).toUpperCase() + userData.role.slice(1);
    });
    
    // Update profile image
    const profileImages = document.querySelectorAll('.user-profile img');
    profileImages.forEach(img => {
        img.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(userData.full_name)}&background=4f46e5&color=fff`;
    });
}

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        api.get(API_CONFIG.ENDPOINTS.LOGOUT)
            .then(() => {
                window.location.href = 'index.html';
            });
    }
}

// Initialize logout buttons
document.addEventListener('DOMContentLoaded', () => {
    const logoutBtns = document.querySelectorAll('#logoutBtn');
    logoutBtns.forEach(btn => {
        btn.addEventListener('click', logout);
    });
    
    // Check authentication on protected pages
    checkAuth();
    
    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }
});
