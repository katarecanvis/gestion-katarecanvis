<script setup>
import { computed } from 'vue';
import SelectorTiendaPedido from './SelectorTiendaPedido.vue';
import { estadosRecepcion } from './recepcion';

const props = defineProps({ tienda: String, estado: String, busqueda: String, vistaPendientes: Boolean });
defineEmits(['update:tienda', 'update:estado', 'update:busqueda']);

const opcionesEstado = computed(() => props.vistaPendientes
    ? ['pendiente', 'parcial', 'completa']
    : Object.keys(estadosRecepcion));
</script>

<template>
    <div class="mb-3 mt-2 grid grid-cols-1 gap-2 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,2fr)] md:gap-3">
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Tienda</span>
            <SelectorTiendaPedido :model-value="tienda" filtro @update:model-value="$emit('update:tienda', $event)" />
        </label>
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Estado de recepción</span>
            <select :value="estado" class="w-full rounded border-gray-300 text-sm"
                @change="$emit('update:estado', $event.target.value)">
                <option value="">Todos los estados</option>
                <option v-for="clave in opcionesEstado" :key="clave" :value="clave">{{ estadosRecepcion[clave].texto }}</option>
            </select>
        </label>
        <label class="space-y-1 text-sm font-medium text-gray-700">
            <span>Buscar pedido</span>
            <input type="search" :value="busqueda" placeholder="Buscar pedido…"
                class="w-full rounded border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                @input="$emit('update:busqueda', $event.target.value)">
        </label>
    </div>
</template>
