<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    modelValue: String,
    obligatorio: Boolean,
    filtro: Boolean,
});
const emit = defineEmits(['update:modelValue']);
const page = usePage();
const tienda = computed({
    get: () => props.modelValue,
    set: (valor) => emit('update:modelValue', valor),
});
</script>

<template>
    <select v-model="tienda" :required="obligatorio" aria-label="Tienda"
        class="w-full rounded border-gray-300 text-sm">
        <option value="" :disabled="obligatorio">
            {{ filtro ? 'Todas las tiendas' : obligatorio ? 'Selecciona una tienda' : 'Sin asignar' }}
        </option>
        <option v-if="filtro" value="Sin asignar">Sin asignar</option>
        <option v-for="opcion in page.props.tiendas" :key="opcion" :value="opcion">{{ opcion }}</option>
    </select>
</template>
