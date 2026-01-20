import './bootstrap';

// Image fallback for broken/missing assets (works for Blade `data-fallback`)
document.addEventListener('DOMContentLoaded', () => {
    const imgs = document.querySelectorAll('img[data-fallback]');
    for (const img of imgs) {
        img.addEventListener(
            'error',
            () => {
                const fallback = img.getAttribute('data-fallback');
                if (!fallback) return;
                if (img.getAttribute('src') === fallback) return;
                img.setAttribute('src', fallback);
            },
            { once: true },
        );
    }
});

// Simple 3D-ish floating particles for sections with data-particles
document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('[data-particles]');
    sections.forEach((section) => {
        const count = Number(section.getAttribute('data-particles')) || 24;
        const layer = section.querySelector('#particle-layer');
        if (!layer) return;

        for (let i = 0; i < count; i++) {
            const p = document.createElement('span');
            p.className = 'particle';

            const size = (Math.random() * 14 + 6).toFixed(2); // 6px - 20px
            const xStart = `${(Math.random() * 100).toFixed(2)}%`;
            const yStart = `${(Math.random() * 100).toFixed(2)}%`;
            const dx = `${(Math.random() * 40 - 20).toFixed(2)}%`; // -20% to 20%
            const dy = `${(Math.random() * 30 - 15).toFixed(2)}%`; // -15% to 15%
            const duration = (Math.random() * 14 + 10).toFixed(2); // 10s - 24s
            const delay = (Math.random() * 8).toFixed(2); // 0s - 8s

            p.style.width = `${size}px`;
            p.style.height = `${size}px`;
            p.style.setProperty('--x-start', xStart);
            p.style.setProperty('--y-start', yStart);
            p.style.setProperty('--dx', dx);
            p.style.setProperty('--dy', dy);
            p.style.setProperty('--s', (Math.random() * 0.5 + 0.7).toFixed(2));
            p.style.animationDuration = `${duration}s`;
            p.style.animationDelay = `${delay}s`;

            layer.appendChild(p);
        }
    });
});
