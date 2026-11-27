<script setup>
import { ref, computed, reactive } from 'vue';
import CamposAlbaran from '@/Pages/Abonos/CamposAlbaran.vue';
import AlbaranListado from '@/Pages/Abonos/AlbaranListado.vue';
import SelectorTiendaPedido from '@/Pages/Pedidos/SelectorTiendaPedido.vue';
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

const tiendas = computed(() => page.props.tiendas);
const proveedores =  computed(() => page.props.proveedores);

const errores = ref({});
const erroresEditarAbono = ref({});
const erroresEditarEstadoAbono = ref('');

const searchQuery = ref('')
const filtroTienda = ref('');
const opcionesFiltro = computed(() => filtroTienda.value
    ? [{ field: 'tienda_visible', comparison: '=', criteria: filtroTienda.value }]
    : []);
const modalCrearAbono = ref(false)
const EstadoshowModalEditar = ref(false)
const EstadoshowModalEliminar = ref(false)
const EstadoshowModalEstado = ref(false)

// Datos de ejemplo para vales de crédito
const garantiaDataUnfiltered = computed(() => page.props?.abonosData ?? []);
const abonosData = computed(() => {
  return garantiaDataUnfiltered.value.map(abono => ({
    ...abono,
    tienda_visible: abono.tienda ?? 'Sin asignar',
    usuario_registra: abono.user ? abono.user.name : 'N/A' // Ajusta 'name' al atributo correcto del modelo User
  }));
});

// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Referencia', value: 'referencia', sortable: true },
    { text: 'Proveedor', value: 'proveedor', sortable: true },
    { text: 'Cantidad', value: 'cantidad', sortable: true },
    { text: 'Estado', value: 'estado', sortable: true },
    { text: 'Valor del casco', value: 'valor_casco', sortable: true },
    { text: 'Usuario registra', value: 'usuario_registra', sortable: true },
    { text: 'Tienda', value: 'tienda_visible', sortable: true },
    { text: 'Fecha de registro', value: 'created_at', sortable: true },
    { text: 'Albarán', value: 'albaran' },
    { text: 'Acciones', value: 'actions', sortable: false }
];

const formatoFechaRegistro = new Intl.DateTimeFormat('es-ES', {
    day: '2-digit', month: '2-digit', year: 'numeric',
});

function rutaAlbaran(id) {
    return route('admin.abono.albaran', { abono: id });
}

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



//<------EDITAR ABONOS VALUES----->
//variables editar vale
const formEditarAbono = reactive({
    id: '',
    referencia: '' ,     
    proveedor: '' ,     
    cantidad: '' ,
    estado: '' ,
    valor_casco: '' ,
    tienda: '',
    foto_albaran: null,
})

const abonoEnEdicion = ref(null);

function showModalEditar(item){
    abonoEnEdicion.value = item;
    erroresEditarAbono.value = {};
    formEditarAbono.tienda = item.tienda ?? '';
    formEditarAbono.foto_albaran = null;
    EstadoshowModalEditar.value = true;
    formEditarAbono.id = item.id;
    formEditarAbono.referencia = item.referencia     
    formEditarAbono.proveedor = item.proveedor     
    formEditarAbono.cantidad = item.cantidad
    formEditarAbono.estado = item.estado ,
    formEditarAbono.valor_casco = centsToEuros(item.valor_casco)
}

function sendFormEditarAbono(){
    const payload = {
        ...formEditarAbono,
        valor_casco: eurosToCents(formEditarAbono.valor_casco)
    };

    router.post(route('admin.abono.update',payload.id), payload, {
        forceFormData: true,
        onSuccess: () => {
            EstadoshowModalEditar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Abono editado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEditarAbono).forEach(key => formEditarAbono[key] = '');
            formEditarAbono.foto_albaran = null;
            erroresEditarAbono.value = {}; // Limpiar erroresEditarAbono
            mensajeError.value = '';
        },
        onError: (err) => {
            erroresEditarAbono.value = err; // Aquí Inertia te pasa los erroresEditarAbono de validación
            mensajeExito.value = ''; // <-- Limpia el mensaje de éxito si hay error
        },
        onFinish: () => {
            // Opcional: cualquier cosa que quieras hacer al finalizar la petición
        }
    });
}
//<------END EDITAR ABONOS VALUES----->


//<------ELIMINAR VALE VALUES----->
const formEliminarAbono = reactive({
    id: '',
})

function showModalEliminar(item){
    EstadoshowModalEliminar.value = true;
    formEliminarAbono.id = item.id;
}

function sendFormEliminarAbono(){
    router.post(route('admin.abono.destroy', formEliminarAbono.id), formEliminarAbono, {
        onSuccess: () => {
            EstadoshowModalEliminar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success', 
                title: mensajeExitoToast.value ?? 'Abono eliminado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEliminarAbono).forEach(key => formEliminarAbono[key] = '');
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
//<------END ELIMINAR VALE VALUES----->


//<------EDITAR ESTADO VALE VALUES----->
const formEditarEstado = reactive({
    id: '',
    estado: '' ,
})

function showModalEstado(item){
    EstadoshowModalEstado.value = true;
    formEditarEstado.id = item.id
    formEditarEstado.estado = item.estado
}

function sendFormEditarEstadoAbono(){
    router.post(route('admin.abono.update.estado',formEditarEstado.id), formEditarEstado, {
        onSuccess: () => {
            EstadoshowModalEstado.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',  
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Estado modificado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            
            Object.keys(formEditarEstado).forEach(key => formEditarEstado[key] = '');
            erroresEditarEstadoAbono.value = {}; 
            mensajeError.value = '';
        },

        onError: (err) => {
            erroresEditarEstadoAbono.value = err; 
            mensajeExito.value = ''; 
        },

        onFinish: () => {
        }

    });
}
//<------END EDITAR ESTADO VALE VALUES----->


//<------CREAR Abono VALUES----->
const formCreateAbono = reactive({
    referencia: '' ,     
    proveedor: '' ,     
    cantidad: '' ,
    estado: 0 ,
    valor_casco: '' ,
    tienda: '',
    foto_albaran: null,
})

//crear
function sendFormCrearAbono(){

    const payload = {
        ...formCreateAbono,
        valor_casco: eurosToCents(formCreateAbono.valor_casco)
    };

    router.post(route('admin.abono.store'), payload, {
        forceFormData: true,
        onSuccess: () => {
            modalCrearAbono.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Abono creado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCreateAbono).forEach(key => formCreateAbono[key] = '');
            formCreateAbono.estado = 0 ;
            formCreateAbono.foto_albaran = null;
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            console.log(err);
            errores.value = err; 
            mensajeExito.value = ''; 
        },
        onFinish: () => {
        }
    });
}
//<------END CREAR Abono VALUES----->
</script>

<template>

    <Head title="Abonos" />
    <AuthenticatedLayout>
        
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Abonos</h2>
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
                            Gestion de abonos
                        </h1>
                        <a :href="route('admin.dashboard')"
                            class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 " />
                            <span>Atrás</span>
                        </a>
                    </div>
                    <hr>
                    <div class="mb-4 flex flex-col items-start gap-3 py-4 md:flex-row md:items-end md:justify-between">
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-1 px-4 rounded inline-flex shrink-0 items-center"
                            @click="modalCrearAbono = true">
                            <span>Crear abono</span>
                        </button>

                        <div class="grid w-full grid-cols-1 gap-2 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:w-3/5 md:gap-3">
                            <label class="space-y-1 text-sm font-medium text-gray-700">
                                <span>Tienda</span>
                                <SelectorTiendaPedido v-model="filtroTienda" filtro />
                            </label>
                            <label class="space-y-1 text-sm font-medium text-gray-700">
                                <span>Buscar abono</span>
                                <input v-model="searchQuery" type="search" placeholder="Buscar abono…"
                                    class="w-full rounded border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">
                            </label>
                        </div>
                    </div>

                    <div class="pb-10">
                        <!-- show-index -->
                        <EasyDataTable 
                            class="space-y-4"
                            :headers="tableHeaders" 
                            :items="abonosData"
                            :search-field="['referencia','proveedor','cantidad','estado','valor_casco','tienda_visible']"
                            :search-value="searchQuery"
                            :filter-options="opcionesFiltro"
                            :rows-per-page="10" :rows-items="[5, 10, 20, 50]" 
                            :loading="false"
                            table-class-name="customize-table " 
                            alternating
                        >
                      
                            <template #item-valor_casco="item">
                                <span class="font-semibold text-green-600">{{ (item.valor_casco / 100).toFixed(2)}}€</span>
                            </template>

                            <template #item-created_at="item">
                                <span class="whitespace-nowrap">
                                    {{ item.created_at ? formatoFechaRegistro.format(new Date(item.created_at)) : '—' }}
                                </span>
                            </template>

                            <template #item-albaran="item">
                                <AlbaranListado :key="item.id" :abono="item" prefijo-ruta="admin" />
                            </template>
                            
                         
                            <template #item-estado="item">
                                <!-- 
                                    :class="{
                                        'clase-siempre': true,
                                        'clase-condicional': item.condicion === true,
                                        'otra-clase': otraCondicion
                                    }" 
                                -->
                                <span :class="{
                                    'px-2 py-1 rounded-full text-xs font-medium': true,
                                    'bg-green-100 text-green-800': item.estado === 1,
                                    'bg-red-100 text-red-800': item.estado === 0
                                }
                                    ">
                                    {{ item.estado === 0 ? 'Pendiente' : 'Confirmado' }}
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
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full w-[95vw]">
                            <form @submit.prevent="sendFormEditarAbono">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Modificar Abono
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="referencia"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Referencia:</label>
                                                    <input type="text" id="referencia" v-model="formEditarAbono.referencia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarAbono.referencia" class="text-red-500 text-xs italic">{{ erroresEditarAbono.referencia }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <input type="text" id="proveedor" v-model="formEditarAbono.proveedor"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarAbono.proveedor" class="text-red-500 text-xs italic">{{ erroresEditarAbono.proveedor }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad:</label>
                                                    <input type="number" id="cantidad" v-model="formEditarAbono.cantidad"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarAbono.cantidad" class="text-red-500 text-xs italic">{{ erroresEditarAbono.cantidad }}</div>
                                                </div>
                                           
                                                <div class="mb-4">
                                                    <label for="valor_casco"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Valor del Casco:</label>
                                                    <input type="text" id="valor_casco" v-model="formEditarAbono.valor_casco"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarAbono.valor_casco" class="text-red-500 text-xs italic">{{ erroresEditarAbono.valor_casco }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="estado"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado:</label>
                                                    <select id="estado" v-model="formEditarAbono.estado"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="0">Pendiente</option>
                                                        <option value="1">Confirmado</option>
                                                    </select>
                                                    <div v-if="erroresEditarAbono.estado" class="text-red-500 text-xs italic">{{ erroresEditarAbono.estado }}</div>
                                                </div>

                                                <CamposAlbaran id="editar-abono" :tiendas="tiendas"
                                                    v-model:tienda="formEditarAbono.tienda"
                                                    v-model:archivo="formEditarAbono.foto_albaran"
                                                    :tienda-obligatoria="Boolean(abonoEnEdicion.tienda)"
                                                    :albaran="abonoEnEdicion.tiene_albaran ? rutaAlbaran(abonoEnEdicion.id) : ''"
                                                    :albaran-es-imagen="abonoEnEdicion.albaran_es_imagen"
                                                    :errores="erroresEditarAbono" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar Abono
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
                            <form @submit.prevent="sendFormEliminarAbono">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div
                                            class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>
                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Eliminar Abono
                                            </h3>
                                            <div class="mt-2">
                                                <p class=" text-gray-500">
                                                    ¿Estás seguro de que quieres eliminar el abono?
                                                    Esta acción no se puede deshacer.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Eliminar abono
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadoshowModalEliminar = false">
                                        No eliminar abono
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
                            <form @submit.prevent="sendFormEditarEstadoAbono">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar estado 
                                            </h3>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4 mt-4">
                                                <div class="mb-4">
                                                    <select id="estado" v-model="formEditarEstado.estado"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="0">Pendiente</option>
                                                        <option value="1">Confirmado</option>
                                                    </select>
                                                    <div v-if="erroresEditarEstadoAbono.estado" class="text-red-500 text-xs italic">{{erroresEditarEstadoAbono.estado }}</div>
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

                <div v-if="modalCrearAbono" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full w-[95vw]">
                            <form @submit.prevent="sendFormCrearAbono">
                                <div class="bg-white px-8 pt-8 pb-6 sm:p-10 sm:pb-6">
                                    <div>
                                        <div>
                                            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-4" id="modal-title">
                                                Crear Abono
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-6">
                                                <div class="mb-4">
                                                    <label for="referencia"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Referencia:</label>
                                                    <input type="text" id="referencia" v-model="formCreateAbono.referencia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.referencia" class="text-red-500 text-xs italic">{{ errores.referencia }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <select id="proveedor" v-model="formCreateAbono.proveedor"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona un proveedor</option>
                                                        <option v-for="proveedor in proveedores" :key="proveedor" :value="proveedor">
                                                            {{ proveedor }}
                                                        </option>
                                                    </select>
                                                    <div v-if="errores.proveedor" class="text-red-500 text-xs italic">{{ errores.proveedor }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="cantidad"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Cantidad:</label>
                                                    <input type="number" id="cantidad" v-model="formCreateAbono.cantidad"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.cantidad" class="text-red-500 text-xs italic">{{ errores.cantidad }}</div>
                                                </div>
                                               
                                                <div class="mb-4">
                                                    <label for="valor_casco"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Valor Casco (€):</label>
                                                    <input type="number" id="valor_casco" v-model="formCreateAbono.valor_casco"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" step="0.01">
                                                    <div v-if="errores.valor_casco" class="text-red-500 text-xs italic">{{ errores.valor_casco }}</div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="estado"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado:</label>
                                                    <select id="estado" v-model="formCreateAbono.estado"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="0">Pendiente</option>
                                                        <option value="1">Confirmado</option>
                                                    </select>
                                                    <div v-if="errores.estado" class="text-red-500 text-xs italic">{{ errores.estado }}</div>
                                                </div>

                                                <CamposAlbaran id="crear-abono" :tiendas="tiendas"
                                                    v-model:tienda="formCreateAbono.tienda"
                                                    v-model:archivo="formCreateAbono.foto_albaran"
                                                    tienda-obligatoria
                                                    :errores="errores" />
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Abono
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="modalCrearAbono = false; formCreateAbono.foto_albaran = null; errores = {}">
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
