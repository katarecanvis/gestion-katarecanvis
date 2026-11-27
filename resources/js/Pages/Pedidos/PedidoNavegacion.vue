<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ArchiveBoxIcon, ArrowRightIcon, BuildingStorefrontIcon, ClipboardDocumentListIcon } from '@heroicons/vue/24/outline';

defineProps({
    prefijo: { type: String, required: true },
    activa: { type: String, required: true },
});

const page = usePage();

const pestanas = [
    {
        id: 'pendientes', texto: 'Pendientes', subtitulo: 'Control detallado', ruta: 'pedidos.index',
        icono: ClipboardDocumentListIcon, color: 'text-red-600', activo: 'border-red-300',
    },
    {
        id: 'almacen', texto: 'En almacén', subtitulo: 'Recepción rápida', ruta: 'pedidos.confirmados.index.almacen',
        icono: ArchiveBoxIcon, color: 'text-orange-600', activo: 'border-orange-300',
    },
    {
        id: 'tienda', texto: 'Recibidos', subtitulo: 'Histórico', ruta: 'pedidos.confirmados.index',
        icono: BuildingStorefrontIcon, color: 'text-green-700', activo: 'border-green-300',
    },
];
</script>

<template>
    <nav aria-label="Gestión de pedidos"
        class="mx-auto my-3 grid w-full max-w-[1000px] grid-cols-1 items-center gap-1 rounded-2xl bg-gray-50 p-2 sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto_minmax(0,1fr)] sm:gap-2 sm:p-3">
        <template v-for="(pestana, indice) in pestanas" :key="pestana.id">
            <ArrowRightIcon v-if="indice > 0" class="mx-auto h-5 w-5 rotate-90 text-gray-400 sm:rotate-0" aria-hidden="true" />
            <Link :href="route(`${prefijo}.${pestana.ruta}`)"
                :aria-current="activa === pestana.id ? 'page' : undefined"
                class="flex min-h-20 min-w-0 items-center justify-center gap-3 rounded-xl border px-3 py-3 transition-[background-color,border-color,box-shadow] duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 motion-reduce:transition-none sm:min-h-32 sm:flex-col sm:gap-1.5 sm:text-center"
                :class="activa === pestana.id ? ['bg-white shadow-sm', pestana.activo] : 'border-transparent hover:border-gray-200 hover:bg-white hover:shadow-sm'">
                <span class="inline-flex shrink-0 items-center gap-2" :class="pestana.color">
                    <component :is="pestana.icono" class="h-8 w-8 shrink-0 sm:h-9 sm:w-9" aria-hidden="true" />
                    <span class="text-2xl font-semibold leading-none tabular-nums sm:text-3xl">
                        {{ page.props.contadoresPedidos[pestana.id] }}
                        <span class="sr-only">pedidos</span>
                    </span>
                </span>
                <span class="min-w-0">
                    <span class="block text-lg font-semibold leading-tight text-gray-900 lg:text-xl">
                        {{ pestana.texto }}
                    </span>
                    <span class="mt-1 block text-sm text-gray-600">{{ pestana.subtitulo }}</span>
                </span>
            </Link>
        </template>
    </nav>
</template>
