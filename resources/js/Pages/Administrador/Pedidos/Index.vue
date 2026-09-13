<script setup>
import { ref, computed, reactive, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
// donde uses la notificación
import Swal from 'sweetalert2'
import 'sweetalert2/dist/sweetalert2.min.css'
import {
    HomeIcon,
    ArrowLeftIcon,
    CalendarDaysIcon,
} from '@heroicons/vue/24/outline'

import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
import { ChevronDownIcon } from '@heroicons/vue/20/solid'

//importamos el page para poder usar los elementos del backend
const page = usePage();
//importar errores y mensajes de exito
const mensajeExito =  computed(() => page.props.flash?.success);
const mensajeError =  computed(() => page.props.flash?.error);
const mensajeErrosuccessConfirmacion =  computed(() => page.props.flash?.successConfirmacion);
const proveedores =  computed(() => page.props.proveedores);

const mensajeExitoToast =  computed(() => page.props.flash?.successToast);



const errores = ref('');
const erroresEditarPedido = ref('');

const searchQuery = ref('')
const modalCrearPedido = ref(false)
const EstadomodalShowReferencias = ref(false)
const EstadoModalEliminarPedido = ref(false)
const EstadoshowModalEditar  = ref(false)
const EstadoModalConfirmarPedido = ref(false);
// const EstadoshowModalProductos = ref(false)
// Datos de ejemplo para vales de crédito
const pedidosData = computed(() => page.props?.pedidosData ?? []);

const pedidosFiltrados = computed(() => {
  return pedidosData.value.map(pedido => ({
    ...pedido,
    referencias_search: pedido.referencias?.map(r => r.nombre).join(' ') ?? '',
    usuario_registra: pedido.user ? pedido.user.name : 'N/A' // Ajusta 'name' al atributo correcto del modelo User
  }));
});




// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Proveedor', value: 'proveedor', sortable: true },
    { text: 'Teléfono Cliente', value: 'telefono_cliente', sortable: true },
    { text: 'Nombre Cliente', value: 'nombre_cliente', sortable: true },
    { text: 'Precio Producto', value: 'precio_final', sortable: true },
    { text: 'Paga Señal', value: 'paga_senial', sortable: true },
    { text: 'Fecha registro', value: 'created_at', sortable: true },
    { text: 'Registrado por', value: 'usuario_registra', sortable: true },
    { text: 'Referencias', value: 'referencias', sortable: true },
    { text: 'Confirmado', value: 'confirmado', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];



//<------EDITAR PEDIDO VALUES----->
const formEditarPedido = reactive({
    id: '',
    proveedor: '' ,
    telefono_cliente: '' ,
    nombre_cliente: '' ,
    referencias: [] ,
    precio_final: '' ,
    paga_senial: '' ,
})

function  showModalEditar(item) {
    EstadoshowModalEditar.value = true;
    formEditarPedido.id = item.id
    formEditarPedido.proveedor = item.proveedor
    formEditarPedido.telefono_cliente = item.telefono_cliente
    formEditarPedido.nombre_cliente = item.nombre_cliente
    formEditarPedido.referencias = item.referencias.map(ref => ({
        ...ref,
        precio: centsToEuros(ref.precio) // Convertir precios a euros al cargar
    }))
    formEditarPedido.precio_final =  centsToEuros(item.precio_final)
    formEditarPedido.paga_senial = centsToEuros(item.paga_senial)
    formEditarPedido.confirmado = item.confirmado

    calcularPrecioFinalEditar();

}

function addReferenciaEditar() {
    formEditarPedido.referencias.push({ cantidad: 1, precio: '0.00' });
    calcularPrecioFinalEditar();
}

function removeProductoEditar(index){
    formEditarPedido.referencias.splice(index, 1);
    calcularPrecioFinalEditar();
}

//editar
function sendFormEditarPedido(){
    const payload = {
        ...formEditarPedido,
        precio_final: eurosToCents(formEditarPedido.precio_final),
        paga_senial: eurosToCents(formEditarPedido.paga_senial),
        referencias: formEditarPedido.referencias.map(ref => ({
            ...ref,
            precio: eurosToCents(ref.precio) // Convertir precios a centavos antes de enviar
        }))
    };

    // const ref_en_cents = payload.referencias;
    // ref_en_cents.forEach((referencia) => {
    //     referencia.precio = eurosToCents(referencia.precio)
    // });
    // payload.referencias = ref_en_cents;

    // console.log(payload)    
    router.post(route('admin.pedido.update', payload.id), payload, {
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
            Object.keys(formEditarPedido).forEach(key => {
                if (key === 'referencias') {
                    formEditarPedido.referencias = []
                } else {
                    formCreatePedido[key] = ''
                }
            });
            erroresEditarPedido.value = {}; // Limpiar erroresEditarPedido
        },
        onError: (err) => {
            erroresEditarPedido.value = err; 

        },
        onFinish: () => {
        }
    });
}

function calcularPrecioFinalEditar(){
    let totalPrecioFinal = 0;
    formEditarPedido.referencias.forEach(referencia => {
        const precio = parseFloat(referencia.precio || 0);
        const cantidad = parseInt(referencia.cantidad || 1);
        totalPrecioFinal += (precio * cantidad);
    });
    formEditarPedido.precio_final = totalPrecioFinal.toFixed(2);
}

//watch para recalcular el precio final
watch(
    () => formEditarPedido.referencias,
    (newReferencias) => {
        calcularPrecioFinalEditar();
    },
    { deep: true }
);


//<------END EDITAR VALE VALUES----->

    
//<------MOSTRAR PRODUCTS  VALUES----->
//variables editar deuda
const formVerReferencias = reactive({
    proveedor: '' ,
    telefono_cliente: '' ,
    nombre_cliente: '' ,
    referencias: [] ,
    precio_final: '' ,
    paga_senial: '' ,
})

function modalShowReferencias(item){
    EstadomodalShowReferencias.value = true;
    formVerReferencias.id = item.id;
    formVerReferencias.proveedor = item.proveedor;
    formVerReferencias.telefono_cliente = item.telefono_cliente;
    formVerReferencias.nombre_cliente = item.nombre_cliente;
    formVerReferencias.referencias = item.referencias;
    formVerReferencias.precio_final = item.precio_final;
    formVerReferencias.paga_senial = item.paga_senial;
}
//<------END MOSTRAR PRODUCTS VALUES ----->



//<------CREAR REFERENCIA VALUES----->
const formCreatePedido = reactive({
    proveedor: '' ,
    telefono_cliente: '' ,
    nombre_cliente: '' ,
    referencias: [] ,
    precio_final: '' ,
    paga_senial: '' ,
})

function addReferencia() {
    formCreatePedido.referencias.push({});
}

function removeProducto(index){
    formCreatePedido.referencias.splice(index, 1);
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

function calcularPrecioFinalCrear(){
    let totalPrecioFinal = 0;
    formCreatePedido.referencias.forEach(referencia => {
        const precio = parseFloat(referencia.precio || 0);
        const cantidad = parseInt(referencia.cantidad || 1);
        totalPrecioFinal += (precio * cantidad);
    });
    formCreatePedido.precio_final = totalPrecioFinal.toFixed(2);
}
//crear
function sendFormCrearPedido(){
    const payload = {
        ...formCreatePedido,
        precio_final: eurosToCents(formCreatePedido.precio_final),
        paga_senial: eurosToCents(formCreatePedido.paga_senial),
        referencias: formCreatePedido.referencias.map(ref => ({
            ...ref,
            precio: eurosToCents(ref.precio) // Convertir precios a centavos antes de enviar
        }))
    };
    

    // const ref_en_cents = payload.referencias;
    // ref_en_cents.forEach((referencia) => {
    //     referencia.precio = eurosToCents(referencia.precio)
    // });
    // payload.referencias = ref_en_cents;
    // console.log(payload)    
    
    router.post(route('admin.pedido.store'), payload, {
        onSuccess: () => {
            modalCrearPedido.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Pedido creado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCreatePedido).forEach(key => {
                if (key === 'referencias') {
                    formCreatePedido.referencias = []
                } else {
                    formCreatePedido[key] = ''
                }
            });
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
//<------END CREAR REFERENCIA VALUES----->


    
//<------ ELIMINAR PRODUCTS  VALUES----->
//variables editar deuda
const formEliminarPedido = reactive({
    id: '' ,
    nombre_cliente: '' ,
})

function modalShowEliminar(item){
    EstadoModalEliminarPedido.value = true;
    formEliminarPedido.id = item.id;
    formEliminarPedido.nombre_cliente = item.nombre_cliente;
}

function sendFormEliminarPedido(){
    router.post(route('admin.pedido.delete',formEliminarPedido.id), formEliminarPedido, {
        onSuccess: () => {
            EstadoModalEliminarPedido.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Pedido eliminado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formEliminarPedido).forEach(key => {
                if (key === 'referencias') {
                    formEliminarPedido.referencias = []
                } else {
                    formEliminarPedido[key] = ''
                }
            });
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
//<------END ELIMINAR PRODUCTS VALUES ----->

//<------CAMBIAR ESTADO DE PEDIDO ----->
const formCambiarEstado = reactive({
    id: '',
    estado: '',
    nombre: '',
})

function ModalConfirmarPedido(item){
    EstadoModalConfirmarPedido.value = true;
    formCambiarEstado.id = item.id;
    formCambiarEstado.estado = 1;
    formCambiarEstado.nombre_cliente = item.nombre_cliente;
}

function sendFormConfirmarPedido(){
    router.put(route('admin.pedido.upadate.confirmacion',formCambiarEstado.id), formCambiarEstado, {
        onSuccess: () => {
            EstadoModalConfirmarPedido.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Pedido actualizado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            Object.keys(formCambiarEstado).forEach(key => {
                formCambiarEstado[key] = ''
            });
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
            for (const key in err) {
                if (Array.isArray(err[key])) {
                    errorString += `${key}: ${err[key].join(', ')} `;
                } else {
                    errorString += `${key}: ${err[key]} `;
                }
            }
            mensajeError.value = errorString;
            // // tu limpieza
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: 'No se pudo actualizar',
                text:  errorString ?? 'Inténtalo otra vez',
                showConfirmButton: false,
                timer: 3000
            })
        },
        onFinish: () => {
        }
    });
}
</script>

<template>

    <Head title="Pedidos" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de pedidos</h2>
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
                            Gestion de pedidos
                        </h1>
                        <a :href="route('admin.dashboard')"
                            class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 " />
                            <span>Atrás</span>
                        </a>
                    </div>

                    <hr>
                    
                    <div class="md:flex md:justify-between items-center pt-2">
                        <!-- Botón Crear pedido a la izquierda -->
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-3 px-2 rounded inline-flex items-center my-2 "
                            @click="modalCrearPedido = true"
                        >
                            <span>Crear pedido</span>
                        </button>
                        
                        <!-- Links a la derecha -->
                        <div class="md:flex md:space-x-2 sm:grid sm:grid-cols-1 ">
                            <Link 
                                :href="route('admin.pedidos.confirmados.index.almacen')"
                                class="bg-orange-500 hover:bg-orange-700 text-white font-bold rounded inline-flex items-center transition shadow-md py-2 px-4"
                            >
                                <span>Pedidos confirmados almacen</span>
                                <svg class="ml-2 h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </Link>
                            <Link 
                                :href="route('admin.pedidos.confirmados.index')"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold rounded inline-flex items-center transition shadow-md py-2 px-4"
                            >
                                <span>Pedidos confirmados tienda</span>
                                <svg class="ml-2 h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </Link>

                            <Link 
                                :href="route('admin.pedidos.rangeSearch')"
                                class="bg-cyan-400 hover:bg-cyan-600 text-white font-bold rounded inline-flex items-center transition shadow-md py-2 px-3 md:mt-0 mt-2"
                            >
                                <span>Buscar por rango de fecha</span>
                                <component :is="CalendarDaysIcon" class="w-5 h-5 ml-2 text-white" />
                            </Link>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                       

                        <input type="text" v-model="searchQuery"
                            placeholder="Buscar pedido...  "
                            class="w-[60%] mb-1 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    </div>
                   

                    <div class="pb-10">
                        <!-- show-index -->
                        <EasyDataTable 
                            class="space-y-4 my-11"
                            :headers="tableHeaders" 
                            :items="pedidosFiltrados"
                            :search-field="['proveedor','nombre_cliente','telefono_cliente','referencias_search','usuario_registra']"
                            :search-value="searchQuery"
                            :rows-per-page="10" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
                            alternating
                        >
                            <template #item-precio_final="item">
                                <span class="font-semibold text-emerald-600">{{ (item.precio_final / 100).toFixed(2)}}€</span>
                            </template>

                            <template #item-paga_senial="item">
                                <span class="font-semibold text-green-600">{{ (item.paga_senial / 100).toFixed(2)}}€</span>
                            </template>

                            <template #item-created_at="item">
                                {{ new Date(item.created_at).toLocaleDateString('es-ES') }}
                            </template>
                        
                            <template #item-confirmado="item">
                                <td class="w-32">
                                    
                                    <button v-if="item.confirmado" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full"
                                        @click="ModalConfirmarPedido(item)"
                                    >
                                        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                    <button v-else class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded w-full"
                                        @click="ModalConfirmarPedido(item)"
                                    >
                                        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>

                                </td>
                            </template>

                            <template #item-referencias="item">
                                <td class="w-32">
                                    
                                    <button v-if="item.referencias && item.referencias.length > 0"
                                        class="bg-cyan-300 hover:bg-cyan-600 text-gray-800 font-bold py-2 px-4 rounded w-full"
                                        @click="modalShowReferencias(item)">
                                        Ver
                                    </button>
                                    <button v-else
                                        class="bg-cyan-300 hover:bg-cyan-600 text-gray-800 font-bold py-2 px-4 rounded w-full"
                                        @click="showModalEditar(item)"
                                    >
                                        Añadir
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

                                                <MenuItem>
                                                    <button @click="modalShowEliminar(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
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
                
                <!-- modal editar pedido -->
                <div v-if="EstadoshowModalEditar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormEditarPedido">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar Pedido
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <select id="proveedor" v-model="formEditarPedido.proveedor"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona un proveedor</option>
                                                        <option v-for="proveedor in proveedores" :key="proveedor" :value="proveedor">
                                                            {{ proveedor }}
                                                        </option>
                                                    </select>
                                                    <div v-if="erroresEditarPedido.proveedor" class="text-red-500 text-xs italic">{{ erroresEditarPedido.proveedor }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono Cliente:</label>
                                                    <input type="text" id="telefono_cliente" maxlength="30" v-model="formEditarPedido.telefono_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarPedido.telefono_cliente" class="text-red-500 text-xs italic">{{erroresEditarPedido.telefono_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formEditarPedido.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarPedido.nombre_cliente" class="text-red-500 text-xs italic">{{erroresEditarPedido.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="precio_final"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Precio final:</label>
                                                    <input type="text" id="precio_final" readonly  v-model="formEditarPedido.precio_final"  
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-200 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarPedido.precio_final"  class="text-red-500 text-xs italic">{{erroresEditarPedido.precio_final }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="paga_senial"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Paga Señal:</label>
                                                    <input type="text"  v-model="formEditarPedido.paga_senial"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditarPedido.paga_senial" class="text-red-500 text-xs italic">{{erroresEditarPedido.paga_senial }}</div>
                                                </div>
                                            </div>
                                            <div v-if="erroresEditarPedido.ref_vacias" class="text-red-500 text-md">{{erroresEditarPedido.ref_vacias }}</div>

                                            <!-- Productos dinámicos -->
                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Referencias</label>
                                                    <button type="button" @click="addReferenciaEditar" class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir Referencia
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(p, index) in formEditarPedido.referencias" :key="index" class="grid grid-cols-1 md:grid-cols-[10%_30%_30%_25%] gap-2 items-end">
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Cantidad</label>
                                                            <input type="number" min="1" v-model.number="p.cantidad" @input="calcularPrecioFinalEditar" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <label class="block text-xs text-gray-600">Referencia</label>
                                                            <input type="text" v-model="p.nombre" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <label class="block text-xs text-gray-600">Descripción</label>
                                                            <input type="text" v-model="p.descripcion" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <div v-if="erroresEditarPedido[`referencias.${index}.precio`]" class="text-red-500 text-xs italic">
                                                                {{ erroresEditarPedido[`referencias.${index}.precio`] }}
                                                            </div>
                                                            <label class="block text-xs text-gray-600">Precio</label>
                                                            <input type="number" step="0.01" v-model.number="p.precio" @input="calcularPrecioFinalEditar" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        
                                                        <div class="md:col-span-4 flex justify-end gap-2">
                                                            <button type="button" @click="removeProductoEditar(index)" class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Totales -->
                                                <!-- <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Inicial (€)</label>
                                                        <input type="number" :value="(formCreatePedido.cantidad_inicial/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />

                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Actual (€)</label>
                                                        <input type="number" :value="(formCreatePedido.cantidad_actual/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar Pedido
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

                <!-- modal only referencias -->
                <div v-if="EstadomodalShowReferencias" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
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
                                            Referencias del pedido de  {{ formVerReferencias.nombre_cliente }}
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-500">
                                           Lista detallada de las referencias del pedido
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <ul role="list" class="divide-y divide-gray-200">
                                            <li v-for="(referencia, index) in formVerReferencias.referencias" :key="index" class="py-3 sm:py-4">
                                                <div class="flex items-center space-x-4">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-xl font-medium text-gray-900 truncate">
                                                            {{ referencia.nombre }}
                                                        </p>
                                                        <div class="grid md:grid-cols-[85%_20%] grid-cols-1">
                                                            <p class="text-sm text-cyan-600 w-[80%]">
                                                                descripcion: {{ referencia.descripcion }}
                                                            </p>
                                                            <p class="text-sm text-gray-600 truncate">
                                                            cantidad: {{ referencia.cantidad }} 
                                                            </p>
                                                        </div>
                                                        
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
                                    @click="EstadomodalShowReferencias = false">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
              
                <!-- modal crear pedido  -->
                <div v-if="modalCrearPedido" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormCrearPedido">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Crear Pedido
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <select id="proveedor" v-model="formCreatePedido.proveedor"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona un proveedor</option>
                                                        <option v-for="proveedor in proveedores" :key="proveedor" :value="proveedor">
                                                            {{ proveedor }}
                                                        </option>
                                                    </select>
                                                    <div v-if="errores.proveedor" class="text-red-500 text-xs italic">{{ errores.proveedor }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono Cliente:</label>
                                                    <input type="text" id="telefono_cliente" maxlength="30" v-model="formCreatePedido.telefono_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.telefono_cliente" class="text-red-500 text-xs italic">{{errores.telefono_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formCreatePedido.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.nombre_cliente" class="text-red-500 text-xs italic">{{errores.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="precio_final"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Precio final:</label>
                                                    <input type="text" id="precio_final" readonly v-model="formCreatePedido.precio_final"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-200 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.precio_final" class="text-red-500 text-xs italic">{{errores.precio_final }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="paga_senial"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Paga Señal:</label>
                                                    <input type="text"  v-model="formCreatePedido.paga_senial"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.paga_senial" class="text-red-500 text-xs italic">{{errores.paga_senial }}</div>
                                                </div>
                                            </div>
                                            <div v-if="errores.ref_vacias" class="text-red-500 text-md">{{errores.ref_vacias }}</div>

                                            <!-- Productos dinámicos -->
                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Referencias</label>
                                                    <button type="button" @click="addReferencia" class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir Referencia
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(p, index) in formCreatePedido.referencias" :key="index" class="grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Cantidad</label>
                                                            <input type="number" min="1" v-model.number="p.cantidad" @input="calcularPrecioFinalCrear" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <label class="block text-xs text-gray-600">Referencia</label>
                                                            <input type="text" v-model="p.nombre" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <label class="block text-xs text-gray-600">Descripción</label>
                                                            <input type="text" v-model="p.descripcion" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <div v-if="errores[`referencias.${index}.precio`]" class="text-red-500 text-xs italic">
                                                                {{ errores[`referencias.${index}.precio`] }}
                                                            </div>
                                                            <label class="block text-xs text-gray-600">Precio</label>
                                                            <input type="number" step="0.01" v-model.number="p.precio" @input="calcularPrecioFinalCrear" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        
                                                        <div class="md:col-span-4 flex justify-end gap-2">
                                                            <button type="button" @click="removeProducto(index)" class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                               

                                                <!-- Totales -->
                                                <!-- <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Inicial (€)</label>
                                                        <input type="number" :value="(formCreatePedido.cantidad_inicial/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />

                                                    </div>
                                                    <div>
                                                        <label class="block text-xs text-gray-600">Cantidad Actual (€)</label>
                                                        <input type="number" :value="(formCreatePedido.cantidad_actual/100).toFixed(2)" readonly class="w-full border rounded px-2 py-1 bg-gray-50 text-sm" />
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Pedido
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="modalCrearPedido = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- modal eliminar pedido -->
                <div v-if="EstadoModalEliminarPedido" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <!-- Heroicon name: outline/exclamation-triangle -->
                                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                            Eliminar pedido de {{ formEliminarPedido.nombre_cliente }}
                                        </h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">
                                                ¿Estás seguro de que quieres eliminar este pedido? Esta acción no se puede deshacer.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="sendFormEliminarPedido">
                                    Confirmar
                                </button>
                                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" @click="EstadoModalEliminarPedido = false">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- modal confirmar pedido -->
                <div v-if="EstadoModalConfirmarPedido" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-cyan-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <!-- Heroicon name: outline/exclamation-triangle -->
                                        <svg class="h-6 w-6 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                            Confirmar el cambio de estado del pedido de {{ formCambiarEstado.nombre_cliente }}
                                        </h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">
                                                ¿Estás seguro de que quieres cambiar el estado de este pedido?
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="sendFormConfirmarPedido">
                                    Confirmar
                                </button>
                                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm" @click="EstadoModalConfirmarPedido = false">
                                    Cancelar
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
