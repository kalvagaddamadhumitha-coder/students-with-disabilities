// Font size control
let currentFontSize = 16;

function increaseFontSize() {
    currentFontSize = Math.min(currentFontSize + 2, 24);
    document.body.style.fontSize = currentFontSize + 'px';
    localStorage.setItem('fontSize', currentFontSize);
    announceToScreenReader('Font size increased to ' + currentFontSize);
}

function decreaseFontSize() {
    currentFontSize = Math.max(currentFontSize - 2, 12);
    document.body.style.fontSize = currentFontSize + 'px';
    localStorage.setItem('fontSize', currentFontSize);
    announceToScreenReader('Font size decreased to ' + currentFontSize);
}

// High contrast mode
function toggleHighContrast() {
    document.body.classList.toggle('high-contrast');
    const isHighContrast = document.body.classList.contains('high-contrast');
    localStorage.setItem('highContrast', isHighContrast);
    announceToScreenReader(isHighContrast ? 'High contrast mode enabled' : 'High contrast mode disabled');
}

// Dyslexic font
function toggleDyslexicFont() {
    document.body.classList.toggle('dyslexic-font');
    const isDyslexic = document.body.classList.contains('dyslexic-font');
    localStorage.setItem('dyslexicFont', isDyslexic);
    announceToScreenReader(isDyslexic ? 'Dyslexic friendly font enabled' : 'Dyslexic friendly font disabled');
}

// Mobile menu toggle
function toggleMobileMenu() {
    const navMenu = document.getElementById('navMenu');
    const isExpanded = navMenu.classList.toggle('active');
    const menuBtn = document.querySelector('.mobile-menu-btn');
    menuBtn.setAttribute('aria-expanded', isExpanded);
}

// Accessibility menu
function openAccessibilityMenu() {
    const menu = document.getElementById('accessibilityModal');
    if (menu) {
        menu.style.display = 'block';
        announceToScreenReader('Accessibility menu opened');
    }
}

function closeAccessibilityMenu() {
    const menu = document.getElementById('accessibilityModal');
    if (menu) {
        menu.style.display = 'none';
        announceToScreenReader('Accessibility menu closed');
    }
}

// Screen reader announcements
function announceToScreenReader(message) {
    const announcement = document.createElement('div');
    announcement.setAttribute('aria-live', 'polite');
    announcement.setAttribute('role', 'status');
    announcement.className = 'sr-only';
    announcement.style.position = 'absolute';
    announcement.style.width = '1px';
    announcement.style.height = '1px';
    announcement.style.padding = '0';
    announcement.style.margin = '-1px';
    announcement.style.overflow = 'hidden';
    announcement.style.clip = 'rect(0,0,0,0)';
    announcement.style.border = '0';
    announcement.textContent = message;
    document.body.appendChild(announcement);
    
    setTimeout(() => {
        document.body.removeChild(announcement);
    }, 3000);
}

// Load saved preferences
function loadAccessibilityPreferences() {
    const savedFontSize = localStorage.getItem('fontSize');
    if (savedFontSize) {
        currentFontSize = parseInt(savedFontSize);
        document.body.style.fontSize = currentFontSize + 'px';
    }
    
    const savedContrast = localStorage.getItem('highContrast');
    if (savedContrast === 'true') {
        document.body.classList.add('high-contrast');
    }
    
    const savedDyslexic = localStorage.getItem('dyslexicFont');
    if (savedDyslexic === 'true') {
        document.body.classList.add('dyslexic-font');
    }
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Alt + A for accessibility menu
    if (e.altKey && e.key === 'a') {
        e.preventDefault();
        openAccessibilityMenu();
    }
    
    // Alt + + for increase font
    if (e.altKey && e.key === '+') {
        e.preventDefault();
        increaseFontSize();
    }
    
    // Alt + - for decrease font
    if (e.altKey && e.key === '-') {
        e.preventDefault();
        decreaseFontSize();
    }
    
    // Alt + C for high contrast
    if (e.altKey && e.key === 'c') {
        e.preventDefault();
        toggleHighContrast();
    }
    
    // Alt + D for dyslexic font
    if (e.altKey && e.key === 'd') {
        e.preventDefault();
        toggleDyslexicFont();
    }
    
    // Escape key to close modals
    if (e.key === 'Escape') {
        closeAccessibilityMenu();
        const resourceModal = document.getElementById('resourceModal');
        if (resourceModal) resourceModal.style.display = 'none';
    }
});

// Form validation
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('error');
                field.setAttribute('aria-invalid', 'true');
                const label = field.labels?.[0]?.textContent || 'This field';
                announceToScreenReader(`Please fill out ${label}`);
            } else {
                field.classList.remove('error');
                field.setAttribute('aria-invalid', 'false');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            announceToScreenReader('Please correct the errors in the form');
        }
    });
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAccessibilityPreferences();
    console.log('Accessibility features loaded successfully');
    
    // Add ARIA attributes for better screen reader support
    document.querySelectorAll('main').forEach(main => {
        main.setAttribute('role', 'main');
    });
    
    document.querySelectorAll('nav').forEach(nav => {
        nav.setAttribute('role', 'navigation');
    });
    
    // Add loading announcement
    announceToScreenReader('Page loaded. Accessibility features are available.');
});

// Voice search support
function startVoiceSearch() {
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new SpeechRecognition();
        
        recognition.lang = 'en-US';
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;
        
        recognition.start();
        announceToScreenReader('Voice search activated. Please speak your search query.');
        
        recognition.onresult = function(event) {
            const searchTerm = event.results[0][0].transcript;
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.value = searchTerm;
                searchInput.form?.submit();
                announceToScreenReader(`Searching for ${searchTerm}`);
            }
        };
        
        recognition.onerror = function() {
            announceToScreenReader('Voice recognition failed. Please try again or type your search.');
        };
    } else {
        announceToScreenReader('Voice search is not supported in your browser');
        alert('Voice search is not supported in your browser');
    }
}

// Resource filtering (for resources page)
function filterResources(type) {
    const resources = document.querySelectorAll('.resource-card');
    let visibleCount = 0;
    
    resources.forEach(resource => {
        if (type === 'all' || resource.dataset.type === type) {
            resource.style.display = 'flex';
            visibleCount++;
        } else {
            resource.style.display = 'none';
        }
    });
    
    announceToScreenReader(`Showing ${visibleCount} resources for ${type}`);
}

// Progress tracking for resources
function trackProgress(resourceId, progress) {
    if (typeof fetch !== 'undefined') {
        fetch('track_progress.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `resource_id=${resourceId}&progress=${progress}`
        });
    }
}

// Smooth scroll to top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
    announceToScreenReader('Scrolled to top of page');
}

// Add scroll to top button when needed
window.addEventListener('scroll', function() {
    const scrollBtn = document.getElementById('scrollToTop');
    if (window.scrollY > 300) {
        if (!scrollBtn) {
            const btn = document.createElement('button');
            btn.id = 'scrollToTop';
            btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
            btn.onclick = scrollToTop;
            btn.style.position = 'fixed';
            btn.style.bottom = '80px';
            btn.style.right = '20px';
            btn.style.zIndex = '999';
            btn.style.backgroundColor = 'var(--primary-color)';
            btn.style.color = 'white';
            btn.style.border = 'none';
            btn.style.borderRadius = '50%';
            btn.style.width = '50px';
            btn.style.height = '50px';
            btn.style.cursor = 'pointer';
            btn.style.boxShadow = '0 2px 10px rgba(0,0,0,0.2)';
            document.body.appendChild(btn);
        }
    } else if (scrollBtn) {
        scrollBtn.remove();
    }
});

// Export functions for global use
window.increaseFontSize = increaseFontSize;
window.decreaseFontSize = decreaseFontSize;
window.toggleHighContrast = toggleHighContrast;
window.toggleDyslexicFont = toggleDyslexicFont;
window.openAccessibilityMenu = openAccessibilityMenu;
window.closeAccessibilityMenu = closeAccessibilityMenu;
window.toggleMobileMenu = toggleMobileMenu;
window.startVoiceSearch = startVoiceSearch;
window.filterResources = filterResources;