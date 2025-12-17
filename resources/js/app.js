import './bootstrap';
/**
 * Adds a 'navbar-scrolled' class to the navbar when the page is scrolled.
 */
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.navbar-transparent');

    if (navbar) {
        // Function to handle scroll event
        const handleScroll = () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
                navbar.classList.remove('navbar-transparent');
            } else {
                navbar.classList.remove('navbar-scrolled');
                navbar.classList.add('navbar-transparent');
            }
        };
        
        // Listen for scroll events
        window.addEventListener('scroll', handleScroll);
        
        // Run on page load as well
        handleScroll();
    }
});

/**
 * Simple Portfolio Filter
 */
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.portfolio-filter .filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-grid .portfolio-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Set active class on button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                // Show/hide logic
                if (filterValue === 'all' || filterValue === itemCategory) {
                    item.style.display = ''; // Show item
                } else {
                    item.style.display = 'none'; // Hide item
                }
            });
        });
    });
});

    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('showMoreBtn');
        const extra = document.getElementById('extraServices');
        if(btn && extra){
            btn.addEventListener('click', function() {
                extra.style.display = 'block';
                // Optional: Fade in effect could be added here
                extra.classList.add('animate__animated', 'animate__fadeIn');
                btn.style.display = 'none'; // Hide button after clicking
            });
        }
    });