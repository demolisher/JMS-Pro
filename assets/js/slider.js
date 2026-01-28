// ===========================
// TESTIMONIALS SLIDER
// ===========================

const testimonialsSlider = document.getElementById('testimonialsSlider');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
const testimonialCards = document.querySelectorAll('.testimonial-card');

let currentIndex = 0;

if (testimonialsSlider && testimonialCards.length > 0) {
    
    // Show testimonials based on screen size
    function updateSliderView() {
        const itemsToShow = window.innerWidth > 1000 ? 2 : 1;
        
        testimonialCards.forEach((card, index) => {
            if (index >= currentIndex && index < currentIndex + itemsToShow) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    // Initialize slider
    updateSliderView();
    
    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const itemsToShow = window.innerWidth > 1000 ? 2 : 1;
            if (currentIndex < testimonialCards.length - itemsToShow) {
                currentIndex++;
            } else {
                currentIndex = 0; // Loop back to start
            }
            updateSliderView();
        });
    }
    
    // Previous button
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            const itemsToShow = window.innerWidth > 1000 ? 2 : 1;
            if (currentIndex > 0) {
                currentIndex--;
            } else {
                currentIndex = Math.max(0, testimonialCards.length - itemsToShow); // Go to end
            }
            updateSliderView();
        });
    }
    
    // Auto-slide testimonials every 5 seconds
    let autoSlideInterval = setInterval(() => {
        if (nextBtn) {
            nextBtn.click();
        }
    }, 8000);
    
    // Pause auto-slide on hover
    testimonialsSlider.addEventListener('mouseenter', () => {
        clearInterval(autoSlideInterval);
    });
    
    testimonialsSlider.addEventListener('mouseleave', () => {
        autoSlideInterval = setInterval(() => {
            if (nextBtn) {
                nextBtn.click();
            }
        }, 8000);
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        currentIndex = 0;
        updateSliderView();
    });
}

// Keyboard navigation for testimonials
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft' && prevBtn) {
        prevBtn.click();
    } else if (e.key === 'ArrowRight' && nextBtn) {
        nextBtn.click();
    }
});
