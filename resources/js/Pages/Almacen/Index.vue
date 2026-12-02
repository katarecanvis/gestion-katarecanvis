<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const keyTerms = /((?:\+ Insertar \(F6\)|Alb\. Proveedor Externo|PROVEEDOR|ALBARÁN|columna ALM\.|Llegadas|A-001-00001|Desde fecha|Hasta fecha|Material proveedor|Albarán de cliente|Regularizar stock artículos|Salida de material|referencias y cantidades|albarán pendiente|número del albarán|código ALM\.|casilla S\.|Sin unidades|SKRIT SGA|PICKING|TODOS|Urgente|Aceptar|Guardar|Enter|primera ubicación))/g;

const procedures = [
    {
        id: 'entrada-proveedores',
        system: 'SKRIT',
        title: 'Entrada de material de proveedores',
        path: 'Prov. → Alb. Proveedor Externo',
        steps: [
            'Los compañeros hacen el pedido. Cuando lleguen las cajas, coteja las referencias y cantidades con el albarán que viene dentro. Si hay diferencias, deja ese albarán pendiente.',
            'En la barra superior de SKRIT, pulsa Prov. y abre Alb. Proveedor Externo. Arriba, abre el desplegable PROVEEDOR y elige el nombre que figura en el albarán de papel. Para Gaudí, elige la opción que corresponda a tu tienda.',
            'Mira la fecha del albarán de papel. En Desde fecha y Hasta fecha, indica un intervalo que incluya ese día. Cada vez que cambies una fecha, pulsa TODOS para actualizar la lista.',
            'Copia el número del albarán de papel en el campo ALBARÁN, debajo de PROVEEDOR, o búscalo en la columna ALBARÁN de la lista. En esa misma fila, mira la columna ALM. y comprueba que el código corresponde a tu tienda.',
            'En esa misma fila, localiza la columna S. a la derecha y marca su casilla S. Después, baja a la barra de botones y pulsa + Insertar (F6).',
        ],
    },
    {
        id: 'validar-entradas',
        system: 'SKRIT SGA',
        title: 'Validar entradas de proveedor',
        path: 'Llegadas → Material proveedor → Urgente',
        steps: [
            'Tras insertar el albarán en SKRIT, abre SKRIT SGA. En la barra inferior, pulsa Llegadas y después Material proveedor.',
            'Entra siempre en Urgente y selecciona la entrada correspondiente.',
            'Pulsa sobre el artículo y selecciona siempre la ubicación A-001-00001.',
            'Comprueba la cantidad, deposita las unidades en esa ubicación y pulsa Aceptar.',
            'Repite el proceso con cada artículo hasta completar la entrada.',
        ],
    },
    {
        id: 'validar-salidas',
        system: 'SKRIT SGA',
        title: 'Validar albaranes de venta',
        path: 'Salidas → Albarán de cliente',
        steps: [
            'En la barra inferior de SKRIT SGA, pulsa Salidas. Entra en Albarán de cliente y toca el albarán. En Salida de material, localiza la referencia que vas a preparar.',
            'Selecciona la ubicación según el caso de la tabla.',
            'Introduce la cantidad retirada y pulsa Enter. Repite con las demás referencias pendientes.',
        ],
    },
];

const selectedProcedure = ref(procedures[0].id);
const screenshotDialog = ref(null);
const activeScreenshot = ref(null);

function openScreenshot(shot) {
    activeScreenshot.value = shot;
    screenshotDialog.value.showModal();
}

const screenshots = {
    'entrada-proveedores': [
        { step: 2, label: 'Elegir proveedor o tienda de Gaudí', url: new URL('./capturas/desplegable-proveedores.webp', import.meta.url).href },
        { step: 4, label: 'Localizar ALBARÁN, ALM. y la casilla S. en la misma fila', url: new URL('./capturas/lista-albaranes.webp', import.meta.url).href },
        { step: 5, label: 'Encontrar la casilla S. en la lista', url: new URL('./capturas/lista-albaranes.webp', import.meta.url).href },
        { step: 2, label: 'Abrir Alb. Proveedor Externo', url: new URL('./capturas/menu-proveedor.webp', import.meta.url).href },
        { step: 3, label: 'Actualizar la lista con TODOS', url: new URL('./capturas/actualizar-fechas.webp', import.meta.url).href },
        { step: 5, label: 'Pulsar + Insertar (F6)', url: new URL('./capturas/insertar.webp', import.meta.url).href },
    ],
    'validar-entradas': [
        { step: 1, label: 'Pulsar Llegadas en la barra inferior', url: new URL('./capturas/pestana-llegadas.webp', import.meta.url).href },
        { step: 2, label: 'Entrar siempre en Urgente y abrir la entrada', url: new URL('./capturas/pestana-urgente.webp', import.meta.url).href },
        { step: 1, label: 'Abrir Material proveedor', url: new URL('./capturas/material-proveedor.webp', import.meta.url).href },
        { step: 3, label: 'Seleccionar A-001-00001', url: new URL('./capturas/ubicacion-entrada.webp', import.meta.url).href },
        { step: 4, label: 'Comprobar la cantidad a depositar', url: new URL('./capturas/cantidad-entrada.webp', import.meta.url).href },
    ],
    'validar-salidas': [
        { step: 1, label: 'Abrir Albarán de cliente', url: new URL('./capturas/albaran-cliente.webp', import.meta.url).href },
        { step: 2, label: 'Consultar las ubicaciones con stock', url: new URL('./capturas/salida-ubicaciones.webp', import.meta.url).href },
        { step: 2, label: 'Identificar el aviso de artículo sin stock', url: new URL('./capturas/salida-sin-stock.webp', import.meta.url).href },
    ],
};

const pickingScreenshots = [
    { label: 'Abrir Regularizar stock artículos', url: new URL('./capturas/menu-regularizar.webp', import.meta.url).href },
    { label: 'Introducir PICKING como ubicación', url: new URL('./capturas/regularizar-picking.webp', import.meta.url).href },
    { label: 'Escribir la referencia y pulsar Enter', url: new URL('./capturas/referencia-picking.webp', import.meta.url).href },
    { label: 'Indicar la cantidad comprobada', url: new URL('./capturas/cantidad-picking.webp', import.meta.url).href },
    { label: 'Volver al albarán y seleccionar PICKING', url: new URL('./capturas/volver-a-salida.webp', import.meta.url).href },
];

const locationCases = [
    { situation: 'Una ubicación con stock', instruction: 'Selecciona esa ubicación.' },
    { situation: 'Varias ubicaciones de estantería con stock', instruction: 'Selecciona la primera ubicación.' },
    { situation: 'CNT6PK1760 con stock en C-015-00001 y PICKING', instruction: 'En este caso, selecciona PICKING.' },
    { situation: 'Artículo sin ubicación o ubicación tachada con «Sin unidades»', instruction: 'Si tienes físicamente el material en PICKING, sigue los pasos de regularización. Si falta físicamente, deja la salida pendiente.' },
];
</script>

<template>
    <Head title="Almacén" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Almacén</h1>
        </template>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <p class="mb-3 text-sm font-medium text-gray-600">Procedimientos de almacén</p>
            <nav aria-label="Procedimientos de almacén" class="grid gap-3 md:grid-cols-3">
                <button
                    v-for="procedure in procedures"
                    :key="procedure.id"
                    type="button"
                    :aria-pressed="selectedProcedure === procedure.id"
                    :aria-controls="procedure.id"
                    :class="selectedProcedure === procedure.id ? 'border-orange-500 bg-orange-50' : 'border-gray-200 bg-white hover:border-orange-300'"
                    class="rounded-lg border p-4 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-orange-700"
                    @click="selectedProcedure = procedure.id"
                >
                    <span class="block text-xs font-semibold text-orange-800">{{ procedure.system }}</span>
                    <span class="mt-1 block font-semibold text-gray-900">{{ procedure.title }}</span>
                </button>
            </nav>

            <section
                v-for="procedure in procedures"
                v-show="selectedProcedure === procedure.id"
                :id="procedure.id"
                :key="procedure.id"
                :aria-labelledby="procedure.id + '-title'"
                class="mt-5 rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6"
            >
                <h2 :id="procedure.id + '-title'" class="text-xl font-semibold text-gray-900">{{ procedure.title }}</h2>
                <p class="mt-2 text-sm font-medium text-gray-600"><template v-for="(part, index) in procedure.path.split(keyTerms)" :key="index"><strong v-if="index % 2" class="text-red-700">{{ part }}</strong><template v-else>{{ part }}</template></template></p>
                <ol class="mt-5 list-decimal space-y-4 pl-6 text-gray-800 marker:font-semibold marker:text-orange-800">
                    <li v-for="(step, index) in procedure.steps" :key="step" class="pl-1">
                        <p>
                            <template v-for="(part, partIndex) in step.split(keyTerms)" :key="partIndex">
                                <strong v-if="partIndex % 2" class="text-red-700">{{ part }}</strong>
                                <template v-else>{{ part }}</template>
                            </template>
                        </p>
                        <div
                            v-if="screenshots[procedure.id].some((shot) => shot.step === index + 1)"
                            class="mt-3 flex flex-wrap items-start gap-3"
                        >
                            <template v-for="shot in screenshots[procedure.id]" :key="shot.label">
                                <figure v-if="shot.step === index + 1" class="w-full max-w-sm rounded-lg border border-gray-200 bg-gray-50 p-3">
                                    <button type="button" class="block w-full text-left" @click="openScreenshot(shot)">
                                        <img :src="shot.url" alt="" class="max-h-44 max-w-full rounded object-contain" loading="lazy">
                                        <span class="mt-2 block text-sm font-medium text-orange-800 underline">{{ shot.label }} · Ampliar</span>
                                    </button>
                                </figure>
                            </template>
                        </div>
                    </li>
                </ol>

                <template v-if="procedure.id === 'validar-salidas'">
                    <table class="mt-5 w-full table-fixed break-words text-left text-sm">
                        <thead class="bg-gray-50 text-gray-900">
                            <tr>
                                <th scope="col" class="w-2/5 p-3">Situación</th>
                                <th scope="col" class="p-3">Qué hacer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="locationCase in locationCases" :key="locationCase.situation">
                                <th scope="row" class="p-3 align-top font-medium">{{ locationCase.situation }}</th>
                                <td class="p-3"><template v-for="(part, index) in locationCase.instruction.split(keyTerms)" :key="index"><strong v-if="index % 2" class="text-red-700">{{ part }}</strong><template v-else>{{ part }}</template></template></td>
                            </tr>
                        </tbody>
                    </table>

                    <details class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <summary class="cursor-pointer font-semibold text-gray-900">Regularizar stock en PICKING</summary>
                        <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-gray-800">
                            <li>Abre Almacén → <strong class="text-red-700">Regularizar stock artículos</strong>.</li>
                            <li>Introduce <strong class="text-red-700">PICKING</strong> como ubicación.</li>
                            <li>Escribe la referencia exacta y pulsa <strong class="text-red-700">Enter</strong>.</li>
                            <li>Introduce las unidades comprobadas físicamente en <strong class="text-red-700">PICKING</strong> y pulsa <strong class="text-red-700">Guardar</strong>.</li>
                            <li>Vuelve al albarán en Salidas, selecciona <strong class="text-red-700">PICKING</strong>, introduce la cantidad retirada y pulsa <strong class="text-red-700">Enter</strong>.</li>
                        </ol>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <button
                                v-for="shot in pickingScreenshots"
                                :key="shot.label"
                                type="button"
                                class="rounded-lg border border-gray-200 bg-white p-3 text-left"
                                @click="openScreenshot(shot)"
                            >
                                <img :src="shot.url" alt="" class="max-h-36 max-w-full rounded object-contain" loading="lazy">
                                <span class="mt-2 block text-sm font-medium text-orange-800 underline">{{ shot.label }} · Ampliar</span>
                            </button>
                        </div>
                    </details>
                </template>
            </section>
        </div>
        <dialog
            ref="screenshotDialog"
            aria-labelledby="screenshot-title"
            class="m-auto max-h-[92vh] w-[95vw] max-w-6xl overflow-auto rounded-xl border border-gray-200 bg-white p-4 shadow-xl backdrop:bg-black/70 sm:p-6"
            @click.self="screenshotDialog.close()"
        >
            <div class="mb-4 flex items-start justify-between gap-4">
                <h2 id="screenshot-title" class="text-lg font-semibold text-gray-900">{{ activeScreenshot?.label }}</h2>
                <button
                    type="button"
                    autofocus
                    class="rounded border border-gray-300 px-3 py-1 text-sm font-medium text-gray-800 hover:bg-gray-100"
                    @click="screenshotDialog.close()"
                >
                    Cerrar
                </button>
            </div>
            <img v-if="activeScreenshot" :src="activeScreenshot.url" :alt="activeScreenshot.label" class="mx-auto max-h-[75vh] max-w-full object-contain">
        </dialog>
    </AuthenticatedLayout>
</template>
