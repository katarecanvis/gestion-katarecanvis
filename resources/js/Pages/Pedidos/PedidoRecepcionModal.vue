<script setup>
import { computed, reactive, ref } from 'vue';
import { Dialog, DialogPanel, DialogTitle } from '@headlessui/vue';
import { ClipboardDocumentCheckIcon } from '@heroicons/vue/24/outline';
import { useForm } from '@inertiajs/vue3';
import { estadosRecepcion, resumirRecepcion } from './recepcion';

const props = defineProps({
    pedido: { type: Object, required: true },
    prefijo: { type: String, required: true },
});
const emit = defineEmits(['cerrar']);
const resumen = computed(() => resumirRecepcion(props.pedido));
const confirmado = computed(() => Number(props.pedido.confirmado) > 0);
const cantidades = reactive({});
const correccion = ref(null);
const lineaActiva = ref(null);
const formulario = useForm({ accion: '', cantidad: 0, version: 0 });
const boton = 'rounded-md border border-indigo-200 bg-white px-3 py-2 text-sm font-medium text-indigo-800 hover:bg-indigo-50 disabled:cursor-not-allowed disabled:opacity-50';
const etiquetas = { pendiente: 'Pendiente', parcial: 'Parcial', completa: 'Recibida' };
const formatoFecha = new Intl.DateTimeFormat('es-ES', { dateStyle: 'short', timeStyle: 'short' });

function cantidadValida(valor, minimo, maximo) {
    return typeof valor === 'number' && Number.isInteger(valor) && valor >= minimo && valor <= maximo;
}

function cerrar() {
    if (!formulario.processing) emit('cerrar');
}

function versionRecepcion(linea) {
    return linea.version_recepcion ?? linea.historial_recepcion?.length ?? 0;
}

function abrirCorreccion(linea) {
    correccion.value = {
        id: linea.linea_id,
        cantidad: linea.recibidas,
        version: versionRecepcion(linea),
    };
}

function guardar(linea, accion, cantidad) {
    if (formulario.processing || confirmado.value) return;
    lineaActiva.value = linea.linea_id;
    formulario.clearErrors();
    formulario.accion = accion;
    formulario.cantidad = cantidad;
    formulario.version = accion === 'corregir'
        ? correccion.value.version
        : versionRecepcion(linea);
    formulario.post(route(`${props.prefijo}.pedido.recepcion`, {
        pedido: props.pedido.id,
        linea: linea.linea_id,
    }), {
        preserveScroll: true,
        onSuccess: () => {
            delete cantidades[linea.linea_id];
            correccion.value = null;
        },
        onError: () => {
            correccion.value = null;
        },
    });
}
</script>

<template>
    <Dialog :open="true" class="relative z-50" @close="cerrar">
        <div class="fixed inset-0 bg-gray-900/60" aria-hidden="true"></div>
        <div class="fixed inset-x-0 inset-y-[5%] overflow-hidden px-3 sm:px-6">
            <div class="flex h-full min-h-0 w-full min-w-0 items-end justify-center sm:items-center">
                <DialogPanel class="flex max-h-full w-full min-w-0 max-w-3xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">
                    <header class="shrink-0 border-b border-gray-200 p-4 sm:p-6">
                        <DialogTitle class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                            <ClipboardDocumentCheckIcon class="h-6 w-6 shrink-0 text-indigo-600" aria-hidden="true" />
                            Recepción del pedido #{{ pedido.id }}
                        </DialogTitle>
                        <p class="mt-2 break-words text-sm text-gray-700">{{ pedido.proveedor }} · {{ pedido.tienda ?? 'Sin asignar' }}</p>
                        <div class="mt-4 rounded-lg bg-gray-50 p-3">
                            <p class="font-semibold" :class="estadosRecepcion[resumen.estado].etiqueta">
                                {{ estadosRecepcion[resumen.estado].texto }}
                            </p>
                            <template v-if="!resumen.historico">
                                <p class="mt-1 text-sm text-gray-700">
                                    {{ resumen.completas }} de {{ resumen.lineas.length }} referencias completas · {{ resumen.porcentajeUnidades }} % de unidades recibidas
                                </p>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar"
                                    aria-label="Unidades recibidas" :aria-valuenow="resumen.porcentajeUnidades"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-full rounded-full transition-all" :class="estadosRecepcion[resumen.estado].color"
                                        :style="{ width: `${resumen.porcentajeUnidades}%` }"></div>
                                </div>
                            </template>
                            <p class="mt-2 text-sm text-gray-700">
                                Solicitadas: {{ resumen.solicitadas }} · Recibidas: {{ resumen.historico ? 'Sin registro' : resumen.recibidas }}
                                · Pendientes: {{ resumen.historico ? 'Sin registro' : resumen.pendientes }}
                            </p>
                        </div>
                    </header>

                    <section tabindex="0" aria-label="Referencias del pedido"
                        class="min-h-0 min-w-0 flex-1 space-y-3 overflow-x-hidden overflow-y-auto overscroll-y-contain p-4 sm:p-6">
                        <p v-if="!resumen.lineas.length" class="text-sm text-gray-600">Este pedido no tiene referencias.</p>
                        <article v-for="linea in resumen.lineas" :key="linea.linea_id"
                            class="space-y-2 rounded-lg border border-gray-200 p-3">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <h3 class="min-w-0 break-all font-semibold text-gray-900">{{ linea.nombre || 'Referencia sin código' }}</h3>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold"
                                    :class="estadosRecepcion[resumen.historico && linea.cantidad_recibida == null ? 'sin_registro' : linea.estado].etiqueta">
                                    {{ resumen.historico && linea.cantidad_recibida == null ? 'Sin registro' : etiquetas[linea.estado] }}
                                </span>
                            </div>
                            <p v-if="linea.descripcion" class="break-words text-sm text-gray-600">{{ linea.descripcion }}</p>
                            <p class="text-sm text-gray-700">
                                Solicitadas: {{ linea.solicitadas }} · Recibidas: {{ resumen.historico && linea.cantidad_recibida == null ? '—' : linea.recibidas }}
                                · Pendientes: {{ resumen.historico && linea.cantidad_recibida == null ? '—' : linea.pendientes }}
                            </p>
                            <p v-if="linea.fecha_recepcion" class="break-words text-xs text-gray-600">
                                Último movimiento: {{ formatoFecha.format(new Date(linea.fecha_recepcion)) }} · {{ linea.usuario_recepcion }}
                            </p>
                            <p v-else class="text-xs text-gray-600">Recepción todavía sin registrar.</p>
                            <details v-if="linea.historial_recepcion?.length" class="text-xs text-gray-700">
                                <summary class="cursor-pointer font-medium">Historial de movimientos</summary>
                                <ul class="mt-1 space-y-1 pl-3">
                                    <li v-for="(movimiento, indice) in linea.historial_recepcion" :key="indice" class="break-words">
                                        {{ formatoFecha.format(new Date(movimiento.fecha)) }} · {{ movimiento.usuario }} ·
                                        {{ movimiento.accion === 'corregir' ? 'Corrección' : 'Recepción' }}
                                        ({{ movimiento.cantidad_anterior }} → {{ movimiento.cantidad_recibida }})
                                    </li>
                                </ul>
                            </details>

                            <div v-if="!confirmado && correccion?.id !== linea.linea_id" class="flex flex-wrap items-end gap-2">
                                <button v-if="linea.solicitadas === 1 && linea.pendientes === 1" type="button"
                                    :class="boton" :disabled="formulario.processing" @click="guardar(linea, 'recibir', 1)">
                                    Marcar como recibida
                                </button>
                                <template v-if="linea.solicitadas > 1 && linea.pendientes > 0">
                                    <label class="flex flex-col gap-1 text-xs font-medium text-gray-700">
                                        Unidades que acaban de llegar
                                        <input v-model.number="cantidades[linea.linea_id]" type="number" min="1" :max="linea.pendientes"
                                            step="1" class="w-28 rounded-md border-gray-300 text-sm" :disabled="formulario.processing">
                                    </label>
                                    <button type="button" :class="boton"
                                        :disabled="formulario.processing || !cantidadValida(cantidades[linea.linea_id], 1, linea.pendientes)"
                                        @click="guardar(linea, 'recibir', cantidades[linea.linea_id])">Registrar recepción</button>
                                    <button type="button" :class="boton" :disabled="formulario.processing"
                                        @click="guardar(linea, 'recibir', linea.pendientes)">Recibir todas las unidades pendientes</button>
                                </template>
                                <button v-if="linea.historial_recepcion?.length" type="button" :class="boton"
                                    :disabled="formulario.processing" @click="abrirCorreccion(linea)">Corregir recepción</button>
                            </div>
                            <div v-if="!confirmado && correccion?.id === linea.linea_id" class="space-y-2 rounded bg-amber-50 p-2">
                                <p class="text-sm text-amber-900">Confirma el nuevo total recibido. La corrección quedará en el historial.</p>
                                <div class="flex flex-wrap items-end gap-2">
                                    <label class="flex flex-col gap-1 text-xs font-medium text-gray-700">
                                        Total correcto
                                        <input v-model.number="correccion.cantidad" type="number" min="0" :max="linea.solicitadas"
                                            step="1" class="w-28 rounded-md border-gray-300 text-sm" :disabled="formulario.processing">
                                    </label>
                                    <button type="button" :class="boton" :disabled="formulario.processing ||
                                        correccion.cantidad === linea.recibidas || !cantidadValida(correccion.cantidad, 0, linea.solicitadas)"
                                        @click="guardar(linea, 'corregir', correccion.cantidad)">Confirmar corrección</button>
                                    <button type="button" :class="boton" :disabled="formulario.processing"
                                        @click="correccion = null">Cancelar</button>
                                </div>
                            </div>
                            <p v-if="lineaActiva === linea.linea_id && formulario.processing" role="status" class="text-sm text-gray-600">Guardando recepción…</p>
                            <p v-if="lineaActiva === linea.linea_id && formulario.errors.cantidad" role="alert"
                                class="text-sm text-red-700">{{ formulario.errors.cantidad }}</p>
                        </article>
                    </section>
                    <footer class="flex shrink-0 justify-end border-t border-gray-200 bg-gray-50 p-4">
                        <button type="button" :class="boton" :disabled="formulario.processing" @click="cerrar">Cerrar</button>
                    </footer>
                </DialogPanel>
            </div>
        </div>
    </Dialog>
</template>
