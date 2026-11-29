document.addEventListener('DOMContentLoaded', () => {
    /* ================= Dark Mode Toggle ================= */
    const themeToggle = document.getElementById('global-theme-toggle');
    const body = document.body;

    if (localStorage.getItem('cafeTheme') === 'dark') {
        body.classList.add('dark-mode');
        if (themeToggle) themeToggle.textContent = '☀️ Light Mode';
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('cafeTheme', isDark ? 'dark' : 'light');
            themeToggle.textContent = isDark ? '☀️ Light Mode' : '🌙 Dark Mode';
        });
    }

    /* ================= Hero Image Slider ================= */
    const slider = document.getElementById('heroSlider');

    if (slider) {
        const slides   = slider.querySelectorAll('.slide');
        const dotsWrap = document.getElementById('sliderDots');
        let current = 0;
        let timer;

        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = 'dot' + (i === 0 ? ' active' : '');
            dot.addEventListener('click', () => { goTo(i); restartAuto(); });
            dotsWrap.appendChild(dot);
        });

        const dots = dotsWrap.querySelectorAll('.dot');

        function goTo(index) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('active');
            dots[current].classList.add('active');
        }

        const next = () => goTo(current + 1);
        const prev = () => goTo(current - 1);
        const restartAuto = () => { clearInterval(timer); timer = setInterval(next, 4000); };

        document.getElementById('nextSlide').addEventListener('click', () => { next(); restartAuto(); });
        document.getElementById('prevSlide').addEventListener('click', () => { prev(); restartAuto(); });

        slider.addEventListener('mouseenter', () => clearInterval(timer));
        slider.addEventListener('mouseleave', restartAuto);

        restartAuto();
    }
});
