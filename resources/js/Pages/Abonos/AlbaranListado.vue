<script setup>
import { ref, watch } from 'vue';
import { Dialog, DialogPanel, DialogTitle } from '@headlessui/vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import AlbaranUpload from './AlbaranUpload.vue';

const props = defineProps({
    abono: { type: Object, required: true },
    prefijoRuta: { type: String, required: true },
});

const page = usePage();
const modo = ref(null);
const vistaPrevia = ref('');
const errorVisualizacion = ref('');
const formulario = useForm({ foto_albaran: null });

function rutaAlbaran(descargar = false) {
    const params = { abono: props.abono.id };
    if (descargar) params.descargar = 1;
    return route(`${props.prefijoRuta}.abono.albaran`, params);
}

function abrirAlbaran() {
    if (props.abono.tiene_albaran) {
        modo.value = 'ver';
    } else {
        abrirSubida();
    }
}

function abrirSubida() {
    formulario.reset();
    formulario.clearErrors();
    modo.value = 'subir';
}

function cancelarSubida() {
    if (!formulario.processing) modo.value = props.abono.tiene_albaran ? 'ver' : null;
}

function cerrarVisor() {
    if (modo.value === 'ver') modo.value = null;
}

function guardarAlbaran() {
    if (!formulario.foto_albaran || formulario.processing) return;

    formulario.post(route(`${props.prefijoRuta}.abono.albaran.update`, props.abono.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            modo.value = null;
            formulario.reset();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: page.props.flash?.successToast ?? 'Albarán guardado correctamente.',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
            });
        },
    });
}

function mostrarErrorVisualizacion() {
    errorVisualizacion.value = 'No se ha podido mostrar el albarán. Puedes intentar descargarlo.';
}

watch(modo, async (actual, _, onCleanup) => {
    vistaPrevia.value = '';
    errorVisualizacion.value = '';
    if (actual !== 'ver') return;

    if (!props.abono.albaran_es_imagen && navigator.pdfViewerEnabled === false) {
        errorVisualizacion.value = 'El navegador no permite visualizar PDF. Puedes descargar el albarán.';
        return;
    }

    const controller = new AbortController();
    let url = '';
    onCleanup(() => {
        controller.abort();
        if (url) URL.revokeObjectURL(url);
    });

    try {
        const respuesta = await fetch(rutaAlbaran(), { signal: controller.signal });
        if (controller.signal.aborted) return;
        const tipo = respuesta.headers.get('Content-Type') ?? '';
        const tipoValido = props.abono.albaran_es_imagen ? tipo.startsWith('image/') : tipo === 'application/pdf';
        if (!respuesta.ok || !tipoValido) {
            mostrarErrorVisualizacion();
            return;
        }

        const archivo = await respuesta.blob();
        if (!controller.signal.aborted) {
            url = URL.createObjectURL(archivo);
            vistaPrevia.value = url;
        }
    } catch {
        if (!controller.signal.aborted) mostrarErrorVisualizacion();
    }
});
</script>

<template>
    <div class="flex justify-center items-center">
        <button v-if="abono.tiene_albaran" type="button" title="Ver albarán" aria-label="Ver albarán"
            class="p-2 rounded-full bg-green-100 text-green-700 hover:bg-green-600 hover:text-white transition-all shadow-sm"
            @click="abrirAlbaran">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path v-if="abono.albaran_es_imagen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
        <button v-else type="button" title="Sin albarán - Clic para subir" aria-label="Sin albarán - Clic para subir"
            class="p-2 rounded-full bg-red-100 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm"
            @click="abrirAlbaran">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    </div>

    <Dialog v-if="modo" :open="true" class="relative z-50" @close="cerrarVisor">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 sm:items-center sm:py-8">
                <DialogPanel class="w-full overflow-hidden rounded-lg bg-white text-left shadow-xl"
                    :class="modo === 'ver' ? 'max-w-4xl' : 'max-w-lg'">
                    <template v-if="modo === 'ver'">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <DialogTitle class="text-lg leading-6 font-medium text-gray-900">Albarán</DialogTitle>
                            <p class="mt-1 break-words text-sm text-gray-600">Referencia: {{ abono.referencia }}</p>
                            <div class="mt-2">
                                <p v-if="errorVisualizacion" role="alert" class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                                    {{ errorVisualizacion }}
                                </p>
                                <p v-else-if="!vistaPrevia" role="status" class="py-4 text-sm text-gray-600">
                                    Cargando albarán…
                                </p>
                                <img v-else-if="abono.albaran_es_imagen" :src="vistaPrevia" alt="Albarán del abono"
                                    class="mx-auto max-h-[65vh] max-w-full object-contain" @error="mostrarErrorVisualizacion">
                                <iframe v-else :src="vistaPrevia" title="Visor PDF del albarán"
                                    class="h-[65vh] max-h-[800px] w-full" @error="mostrarErrorVisualizacion"></iframe>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 bg-gray-50 px-4 py-3 sm:flex-row-reverse sm:px-6">
                            <button type="button" class="albaran-accion" @click="cerrarVisor">Cerrar</button>
                            <a :href="rutaAlbaran(true)" class="albaran-accion">Descargar</a>
                            <button type="button" class="albaran-accion" @click="abrirSubida">Sustituir albarán</button>
                        </div>
                    </template>
                    <form v-else @submit.prevent="guardarAlbaran">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <DialogTitle class="text-lg leading-6 font-medium text-gray-900">Subir albarán</DialogTitle>
                            <p class="mt-1 mb-3 break-words text-sm text-gray-600">Referencia: {{ abono.referencia }}</p>
                            <AlbaranUpload :id="`listado-abono-${abono.id}`" v-model="formulario.foto_albaran"
                                :errores="formulario.errors" :disabled="formulario.processing"
                                :class="{ 'pointer-events-none opacity-70': formulario.processing }" />
                            <div v-if="formulario.processing" class="text-sm text-gray-600" role="status">
                                <p v-if="formulario.progress && formulario.progress.percentage < 100">
                                    Subiendo albarán… {{ formulario.progress.percentage }} %
                                </p>
                                <p v-else>Guardando albarán…</p>
                                <progress v-if="formulario.progress" :value="formulario.progress.percentage"
                                    max="100" aria-label="Progreso de subida" class="w-full accent-indigo-600"></progress>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 bg-gray-50 px-4 py-3 sm:flex-row-reverse sm:px-6">
                            <button type="submit" class="albaran-accion text-green-700 hover:bg-green-50"
                                :disabled="formulario.processing || !formulario.foto_albaran">Guardar albarán</button>
                            <button type="button" class="albaran-accion" :disabled="formulario.processing"
                                @click="cancelarSubida">Cancelar</button>
                        </div>
                    </form>
                </DialogPanel>
            </div>
        </div>
    </Dialog>
</template>

<style scoped>
.albaran-accion {
    @apply inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto sm:text-sm;
}
</style>
