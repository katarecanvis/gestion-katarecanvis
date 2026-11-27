<script setup>
import { computed, ref, watch } from 'vue';
import {
    ArrowUpTrayIcon,
    CameraIcon,
    DocumentIcon,
    ExclamationCircleIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    id: { type: String, required: true },
    modelValue: { type: File, default: null },
    albaran: { type: String, default: '' },
    albaranEsImagen: Boolean,
    errores: { type: Object, default: () => ({}) },
});

const emit = defineEmits(['update:modelValue']);
const camara = ref(null);
const selector = ref(null);
const entradasArrastre = ref(0);
const vistaPrevia = ref('');
const errorLocal = ref('');
const erroresDescartados = ref(null);
const error = computed(() => errorLocal.value ||
    (erroresDescartados.value !== props.errores ? props.errores.foto_albaran : ''));

const maxBytes = 10 * 1024 * 1024;
const formatos = {
    jpg: 'image/jpeg',
    jpeg: 'image/jpeg',
    png: 'image/png',
    webp: 'image/webp',
    pdf: 'application/pdf',
};
const formatosAceptados = Object.keys(formatos).map(extension => `.${extension}`).join(',');
const numero = new Intl.NumberFormat('es-ES', { maximumFractionDigits: 1 });
const tamano = computed(() => {
    const bytes = props.modelValue?.size ?? 0;
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${numero.format(bytes / 1024)} KB`;
    return `${numero.format(bytes / (1024 * 1024))} MB`;
});

watch(() => props.modelValue, (archivo, _, onCleanup) => {
    vistaPrevia.value = '';
    if (archivo && /\.(jpe?g|png|webp)$/i.test(archivo.name)) {
        const url = URL.createObjectURL(archivo);
        vistaPrevia.value = url;
        onCleanup(() => URL.revokeObjectURL(url));
    }
}, { immediate: true });

function limpiarError() {
    errorLocal.value = '';
    erroresDescartados.value = props.errores;
}

function seleccionarArchivos(archivos) {
    if (!archivos?.length) return;

    limpiarError();
    if (archivos.length > 1) {
        errorLocal.value = 'Selecciona un solo archivo.';
        return;
    }

    const archivo = archivos[0];
    const extension = archivo.name.match(/\.([^.]+)$/)?.[1].toLowerCase();
    const tipo = Object.hasOwn(formatos, extension) ? formatos[extension] : null;
    if (!tipo || (archivo.type && archivo.type !== 'application/octet-stream' && archivo.type !== tipo)) {
        errorLocal.value = 'Formato no admitido. Usa JPG, JPEG, PNG, WEBP o PDF.';
        return;
    }

    if (archivo.size > maxBytes) {
        errorLocal.value = 'El archivo supera el límite de 10 MB.';
        return;
    }

    emit('update:modelValue', archivo);
}

function seleccionarDesdeInput(event) {
    seleccionarArchivos(event.target.files);
    event.target.value = '';
}

function entrarArrastre(event) {
    if (event.dataTransfer.types.includes('Files')) entradasArrastre.value++;
}

function salirArrastre() {
    entradasArrastre.value = Math.max(0, entradasArrastre.value - 1);
}

function soltarArchivo(event) {
    entradasArrastre.value = 0;
    seleccionarArchivos(event.dataTransfer.files);
}

function quitarArchivo() {
    limpiarError();
    emit('update:modelValue', null);
}
</script>

<template>
    <fieldset class="min-w-0 mb-4 md:col-span-2"
        :aria-describedby="error ? `${id}-albaran-ayuda ${id}-albaran-error` : `${id}-albaran-ayuda`">
        <legend class="mb-2 text-sm font-bold text-gray-700">Foto del albarán</legend>
        <div class="rounded-xl border border-dashed px-3 py-3 text-center transition-colors duration-200 motion-reduce:transition-none sm:px-4"
            :class="error ? 'border-red-400 bg-red-50' : entradasArrastre
                ? 'border-indigo-500 bg-indigo-50'
                : 'border-gray-300 bg-gray-50 hover:border-indigo-400 hover:bg-indigo-50/40'"
            @dragenter.prevent="entrarArrastre" @dragover.prevent @dragleave="salirArrastre"
            @drop.prevent.stop="soltarArchivo">
            <ArrowUpTrayIcon class="mx-auto h-6 w-6 text-indigo-600" aria-hidden="true" />
            <p class="mt-1 text-sm font-semibold text-gray-900">Adjunta el albarán</p>
            <p class="mt-0.5 text-sm text-gray-600">Arrastra y suelta el archivo aquí</p>

            <input ref="camara" type="file" accept="image/*" capture="environment" hidden
                @change="seleccionarDesdeInput">
            <input ref="selector" type="file" :accept="formatosAceptados" hidden @change="seleccionarDesdeInput">

            <div class="mt-2 flex flex-wrap justify-center gap-2">
                <button type="button"
                    class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 transition-colors hover:border-indigo-300 hover:text-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 motion-reduce:transition-none"
                    @click="camara.click()">
                    <CameraIcon class="h-4 w-4" aria-hidden="true" />
                    Hacer foto
                </button>
                <button type="button"
                    class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-indigo-600 px-3 text-sm font-medium text-white transition-colors hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 motion-reduce:transition-none"
                    @click="selector.click()">
                    <ArrowUpTrayIcon class="h-4 w-4" aria-hidden="true" />
                    Subir archivo
                </button>
            </div>
            <p :id="`${id}-albaran-ayuda`" class="mt-2 text-xs text-gray-600">
                Opcional · JPG, JPEG, PNG, WEBP o PDF · Hasta 10 MB
            </p>
        </div>

        <p v-if="error" :id="`${id}-albaran-error`" role="alert"
            class="mt-2 flex items-start gap-1.5 text-sm text-red-700">
            <ExclamationCircleIcon class="h-5 w-5 shrink-0" aria-hidden="true" />
            {{ error }}
        </p>

        <div v-if="modelValue" class="mt-2 flex items-center gap-3 rounded-lg border border-gray-200 bg-white px-2 py-1.5">
            <img v-if="vistaPrevia" :src="vistaPrevia" alt="Vista previa del albarán seleccionado"
                class="h-10 w-10 shrink-0 rounded-md bg-gray-100 object-contain">
            <span v-else class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-indigo-50 text-indigo-700">
                <DocumentIcon class="h-5 w-5" role="img" aria-label="Documento PDF" />
            </span>
            <div class="min-w-0 flex-1" aria-live="polite">
                <p class="break-all text-sm font-medium text-gray-900">{{ modelValue.name }}</p>
                <p class="text-xs text-gray-600">{{ tamano }}</p>
            </div>
            <button type="button" aria-label="Quitar archivo seleccionado" title="Quitar archivo seleccionado"
                class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-gray-600 transition-colors hover:bg-red-50 hover:text-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-600 motion-reduce:transition-none"
                @click="quitarArchivo">
                <XMarkIcon class="h-5 w-5" aria-hidden="true" />
            </button>
        </div>

        <a v-else-if="albaran" :href="albaran" target="_blank" rel="noopener"
            class="mt-2 inline-flex items-center gap-2 rounded-lg border border-gray-200 px-2 py-1.5 text-sm font-medium text-indigo-700 transition-colors hover:bg-indigo-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-600 motion-reduce:transition-none">
            <img v-if="albaranEsImagen" :src="albaran" alt="Vista previa del albarán actual"
                class="h-9 w-9 rounded-md bg-gray-100 object-contain">
            <DocumentIcon v-else class="h-5 w-5" aria-hidden="true" />
            Ver albarán actual
        </a>
    </fieldset>
</template>
