<script setup>
/** The strip of technologies that scrolls sideways under the hero. The list is doubled so the loop has no gap. */
defineProps({ items: { type: Array, required: true } });
</script>

<template>
    <div class="logos" aria-hidden="true">
        <div>
            <span v-for="(item, i) in [...items, ...items]" :key="i">{{ item }}</span>
        </div>
    </div>
</template>
