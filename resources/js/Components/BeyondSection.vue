<script setup>
/** Hobbies: video editing, football, learning. */
defineProps({ hobbies: { type: Array, required: true } });
</script>

<template>
    <section id="beyond">
        <div class="wrap bey">
            <div>
                <span class="label">Beyond code</span>
                <h2>Off the keyboard.</h2>
            </div>
            <div class="bits">
                <div v-for="hobby in hobbies" :key="hobby.title" class="bit">
                    <i>{{ hobby.icon }}</i>
                    <b>{{ hobby.title }}</b>
                    <span>{{ hobby.text }}</span>
                </div>
            </div>
        </div>
    </section>
</template>
