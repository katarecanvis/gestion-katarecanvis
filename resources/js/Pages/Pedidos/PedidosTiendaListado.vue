<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { CalendarDaysIcon, CheckCircleIcon, EyeIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import Swal from 'sweetalert2';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PedidoNavegacion from './PedidoNavegacion.vue';
import PedidoDetalleTienda from './PedidoDetalleTienda.vue';
import PedidoRecepcionModal from './PedidoRecepcionModal.vue';
import PedidoRecepcionProgreso from './PedidoRecepcionProgreso.vue';
import SelectorTiendaPedido from './SelectorTiendaPedido.vue';
import { usarListadoRecepcion } from './recepcion';
import { fechaPedido } from './formatoPedido';

const props = defineProps({
    prefijo: { type: String, required: true },
    historico: Boolean,
});
const page = usePage();
const pedidos = computed(() => page.props.pedidosData ?? []);
const { filtroTienda, pedidosFiltrados, pedidoSeleccionado, pedidoEnRecepcion } = usarListadoRecepcion(pedidos);
const busqueda = ref('');
const detalleId = ref(null);
const confirmando = ref(null);
const puedeReabrir = computed(() => props.prefijo === 'admin' && page.props.auth?.user?.tipo_perfil === 'admin');
const pedidoEnDetalle = computed(() => pedidos.value.find(pedido => pedido.id === detalleId.value));
const titulo = computed(() => props.historico ? 'Histórico de pedidos recibidos' : 'Pedidos pendientes de recibir en tienda');
const rango = useForm({
    desde: page.props.rango?.desde ?? '',
    hasta: page.props.rango?.hasta ?? '',
});
const campo = (text, value, sortable = true) => ({ text, value, sortable });

const columnas = computed(() => [
    campo('ID', 'id'),
    campo('Proveedor', 'proveedor'),
    campo('Nombre del cliente', 'nombre_cliente'),
    props.historico ? campo('Fecha de registro', 'created_at') : campo('Fecha de recepción en almacén', 'recibido_almacen_at'),
    campo('Tienda', 'tienda_visible'),
    campo('Referencias', 'referencias', false),
    ...(props.historico ? [
        campo('Fecha de recepción en almacén', 'recibido_almacen_at'),
        campo('Fecha de recepción en tienda', 'recibido_tienda_at'),
        campo('Estado', 'confirmado', false),
    ] : []),
    campo('Acción', 'acciones', false),
]);

function consultarRecepcion() {
    pedidoSeleccionado.value = detalleId.value;
    detalleId.value = null;
}

function buscarPorRango() {
    if (!rango.processing) rango.post(route(`${props.prefijo}.pedidos.confirmados.rangeSearch.post`));
}

async function reabrirPedido(pedido) {
    if (!puedeReabrir.value || confirmando.value !== null) return;
    const estado = Number(pedido.confirmado);
    if (estado !== 1 && estado !== 2) return;
    confirmando.value = pedido.id;

    const destino = estado === 2 ? 'Recibidos en almacén' : 'Pendientes';
    const resultado = await Swal.fire({
        title: '¿Reabrir pedido?',
        text: `El pedido #${pedido.id} volverá a ${destino}. Se conservará su historial de recepción.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Reabrir pedido',
        cancelButtonText: 'Cancelar',
        focusCancel: true,
    });
    if (!resultado.isConfirmed) {
        confirmando.value = null;
        return;
    }

    router.put(route('admin.pedido.reabrir', pedido.id), { estado_actual: estado }, {
        preserveScroll: true,
        onSuccess: () => Swal.fire({
            toast: true, position: 'top-end', icon: 'success', title: 'Pedido reabierto',
            showConfirmButton: false, timer: 2000,
        }),
        onError: errores => Swal.fire({
            icon: 'error', title: 'No se pudo reabrir el pedido',
            text: errores.estado_actual ?? 'Vuelve a intentarlo.',
        }),
        onFinish: () => { confirmando.value = null; },
    });
}

async function confirmarPedido(pedido) {
    if (confirmando.value !== null || Number(pedido.confirmado) !== 1) return;
    confirmando.value = pedido.id;

    const detalle = document.createElement('div');
    detalle.className = 'space-y-1 text-left text-sm';
    for (const texto of [
        `Pedido #${pedido.id}`,
        `Proveedor: ${pedido.proveedor}`,
        `Tienda de destino: ${pedido.tienda_visible}`,
        'La mercancía ya ha sido comprobada en almacén',
    ]) {
        const linea = document.createElement('p');
        linea.textContent = texto;
        detalle.append(linea);
    }
    const resultado = await Swal.fire({
        title: '¿Confirmar recepción en tienda?',
        html: detalle,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Confirmar recepción',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#15803d',
        focusCancel: true,
    });
    if (!resultado.isConfirmed) {
        confirmando.value = null;
        return;
    }

    router.put(route(`${props.prefijo}.pedido.upadate.confirmacion`, pedido.id), { estado: 2 }, {
        preserveScroll: true,
        onSuccess: () => Swal.fire({
            toast: true, position: 'top-end', icon: 'success', title: 'Pedido recibido en tienda',
            showConfirmButton: false, timer: 2000, timerProgressBar: true,
        }),
        onError: errores => Swal.fire({
            icon: 'error', title: 'No se pudo confirmar la recepción',
            text: errores.estado ?? 'Vuelve a intentarlo.',
        }),
        onFinish: () => { confirmando.value = null; },
    });
}
</script>

<template>
    <Head :title="titulo" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Gestión de pedidos</h2>
        </template>

        <main class="mx-auto max-w-screen-2xl px-3 py-5 sm:px-6">
            <div class="rounded-lg bg-white px-3 pb-4 shadow-sm ring-1 ring-gray-200 sm:px-5">
                <PedidoNavegacion :prefijo="prefijo" :activa="historico ? 'tienda' : 'almacen'" />
                <div class="my-4 flex flex-wrap items-center justify-between gap-2">
                    <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl">{{ titulo }}</h1>
                    <Link :href="route(`${prefijo}.pedidos.rangeSearch`)"
                        class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-2 text-sm font-medium text-indigo-800 hover:bg-indigo-50">
                        <CalendarDaysIcon class="h-4 w-4 shrink-0" aria-hidden="true" />
                        Buscar por fechas
                    </Link>
                </div>

                <div class="mb-3 grid gap-2 sm:grid-cols-[minmax(0,14rem)_minmax(0,24rem)]">
                    <label class="grid gap-1 text-sm font-medium text-gray-700">
                        Tienda
                        <SelectorTiendaPedido v-model="filtroTienda" filtro />
                    </label>
                    <label class="grid gap-1 text-sm font-medium text-gray-700">
                        Buscar pedido
                        <input v-model="busqueda" type="search" placeholder="ID, proveedor, cliente o referencia"
                            class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </label>
                </div>

                <details v-if="historico" :open="Boolean(page.props.rango)" class="mb-3 rounded-md border border-gray-200 px-3 py-2">
                    <summary class="cursor-pointer text-sm font-medium text-gray-700">Filtrar histórico por fecha de registro</summary>
                    <form class="mt-2 flex flex-wrap items-end gap-2" @submit.prevent="buscarPorRango">
                        <label class="grid gap-1 text-sm text-gray-700">
                            Desde
                            <input v-model="rango.desde" type="date" required class="rounded-md border-gray-300 text-sm">
                        </label>
                        <label class="grid gap-1 text-sm text-gray-700">
                            Hasta
                            <input v-model="rango.hasta" type="date" :min="rango.desde || undefined" required
                                class="rounded-md border-gray-300 text-sm">
                        </label>
                        <button type="submit" :disabled="rango.processing"
                            class="inline-flex items-center gap-1 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-60">
                            <MagnifyingGlassIcon class="h-4 w-4" aria-hidden="true" /> Buscar
                        </button>
                        <Link v-if="page.props.rango" :href="route(`${prefijo}.pedidos.confirmados.index`)"
                            class="px-2 py-2 text-sm font-medium text-indigo-800 hover:underline">Quitar rango</Link>
                    </form>
                    <p v-if="rango.errors.desde || rango.errors.hasta" role="alert" class="mt-1 text-sm text-red-700">
                        {{ rango.errors.desde || rango.errors.hasta }}
                    </p>
                </details>

                <EasyDataTable :headers="columnas" :items="pedidosFiltrados" :search-value="busqueda"
                    :search-field="['id', 'proveedor', 'nombre_cliente', 'tienda_visible', 'referencias_search']"
                    :rows-per-page="10" :rows-items="[10, 20, 50]" table-class-name="tabla-pedidos-tienda"
                    rows-per-page-message="Pedidos por página" empty-message="No hay pedidos que coincidan">
                    <template #item-created_at="pedido">{{ fechaPedido(pedido.created_at) }}</template>
                    <template #item-recibido_almacen_at="pedido">{{ fechaPedido(pedido.recibido_almacen_at) }}</template>
                    <template #item-recibido_tienda_at="pedido">{{ fechaPedido(pedido.recibido_tienda_at) }}</template>
                    <template #item-referencias="pedido">
                        <PedidoRecepcionProgreso :recepcion="pedido.recepcion" @abrir="pedidoSeleccionado = pedido.id" />
                    </template>
                    <template #item-confirmado>
                        <span class="inline-flex items-center gap-1 rounded-md bg-green-50 px-2 py-1 text-xs font-semibold text-green-800">
                            <CheckCircleIcon class="h-4 w-4 shrink-0" aria-hidden="true" /> Recibido
                        </span>
                    </template>
                    <template #item-acciones="pedido">
                        <div class="flex items-center gap-1 whitespace-nowrap">
                            <button v-if="!historico" type="button" :disabled="confirmando !== null"
                                class="inline-flex items-center gap-1 rounded-md bg-green-700 px-2 py-1.5 text-xs font-semibold text-white hover:bg-green-800 disabled:cursor-wait disabled:opacity-60"
                                @click="confirmarPedido(pedido)">
                                <CheckCircleIcon class="h-4 w-4" aria-hidden="true" />
                                {{ confirmando === pedido.id ? 'Confirmando…' : 'Recibir' }}
                            </button>
                            <button type="button" class="inline-flex items-center gap-1 rounded-md px-2 py-1.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-50"
                                @click="detalleId = pedido.id">
                                <EyeIcon class="h-4 w-4" aria-hidden="true" /> Detalle
                            </button>
                            <button v-if="puedeReabrir" type="button" :disabled="confirmando !== null"
                                class="rounded-md px-2 py-1.5 text-xs text-gray-600 hover:bg-gray-100 disabled:opacity-60"
                                @click="reabrirPedido(pedido)">
                                Reabrir pedido
                            </button>
                        </div>
                    </template>
                </EasyDataTable>
            </div>
        </main>

        <PedidoDetalleTienda v-if="pedidoEnDetalle" :pedido="pedidoEnDetalle"
            @cerrar="detalleId = null" @referencias="consultarRecepcion" />
        <PedidoRecepcionModal v-if="pedidoEnRecepcion" :pedido="pedidoEnRecepcion" :prefijo="prefijo"
            @cerrar="pedidoSeleccionado = null" />
    </AuthenticatedLayout>
</template>

<style scoped>
:deep(.tabla-pedidos-tienda) {
    --easy-table-header-background-color: #f9fafb;
    --easy-table-header-font-color: #374151;
    --easy-table-body-row-height: 44px;
    --easy-table-body-item-padding: 5px 8px;
}
</style>
