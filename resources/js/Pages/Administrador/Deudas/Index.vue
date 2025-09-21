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
const erroresEditarDeuda = ref('');
const erroresEditarEstadoDeuda = ref('');

const searchQuery = ref('')
const modalCrearDeuda = ref(false)
const EstadomodalShowDProducts = ref(false)
const EstadoshowModalEditar  = ref(false)

// const EstadoshowModalProductos = ref(false)
// Datos de ejemplo para vales de crédito
// const deudasData = computed(() => page.props?.deudasData ?? []);
const deudasDataUnfiltered =  computed(() => page.props?.deudasData ?? []);
const deudasData = computed(() => {
    return deudasDataUnfiltered.value.map(item => ({
        ...item,
        usuario_registra: item.user ? item.user.name : 'N/A' // Ajusta 'name' al atributo correcto del modelo User
    }))
});

// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Cliente', value: 'nombre_cliente', sortable: true },
    { text: 'Telefono', value: 'telefono', sortable: true },
    { text: 'Cantidad inicial', value: 'cantidad_inicial', sortable: true },
    { text: 'Cantidad actual', value: 'cantidad_actual', sortable: true },
    { text: 'Fecha Creación', value: 'fecha_creacion', sortable: true },
    // { text: 'Fecha Vencimiento', value: 'fecha_vencimiento', sortable: true },
    { text: 'Estado', value: 'estado_deuda', sortable: true },
    { text: 'Descripción', value: 'descripcion', sortable: true },
    { text: 'Registrado por', value: 'usuario_registra', sortable: true },
    { text: 'Productos', value: 'productos', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];



//<------EDITAR DEUDA VALUES----->
//variables editar deuda
const formEditarDeuda = reactive({
    id:'',
    nombre_cliente: '' ,
    cantidad_inicial: '' ,
    cantidad_actual: '' ,
    telefono: '' ,
    estado_deuda: 'activa' ,
    productos: [] ,
    descripcion: '' ,
})

function showModalEditar(item){
    EstadoshowModalEditar.value = true;
    formEditarDeuda.id = item.id;
    formEditarDeuda.nombre_cliente = item.nombre_cliente;
    formEditarDeuda.cantidad_inicial = item.cantidad_inicial;
    formEditarDeuda.cantidad_actual = item.cantidad_actual;
    formEditarDeuda.telefono = item.telefono;
    formEditarDeuda.estado_deuda = item.estado_deuda;
    // Convertir productos de céntimos a euros para la vista
    formEditarDeuda.productos = item.productos.map(p => ({
        ...p,
        precio_unitario_eur: (p.precio_unitario / 100).toFixed(2), // Convertir a euros para vista
        precio_unitario: p.precio_unitario, // Mantener en céntimos internamente
        subtotal: p.subtotal // Mantener en céntimos
    }));
    formEditarDeuda.descripcion = item.descripcion;
}

function addProductoEditar() {
    formEditarDeuda.productos.push({ 
        cantidad: 1, 
        producto: '', 
        precio_unitario_eur: '', 
        precio_unitario: 0, 
        subtotal: 0, 
        estado_producto: 'pendiente' 
    });
    recalcTotalesEditar();
}

function recalcSubtotalEditar(index) {
    const p = formEditarDeuda.productos[index];
    const cantidad = Number(p.cantidad) || 0;
    const unitCents = eurosToCents(p.precio_unitario_eur);
    p.precio_unitario = unitCents; // guardar en céntimos
    p.subtotal = cantidad * unitCents; // céntimos
    recalcTotalesEditar();
}

function recalcTotalesEditar() {
    const total = formEditarDeuda.productos.reduce((acc, p) => acc + (Number(p.subtotal) || 0), 0);
    formEditarDeuda.cantidad_inicial = total;
    formEditarDeuda.cantidad_actual = total;
}

function recalcularPagado(producto, indice){
    const totalInicial = formEditarDeuda.productos.reduce((acc, p) => acc + (Number(p.subtotal) || 0), 0);
    let totalPagado = 0;
    formEditarDeuda.productos.forEach(p => {
        if (p.estado_producto === 'pagado') {
            totalPagado += Number(p.subtotal) || 0;
        }
    });
    formEditarDeuda.cantidad_actual = totalInicial - totalPagado;
    // También actualizar cantidad_inicial si es necesario
    formEditarDeuda.cantidad_inicial = totalInicial;
}

function removeProductoEditar(index){
    formEditarDeuda.productos.splice(index, 1);
    recalcTotalesEditar();
}

function sendformEditarDeuda(){
    const payload = {
        ...formEditarDeuda,
        productos: formEditarDeuda.productos.map(p => ({
            cantidad: Number(p.cantidad) || 0,
            producto: p.producto,
            subtotal: Number(p.subtotal) || 0, // céntimos
            estado_producto: p.estado_producto,
            precio_unitario: Number(p.precio_unitario) || 0, // céntimos
        })),
        cantidad_inicial: Number(formEditarDeuda.cantidad_inicial) || 0,
        cantidad_actual: Number(formEditarDeuda.cantidad_actual) || 0,
    };

    router.put(route('admin.deuda.update',formEditarDeuda.id), payload, {
        onSuccess: () => {
            EstadoshowModalEditar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Pedido modificado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            // Limpiar formulario correctamente
            Object.keys(formEditarDeuda).forEach(key => {
                if (key === 'productos') {
                    formEditarDeuda.productos = []
                } else if (key === 'estado_deuda') {
                    formEditarDeuda[key] = 'activa'
                } else {
                    formEditarDeuda[key] = ''
                }
            });
            erroresEditarDeuda.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            erroresEditarDeuda.value = err; // Aquí Inertia te pasa los errores de validación
            mensajeExito.value = ''; // Limpia el mensaje de éxito si hay error
        },
        onFinish: () => {
            // Opcional: cualquier cosa que quieras hacer al finalizar la petición
        }
    });
}
//<------END EDITAR VALE VALUES----->




    
//<------MOSTRAR PRODUCTS  VALUES----->
//variables editar deuda
const formVerProductosDeuda = reactive({
    id:'',
    nombre_cliente: '' ,
    cantidad_inicial: '' ,
    cantidad_actual: '' ,
    telefono: '' ,
    estado_deuda: 'activa' ,
    productos: [] ,
    descripcion: '' ,
})

function modalShowDProducts(item){
    EstadomodalShowDProducts.value = true;

    formVerProductosDeuda.id = item.id;
    formVerProductosDeuda.nombre_cliente = item.nombre_cliente;
    formVerProductosDeuda.cantidad_inicial = item.cantidad_inicial;
    formVerProductosDeuda.cantidad_actual = item.cantidad_actual;
    formVerProductosDeuda.telefono = item.telefono;
    formVerProductosDeuda.estado_deuda = item.estado_deuda;
    // Convertir productos de céntimos a euros para la vista
    formVerProductosDeuda.productos = item.productos.map(p => ({
        ...p,
        precio_unitario_eur: (p.precio_unitario / 100).toFixed(2), // Convertir a euros para vista
        precio_unitario: p.precio_unitario, // Mantener en céntimos internamente
        subtotal: p.subtotal // Mantener en céntimos
    }));
    formVerProductosDeuda.descripcion = item.descripcion;
}


const formCreateDeuda = reactive({
    nombre_cliente: '' ,
    cantidad_inicial: '' ,
    cantidad_actual: '' ,
    telefono: '' ,
    estado_deuda: 'activa' ,
    productos: [] ,
    descripcion: '' ,
})

function addProducto() {
    formCreateDeuda.productos.push({ cantidad: 1, producto: '', precio_unitario_eur: '', precio_unitario: 0, subtotal: 0, estado_producto: 'pendiente' });
    recalcTotales();
}

function removeProducto(index){
    formCreateDeuda.productos.splice(index, 1);
    recalcTotales();
}

function eurosToCents(value) {
    if (value === null || value === undefined) return 0;
    const normalized = String(value).replace(',', '.').trim();
    const num = parseFloat(normalized);
    if (Number.isNaN(num)) return 0;
    return Math.round(num * 100);
}

function recalcSubtotal(index) {
    const p = formCreateDeuda.productos[index];
    const cantidad = Number(p.cantidad) || 0;
    const unitCents = eurosToCents(p.precio_unitario_eur);
    p.precio_unitario = unitCents; // guardar en céntimos
    p.subtotal = cantidad * unitCents; // céntimos
    recalcTotales();
}

function recalcTotales() {
    const total = formCreateDeuda.productos.reduce((acc, p) => acc + (Number(p.subtotal) || 0), 0);
    formCreateDeuda.cantidad_inicial = total;
    formCreateDeuda.cantidad_actual = total;
}

//crear
function sendFormCrearDeuda(){
    const payload = {
        ...formCreateDeuda,
        productos: formCreateDeuda.productos.map(p => ({
            cantidad: Number(p.cantidad) || 0,
            producto: p.producto,
            subtotal: Number(p.subtotal) || 0, // céntimos
            estado_producto: p.estado_producto,
            precio_unitario: Number(p.precio_unitario) || 0, // céntimos
        })),
        cantidad_inicial: Number(formCreateDeuda.cantidad_inicial) || 0,
        cantidad_actual: Number(formCreateDeuda.cantidad_actual) || 0,
    };

    router.post(route('admin.deuda.store'), payload, {
        onSuccess: () => {
            modalCrearDeuda.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Deuda creada correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCreateDeuda).forEach(key => {
                if (key === 'productos') {
                    formCreateDeuda.productos = []
                } else {
                    formCreateDeuda[key] = ''
                }
            });
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            console.log(err)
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

    <Head title="Pizarra de deudas" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de deudas</h2>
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
                            Gestion de deudas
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
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-1 px-4 rounded inline-flex items-center"
                            @click="modalCrearDeuda = true">
                            <span>Crear deuda</span>
                        </button>

                        <input type="text" v-model="searchQuery" @keyup="filtrarProveedores"
                            placeholder="Buscar deuda/deudor...  "
                            class="w-[60%] mb-1 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div class="pb-10">
                        <!-- show-index -->
                        <EasyDataTable 
                            class="space-y-4 my-11"
                            :headers="tableHeaders" 
                            :items="deudasData"
                            :search-field="['nombre_cliente', 'descripcion', 'estado_deuda','telefono']" 
                            :search-value="searchQuery"
                            :rows-per-page="10" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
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

                          

                            <template #item-estado_deuda="item">
                                <!-- 
                                    :class="{
                                        'clase-siempre': true,
                                        'clase-condicional': item.condicion === true,
                                        'otra-clase': otraCondicion
                                    }" 
                                -->
                                <span :class="{
                                    'px-2 py-1 rounded-full text-xs font-medium': true,
                                    'bg-green-100 text-green-800': item.estado_deuda === 'activa',
                                    'bg-yellow-100 text-yellow-800': item.estado_deuda === 'pendiente',
                                    'bg-red-100 text-red-800': item.estado_deuda === 'vencida',
                                    'bg-teal-100 text-teal-800': item.estado_deuda === 'saldada'
                                }
                                    ">
                                    {{ item.estado_deuda }}
                                </span>
                            </template>

                            <template #item-productos="item">
                                <td class="w-32">
                                    <button
                                        class="bg-cyan-300 hover:bg-cyan-600 text-gray-800 font-bold py-2 px-4 rounded w-full"
                                        @click="modalShowDProducts(item)">
                                        {{ item.productos && item.productos.length > 0 ? 'Ver' : 'Añadir productos' }}
                                    </button>
                                </td>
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

                                                <!-- <MenuItem>
                                                    <button @click="showModalEstado(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                        Cambiar estado
                                                    </button>
                                                </MenuItem> -->

                                                <!-- <MenuItem>
                                                    <button @click="showModalEliminar(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                        Eliminar
                                                    </button>
                                                </MenuItem> -->

                                            </div>
                                        </MenuItems>
                                    </transition>
                                </Menu>
                            </template>
                        </EasyDataTable>
                    </div>
                </div>
                <!-- modal editar deuda -->
                <div v-if="EstadoshowModalEditar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                            <form @submit.prevent="sendformEditarDeuda">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar Deuda
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formEditarDeuda.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarDeuda.nombre_cliente" class="text-red-500 text-xs italic">{{erroresEditarDeuda.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                    <input type="text" id="telefono" v-model="formEditarDeuda.telefono"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarDeuda.telefono" class="text-red-500 text-xs italic">{{erroresEditarDeuda.telefono }}</div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="estado_deuda"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado Deuda:</label>
                                                    <select id="estado_deuda" v-model="formEditarDeuda.estado_deuda"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option v-for="estado in ['activa', 'pendiente', 'vencida','saldada']" :key="estado" :value="estado">
                                                            {{ estado.charAt(0).toUpperCase() + estado.slice(1) }}
                                                        </option>
                                                    </select>
                                                    <div v-if="erroresEditarDeuda.estado_deuda" class="text-red-500 text-xs italic">{{erroresEditarDeuda.estado_deuda }}</div>
                                                </div>
                                            </div>

                                            <!-- Productos dinámicos -->
                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Productos</label>
                                                    <button type="button" @click="addProductoEditar" class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir producto
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(p, index) in formEditarDeuda.productos" :key="index" class="grid grid-cols-1 md:grid-cols-6 gap-2 items-end">
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Cantidad</label>
                                                            <input type="number" min="1" v-model.number="p.cantidad" @input="recalcSubtotalEditar(index)" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-2">
                                                            <label class="block text-xs text-gray-600">Producto</label>
                                                            <input type="text" v-model="p.producto" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Precio unitario (€)</label>
                                                            <input type="text" min="0" v-model="p.precio_unitario_eur" @input="recalcSubtotalEditar(index)" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Subtotal (€)</label>
                                                            <input type="number" :value="(p.subtotal/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Estado</label>
                                                            <select @change="recalcularPagado(p,index)" v-model="p.estado_producto" class="w-full border rounded px-2 py-1 text-sm">
                                                                <option value="pagado">Pagado</option>
                                                                <option value="pendiente">Pendiente</option>
                                                            </select>
                                                        </div>
                                                        <div class="md:col-span-6 flex justify-end gap-2">
                                                            <button type="button" @click="removeProductoEditar(index)" class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Totales -->
                                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Inicial (€)</label>
                                                        <input type="number" :value="(formEditarDeuda.cantidad_inicial/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                      
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Actual (€)</label>
                                                        <input type="number" :value="(formEditarDeuda.cantidad_actual/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-4 mt-6">
                                                <label for="descripcion"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Descripción:</label>
                                                <textarea id="descripcion" v-model="formEditarDeuda.descripcion"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                                <div v-if="erroresEditarDeuda.descripcion" class="text-red-500 text-xs italic">{{erroresEditarDeuda.descripcion }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Guardar Cambios
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadoshowModalEditar = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>

                <!-- modal only productos -->
                <div v-if="EstadomodalShowDProducts" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="">
                                    <div>
                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                            Productos de la deuda de  {{ formVerProductosDeuda.nombre_cliente }}
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-500">
                                            Lista detallada de los productos asociados a esta deuda.
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <ul role="list" class="divide-y divide-gray-200">
                                            <li v-for="(producto, index) in formVerProductosDeuda.productos" :key="index" class="py-3 sm:py-4">
                                                <div class="flex items-center space-x-4">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-xl font-medium text-gray-900 truncate">
                                                            {{ producto.producto }}
                                                        </p>
                                                        <p class="text-sm text-cyan-600 truncate">
                                                            Cantidad: {{ producto.cantidad }} - Precio Unitario: {{ producto.precio_unitario_eur }} €
                                                        </p>
                                                    </div>
                                                    <div class="inline-flex items-center text-xl font-semibold text-gray-900">
                                                       {{ (producto.cantidad * producto.precio_unitario_eur).toFixed(2) }} €
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button"
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm"
                                    @click="EstadomodalShowDProducts = false">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- modal crear deuda  -->
                <div v-if="modalCrearDeuda" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormCrearDeuda">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Crear Deuda
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formCreateDeuda.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.nombre_cliente" class="text-red-500 text-xs italic">{{errores.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                    <input type="text" id="telefono" v-model="formCreateDeuda.telefono"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.telefono" class="text-red-500 text-xs italic">{{errores.telefono }}</div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="estado_deuda"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado Deuda:</label>
                                                    <select id="estado_deuda" v-model="formCreateDeuda.estado_deuda"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option v-for="estado in ['activa', 'pendiente', 'vencida']" :key="estado" :value="estado">
                                                            {{ estado.charAt(0).toUpperCase() + estado.slice(1) }}
                                                        </option>
                                                    </select>
                                                    <div v-if="errores.estado_deuda" class="text-red-500 text-xs italic">{{errores.estado_deuda }}</div>
                                                </div>
                                            </div>

                                            <!-- Productos dinámicos -->
                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Productos</label>
                                                    <button type="button" @click="addProducto" class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir producto
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(p, index) in formCreateDeuda.productos" :key="index" class="grid grid-cols-1 md:grid-cols-6 gap-2 items-end">
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Cantidad</label>
                                                            <input type="text" min="1" v-model.number="p.cantidad" @input="recalcSubtotal(index)" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-2">
                                                            <label class="block text-xs text-gray-600">Producto</label>
                                                            <input type="text" v-model="p.producto" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Precio unitario (€)</label>
                                                            <input type="text" min="0" v-model="p.precio_unitario_eur" @input="recalcSubtotal(index)" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Subtotal (€)</label>
                                                            <input type="text" :value="(p.subtotal/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Estado</label>
                                                            <select v-model="p.estado_producto" class="w-full border rounded px-2 py-1 text-sm">
                                                                <option value="pagado">Pagado</option>
                                                                <option value="pendiente">Pendiente</option>
                                                            </select>
                                                        </div>
                                                        <div class="md:col-span-6 flex justify-end gap-2">
                                                            <button type="button" @click="removeProductoEditar(index)" class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Totales -->
                                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Inicial (€)</label>
                                                        <input type="number" :value="(formCreateDeuda.cantidad_inicial/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                      
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Actual (€)</label>
                                                        <input type="number" :value="(formCreateDeuda.cantidad_actual/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-4 mt-6">
                                                <label for="descripcion"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Descripción:</label>
                                                <textarea id="descripcion" v-model="formCreateDeuda.descripcion"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                                <div v-if="errores.descripcion" class="text-red-500 text-xs italic">{{errores.descripcion }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Deuda
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="modalCrearDeuda = false">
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
