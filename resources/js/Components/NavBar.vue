<script setup>
/** Fixed top bar; gets a blurred dark background once the page scrolls. */
import { onBeforeUnmount, onMounted, ref } from 'vue';

defineProps({ name: { type: String, required: true } });

const links = [
    ['#about', 'About'],
    ['#skills', 'Skills'],
    ['#work', 'Experience'],
    ['#projects', 'Projects'],
];

const solid = ref(false);
const onScroll = () => (solid.value = scrollY > 30);
onMounted(() => {
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});
onBeforeUnmount(() => removeEventListener('scroll', onScroll));
</script>

<template>
    <nav :class="{ solid }">
        <div class="wrap">
            <a class="logo" href="#top"><i>{{ name.charAt(0) }}</i>{{ name }}</a>
            <ul>
                <li v-for="[href, label] in links" :key="href"><a :href="href">{{ label }}</a></li>
                <li><a class="btn pri" href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>
</template>
