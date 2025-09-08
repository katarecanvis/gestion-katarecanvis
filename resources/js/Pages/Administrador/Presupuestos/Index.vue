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
const mensajeErrorToast =  computed(() => page.props.flash?.errorToast);

const proveedores =  computed(() => page.props.proveedores);

const tableRef = ref(null);
const selectedItems = ref([]);

const errores = ref('');
const erroresUpdate = ref('');

const searchQuery = ref('')
const EstadomodalCrearPresupuesto = ref(false)
const EstadomodalShowReferencias = ref(false)
const EstadoModalEliminarPresupuesto = ref(false)
const EstadoshowModalEditar  = ref(false)

// const EstadoshowModalProductos = ref(false)
// Datos de ejemplo para vales de crédito
const presupuestoData = computed(() => page.props?.presupuestoData ?? []);

// Configuración de la tabla
const tableHeaders = [
    { text: '', value: 'select', sortable: false, width: 48 },
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Nombre', value: 'nombre', sortable: true },
    { text: 'Teléfono', value: 'telefono', sortable: true },
    { text: 'Matrícula', value: 'matricula', sortable: true },
    { text: 'Referencias', value: 'referencias', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];


/* ACCION SELECCIONAR  */
// Items actualmente visibles en la tabla.
// Algunos builds exponen los "items renderizados" en tableRef.value.clientItems.
const visibleItems = computed(() => {
  return tableRef.value?.clientItems ?? presupuestoData.value;
});

// helpers para el header checkbox
const visibleIds = computed(() => visibleItems.value.map(i => i.id));
const allSelected = computed(() =>
  visibleIds.value.length > 0 &&
  visibleIds.value.every(id => selectedItems.value.includes(id))
);
const isIndeterminate = computed(() => {
  const anySelected = visibleIds.value.some(id => selectedItems.value.includes(id));
  return anySelected && !allSelected.value;
});

function toggleSelectAll(e) {
  const check = e.target.checked;
  if (check) {
    // añade los ids visibles a la selección (sin duplicar)
    const set = new Set(selectedItems.value.concat(visibleIds.value));
    selectedItems.value = Array.from(set);
  } else {
    // quita de la selección los ids visibles
    const visibleSet = new Set(visibleIds.value);
    selectedItems.value = selectedItems.value.filter(id => !visibleSet.has(id));
  }
}

function confirmarEliminacion(){
    console.log(selectedItems.value);
    router.post(route('admin.presupuesto.delete.varios'), selectedItems.value, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Presupuestos eliminados',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(selectedItems).forEach(key => {
                selectedItems.value = [];
            });

            EstadoModalEliminarPresupuesto.value = false;
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
           
            errores.value = err; // Limpiar errores
        },
        onFinish: () => {
        }
    });
}


function ModaleliminarSeleccionados(){
    EstadoModalEliminarPresupuesto.value = true 

}



//<------SELECT ALL CHECKBOXES----->

const selectAll = () => {
    if (allSelected.value) {
        selectedItems.value = [];
    } else {
        selectedItems.value = presupuestoData.value.map(item => item.id);
    }
    allSelected.value = !allSelected.value;
};

/* ACCION SELECCIONAR END */


//<------MOSTRAR REFERENCIAS  VALUES----->
//variables editar deuda
const formVerReferencias = reactive({
    id : '' ,
    nombre : '' ,
    telefono : '' ,
    matricula: '' , 
    referencias: [] ,
})

function modalShowReferencias(item){
    EstadomodalShowReferencias.value = true;
    formVerReferencias.id = item.id;
    formVerReferencias.nombre = item.nombre;
    formVerReferencias.telefono = item.telefono;
    formVerReferencias.referencias = item.referencias;    
}
//<------END MOSTRAR REFERENCIAS VALUES ----->


///<-------- EDITAR PRESUPUESTO -------->
//variables editar deuda
const formEditarPresupuesto = reactive({
    id : '' ,
    nombre : '' ,
    telefono : '' ,
    matricula: '' , 
    referencias: [] ,
})

function showModalEditar(item){
    EstadoshowModalEditar.value = true;
    formEditarPresupuesto.id = item.id;
    formEditarPresupuesto.nombre = item.nombre;
    formEditarPresupuesto.telefono = item.telefono;
    formEditarPresupuesto.matricula = item.matricula;
    formEditarPresupuesto.referencias = item.referencias;
}

function addReferenciaEditar() {
    formEditarPresupuesto.referencias.push({});
}

function sendFormEditarPresupuesto(){
    router.put(route('admin.presupuesto.update',formEditarPresupuesto.id), formEditarPresupuesto, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Presupuesto editado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formEditarPresupuesto).forEach(key => {
                if (key === 'referencias') {
                    formEditarPresupuesto.referencias = []
                } else {
                    formEditarPresupuesto[key] = ''
                }
            });

            EstadoshowModalEditar.value = false;
            erroresUpdate.value = {}; // Limpiar erroresUpdate
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
            // for (const key in err) {
            //     errorString += `${key}: ${err[key].join(', ')} `;
            // }
            erroresUpdate.value = err; // Limpiar errores
            // // tu limpieza

        },
        onFinish: () => {
        }
    });
}

///<-------- END EDITAR PRESUPUESTO -------->

/* CREAR PRESUPUESTO SECTION */
const formCrearPresupuesto = reactive({
    id : '' ,
    nombre : '' ,
    telefono : '' ,
    matricula: '' , 
    referencias: [] ,
})

function modalCrearPresupuesto(){
    EstadomodalCrearPresupuesto.value = true;
    // formCrearPresupuesto.nombre = '';
    // formCrearPresupuesto.telefono = '' ; 
    // formCrearPresupuesto.matricula = '' ; 
    // formCrearPresupuesto.referencias = [] ;    
}

function addReferencia() {
    formCrearPresupuesto.referencias.push({});
}

function removeProducto(index){
    formCrearPresupuesto.referencias.splice(index, 1);
}

function sendFormCrearPresupuesto(){
    router.post(route('admin.presupuesto.store'), formCrearPresupuesto, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Presupuesto creado',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formCrearPresupuesto).forEach(key => {
                if (key === 'referencias') {
                    formCrearPresupuesto.referencias = []
                } else {
                    formCrearPresupuesto[key] = ''
                }
            });

            EstadomodalCrearPresupuesto.value = false;
            errores.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
            // for (const key in err) {
            //     errorString += `${key}: ${err[key].join(', ')} `;
            // }
            errores.value = err; // Limpiar errores
            // // tu limpieza
            // Swal.fire({
            //     toast: true,
            //     position: 'top-end',
            //     icon: 'error',
            //     title: 'No se pudo actualizar',
            //     text:  mensajeError.value ?? 'Inténtalo otra vez',
            //     showConfirmButton: false,
            //     timer: 3000
            // })
        },
        onFinish: () => {
        }
    });

}

</script>

<template>

    <Head title="Presupuestos - Referencias" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de presupuestos</h2>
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
                            Gestion de presupuestos / referencias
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
                            @click="modalCrearPresupuesto">
                            <span>Crear presupuesto</span>
                        </button>

                        <input type="text" v-model="searchQuery"
                            placeholder="Buscar pedido...  "
                            class="w-[60%] mb-1 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div class="pb-10">
                        <!-- show-index -->
                        <div class="flex justify-end mb-2">
                            <button v-if="selectedItems.length > 0"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    @click="ModaleliminarSeleccionados">
                                Eliminar Seleccionados
                            </button>
                        </div>
                        <EasyDataTable 
                            class="space-y-4 my-11"
                            :headers="tableHeaders" 
                            :items="presupuestoData"
                            :search-field="['telefono','nombre','matricula','referencias']" 
                            :search-value="searchQuery"
                            :rows-per-page="10" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
                            alternating
                        >
                            <!-- checkbox del header -->
                            <template #header-select>
                                <input
                                    type="checkbox"
                                    :checked="allSelected"
                                    :indeterminate="isIndeterminate"
                                    @change="toggleSelectAll"
                                    class="h-4 w-4"
                                />
                            </template>

                            <template #item-select="item">
                                <td>
                                    <input type="checkbox" :value="item.id" v-model="selectedItems">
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

                                                <!-- 
                                                    <MenuItem>
                                                        <button @click="showModalEstado(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                            Cambiar estado
                                                        </button>
                                                    </MenuItem> 

                                                    <MenuItem>
                                                        <button @click="modalShowEliminar(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
                                                            Eliminar
                                                        </button>
                                                    </MenuItem>
                                                -->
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
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormEditarPresupuesto">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar Presupuesto
                                            </h3>
                                        </div>
                                        <div class="mt-2">
                                            <div class="mb-4">
                                                <label for="nombre"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Nombre:</label>
                                                <input type="text" id="nombre" v-model="formEditarPresupuesto.nombre"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <div v-if="erroresUpdate.nombre" class="text-red-500 text-xs italic">
                                                    {{ erroresUpdate.nombre }}</div>
                                            </div>

                                            <div class="mb-4">
                                                <label for="telefono"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                <input type="text" id="telefono" v-model="formEditarPresupuesto.telefono"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <div v-if="erroresUpdate.telefono" class="text-red-500 text-xs italic">
                                                    {{ erroresUpdate.telefono }}</div>
                                            </div>

                                            <div class="mb-4">
                                                <label for="matricula"
                                                    class="block text-gray-700 text-sm font-bold mb-2">Matrícula:</label>
                                                <input type="text" id="matricula" v-model="formEditarPresupuesto.matricula"
                                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <div v-if="erroresUpdate.matricula" class="text-red-500 text-xs italic">
                                                    {{ erroresUpdate.matricula }}</div>
                                            </div>

                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Referencias</label>
                                                    <button type="button" @click="addReferenciaEditar"
                                                        class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir Referencia
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(referencia, index) in formEditarPresupuesto.referencias" :key="index"
                                                        class="grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
                                                        <div>
                                                            <label class="block text-xs text-gray-600">Referencia</label>
                                                            <input type="text" v-model="referencia.referencia"
                                                                class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-2">
                                                            <label class="block text-xs text-gray-600">Observaciones</label>
                                                            <input type="text" v-model="referencia.observaciones"
                                                                class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-3 flex justify-end gap-2">
                                                            <button type="button" @click="removeReferenciaEditar(index)"
                                                                class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar Presupuesto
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
                                            Referencias del presupuesto de   {{ formVerReferencias.nombre }}
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-500">
                                           Lista detallada de las referencias
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <ul role="list" class="divide-y divide-gray-200">
                                            <li v-for="(referencia, index) in formVerReferencias.referencias" :key="index" class="py-3 sm:py-4">
                                                <div class="flex items-center space-x-4">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-xl font-medium text-gray-900 truncate">
                                                            Referencia: #{{ referencia.referencia }}
                                                        </p>
                                                        <div class="grid md:grid-cols-1 grid-cols-1">
                                                            <p class="text-sm text-cyan-600 w-[80%]">
                                                                observaciones: {{ referencia.observaciones ?? 'Sin observaciones' }}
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

               
                <div v-if="EstadomodalCrearPresupuesto" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormCrearPresupuesto">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Crear Presupuesto
                                            </h3>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="nombre"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre:</label>
                                                    <input type="text" id="nombre" v-model="formCrearPresupuesto.nombre"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.nombre" class="text-red-500 text-xs italic">{{ errores.nombre }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                                                    <input type="text" id="telefono" v-model="formCrearPresupuesto.telefono"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.telefono" class="text-red-500 text-xs italic">{{errores.telefono }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="matricula"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Matrícula:</label>
                                                    <input type="text" id="matricula" v-model="formCrearPresupuesto.matricula"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.matricula" class="text-red-500 text-xs italic">{{errores.matricula }}</div>
                                                </div>
                                            </div>

                                            <div class="mt-6">
                                                <div class="flex items-center justify-between mb-2">
                                                    <label class="block text-gray-700 text-sm font-bold">Referencias</label>
                                                    <button type="button" @click="addReferencia" class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                                                        Añadir Referencia
                                                    </button>
                                                </div>

                                                <div class="space-y-2">
                                                    <div v-for="(p, index) in formCrearPresupuesto.referencias" :key="index" class="grid grid-cols-1 md:grid-cols-3 gap-2 items-end">
                                                        <!-- <div>
                                                            <label class="block text-xs text-gray-600">Cantidad</label>
                                                            <input type="number" min="1" v-model.number="p.cantidad" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div> -->
                                                        <div class="md:col-span-2">
                                                            <label class="block text-xs text-gray-600">Referencia</label>
                                                            <input type="text" v-model="p.referencia" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        <div class="md:col-span-1">
                                                            <label class="block text-xs text-gray-600">Observaciones</label>
                                                            <input type="text" v-model="p.observaciones" class="w-full border rounded px-2 py-1 text-sm" />
                                                        </div>
                                                        
                                                        <div class="md:col-span-3 flex justify-end gap-2">
                                                            <button type="button" @click="removeProducto(index)" class="text-red-600 text-xs font-semibold px-3 py-1 border rounded hover:bg-red-50">Quitar</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Presupuesto
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadomodalCrearPresupuesto = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div v-if="EstadoModalEliminarPresupuesto" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                            Eliminar presupuestos seleccionados
                                        </h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">
                                                ¿Estás seguro de que quieres eliminar estos presupuestos? 
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                Esta acción no se puede deshacer.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="confirmarEliminacion">
                                    Confirmar
                                </button>
                                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" @click="EstadoModalEliminarPresupuesto = false">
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
