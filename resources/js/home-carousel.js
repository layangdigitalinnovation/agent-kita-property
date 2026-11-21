// Horizontal scroll-by-arrow-button for the "Proyek Baru" carousel on the homepage.
// Deliberately plain scrollBy() rather than a carousel library — one section,
// one behavior, doesn't justify a new dependency.
document.addEventListener('DOMContentLoaded', () => {
    const scroller = document.getElementById('proyek-baru-scroller');
    if (scroller) {
        document.querySelectorAll('.proyek-baru-nav').forEach((btn) => {
            btn.addEventListener('click', () => {
                const direction = Number(btn.dataset.scrollDir);
                const cardWidth = 270 + 20; // card width + gap-5 (20px)
                scroller.scrollBy({ left: direction * cardWidth * 2, behavior: 'smooth' });
            });
        });
    }

    initTestimonialSlider();
});

// Testimonial Carousel for Homepage (Next, Back, Dots, Dynamic)
function initTestimonialSlider() {
    const slides = document.querySelectorAll('.testimonial-slide');
    if (!slides.length) return;

    const prevBtn = document.getElementById('testi-prev-btn');
    const nextBtn = document.getElementById('testi-next-btn');
    const dots = document.querySelectorAll('.testi-dot');
    const counter = document.getElementById('testi-counter');
    const container = document.getElementById('testimonial-slider-container');
    const total = slides.length;
    let currentIndex = 0;
    let timer = null;

    function goToSlide(index) {
        if (index < 0) {
            index = total - 1;
        } else if (index >= total) {
            index = 0;
        }
        currentIndex = index;

        slides.forEach((slide, i) => {
            if (i === currentIndex) {
                slide.classList.remove('hidden');
                void slide.offsetWidth;
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0', 'hidden');
            }
        });

        dots.forEach((dot, i) => {
            if (i === currentIndex) {
                dot.classList.remove('bg-gray-300', 'w-2');
                dot.classList.add('bg-brand-red', 'w-6');
            } else {
                dot.classList.remove('bg-brand-red', 'w-6');
                dot.classList.add('bg-gray-300', 'w-2');
            }
        });

        if (counter) {
            counter.textContent = `${currentIndex + 1} / ${total}`;
        }
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            goToSlide(currentIndex - 1);
            resetTimer();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            goToSlide(currentIndex + 1);
            resetTimer();
        });
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            goToSlide(i);
            resetTimer();
        });
    });

    function startTimer() {
        if (total > 1) {
            timer = setInterval(() => {
                goToSlide(currentIndex + 1);
            }, 7000);
        }
    }

    function resetTimer() {
        if (timer) clearInterval(timer);
        startTimer();
    }

    if (container) {
        container.addEventListener('mouseenter', () => {
            if (timer) clearInterval(timer);
        });
        container.addEventListener('mouseleave', () => {
            resetTimer();
        });
    }

    startTimer();
}
