<script setup>
import { ref, computed, reactive } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
// donde uses la notificación
import Swal from 'sweetalert2'
import 'sweetalert2/dist/sweetalert2.min.css'
import {
    HomeIcon,
    ArrowLeftIcon,
} from '@heroicons/vue/24/outline'

import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
import { ChevronDownIcon } from '@heroicons/vue/20/solid'

//importamos el page para poder usar los elementos del backend
const page = usePage();
//importar errores y mensajes de exito
const mensajeExito = computed(() => page.props.flash?.success);
const mensajeError = computed(() => page.props.flash?.error);

const mensajeExitoToast = computed(() => page.props.flash?.successToast);
const errores = ref('');
const erroresDel = ref('');

const modalCrearFamiliaPrecios = ref(false)
const modalEliminarFamiliaPrecios = ref(false)

// const EstadoshowModalProductos = ref(false)
// Datos de ejemplo para vales de crédito
const precios = computed(() => page.props?.precios ?? []);

const formCreateFamiliaPrecios = reactive({
    familia: '',
    intervalo_1: '',
    intervalo_2: '',
    intervalo_3: '',
});

const FormEliminarFamiliaPrecios = reactive({
    precio_id: '',
});

//eliminar
function sendFormEliminarFamiliaPrecios(){
    router.post(route('admin.calculadora.destroy',FormEliminarFamiliaPrecios.precio_id), FormEliminarFamiliaPrecios, {
        onSuccess: () => {
            modalEliminarFamiliaPrecios.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Familia de precios eliminada correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(FormEliminarFamiliaPrecios).forEach(key => FormEliminarFamiliaPrecios[key] = '');
            erroresDel.value = {}; 
            mensajeError.value = '';
        },
        onError: (err) => {
            erroresDel.value = err; 
            mensajeExito.value = ''; 
        },
        onFinish: () => {
        }
    });
}
//crear
function sendFormCrearFamiliaPrecios(){
    router.post(route('admin.calculadora.store'), formCreateFamiliaPrecios, {
        onSuccess: () => {
            modalCrearFamiliaPrecios.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Familia de precios creada correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCreateFamiliaPrecios).forEach(key => formCreateFamiliaPrecios[key] = '');
            errores.value = {}; 
            mensajeError.value = '';
        },
        onError: (err) => {
            errores.value = err; 
            mensajeExito.value = ''; 
        },
        onFinish: () => {
        }
    });
}


const formCalcularPrecio = reactive({
    familia: '',
    precioNeto: '',
    intervalo: '',
    comprador: '',
    iva: 21,
    precio_final: null ,
})

function calcular() {
    if (!formCalcularPrecio.familia || !formCalcularPrecio.precioNeto || !formCalcularPrecio.comprador) {
        return;
    }
    
    // Buscar la familia seleccionada
    const familiaSeleccionada = precios.value.find(p => p.id === formCalcularPrecio.familia);
    
    if (!familiaSeleccionada || !familiaSeleccionada.intervalo) {
        return;
    }
    
    // Obtener el intervalo basado en el tipo de comprador
    let intervaloValue = 0;
    if (formCalcularPrecio.comprador === 'mecanico') {
        intervaloValue = familiaSeleccionada.intervalo[0][0]; // Posición 0 del primer array
    } else if (formCalcularPrecio.comprador === 'particular') {
        intervaloValue = familiaSeleccionada.intervalo[0][1]; // Posición 1 del primer array
    } else if (formCalcularPrecio.comprador === 'piezas_encargado') {
        intervaloValue = familiaSeleccionada.intervalo[0][2]; // Posición 2 del primer array
    }
    
    // Actualizar el intervalo en el formulario
    formCalcularPrecio.intervalo = intervaloValue;
    
    // Calcular precio final
    let precioNeto = parseFloat(formCalcularPrecio.precioNeto);
    let ivaDecimal = formCalcularPrecio.iva / 100;
    let intervalo = parseFloat(intervaloValue);

    let precioConIva = precioNeto * (1 + ivaDecimal);
    formCalcularPrecio.precio_final = parseFloat((precioConIva + intervalo).toFixed(2));
}

function limpiar(){
    formCalcularPrecio.familia = '';
    formCalcularPrecio.precioNeto = '';
    formCalcularPrecio.intervalo = '';
    formCalcularPrecio.comprador = '';
    formCalcularPrecio.precio_final = null; 
}

//<------END EDITAR VALE VALUES----->
</script>

<template>

    <Head title="Precios clinetes" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kata precios clientes</h2>
        </template>

        <div class="py-12">
            <!-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> -->
            <div class="max-w-[85%] mx-auto sm:px-6 lg:px-8">
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido {{$page.props.auth.user.name }}.</h2> -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <div class="flex justify-between items-center">
                        <h1 class="font-semibold font-medium text-2xl text-gray-800 leading-tight py-2 mb-3">
                            Calculadora de precios clientes
                        </h1>
                        <a :href="route('admin.dashboard')"
                            class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 " />
                            <span>Atrás</span>
                        </a>
                    </div>
                    <hr>
                    <div class="flex justify-between mb-4 py-4">
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center"
                            @click="modalCrearFamiliaPrecios = true">
                            <span>Crear familia de precios</span>
                        </button>
                        <button
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center"
                            @click="modalEliminarFamiliaPrecios = true">
                            <span>Eliminar familia de precios</span>
                        </button>

                    </div>

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">

                            <div class="mb-4">
                                <label for="precio" class="block text-gray-700 text-lg font-bold mb-2">Familia:</label>
                                <select id="precio" v-model="formCalcularPrecio.familia" @change="calcular" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option v-for="precio in precios" :key="precio.id" :value="precio.id">{{ precio.familia }}</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="precioNeto" class="block text-gray-700 text-lg font-bold mb-2">Precio Neto:</label>
                                <input type="text" id="precioNeto" v-model="formCalcularPrecio.precioNeto"  @change="calcular" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-lg font-bold mb-2">Comprador: </label>
                                <div class="flex items-center">
                                    <div class="flex items-center mr-4">
                                        <input type="radio" id="comprador" value="mecanico" class="mr-2 ml-4" v-model="formCalcularPrecio.comprador" @change="calcular">
                                        <label for="comprador" class="texr-gray-700"> Mecánico(Comprador habitual) </label>
                                    
                                        <input type="radio"  id="comprador" value="particular" class="mr-2 ml-4"  v-model="formCalcularPrecio.comprador" @change="calcular">
                                        <label for="comprador" class="texr-gray-700"> Particular </label>

                                        <input type="radio"  id="comprador" value="piezas_encargado" class="mr-2 ml-4"  v-model="formCalcularPrecio.comprador" @change="calcular">
                                        <label for="comprador" class="texr-gray-700"> Piezas encargado </label>
                                     </div>
                                </div>
                            </div>

                        </div>
                        <div v-if="formCalcularPrecio.familia && formCalcularPrecio.comprador && formCalcularPrecio.precioNeto" class="mt-8">
                            <h2 class="text-2xl font-bold mb-4">Resultado:</h2>
                            <div class="bg-gray-100 p-4 rounded-md">
                                <p><strong>Familia:</strong> {{ precios.find(p => p.id === formCalcularPrecio.familia)?.familia }}</p>
                                <p><strong>Tipo de Comprador:</strong> {{ formCalcularPrecio.comprador === 'mecanico' ? 'Mecánico (Comprador habitual)' : formCalcularPrecio.comprador === 'particular' ? 'Particular' : 'Piezas encargado' }}</p>
                                <!-- <p><strong>Intervalo Automático:</strong> {{ formCalcularPrecio.intervalo ? formCalcularPrecio.intervalo + '€' : 'No calculado' }}</p> -->
                                <p><strong>Precio Neto:</strong> {{ formCalcularPrecio.precioNeto }}€</p>
                                <p><strong>Precio + Intervalo:</strong> {{ formCalcularPrecio.precioNeto && formCalcularPrecio.intervalo ? (parseFloat(formCalcularPrecio.precioNeto) + parseFloat(formCalcularPrecio.intervalo)).toFixed(2) + '€' : 'No calculado' }}</p>
                                <p><strong>IVA:</strong> {{ formCalcularPrecio.iva }}%</p>
                                <p><strong>Precio Final con IVA:</strong> {{ formCalcularPrecio.precio_final ? formCalcularPrecio.precio_final + '€' : 'Pendiente' }}</p>
                            </div>
                            
                            <div class="mb-4 mt-4 flex justify-end">
                                <button @click="limpiar" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Restablecer valores
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="modalCrearFamiliaPrecios" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full w-[95vw]">
                            <form @submit.prevent="sendFormCrearFamiliaPrecios">
                                <div class="bg-white px-8 pt-8 pb-6 sm:p-10 sm:pb-6">
                                    <div>
                                        <div>
                                            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-4" id="modal-title">
                                                Crear FamiliaPrecios
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-6">
                                                <div class="mb-4">
                                                    <label for="familia" class="block text-gray-700 text-sm font-bold mb-2">Familia:</label>
                                                    <input type="text" id="familia" v-model="formCreateFamiliaPrecios.familia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.familia" class="text-red-500 text-xs italic">{{ errores.familia }}</div>
                                                </div>
                                                <div class="mb-4 grid md:grid-cols-3 sm:grid-cols-3 gap-6">
                                                    <div class="mb-4">
                                                        <label for="intervalo_1" class="block text-gray-700 text-sm font-bold mb-2">Mecánico:</label>
                                                        <input type="text" id="intervalo_1" v-model="formCreateFamiliaPrecios.intervalo_1"
                                                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <div v-if="errores.intervalo_1" class="text-red-500 text-xs italic">{{ errores.intervalo_1 }}</div>
                                                    </div>
                                                    <div class="mb-4">
                                                        <label for="intervalo_2" class="block text-gray-700 text-sm font-bold mb-2">Particular:</label>
                                                        <input type="text" id="intervalo_2" v-model="formCreateFamiliaPrecios.intervalo_2"
                                                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <div v-if="errores.intervalo_2" class="text-red-500 text-xs italic">{{ errores.intervalo_2 }}</div>
                                                    </div>
                                                    <div class="mb-4">
                                                        <label for="intervalo_3" class="block text-gray-700 text-sm font-bold mb-2">Piezas encargado:</label>
                                                        <input type="text" id="intervalo_3" v-model="formCreateFamiliaPrecios.intervalo_3"
                                                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <div v-if="errores.intervalo_3" class="text-red-500 text-xs italic">{{ errores.intervalo_3 }}</div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Familia de precios
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="modalCrearFamiliaPrecios = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div v-if="modalEliminarFamiliaPrecios" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full w-[95vw]">
                            <div class="bg-white px-8 pt-8 pb-6 sm:p-10 sm:pb-6">
                                <div>
                                    <div>
                                        <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-4" id="modal-title">
                                            Eliminar Familia de Precios
                                        </h3>
                                        <form @submit.prevent="sendFormEliminarFamiliaPrecios">
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-6 flex justify-between py-2">
                                                <div class="">
                                                    <label for="precio" class="block text-gray-700 text-lg font-bold mb-2">Familia:</label>
                                                    <select id="precio" v-model="FormEliminarFamiliaPrecios.precio_id" class="shadow appearance-none border rounded w-full py-2  text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option v-for="precio in precios" :key="precio.id" :value="precio.id">{{ precio.familia }}</option>
                                                    </select>
                                                </div>
                                                <div class="mt-8">
                                                    <button type="submit" class="w-full rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:w-full sm:text-sm">
                                                        Eliminar familia
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button"
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                    @click="modalEliminarFamiliaPrecios = false">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.customize-table {
    --easy-table-border: 1px solid #e5e7eb;
    --easy-table-row-border: 1px solid #f3f4f6;
    --easy-table-header-font-size: 14px;
    --easy-table-header-font-weight: 600;
    --easy-table-header-font-color: #374151;
    --easy-table-header-background-color: #f9fafb;
    --easy-table-row-font-size: 14px;
    --easy-table-row-font-color: #374151;
    --easy-table-row-background-color: #ffffff;
    --easy-table-row-hover-background-color: #f3f4f6;
    --easy-table-row-hover-font-color: #374151;
    --easy-table-row-border-color: #f3f4f6;
    --easy-table-loading-mask-background-color: #ffffff;
    --easy-table-loading-mask-opacity: 0.5;
    --easy-table-scrollbar-track-color: #f1f5f9;
    --easy-table-scrollbar-color: #cbd5e1;
    --easy-table-scrollbar-width: 6px;
    --easy-table-scrollbar-height: 6px;

    /* Espaciado entre filas */
    --easy-table-row-padding: 16px 12px;
    --easy-table-row-height: 90px;
}

/* Espaciado adicional entre filas */
.customize-table .easy-table-row {
    margin-bottom: 8px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Hover con más espaciado */
.customize-table .easy-table-row:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
}

/* Asegurar que el menú desplegable aparezca por encima */
/* .easy-data-table {
    position: relative;
    z-index: 1;
} */

/* Menú desplegable con z-index alto */
[data-headlessui-state="open"] {
    z-index: 9999 !important;
}

/* Contenedor del menú */
.relative.inline-block {
    position: relative;
    z-index: 50;
}
</style>
