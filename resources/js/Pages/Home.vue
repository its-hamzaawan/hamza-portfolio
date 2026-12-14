<script setup>
/**
 * The portfolio page. Laravel's PortfolioController sends the content of
 * config/portfolio.php as these props; each section is its own component.
 */
import { Head } from '@inertiajs/vue3';
import AboutSection from '../Components/AboutSection.vue';
import BeyondSection from '../Components/BeyondSection.vue';
import ContactSection from '../Components/ContactSection.vue';
import ExperienceSection from '../Components/ExperienceSection.vue';
import HeroSection from '../Components/HeroSection.vue';
import NavBar from '../Components/NavBar.vue';
import ProjectsSection from '../Components/ProjectsSection.vue';
import SkillsSection from '../Components/SkillsSection.vue';
import StackMarquee from '../Components/StackMarquee.vue';

defineProps({
    profile: Object,
    stats: Array,
    principles: Array,
    skills: Array,
    experience: Object,
    client_projects: Array,
    private_projects: Array,
    practice_projects: Array,
    hobbies: Array,
    stack_marquee: Array,
});
</script>

<template>
    <Head title="Laravel & PHP Developer" />
    <NavBar :name="profile.name" />
    <HeroSection :profile="profile" :stats="stats" />
    <StackMarquee :items="stack_marquee" />
    <AboutSection :profile="profile" :principles="principles" />
    <SkillsSection :skills="skills" />
    <ExperienceSection :experience="experience" />
    <ProjectsSection :client-projects="client_projects" :private-projects="private_projects" :practice-projects="practice_projects" />
    <BeyondSection :hobbies="hobbies" />
    <ContactSection :profile="profile" />
</template>
