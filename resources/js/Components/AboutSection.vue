<script setup>
/** Intro text, four quick facts and the "How I write code" panel. */
defineProps({
    profile: { type: Object, required: true },
    principles: { type: Array, required: true },
});
</script>

<template>
    <section id="about">
        <div class="wrap about">
            <div>
                <span class="label">About me</span>
                <h2>Reliable software for real problems.</h2>
                <p style="margin-top: 24px">
                    I'm <b>{{ profile.name }}</b>, a full stack developer from <b>{{ profile.location }}</b>. I focus on web applications, APIs and
                    automation, mostly with <b>Laravel, PHP and Vue</b>.
                </p>
                <p>
                    At <b>{{ profile.company }}</b> I integrate third-party services, automate repetitive workflows and fix the issues real users run
                    into. I'm currently going deeper into browser automation, Node.js and AI-assisted development.
                </p>
                <div class="facts">
                    <div class="fact"><b>{{ profile.company }}</b><span>Software developer, current</span></div>
                    <div class="fact"><b>100+ problems</b><span>Solved on LeetCode</span></div>
                    <div class="fact"><b>Pakistan</b><span>Shahpur Sadar · works remotely</span></div>
                    <div class="fact"><b>Learning</b><span>System design and AI tooling</span></div>
                </div>
            </div>

            <div class="panel">
                <h3>How I write code</h3>
                <ul>
                    <li v-for="(item, i) in principles" :key="item"><i>{{ String(i + 1).padStart(2, '0') }}</i>{{ item }}</li>
                </ul>
                <blockquote>“{{ profile.motto }}”</blockquote>
            </div>
        </div>
    </section>
</template>
