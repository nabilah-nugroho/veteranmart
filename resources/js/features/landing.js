function initWhyCarousel() {
    const root = document.querySelector('[data-why-carousel]');

    if (!root) return;

    let slides;

    try {
        slides = JSON.parse(root.dataset.slides || '[]');
    } catch {
        return;
    }

    if (!slides.length) return;

    let activeIndex = Math.min(1, slides.length - 1);
    const previousCard = root.querySelector('[data-carousel-previous]');
    const nextCard = root.querySelector('[data-carousel-next]');
    const activeImage = root.querySelector('[data-carousel-image]');
    const activeTitle = root.querySelector('[data-carousel-title]');
    const activeDescription = root.querySelector('[data-carousel-description]');
    const previousTitle = root.querySelector('[data-carousel-previous-title]');
    const previousDescription = root.querySelector('[data-carousel-previous-description]');
    const nextTitle = root.querySelector('[data-carousel-next-title]');
    const nextDescription = root.querySelector('[data-carousel-next-description]');
    const dots = root.querySelectorAll('[data-carousel-dot]');

    const render = (index) => {
        activeIndex = index;
        const previousIndex = (index - 1 + slides.length) % slides.length;
        const nextIndex = (index + 1) % slides.length;
        const current = slides[index];
        const previous = slides[previousIndex];
        const next = slides[nextIndex];

        if (activeImage) {
            activeImage.src = current.image;
            activeImage.alt = current.alt;
        }
        if (activeTitle) activeTitle.textContent = current.title;
        if (activeDescription) activeDescription.textContent = current.description;
        if (previousTitle) previousTitle.textContent = previous.title;
        if (previousDescription) previousDescription.textContent = previous.description;
        if (nextTitle) nextTitle.textContent = next.title;
        if (nextDescription) nextDescription.textContent = next.description;

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === index;
            dot.setAttribute('aria-selected', String(isActive));
            dot.classList.toggle('w-4', isActive);
            dot.classList.toggle('h-4', isActive);
            dot.classList.toggle('bg-[#127A3E]', isActive);
            dot.classList.toggle('w-2.5', !isActive);
            dot.classList.toggle('h-2.5', !isActive);
            dot.classList.toggle('bg-[#4B5563]', !isActive);
        });
    };

    previousCard?.addEventListener('click', () => {
        render((activeIndex - 1 + slides.length) % slides.length);
    });

    nextCard?.addEventListener('click', () => {
        render((activeIndex + 1) % slides.length);
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const index = Number(dot.dataset.carouselDot);
            if (!Number.isNaN(index)) render(index);
        });
    });
}

document.addEventListener('DOMContentLoaded', initWhyCarousel);

export { initWhyCarousel };
