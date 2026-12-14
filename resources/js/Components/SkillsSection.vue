<script setup>
/** One card per skill group (Backend, Frontend, …) from config/portfolio.php. */
defineProps({ skills: { type: Array, required: true } });
</script>

<template>
    <section id="skills">
        <div class="wrap">
            <span class="label">Skills</span>
            <h2>The stack I work with.</h2>
            <p class="lead">Backend first, with enough frontend to ship a complete product and enough automation to remove the repetitive parts.</p>
            <div class="sk">
                <div v-for="group in skills" :key="group.title" class="grp">
                    <h3><i>{{ group.icon }}</i>{{ group.title }}</h3>
                    <div class="chips">
                        <span v-for="item in group.items" :key="item">{{ item }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
