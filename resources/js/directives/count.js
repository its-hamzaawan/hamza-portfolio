/**
 * v-count="{ to: 100, suffix: '+' }"
 *
 * Counts the number up from 0 the first time it scrolls into view.
 */
export default {
    mounted(el, binding) {
        const { to = 0, suffix = '' } = binding.value || {};
        const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        el.textContent = still ? to + suffix : '0';

        el._countObserver = new IntersectionObserver(
            ([entry]) => {
                if (!entry.isIntersecting) return;
                el._countObserver.disconnect();
                if (still) return;
                const start = performance.now();
                const step = (now) => {
                    const k = Math.min(1, (now - start) / 1400);
                    el.textContent = Math.round(to * (1 - (1 - k) ** 3)) + (k === 1 ? suffix : '');
                    if (k < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            },
            { threshold: 0.5 },
        );
        el._countObserver.observe(el);
    },
    unmounted(el) {
        el._countObserver?.disconnect();
    },
};
