<script setup>
import AlmacenGuideText from './AlmacenGuideText.vue';

defineProps({
    translation: { type: Object, default: null },
});

const emit = defineEmits(['show-screenshot']);

const images = import.meta.glob('./capturas/stock/*.webp', {
    eager: true,
    query: '?url',
    import: 'default',
});

const cases = [
    {
        title: 'El artículo ya tiene ubicación',
        steps: [
            { text: 'Ve a la estantería que indica SGA. Comprueba el código de la etiqueta y cuenta las unidades que hay físicamente.', key: 'Comprueba el código' },
            { text: 'En la PDA, entra en Almacén → Regularizar stock artículos.', key: 'Regularizar stock artículos', image: 'regularizar' },
            { text: 'En Ubicación de los artículos a regularizar, escanea la etiqueta de la estantería o escribe su código.', key: 'Ubicación de los artículos a regularizar', image: 'ubicacion' },
            { text: 'En Escanear artículo, lee el código de barras del producto o introduce su referencia. Comprueba que la referencia en pantalla es la de la pieza que tienes en la mano.', key: 'Escanear artículo', image: 'cantidad' },
            { text: 'Coloca el material en la estantería, ajusta el contador a las unidades físicas que quedan allí y pulsa Guardar regularización artículos. Si la ubicación queda vacía para esa referencia, el contador debe quedar a 0.', key: 'Guardar regularización artículos' },
        ],
    },
    {
        title: 'El artículo no tiene ubicación',
        steps: [
            { text: 'Elige una ubicación dentro de la familia del artículo, por ejemplo, la zona de filtros para un filtro de aceite.', key: 'dentro de la familia del artículo' },
            { text: 'Abre Regularizar stock artículos. Escanea el código de la ubicación que acabas de elegir.', key: 'Regularizar stock artículos', image: 'ubicacion' },
            { text: 'Escanea o escribe la referencia del artículo, coloca las piezas, cuenta cuántas quedan en ese hueco y pulsa Guardar regularización artículos con esa cantidad.', key: 'Guardar regularización artículos', image: 'cantidad' },
        ],
    },
    {
        title: 'Mover un artículo a otra ubicación',
        steps: [
            { text: 'En la barra inferior de la PDA, pulsa Almacén y después Reubicar.', key: 'Reubicar', image: 'reubicar' },
            { text: 'En Ubicación origen, escanea o escribe el código del hueco donde está el material ahora.', key: 'Ubicación origen', image: 'origen' },
            { text: 'Escanea el artículo y comprueba la referencia. Usa + o − para indicar cuántas unidades vas a mover.', key: 'cuántas unidades vas a mover', image: 'articulo' },
            { text: 'Pulsa Reubicar artículos en la parte inferior de la pantalla.', key: 'Reubicar artículos', image: 'seleccion' },
            { text: 'En Código de ubicación destino, escanea o escribe el código del hueco donde dejarás el material.', key: 'Código de ubicación destino', image: 'destino' },
            { text: 'Revisa el código que aparece en el aviso y pulsa Confirmar. Deja en el destino las unidades que has indicado.', key: 'Confirmar', image: 'confirmar' },
            { text: 'Vuelve a Almacén → Consultar artículo. Busca la misma referencia y comprueba que las unidades movidas figuran en el destino y se han descontado del origen.', key: 'Consultar artículo', image: 'verificar' },
        ],
    },
    {
        title: 'Dejar el stock a cero en una ubicación',
        steps: [
            { text: 'Comprueba físicamente que en ese hueco quedan 0 unidades de la referencia.', key: '0 unidades' },
            { text: 'Entra en Almacén → Regularizar stock artículos. Identifica la ubicación exacta y escribe o escanea la referencia del artículo.', key: 'Regularizar stock artículos', image: 'ubicacion' },
            { text: 'Pon el contador a 0 y pulsa Guardar regularización artículos. Después, consulta la referencia para comprobar que esa ubicación queda sin unidades.', key: 'contador a 0', image: 'cero' },
        ],
    },
];

function showImage(file, label) {
    emit('show-screenshot', { url: images['./capturas/stock/' + file + '.webp'], label });
}
</script>

<template>
    <div class="mt-5 space-y-5">
        <p v-if="translation" class="text-sm text-gray-700"><AlmacenGuideText :text="translation.stock.intro" :highlight="false" /></p>
        <p v-else class="text-sm text-gray-700">
            La <strong>PDA</strong> es el terminal de mano del almacén. En esta guía,
            <strong>escanear</strong> significa leer con su lector el código de barras de la pieza o de la etiqueta de la estantería.
            Los códigos que ves en las capturas son ejemplos.
        </p>

        <section class="rounded-lg border border-orange-200 bg-orange-50 p-4" aria-labelledby="stock-consulta">
            <h3 id="stock-consulta" class="font-semibold text-red-700">{{ translation ? translation.stock.query : 'Antes de empezar, consulta siempre el artículo' }}</h3>
            <ol v-if="translation" class="mt-2 list-decimal space-y-1 ps-5 text-sm text-gray-800">
                <li v-for="step in translation.stock.querySteps" :key="step"><AlmacenGuideText :text="step" /></li>
            </ol>
            <ol v-else class="mt-2 list-decimal space-y-1 ps-5 text-sm text-gray-800">
                <li>Abre SKRIT SGA en la PDA. En la barra inferior, pulsa <strong class="text-red-700">Almacén</strong>.</li>
                <li>Selecciona <strong class="text-red-700">Consultar artículo</strong> y escanea la pieza o escribe su referencia.</li>
                <li>Mira si aparece alguna ubicación. Con ese dato, abre el apartado que corresponda.</li>
            </ol>
            <button type="button" class="mt-3 block max-w-sm text-start text-sm font-medium text-orange-800 underline" @click="showImage('consultar', translation ? translation.stock.photoLabels.consultar : 'Almacén → Consultar artículo')">
                <img :src="images['./capturas/stock/consultar.webp']" alt="" class="mb-1 max-h-36 max-w-full rounded border border-gray-200" loading="lazy">
                <template v-if="translation">{{ translation.enlarge }} · <AlmacenGuideText :text="translation.stock.photoLabels.consultar" :highlight="false" /></template>
                <template v-else>Ampliar captura de Consultar artículo</template>
            </button>
        </section>

        <details v-for="(stockCase, caseIndex) in cases" :key="stockCase.title" class="rounded-lg border border-gray-200 bg-gray-50 p-4">
            <summary class="cursor-pointer font-semibold text-gray-900">{{ translation ? translation.stock.cases[caseIndex].title : stockCase.title }}</summary>
            <ol class="mt-4 list-decimal space-y-4 ps-5 text-sm text-gray-800">
                <li v-for="(step, stepIndex) in stockCase.steps" :key="step.text">
                    <AlmacenGuideText v-if="translation" :text="translation.stock.cases[caseIndex].steps[stepIndex]" />
                    <template v-else>{{ step.text.split(step.key)[0] }}<strong class="text-red-700">{{ step.key }}</strong>{{ step.text.split(step.key)[1] }}</template>
                    <button v-if="step.image" type="button" class="mt-2 block max-w-sm text-start text-sm font-medium text-orange-800 underline" @click="showImage(step.image, translation ? translation.stock.photoLabels[step.image] : step.key)">
                        <img :src="images['./capturas/stock/' + step.image + '.webp']" alt="" class="mb-1 max-h-36 max-w-full rounded border border-gray-200 bg-white" loading="lazy">
                        <template v-if="translation">{{ translation.enlarge }}<span class="sr-only"> · <AlmacenGuideText :text="translation.stock.photoLabels[step.image]" :highlight="false" /></span></template>
                        <template v-else>Ampliar captura<span class="sr-only"> de {{ step.key }}</span></template>
                    </button>
                </li>
            </ol>
        </details>
    </div>
</template>
