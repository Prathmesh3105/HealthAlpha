// Initialize app
document.addEventListener('DOMContentLoaded', () => {
    console.log('HealthAlpha Music App Initialized');
    
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
    
    // Prevent pull-to-refresh on mobile
    document.body.style.overscrollBehavior = 'none';
    
    // Add touch feedback to all interactive elements
    addTouchFeedback();
    
    // Initialize search if on page
    initializeSearch();
});

// Add touch feedback to buttons and links
function addTouchFeedback() {
    const interactiveElements = document.querySelectorAll('button, a, .category-card, .song-item, .recent-item');
    
    interactiveElements.forEach(el => {
        el.addEventListener('touchstart', function() {
            this.style.opacity = '0.7';
        });
        
        el.addEventListener('touchend', function() {
            setTimeout(() => {
                this.style.opacity = '1';
            }, 150);
        });
        
        el.addEventListener('touchcancel', function() {
            this.style.opacity = '1';
        });
    });
}

// Search functionality
function initializeSearch() {
    const searchBtn = document.querySelector('.search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            const searchTerm = prompt('Search for music, categories, or artists:');
            if (searchTerm) {
                alert(`Searching for: ${searchTerm}`);
                // Implement actual search functionality here
            }
        });
    }
}

// Category selection handler
function selectCategory(categoryName) {
    console.log(`Selected category: ${categoryName}`);
    window.location.href = `pages/songs.html?category=${categoryName}`;
}

// Song selection handler
function playSong(songTitle, category) {
    console.log(`Playing: ${songTitle} from ${category}`);
    window.location.href = `pages/player.html?song=${encodeURIComponent(songTitle)}&category=${category}`;
}

// Format time in MM:SS
function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}

// Show toast notification
function showToast(message, duration = 3000) {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        bottom: 80px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 12px 24px;
        border-radius: 24px;
        font-size: 14px;
        z-index: 1000;
        animation: slideUp 0.3s ease;
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideDown 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            transform: translateX(-50%) translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes slideDown {
        from {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
        to {
            transform: translateX(-50%) translateY(20px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Handle offline status
window.addEventListener('offline', () => {
    showToast('You are offline. Some features may not be available.');
});

window.addEventListener('online', () => {
    showToast('You are back online!');
});

// Prevent zooming on double tap (iOS)
let lastTouchEnd = 0;
document.addEventListener('touchend', (e) => {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        e.preventDefault();
    }
    lastTouchEnd = now;
}, { passive: false });

// Export functions for use in other pages
window.musicApp = {
    selectCategory,
    playSong,
    formatTime,
    showToast
};


