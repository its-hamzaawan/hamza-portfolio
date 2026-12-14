<script setup>
/** Current job card plus what the work involves. */
defineProps({ experience: { type: Object, required: true } });
</script>

<template>
    <section id="work">
        <div class="wrap job">
            <div>
                <span class="label">Experience</span>
                <h2>Where I work now.</h2>
                <div class="co">
                    <i>{{ experience.company.charAt(0) }}</i>
                    <div><b>{{ experience.company }}</b><span>{{ experience.title }}</span></div>
                    <em>Current</em>
                </div>
            </div>
            <div class="tl">
                <div v-for="point in experience.points" :key="point.title" class="st">
                    <i>{{ point.icon }}</i>
                    <div><b>{{ point.title }}</b><span>{{ point.text }}</span></div>
                </div>
            </div>
        </div>
    </section>
</template>
