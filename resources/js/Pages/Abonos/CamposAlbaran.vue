<script setup>
import { computed } from 'vue';
import AlbaranUpload from './AlbaranUpload.vue';

const props = defineProps({
    id: { type: String, required: true },
    tiendas: { type: Array, required: true },
    tienda: { type: String, required: true },
    tiendaObligatoria: Boolean,
    archivo: { type: File, default: null },
    albaran: { type: String, default: '' },
    albaranEsImagen: Boolean,
    errores: { type: Object, default: () => ({}) },
});

const emit = defineEmits(['update:tienda', 'update:archivo']);
const tiendaSeleccionada = computed({
    get: () => props.tienda,
    set: (tienda) => emit('update:tienda', tienda),
});
</script>

<template>
    <div class="mb-4">
        <label :for="`${id}-tienda`" class="block text-gray-700 text-sm font-bold mb-2">Tienda</label>
        <select :id="`${id}-tienda`" v-model="tiendaSeleccionada" :required="tiendaObligatoria"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
            <option value="" :disabled="tiendaObligatoria">
                {{ tiendaObligatoria ? 'Selecciona una tienda' : 'Sin asignar' }}
            </option>
            <option v-for="opcion in tiendas" :key="opcion" :value="opcion">{{ opcion }}</option>
        </select>
        <div v-if="errores.tienda" class="text-red-500 text-xs italic">{{ errores.tienda }}</div>
    </div>

    <AlbaranUpload :id="id" :model-value="archivo" :albaran="albaran"
        :albaran-es-imagen="albaranEsImagen" :errores="errores"
        @update:model-value="emit('update:archivo', $event)" />
</template>
