<script setup>
/**
 * Contact form. Posts to Laravel (ContactController@store), which validates
 * with ContactRequest and saves the message in the contact_messages table.
 * Laravel's validation errors appear under each field; the success flash
 * appears above the button.
 */
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({ profile: { type: Object, required: true } });

const page = usePage();
const success = computed(() => page.props.flash?.success);

const form = useForm({ name: '', email: '', message: '', website: '' });

function send() {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

const copied = ref(false);
async function copyEmail() {
    try {
        await navigator.clipboard.writeText(props.profile.email);
        copied.value = true;
        setTimeout(() => (copied.value = false), 2200);
    } catch {
        /* clipboard blocked – the address is visible on the page anyway */
    }
}
</script>

<template>
    <section id="contact">
        <div class="glow g1"></div>
        <div class="wrap">
            <span class="label">Contact</span>
            <h2>Let's build something<br /><span>useful together.</span></h2>
            <p class="lead">Need a Laravel application, an API integration or a bot that clicks through a portal for you? Send me a message.</p>

            <form class="form" novalidate @submit.prevent="send">
                <div class="row">
                    <label>
                        Name
                        <input v-model="form.name" type="text" autocomplete="name" maxlength="100" :aria-invalid="!!form.errors.name" />
                        <span v-if="form.errors.name" class="err">{{ form.errors.name }}</span>
                    </label>
                    <label>
                        Email
                        <input v-model="form.email" type="email" autocomplete="email" maxlength="150" :aria-invalid="!!form.errors.email" />
                        <span v-if="form.errors.email" class="err">{{ form.errors.email }}</span>
                    </label>
                </div>
                <label>
                    Message
                    <textarea v-model="form.message" maxlength="2000" :aria-invalid="!!form.errors.message"></textarea>
                    <span v-if="form.errors.message" class="err">{{ form.errors.message }}</span>
                </label>
                <!-- Honeypot for bots: hidden from people and screen readers. -->
                <input v-model="form.website" class="hp" type="text" tabindex="-1" autocomplete="off" aria-hidden="true" />
                <p v-if="success && !form.isDirty" class="ok">{{ success }}</p>
                <span v-if="form.errors.website" class="err">{{ form.errors.website }}</span>
                <button class="btn pri" type="submit" :disabled="form.processing">{{ form.processing ? 'Sending…' : 'Send message' }}</button>
            </form>

            <p class="alt">
                Or email me directly: <a :href="`mailto:${profile.email}`">{{ profile.email }}</a>
                <button class="btn sec copy" type="button" style="margin-left: 8px; min-height: 36px" @click="copyEmail">
                    {{ copied ? 'Copied ✓' : 'Copy' }}
                </button>
            </p>

            <div class="socials">
                <a :href="profile.github" target="_blank" rel="noopener">GitHub</a>
                <a :href="profile.linkedin" target="_blank" rel="noopener">LinkedIn</a>
                <a :href="profile.leetcode" target="_blank" rel="noopener">LeetCode solutions</a>
            </div>

            <footer>
                <span>© {{ new Date().getFullYear() }} {{ profile.name }}</span>
                <span>Laravel &amp; PHP developer · {{ profile.location }}</span>
            </footer>
        </div>
    </section>
</template>
