// Force Light Mode for the entire application
document.addEventListener('DOMContentLoaded', function() {
    // Set appearance to light mode
    localStorage.setItem('flux_appearance', 'light');

    // Remove dark class if it exists
    document.documentElement.classList.remove('dark');

    // Override any attempts to change appearance
    const originalSetItem = localStorage.setItem;
    localStorage.setItem = function(key, value) {
        if (key === 'flux_appearance') {
            value = 'light'; // Force light mode
        }
        originalSetItem.apply(this, arguments);
    };
});

// Observe and prevent dark mode class from being added
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
            }
        }
    });
});

observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
});
