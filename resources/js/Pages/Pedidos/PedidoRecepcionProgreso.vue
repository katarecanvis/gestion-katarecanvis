<script setup>
import { computed } from 'vue';
import { CubeIcon } from '@heroicons/vue/24/outline';

const props = defineProps({ recepcion: { type: Object, required: true } });
defineEmits(['abrir']);

const colores = {
    pendiente: 'bg-red-50 text-red-800 hover:bg-red-100',
    parcial: 'bg-amber-50 text-amber-900 hover:bg-amber-100',
    completa: 'bg-green-50 text-green-800 hover:bg-green-100',
    sin_registro: 'bg-gray-100 text-gray-700 hover:bg-gray-200',
};

const detalle = computed(() => {
    const { historico, completas, lineas, solicitadas, recibidas, pendientes } = props.recepcion;
    if (historico) return `Sin recepción registrada. ${lineas.length} referencias y ${solicitadas} unidades solicitadas.`;

    return `Referencias: ${completas} completas y ${lineas.length - completas} por completar. Unidades: ${recibidas} recibidas y ${pendientes} pendientes.`;
});
</script>

<template>
    <button type="button"
        class="inline-flex min-w-[4.5rem] flex-col gap-1 rounded-md px-2 py-1.5 text-xs font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
        :class="colores[recepcion.estado]" :title="detalle" :aria-label="`Abrir recepción. ${detalle}`"
        @click="$emit('abrir')">
        <span class="flex w-full items-center justify-center gap-1.5 tabular-nums">
            <CubeIcon class="h-4 w-4" aria-hidden="true" />
            {{ recepcion.historico ? '—' : recepcion.completas }}/{{ recepcion.lineas.length }}
        </span>
        <span class="h-0.5 w-full overflow-hidden rounded-full bg-black/10" aria-hidden="true">
            <span v-if="!recepcion.historico" class="block h-full rounded-full bg-current"
                :style="{ width: `${recepcion.estado === 'parcial' ? Math.max(1, recepcion.porcentajeUnidades) : recepcion.porcentajeUnidades}%` }"></span>
        </span>
    </button>
</template>
