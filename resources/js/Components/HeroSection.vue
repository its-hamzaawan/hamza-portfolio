<script setup>
/** First screen: 3D network behind, intro on the left, tilting photo card on the right. */
import ThreeScene from './ThreeScene.vue';

defineProps({
    profile: { type: Object, required: true },
    stats: { type: Array, required: true },
});
</script>

<template>
    <header id="top">
        <ThreeScene />
        <div class="grid"></div>
        <div class="glow g1"></div>
        <div class="glow g2"></div>

        <div class="wrap hero">
            <div>
                <span class="avail"><span class="dot"></span><b>Software developer at {{ profile.company }}</b> · open to projects</span>
                <h1>{{ profile.name }}.<br /><span>Laravel &amp; PHP</span> developer.</h1>
                <p class="role">
                    I build <b>web applications</b>, connect <b>third-party APIs</b> and write <b>automation bots</b> that take repetitive work off
                    people's plates.
                </p>
                <div class="cta">
                    <a class="btn pri" href="#projects">View projects</a>
                    <a class="btn sec" :href="profile.github">GitHub profile</a>
                </div>
                <div class="stats">
                    <div v-for="stat in stats" :key="stat.label">
                        <b v-if="stat.value !== undefined" v-count="{ to: stat.value, suffix: stat.suffix }">0</b>
                        <b v-else>{{ stat.text }}</b>
                        <span>{{ stat.label }}</span>
                    </div>
                </div>
            </div>

            <div class="card3d">
                <div v-tilt="{ max: 18, base: 'rotateY(-10deg) rotateX(5deg)' }" class="photo">
                    <div class="frame">
                        <div class="bar"><i></i><i></i><i></i></div>
                        <img :src="profile.photo" :alt="`Portrait of ${profile.name} at his laptop`" width="900" height="900" />
                    </div>
                    <div class="chip c1"><em>&lt;/&gt;</em>Laravel · PHP</div>
                    <div class="chip c2"><em>node</em>Puppeteer bots</div>
                    <div class="chip c3"><em>{ }</em>REST APIs</div>
                </div>
            </div>
        </div>
    </header>
</template>
