<script setup>
/**
 * The 3D background of the hero: an "automation network" – nodes linked by
 * lines, with blue and green data packets travelling along the links.
 * It turns slowly, follows the mouse a little and pauses when off screen.
 */
import * as THREE from 'three';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const canvas = ref(null);
let cleanup = () => {};

onMounted(() => {
    const el = canvas.value;
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

    const renderer = new THREE.WebGLRenderer({ canvas: el, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(55, 1, 0.1, 100);
    camera.position.set(0, 0, 14);
    const group = new THREE.Group();
    group.position.x = 3;
    scene.add(group);

    // Nodes: mostly grey, a few blue / green accents, some drawn as wireframe.
    const count = innerWidth < 700 ? 24 : 40;
    const nodes = [];
    const nodeGeo = new THREE.IcosahedronGeometry(0.14, 0);
    for (let i = 0; i < count; i++) {
        const color = i % 6 === 0 ? 0x38bdf8 : i % 9 === 0 ? 0x22c55e : 0x9a9aa8;
        const mesh = new THREE.Mesh(
            nodeGeo,
            new THREE.MeshBasicMaterial({ color, wireframe: i % 3 === 0, transparent: true, opacity: color === 0x9a9aa8 ? 0.55 : 1 }),
        );
        mesh.position.set((Math.random() - 0.5) * 20, (Math.random() - 0.5) * 12, (Math.random() - 0.5) * 10);
        mesh.scale.setScalar(0.6 + Math.random() * 1.3);
        group.add(mesh);
        nodes.push(mesh);
    }

    // Links: each node connects to its two nearest neighbours.
    const edges = [];
    const points = [];
    nodes.forEach((a, i) => {
        nodes
            .map((b, j) => [j, a.position.distanceTo(b.position)])
            .filter(([j]) => j !== i)
            .sort((x, y) => x[1] - y[1])
            .slice(0, 2)
            .forEach(([j, d]) => {
                if (d < 7 && !edges.some((e) => e[0] === j && e[1] === i)) {
                    edges.push([i, j]);
                    points.push(...a.position.toArray(), ...nodes[j].position.toArray());
                }
            });
    });
    const lineGeo = new THREE.BufferGeometry();
    lineGeo.setAttribute('position', new THREE.Float32BufferAttribute(points, 3));
    group.add(new THREE.LineSegments(lineGeo, new THREE.LineBasicMaterial({ color: 0x5a5a6a, transparent: true, opacity: 0.35 })));

    // Packets: small spheres that travel along every second link.
    const packetGeo = new THREE.SphereGeometry(0.07, 8, 8);
    const packets = edges
        .filter((_, i) => i % 2 === 0)
        .map((edge, i) => {
            const mesh = new THREE.Mesh(packetGeo, new THREE.MeshBasicMaterial({ color: i % 3 ? 0x38bdf8 : 0x22c55e }));
            group.add(mesh);
            return { mesh, edge, t: Math.random(), speed: 0.15 + Math.random() * 0.3 };
        });

    const resize = () => {
        const w = el.clientWidth;
        const h = el.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    };
    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(el);
    resize();

    let mouseX = 0;
    let mouseY = 0;
    const onPointer = (e) => {
        mouseX = e.clientX / innerWidth - 0.5;
        mouseY = e.clientY / innerHeight - 0.5;
    };
    addEventListener('pointermove', onPointer, { passive: true });

    let last = performance.now();
    let visible = true;
    let running = false;
    let frameId = 0;

    const frame = (now) => {
        const dt = Math.min(0.05, (now - last) / 1000);
        last = now;
        group.rotation.y += dt * 0.05;
        group.rotation.x += (mouseY * 0.2 - group.rotation.x) * 0.04;
        camera.position.x += (mouseX * 2 - camera.position.x) * 0.04;
        camera.lookAt(0, 0, 0);
        nodes.forEach((n, i) => {
            n.rotation.x += dt * (0.3 + (i % 5) * 0.1);
            n.rotation.y += dt * 0.35;
        });
        packets.forEach((p) => {
            p.t = (p.t + dt * p.speed) % 1;
            p.mesh.position.lerpVectors(nodes[p.edge[0]].position, nodes[p.edge[1]].position, p.t);
        });
        renderer.render(scene, camera);
    };
    const loop = (now) => {
        if (!visible) {
            running = false;
            return;
        }
        frame(now);
        frameId = requestAnimationFrame(loop);
    };
    const start = () => {
        if (still || running) return;
        running = true;
        last = performance.now();
        frameId = requestAnimationFrame(loop);
    };

    // Stop drawing while the hero is scrolled away (saves battery).
    const visibility = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        if (visible) start();
    });
    visibility.observe(el);

    if (still) frame(performance.now());
    else start();

    cleanup = () => {
        cancelAnimationFrame(frameId);
        visibility.disconnect();
        resizeObserver.disconnect();
        removeEventListener('pointermove', onPointer);
        renderer.dispose();
    };
});

onBeforeUnmount(() => cleanup());
</script>

<template>
    <canvas id="scene" ref="canvas" aria-hidden="true"></canvas>
</template>
