/**
 * v-tilt="{ max: 18, base: 'rotateY(-10deg)' }"
 *
 * Tilts the element in 3D towards the mouse. The parent element needs
 * `perspective` in CSS. Skipped on touch screens and for visitors who
 * asked their system for reduced motion.
 */
export default {
    mounted(el, binding) {
        const { max = 10, base = '' } = binding.value || {};
        const touch = !matchMedia('(pointer: fine)').matches;
        const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (touch || still) return;

        const host = el.parentElement;
        el._tiltMove = (e) => {
            const r = host.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            el.style.transform = `rotateY(${x * max}deg) rotateX(${-y * max}deg)`;
        };
        el._tiltLeave = () => (el.style.transform = base);
        host.addEventListener('pointermove', el._tiltMove);
        host.addEventListener('pointerleave', el._tiltLeave);
    },
    unmounted(el) {
        const host = el.parentElement;
        if (host && el._tiltMove) {
            host.removeEventListener('pointermove', el._tiltMove);
            host.removeEventListener('pointerleave', el._tiltLeave);
        }
    },
};
