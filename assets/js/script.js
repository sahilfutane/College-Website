document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');
    const dropdownToggles = document.querySelectorAll('nav .dropdown > a');

    // 1) Mobile menu (hamburger) toggle
    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('show');
    });

    // 2) Mobile dropdown toggle (click to open/close)
    dropdownToggles.forEach(link => {
        link.addEventListener('click', e => {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                const parent = link.parentElement;

                // Close any other open dropdowns
                document.querySelectorAll('nav .dropdown.open').forEach(d => {
                    if (d !== parent) d.classList.remove('open');
                });

                parent.classList.toggle('open');
            }
        });
    });

    // 3) Highlight active menu item
    const navItems = document.querySelectorAll('#nav-links li a');
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';

    navItems.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });

    // 4) Reset mobile menus if resizing back to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            navLinks.classList.remove('show');
            document.querySelectorAll('nav .dropdown.open').forEach(d => d.classList.remove('open'));
        }
    });

    // Load homepage content dynamically
    loadHomepageContent();
    
    // Ensure all marquees start scrolling simultaneously on page load
    let marqueeIds = ["marquee-notices", "marquee-achievements", "marquee-events"];
    marqueeIds.forEach(id => {
        let marquee = document.getElementById(id);
        if (marquee) {
            marquee.start();
        }
    });

    // Make scrolling stop on hover and allow manual scrolling
    let scrollBoxes = document.querySelectorAll('.scroll-box');

    scrollBoxes.forEach(scrollBox => {
        scrollBox.addEventListener('mouseenter', () => {
            let marquee = scrollBox.querySelector('marquee');
            if (marquee) marquee.stop(); // Stop scrolling
            scrollBox.style.overflowY = "scroll"; // Enable manual scrolling
        });

        scrollBox.addEventListener('mouseleave', () => {
            let marquee = scrollBox.querySelector('marquee');
            if (marquee) marquee.start(); // Resume scrolling
            scrollBox.style.overflowY = "hidden"; // Disable manual scrolling
        });
    });
});

// Function to display the Previous Month's content and stop scrolling
function showPreviousMonth(type) {
    let marquee = document.getElementById(`marquee-${type}`);
    marquee.stop(); // Stops scrolling
    document.getElementById(`scrollContent-${type}`).style.display = "none"; // Hides marquee
    document.getElementById(`previousMonth-${type}`).style.display = "block"; // Shows Previous Month content
}

// Function to display Last Week's content and resume scrolling
function showLastWeek(type) {
    document.getElementById(`previousMonth-${type}`).style.display = "none"; // Hides Previous Month content
    document.getElementById(`scrollContent-${type}`).style.display = "block"; // Displays marquee again
    document.getElementById(`marquee-${type}`).start(); // Restarts scrolling
}

// Function to load homepage content from database
function loadHomepageContent() {
    fetch('get-homepage-content-simple.php')
        .then(response => response.json())
        .then(data => {
            // Load notices
            if (data.notices && data.notices.length > 0) {
                const noticesContent = document.getElementById('notices-content');
                if (noticesContent) {
                    let noticesHtml = '';
                    data.notices.forEach(notice => {
                        noticesHtml += `<p>${notice}</p>`;
                    });
                    // Duplicate content for continuous scrolling
                    noticesHtml += noticesHtml;
                    noticesContent.innerHTML = noticesHtml;
                }
            }
            
            // Load achievements
            if (data.achievements && data.achievements.length > 0) {
                const achievementsContent = document.getElementById('achievements-content');
                if (achievementsContent) {
                    let achievementsHtml = '';
                    data.achievements.forEach(achievement => {
                        achievementsHtml += `<p>${achievement}</p>`;
                    });
                    // Duplicate content for continuous scrolling
                    achievementsHtml += achievementsHtml;
                    achievementsContent.innerHTML = achievementsHtml;
                }
            }
            
            // Load events
            if (data.events && data.events.length > 0) {
                const eventsContent = document.getElementById('events-content');
                if (eventsContent) {
                    let eventsHtml = '';
                    data.events.forEach(event => {
                        eventsHtml += `<p>${event}</p>`;
                    });
                    // Duplicate content for continuous scrolling
                    eventsHtml += eventsHtml;
                    eventsContent.innerHTML = eventsHtml;
                }
            }
        })
        .catch(error => {
            console.error('Error loading homepage content:', error);
        });
}
