<script setup>
import { LockClosedIcon } from '@heroicons/vue/24/outline';

defineProps({
    confirmado: Number,
    recepcionCompleta: Boolean,
});
defineEmits(['confirmar']);
</script>

<template>
    <span v-if="confirmado === 2" class="rounded bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
        Confirmado tienda
    </span>
    <div v-else class="min-w-36 space-y-1">
        <span v-if="confirmado === 1" class="block text-xs font-medium text-amber-800">Confirmado almacén</span>
        <span v-if="confirmado !== 1 && !recepcionCompleta" tabindex="0"
            title="Todavía existe mercancía pendiente. Recibe todas las unidades para confirmar en almacén."
            class="inline-block cursor-not-allowed rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-600">
            <button type="button" disabled class="pointer-events-none inline-flex items-center gap-1 rounded bg-gray-200 px-2 py-1 text-xs font-semibold text-gray-700">
                <LockClosedIcon class="h-3.5 w-3.5" aria-hidden="true" />
                Confirmar almacén
            </button>
        </span>
        <button v-else type="button" class="rounded bg-indigo-600 px-2 py-1 text-xs font-semibold text-white hover:bg-indigo-700"
            @click="$emit('confirmar')">{{ confirmado === 1 ? 'Confirmar tienda' : 'Confirmar almacén' }}</button>
    </div>
</template>
