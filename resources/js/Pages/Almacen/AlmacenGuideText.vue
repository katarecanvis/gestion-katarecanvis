<script setup>
import { computed } from 'vue';

const props = defineProps({
    text: { type: String, required: true },
    highlight: { type: Boolean, default: true },
});

const parts = computed(() => props.text.split(/(\[[^\]]+\]|\{[^}]+\})/g));
</script>

<template>
    <template v-for="(part, index) in parts" :key="index"><bdi v-if="part.startsWith('[')" dir="ltr" lang="es" :class="{ 'font-bold text-red-700': highlight }">{{ part.slice(1, -1) }}</bdi><strong v-else-if="part.startsWith('{')" class="text-red-700">{{ part.slice(1, -1) }}</strong><template v-else>{{ part }}</template></template>
</template>
