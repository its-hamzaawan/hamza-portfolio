<script setup>
/**
 * Three groups:
 *  - client projects: big tilting cards with "Visit live site" and "Source code"
 *  - private (company) projects: name, text and tags only – no links
 *  - practice projects: small cards linking to GitHub
 */
defineProps({
    clientProjects: { type: Array, required: true },
    privateProjects: { type: Array, required: true },
    practiceProjects: { type: Array, required: true },
});
</script>

<template>
    <section id="projects">
        <div class="wrap">
            <span class="label">Projects</span>
            <h2>Selected work.</h2>
            <p class="lead">
                Two websites delivered to paying clients, the integration and automation work I do every day, and the practice projects that got me
                here.
            </p>

            <div class="feat">
                <div v-for="project in clientProjects" :key="project.title" class="pc">
                    <article v-tilt="{ max: 8 }" class="pin">
                        <div class="shot" :class="project.tone === 'green' ? 'k2' : 'k1'"><b>{{ project.title }}</b></div>
                        <div class="body">
                            <div class="top">
                                <h3>{{ project.title }}</h3>
                                <span class="badge">Live</span>
                            </div>
                            <p>{{ project.text }}</p>
                            <div class="tags"><span v-for="tag in project.tags" :key="tag">{{ tag }}</span></div>
                            <div class="links">
                                <a :href="project.live" target="_blank" rel="noopener">Visit live site ↗</a>
                                <a :href="project.code" target="_blank" rel="noopener">Source code</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <h3 class="sub">Professional work</h3>
            <p class="subp">Built at NBThub. The code is private, so there are no public links.</p>
            <div class="priv">
                <div v-for="project in privateProjects" :key="project.title" class="pv">
                    <div class="top">
                        <h3>{{ project.title }}</h3>
                        <span class="lock">Private</span>
                    </div>
                    <p>{{ project.text }}</p>
                    <div class="tags"><span v-for="tag in project.tags" :key="tag">{{ tag }}</span></div>
                </div>
            </div>

            <h3 class="sub">Practice projects</h3>
            <p class="subp">Open source on GitHub.</p>
            <div class="prac">
                <a v-for="project in practiceProjects" :key="project.title" class="pr" :href="project.repo" target="_blank" rel="noopener">
                    <b>{{ project.title }}</b>
                    <span>{{ project.text }}</span>
                    <em>View on GitHub →</em>
                </a>
            </div>
        </div>
    </section>
</template>
