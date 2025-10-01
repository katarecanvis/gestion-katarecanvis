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
const mensajeExito =  computed(() => page.props.flash?.success);
const mensajeError =  computed(() => page.props.flash?.error);
const mensajeExitoToast =  computed(() => page.props.flash?.successToast);


const errores = ref('');
const erroresEditarVale = ref('');
const erroresEditarEstadoVale = ref('');

const searchQuery = ref('')
const modalCrearVale = ref(false)
const EstadoshowModalEditar = ref(false)
const EstadoshowModalEliminar = ref(false)
const EstadoshowModalEstado = ref(false)

// Datos de ejemplo para vales de crédito
const valesData = computed(() => page.props?.valesData ?? []);

// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Cliente', value: 'nombre_cliente', sortable: true },
    { text: 'Telefono', value: 'telefono', sortable: true },
    { text: 'Cantidad inicial', value: 'cantidad_inicial', sortable: true },
    { text: 'Cantidad actual', value: 'cantidad_actual', sortable: true },
    { text: 'Fecha Creación', value: 'fecha_creacion', sortable: true },
    { text: 'Fecha Vencimiento', value: 'fecha_vencimiento', sortable: true },
    { text: 'Estado', value: 'estado_vale', sortable: true },
    { text: 'Descripción', value: 'descripcion', sortable: true },
    { text: 'Codigo vale', value: 'codigo_vale', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];


function eurosToCents(value) {
    if (value === null || value === undefined) return 0;
    const normalized = String(value).replace(',', '.').trim();
    const num = parseFloat(normalized);
    if (Number.isNaN(num)) return 0;
    return Math.round(num * 100);
}

function centsToEuros(value){
    if (value === null || value === undefined) return 0;
    return (value / 100).toFixed(2);
}

//<------EDITAR VALE VALUES----->
//variables editar vale
const formEditarVale = reactive({
    id: '',
    nombre_cliente: '' ,
    cantidad_inicial: '' ,
    cantidad_actual: '' ,
    telefono: '' ,
    fecha_creacion: '' ,
    fecha_vencimiento: '' ,
    estado_vale: '' ,
    descripcion: '' ,
})

function showModalEditar(vale){
    EstadoshowModalEditar.value = true;
    formEditarVale.id = vale.id;
    formEditarVale.nombre_cliente = vale.nombre_cliente;
    // formEditarVale.cantidad_inicial = vale.cantidad_inicial > 0 ? vale.cantidad_inicial / 100 : vale.cantidad_inicial;
    // formEditarVale.cantidad_actual = vale.cantidad_actual > 0 ? vale.cantidad_actual / 100 : vale.cantidad_actual;
    formEditarVale.cantidad_inicial = centsToEuros(vale.cantidad_inicial)
    formEditarVale.cantidad_actual = centsToEuros(vale.cantidad_actual)
    formEditarVale.telefono = vale.telefono;
    formEditarVale.fecha_creacion = vale.fecha_creacion;
    formEditarVale.fecha_vencimiento = vale.fecha_vencimiento;
    formEditarVale.estado_vale = vale.estado_vale;
    formEditarVale.descripcion = vale.descripcion;


}

function sendFormEditarVale(){
    formEditarVale.cantidad_inicial = eurosToCents(formEditarVale.cantidad_inicial)
    formEditarVale.cantidad_actual = eurosToCents(formEditarVale.cantidad_actual)
    router.put(route('app.vales.update',formEditarVale.id), formEditarVale, {
        onSuccess: () => {
            EstadoshowModalEditar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Vale editado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEditarVale).forEach(key => formEditarVale[key] = '');
            erroresEditarVale.value = {}; // Limpiar erroresEditarVale
            mensajeError.value = '';
        },
        onError: (err) => {
            erroresEditarVale.value = err; // Aquí Inertia te pasa los erroresEditarVale de validación
            mensajeExito.value = ''; // <-- Limpia el mensaje de éxito si hay error
        },
        onFinish: () => {
            // Opcional: cualquier cosa que quieras hacer al finalizar la petición
        }
    });
}
//<------END EDITAR VALE VALUES----->


//<------ELIMINAR VALE VALUES----->
const formEliminarVale = reactive({
    id: '',
    telefono:'',
    nombre_cliente: '',
})

function showModalEliminar(vale){
    EstadoshowModalEliminar.value = true;
    formEliminarVale.id = vale.id;
    formEliminarVale.telefono = vale.telefono;
    formEliminarVale.nombre_cliente = vale.nombre_cliente;
    // console.log(vale)
}

function sendFormEliminarVale(){

    router.post(route('app.vales.delete',formEliminarVale.id), formEliminarVale, {
        onSuccess: () => {
            console.log('eliminado');
            EstadoshowModalEliminar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Vale eliminado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEliminarVale).forEach(key => formEliminarVale[key] = '');
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            errores.value = err; 
            mensajeExito.value = ''; 
            console.log(err);
        },
        onFinish: () => {
        }
    });
}
//<------END ELIMINAR VALE VALUES----->


//<------EDITAR ESTADO VALE VALUES----->
const formEditarEstado = reactive({
    id: '',
    telefono:'',
    nombre_cliente: '',
    estado_vale:'',
})

function showModalEstado(vale){
    EstadoshowModalEstado.value = true;
    formEditarEstado.id = vale.id
    formEditarEstado.telefono = vale.telefono
    formEditarEstado.nombre_cliente= vale.nombre_cliente
    formEditarEstado.estado_vale= vale.estado_vale
}

function sendFormEditarEstadoVale(vale){

    router.put(route('app.vales.update.estado',formEditarEstado.id), formEditarEstado, {
        onSuccess: () => {
            EstadoshowModalEstado.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Estado modificado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEditarEstado).forEach(key => formEditarEstado[key] = '');
            erroresEditarEstadoVale.value = {}; // Limpiar erroresEditarEstadoVale
            mensajeError.value = '';
        },
        onError: (err) => {
            erroresEditarEstadoVale.value = err; 
            mensajeExito.value = ''; 
        },
        onFinish: () => {
        }
    });
}
//<------END EDITAR ESTADO VALE VALUES----->


//<------CREAR VALE VALUES----->
//variables vales
const formCreateVale = reactive({
    nombre_cliente: '' ,
    cantidad_inicial: '' ,
    cantidad_actual: '' ,
    telefono: '' ,
    fecha_creacion: '' ,
    fecha_vencimiento: new Date(new Date().setFullYear(new Date().getFullYear() + 1)).toISOString().slice(0, 10),
    estado_vale: 'activo' ,
    descripcion: '' ,
})
//crear
function sendFormCrearVale(){
    formCreateVale.cantidad_inicial = eurosToCents(formCreateVale.cantidad_inicial)
    formCreateVale.cantidad_actual = eurosToCents(formCreateVale.cantidad_actual)
    router.post(route('app.vales.store'), formCreateVale, {
        onSuccess: () => {
            modalCrearVale.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Vale creado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCreateVale).forEach(key => formCreateVale[key] = '');
            errores.value = {}; // Limpiar errores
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
//<------END CREAR VALE VALUES----->
</script>

<template>

    <Head title="Vales de credito" />
    <AuthenticatedLayout>
        
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vales de credito</h2>
        </template>

        <div class="py-12">
            <!-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> -->
            <div class="max-w-[85%] mx-auto sm:px-6 lg:px-8">
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido {{$page.props.auth.user.name }}.</h2> -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div v-if="mensajeExito" class="bg-green-100 text-green-800 p-4 rounded mb-4 ">
                        {{ mensajeExito }}
                    </div>
                    <div class="flex justify-between items-center">
                        <h1 class="font-semibold font-medium text-2xl text-gray-800 leading-tight py-2 mb-3">
                            Gestion de vales de crédito
                        </h1>
                        <a :href="route('app.dashboard')"
                            class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 " />
                            <span>Atrás</span>
                        </a>
                    </div>
                    <hr>
                    <div class="flex justify-between mb-4 py-4">
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-1 px-4 rounded inline-flex items-center"
                            @click="modalCrearVale = true">
                            <span>Crear Vale</span>
                        </button>

                        <input type="text" v-model="searchQuery"
                            placeholder="Buscar vale...  "
                            class="w-[60%] mb-1 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div class="pb-10">
                        <!-- show-index -->
                        <EasyDataTable 
                            class="space-y-4"
                            :headers="tableHeaders" 
                            :items="valesData"
                            :search-field="['nombre_cliente', 'descripcion', 'estado_vale','telefono','estado_vale','codigo_vale']" 
                            :search-value="searchQuery"
                            :rows-per-page="10" :rows-items="[5, 10, 20, 50]" 
                            :loading="false"
                            table-class-name="customize-table " 
                            alternating
                        >
                            <template #item-cantidad_inicial="item">
                                <span class="font-semibold text-emerald-600">{{ (item.cantidad_inicial / 100).toFixed(2)}}€</span>
                            </template>

                            <template #item-cantidad_actual="item">
                                <span class="font-semibold text-green-600">{{ (item.cantidad_actual / 100).toFixed(2)}}€</span>
                            </template>

                            <template #item-fecha_creacion="item">
                                {{ new Date(item.fecha_creacion).toLocaleDateString('es-ES') }}
                            </template>
                            
                            <template #item-fecha_vencimiento="item">
                                {{ new Date(item.fecha_vencimiento).toLocaleDateString('es-ES') }}
                            </template>

                            <template #item-estado_vale="item">
                                <!-- 
                                    :class="{
                                        'clase-siempre': true,
                                        'clase-condicional': item.condicion === true,
                                        'otra-clase': otraCondicion
                                    }" 
                                -->
                                <span :class="{
                                    'px-2 py-1 rounded-full text-xs font-medium': true,
                                    'bg-green-100 text-green-800': item.estado_vale === 'activo',
                                    'bg-yellow-100 text-yellow-800': item.estado_vale === 'usado',
                                    'bg-red-100 text-red-800': item.estado_vale === 'vencido'
                                }
                                    ">
                                    {{ item.estado_vale }}
                                </span>
                            </template>

                            <template #item-actions="item" class="py-8 ">
                                <Menu as="div" class="relative inline-block z-40 py-5">
                                    <MenuButton
                                        class="bg-indigo-200 text-gray hover:text-gray-300  hover:bg-indigo-900 inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-xs inset-ring-1 inset-ring-gray-300 hover:bg-gray-50">
                                            Opciones
                                        <ChevronDownIcon class="-mr-1 size-5 text-gray-400" aria-hidden="true" />
                                    </MenuButton>

                                    <transition 
                                        enter-active-class="transition ease-out duration-100"
                                        enter-from-class="transform opacity-0 scale-95"
                                        enter-to-class="transform opacity-100 scale-100"
                                        leave-active-class="transition ease-in duration-75"
                                        leave-from-class="transform opacity-100 scale-100"
                                        leave-to-class="transform opacity-0 scale-95"
                                    >
                                        <MenuItems
                                            class="absolute right-0  mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg outline-1 outline-black/5"
                                        >
                                            <div class="py-1">
                                                
                                                <MenuItem>
                                                    <button @click="showModalEditar(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Editar
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="showModalEstado(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                        Cambiar estado
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="showModalEliminar(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                        Eliminar
                                                    </button>
                                                </MenuItem>

                                                <a 
                                                    :href="route('app.vale.imprimir', item.id)" 
                                                    target="_blank"
                                                    class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200"
                                                >
                                                    Imprimir
                                                </a>
                                                
                                            </div>
                                        </MenuItems>
                                    </transition>
                                </Menu>
                            </template>
                        </EasyDataTable>
                    </div>
                </div>

                <div v-if="EstadoshowModalEditar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form @submit.prevent="sendFormEditarVale">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Modificar Vale
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formEditarVale.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.nombre_cliente" class="text-red-500 text-xs italic">{{erroresEditarVale.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                    <input type="text" id="telefono" v-model="formEditarVale.telefono"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.telefono" class="text-red-500 text-xs italic">{{erroresEditarVale.telefono }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad_inicial"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad Inicial:</label>
                                                    <input type="text" id="cantidad_inicial" v-model="formEditarVale.cantidad_inicial"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.cantidad_inicial" class="text-red-500 text-xs italic">{{erroresEditarVale.cantidad_inicial }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad_actual"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad actual:</label>
                                                    <input type="text" id="cantidad_actual" v-model="formEditarVale.cantidad_actual"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.cantidad_actual" class="text-red-500 text-xs italic">{{erroresEditarVale.cantidad_actual }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="estado_vale"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado Vale:</label>
                                                    <select id="estado_vale" v-model="formEditarVale.estado_vale"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="activo" selected>Activo</option>
                                                        <option value="usado">Usado</option>
                                                        <option value="vencido">Vencido</option>
                                                    </select>
                                                    <div v-if="erroresEditarVale.estado_vale" class="text-red-500 text-xs italic">{{erroresEditarVale.estado_vale }}</div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <label for="fecha_creacion"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Fecha
                                                        Creación:</label>
                                                    <input type="date" id="fecha_creacion" v-model="formEditarVale.fecha_creacion"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.fecha_creacion" class="text-red-500 text-xs italic">{{erroresEditarVale.fecha_creacion }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="fecha_vencimiento"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Fecha
                                                        Vencimiento:</label>
                                                    <input type="date" id="fecha_vencimiento" v-model="formEditarVale.fecha_vencimiento"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarVale.fecha_vencimiento" class="text-red-500 text-xs italic">{{erroresEditarVale.fecha_vencimiento }}</div>
                                                </div>
                                            
                                            </div>
                                            <div class="mb-4">
                                                <label for="descripcion"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Descripción:</label>
                                                <textarea id="descripcion" v-model="formEditarVale.descripcion"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                                <div v-if="erroresEditarVale.descripcion" class="text-red-500 text-xs italic">{{erroresEditarVale.descripcion }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar vale
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadoshowModalEditar = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>

                <div v-if="EstadoshowModalEliminar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form @submit.prevent="sendFormEliminarVale">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div
                                            class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <!-- Heroicon name: outline/exclamation-triangle -->
                                            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Eliminar vale
                                            </h3>
                                            <div class="mt-2">
                                                <p class=" text-gray-500">
                                                    ¿Estás seguro de que quieres eliminar el vale del cliente <span class="font-bold text-black">{{formEliminarVale.nombre_cliente}}</span> con teléfono <span class="font-bold text-black">{{formEliminarVale.telefono}}</span>?<br> Esta acción no se puede deshacer.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Eliminar vale
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadoshowModalEliminar = false">
                                        No eliminar vale
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div v-if="EstadoshowModalEstado" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form @submit.prevent="sendFormEditarEstadoVale">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar estado vale del cliente {{ formEditarEstado.nombre_cliente }}
                                            </h3>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4 mt-4">
                                                <div class="mb-4">
                                                    <select id="estado_vale" v-model="formEditarEstado.estado_vale"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="activo" selected>Activo</option>
                                                        <option value="usado">Usado</option>
                                                        <option value="vencido">Vencido</option>
                                                    </select>
                                                    <div v-if="erroresEditarEstadoVale.estado_vale" class="text-red-500 text-xs italic">{{erroresEditarEstadoVale.estado_vale }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar estado
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadoshowModalEstado = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div v-if="modalCrearVale" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <form @submit.prevent="sendFormCrearVale">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Crear Vale
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formCreateVale.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.nombre_cliente" class="text-red-500 text-xs italic">{{errores.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                    <input type="text" id="telefono" v-model="formCreateVale.telefono"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.telefono" class="text-red-500 text-xs italic">{{errores.telefono }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad_inicial"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad Inicial:</label>
                                                    <input type="text" id="cantidad_inicial" v-model="formCreateVale.cantidad_inicial"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.cantidad_inicial" class="text-red-500 text-xs italic">{{errores.cantidad_inicial }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad_actual"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad actual:</label>
                                                    <input type="text" id="cantidad_actual" v-model="formCreateVale.cantidad_actual"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.cantidad_actual" class="text-red-500 text-xs italic">{{errores.cantidad_actual }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="estado_vale"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado Vale:</label>
                                                    <select id="estado_vale" v-model="formCreateVale.estado_vale"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="activo" selected>Activo</option>
                                                        <option value="usado">Usado</option>
                                                        <option value="vencido">Vencido</option>
                                                    </select>
                                                    <div v-if="errores.estado_vale" class="text-red-500 text-xs italic">{{errores.estado_vale }}</div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="fecha_creacion"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Fecha
                                                        Creación:</label>
                                                    <input type="date" id="fecha_creacion" v-model="formCreateVale.fecha_creacion"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.fecha_creacion" class="text-red-500 text-xs italic">{{errores.fecha_creacion }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="fecha_vencimiento"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Fecha
                                                        Vencimiento:</label>
                                                    <input type="date" id="fecha_vencimiento" v-model="formCreateVale.fecha_vencimiento"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.fecha_vencimiento" class="text-red-500 text-xs italic">{{errores.fecha_vencimiento }}</div>
                                                </div>
                                            
                                            </div>
                                            <div class="mb-4">
                                                <label for="descripcion"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Descripción:</label>
                                                <textarea id="descripcion" v-model="formCreateVale.descripcion"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                                <div v-if="errores.descripcion" class="text-red-500 text-xs italic">{{errores.descripcion }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear vale
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="modalCrearVale = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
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
