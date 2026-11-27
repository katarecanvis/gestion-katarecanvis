<script setup>
import { estadosGarantias, tiendasGarantias } from './filtrosGarantias';

const tienda = defineModel('tienda', { type: String, required: true });
const estado = defineModel('estado', { type: String, required: true });
const busqueda = defineModel('busqueda', { type: String, required: true });
defineEmits(['limpiar']);
</script>

<template>
    <div class="mb-3 mt-2 grid grid-cols-1 gap-2 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,2fr)] md:gap-3">
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Tienda</span>
            <select v-model="tienda" class="w-full rounded border-gray-300 text-sm">
                <option value="">Todas las tiendas</option>
                <option v-for="opcion in tiendasGarantias" :key="opcion" :value="opcion">{{ opcion }}</option>
            </select>
        </label>
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Estado de garantía</span>
            <select v-model="estado" class="w-full rounded border-gray-300 text-sm">
                <option value="">Todos los estados</option>
                <option v-for="(etiqueta, clave) in estadosGarantias" :key="clave" :value="clave">{{ etiqueta }}</option>
            </select>
        </label>
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Buscar garantía</span>
            <input v-model="busqueda" type="search" placeholder="Buscar garantía…"
                class="w-full rounded border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">
        </label>
        <button v-if="tienda || estado || busqueda" type="button"
            class="justify-self-end text-xs font-medium text-gray-600 underline-offset-2 hover:text-gray-900 hover:underline md:col-start-3"
            @click="$emit('limpiar')">Limpiar filtros</button>
    </div>
</template>
