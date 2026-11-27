<script setup>
import GarantiaFiltros from '@/Pages/Garantias/GarantiaFiltros.vue';
import { usarFiltrosGarantias } from '@/Pages/Garantias/filtrosGarantias';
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
//dropzone
import { useDropZone } from '@vueuse/core'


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
const erroresEditar = ref('');

const { filtroTienda, filtroEstado, searchQuery, opcionesFiltro, limpiarFiltros } = usarFiltrosGarantias();
const EstadomodalCrearGarantia = ref(false)
const EstadomodalEditarGarantia = ref(false)

const EstadomodalEditarPdf = ref(false)
const EstadomodalEditarImg = ref(false)
const EstadomodalSubirDocumentos = ref(false)

const modalShowDoc = ref(false)
const modalShowImg = ref(false)


const dropZoneRef = ref(null)

// const EstadoshowModalProductos = ref(false)
// Datos de ejemplo para vales de crédito
// const garantiaData = computed(() => page.props?.garantiaData ?? []);
const garantiaDataUnfiltered =  computed(() => page.props?.garantiaData ?? []);
const pdfFiles = computed(() => page.props?.pdfFiles ?? []);
const garantiaData = computed(() => {
    return garantiaDataUnfiltered.value.map(item => ({
        ...item,
        usuario_registra: item.user ? item.user.name : 'N/A' // Ajusta 'name' al atributo correcto del modelo User
    }))
});


const tiendas = ['VILAFRANCA', 'VENDRELL', 'TARRAGONA', 'IGUALADA', 'VILA-LOGISTICA'];

// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Proveedor', value: 'proveedor', sortable: true },
    { text: 'Teléfono Cliente', value: 'telefono_cliente', sortable: true },
    { text: 'Nombre Cliente', value: 'nombre_cliente', sortable: true },
    { text: 'Tienda', value: 'tienda', sortable: true },
    { text: 'Estado Garantía', value: 'estado_garantia', sortable: true },
    { text: 'Referencia', value: 'referencia', sortable: true },
    { text: 'Registrado por', value: 'usuario_registra', sortable: true },
    { text: 'Garantia PDF', value: 'documento_pdf', sortable: true },
    { text: 'Ficha tecnica', value: 'imagen_ficha', sortable: true },
    { text: 'Fecha registro', value: 'created_at', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];


/* CREAR PRESUPUESTO SECTION */
const formCrearGarantia = reactive({
    proveedor : '' ,
    telefono_cliente : '' ,
    nombre_cliente : '' ,
    referencia : '' ,
    tienda: '',
    documento_pdf: null , 
    imagen_ficha: null , 
    estado_garantia: 'pendiente',
})
//funcione dropzone
//pdf on drop
function onDrop(files) {
  const f = Array.from(files)
  const pdf = f.find(x => x.type === 'application/pdf')
  if (pdf) formCrearGarantia.documento_pdf = pdf
}

const { isOverDropZone } = useDropZone(dropZoneRef, {
    onDrop,
    dataTypes: ['file']
})

function handleInput(e) {
  formCrearGarantia.documento_pdf = e.target.files?.[0] ?? null
}

//imagen on drop
function ImageOnDrop(files) {
  const f = Array.from(files)
  const image = f.find(x => x.type.startsWith('image/'))
  if (image) formCrearGarantia.imagen_ficha = image
}

const { ImageisOverDropZone } = useDropZone(dropZoneRef, {
    ImageOnDrop,
    dataTypes: ['file']
})


function handleInputImg(e) {
  formCrearGarantia.imagen_ficha = e.target.files?.[0] ?? null
}

function modalCrearGarantia(){
    EstadomodalCrearGarantia.value = true;
}


function sendFormCrearGarantia(){
    router.post(route('admin.garantia.store'), formCrearGarantia, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Garantia creado',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formCrearGarantia).forEach(key => {
                if (key === 'referencias') {
                    formCrearGarantia.referencias = []
                } else {
                    formCrearGarantia[key] = ''
                }
            });

            EstadomodalCrearGarantia.value = false;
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
/* END CREAR PRESUPUESTO SECTION */



/* SHOW MODAL DOCS */
const itemToShowDoc = reactive({
    documento_pdf: null, 
})

function showDoc(item){
    modalShowDoc.value = true
    itemToShowDoc.documento_pdf = item.documento_pdf;
    itemToShowDoc.telefono_cliente = item.telefono_cliente;
}

/* SHOW MODAL IMG */
const itemToShowImg = reactive({
    imagen_ficha: null, 
})
function showImg(item){
    modalShowImg.value = true
    itemToShowImg.imagen_ficha = item.imagen_ficha;
    itemToShowImg.telefono_cliente = item.telefono_cliente;

}


/* EDITAR GARANTIA */
const formEditarGarantia = reactive({
    id: '',
    proveedor : '' ,
    telefono_cliente : '' ,
    nombre_cliente : '' ,
    referencia: '' , 
    tienda: '',
    // imagen_ficha: null , 
    estado_garantia: '',
})


function showModalEditar(item){
    EstadomodalEditarGarantia.value = true;
    formEditarGarantia.id = item.id  
    formEditarGarantia.proveedor  = item.proveedor  
    formEditarGarantia.telefono_cliente  = item.telefono_cliente  
    formEditarGarantia.nombre_cliente  = item.nombre_cliente  
    formEditarGarantia.referencia  = item.referencia  
    formEditarGarantia.tienda  = item.tienda  
    // formEditarGarantia.documento_pdf = item.documento_pdf  
    // formEditarGarantia.imagen_ficha = item.imagen_ficha  
    formEditarGarantia.estado_garantia = item.estado_garantia

}

function sendFormEditarGarantia(){
    //enviar
    router.put(route('admin.garantia.update',formEditarGarantia.id), formEditarGarantia, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Garantia modificada',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formEditarGarantia).forEach(key => {
                formEditarGarantia[key] = ''
            });

            EstadomodalEditarGarantia.value = false;
            erroresEditar.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
         
            erroresEditar.value = err; // Limpiar errores
           
        },
        onFinish: () => {
        }
    });
}


/* editar pdf */
const formEditarPdf = reactive({
    id: '',
    documento_pdf: null , 
    // imagen_ficha: null , 
})

//pdf on drop
function onDropEditarPdf(files) {
  const f = Array.from(files)
  const pdf = f.find(x => x.type === 'application/pdf')
  if (pdf) formEditarPdf.documento_pdf = pdf
}

const { EditPdfisOverDropZone } = useDropZone(dropZoneRef, {
    onDropEditarPdf,
    dataTypes: ['file']
})

function handleInputEditarPdf(e) {
  formEditarPdf.documento_pdf = e.target.files?.[0] ?? null
}


function showModalEditarPdf(item){
    EstadomodalEditarPdf.value = true;
    formEditarPdf.id = item.id
}

function sendFormEditarPdf(){
    console.log(formEditarPdf)
    router.post(route('admin.garantia.update.pdf',formEditarPdf.id), formEditarPdf, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Garantia modificada',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formEditarPdf).forEach(key => {
                formEditarPdf[key] = ''
            });

            EstadomodalEditarPdf.value = false;
            erroresEditar.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
            erroresEditar.value = err; // Limpiar errores
        },
        onFinish: () => {
        }
    });
}


/* editar imagen_fichas */

/* editar pdf */
const formEditarImg = reactive({
    id: '',
    imagen_ficha: null , 
    // imagen_ficha: null , 
})

//pdf on drop
function onDropEditarImg(files) {
  const f = Array.from(files)
  const pdf = f.find(x => x.type === 'application/pdf')
  if (pdf) formEditarImg.imagen_ficha = pdf
}

const { EditImgisOverDropZone } = useDropZone(dropZoneRef, {
    onDropEditarImg,
    dataTypes: ['file']
})

function handleInputEditarImg(e) {
  formEditarImg.imagen_ficha = e.target.files?.[0] ?? null
}


function showModalEditarImg(item){
    EstadomodalEditarImg.value = true;
    formEditarImg.id = item.id
}

function sendFormEditarImg(){
    console.log(formEditarImg)
    router.post(route('admin.garantia.update.img',formEditarImg.id), formEditarImg, {
        onSuccess: () => {
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Ficha tecnica modificada',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            Object.keys(formEditarImg).forEach(key => {
                formEditarImg[key] = ''
            });

            EstadomodalEditarImg.value = false;
            erroresEditar.value = {}; // Limpiar errores
            mensajeError.value = '';
        },
        onError: (err) => {
            let errorString = '';
            erroresEditar.value = err; // Limpiar errores
        },
        onFinish: () => {
        }
    });
}



/* === MODAL COMBINADO: SUBIR DOCUMENTOS === */
const formSubirDocumentos = reactive({
    id: '',
    documento_pdf: null,
    imagen_ficha: null,
})
const erroresSubir = ref({})

function showModalSubirDocumentos(item) {
    formSubirDocumentos.id = item.id
    formSubirDocumentos.documento_pdf = null
    formSubirDocumentos.imagen_ficha = null
    erroresSubir.value = {}
    EstadomodalSubirDocumentos.value = true
}

function handleInputSubirDoc(e) {
    formSubirDocumentos.documento_pdf = e.target.files?.[0] ?? null
}
function handleInputSubirImg(e) {
    formSubirDocumentos.imagen_ficha = e.target.files?.[0] ?? null
}

async function sendFormSubirDocumentos() {
    const id = formSubirDocumentos.id
    const promises = []

    if (formSubirDocumentos.documento_pdf) {
        promises.push(
            new Promise((resolve, reject) => {
                router.post(
                    route('app.garantia.update.pdf', id),
                    { documento_pdf: formSubirDocumentos.documento_pdf },
                    { onSuccess: resolve, onError: (e) => { erroresSubir.value = { ...erroresSubir.value, ...e }; reject(e) } }
                )
            })
        )
    }

    if (formSubirDocumentos.imagen_ficha) {
        promises.push(
            new Promise((resolve, reject) => {
                router.post(
                    route('app.garantia.update.img', id),
                    { imagen_ficha: formSubirDocumentos.imagen_ficha },
                    { onSuccess: resolve, onError: (e) => { erroresSubir.value = { ...erroresSubir.value, ...e }; reject(e) } }
                )
            })
        )
    }

    if (promises.length === 0) return

    try {
        await Promise.all(promises)
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success',
            title: 'Documentos subidos correctamente',
            showConfirmButton: false, timer: 2500, timerProgressBar: true
        })
        EstadomodalSubirDocumentos.value = false
    } catch (_) {
        // errores ya asignados
    }
}
/* === END MODAL COMBINADO === */


// $table->string('proveedor');
//             $table->string('telefono_cliente');
//             $table->string('nombre_cliente');
//             $table->string('documento_pdf')->nullable();
//             $table->string('imagen_ficha')->nullable();
//             $table->string('estado_garantia')->comment('[pendiente-completada-rechazada]');
</script>

<template>

    <Head title="Garantias - Referencias" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de garantías</h2>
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
                            Gestion de garantias
                        </h1>
                        <a :href="route('admin.dashboard')"
                            class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 " />
                            <span>Atrás</span>
                        </a>
                    </div>

                    <hr>

                    <div class="pt-3">
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-1 px-4 rounded inline-flex items-center"
                            @click="modalCrearGarantia">
                            <span>Crear garantia</span>
                        </button>
                    </div>

                    <GarantiaFiltros v-model:tienda="filtroTienda" v-model:estado="filtroEstado"
                        v-model:busqueda="searchQuery" @limpiar="limpiarFiltros" />

                    <div class="pb-10">
                        
                       
                        <EasyDataTable 
                            class="space-y-4"
                            :headers="tableHeaders" 
                            :items="garantiaData"
                            :filter-options="opcionesFiltro"
                            :search-field="['telefono','nombre','matricula','usuario_registra','referencia','tienda']" 
                            :search-value="searchQuery"
                            :rows-per-page="10" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
                            alternating
                        >
                            <!-- checkbox del header -->
                           
                            <template #item-created_at="item">
                                {{ item.created_at ? new Date(item.created_at).toLocaleDateString('es-ES') : '-' }}
                            </template>

                            <template #item-estado_garantia="item">
                                <span :class="{
                                    'px-2 py-1 rounded-full text-xs font-medium': true,
                                    'bg-green-100 text-green-800': item.estado_garantia === 'completada',
                                    'bg-yellow-100 text-yellow-800': item.estado_garantia === 'pendiente',
                                    'bg-red-100 text-red-800': item.estado_garantia === 'rechazada'
                                }
                                    ">
                                    {{ item.estado_garantia }}
                                </span>
                            </template>

                            <template #item-documento_pdf="item">
                                <div class="flex justify-center items-center">
                                    <button
                                        v-if="item.documento_pdf"
                                        @click="showDoc(item)"
                                        title="Ver documento de garantía"
                                        class="p-2 rounded-full bg-green-100 text-green-700 hover:bg-green-600 hover:text-white transition-all shadow-sm"
                                    >
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                    <button
                                        v-else
                                        @click="showModalSubirDocumentos(item)"
                                        title="Sin documento - Clic para subir"
                                        class="p-2 rounded-full bg-red-100 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                    >
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <template #item-imagen_ficha="item">
                                <div class="flex justify-center items-center">
                                    <button 
                                        v-if="item.imagen_ficha"
                                        @click="showImg(item)"
                                        title="Ver ficha técnica"
                                        class="p-2 rounded-full bg-green-100 text-green-700 hover:bg-green-600 hover:text-white transition-all shadow-sm"
                                    >
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                    <button 
                                        v-else
                                        @click="showModalSubirDocumentos(item)"
                                        title="Sin ficha técnica - Clic para subir"
                                        class="p-2 rounded-full bg-red-100 text-red-600 hover:bg-red-600 hover:text-white transition-all shadow-sm"
                                    >
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                </div>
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
                                                    <button @click="showModalEditarPdf(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Editar garantia (PDF)
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="showModalEditarImg(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Editar ficha tecnica
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="showModalSubirDocumentos(item)" class="block w-full px-4 py-2 text-left text-sm font-semibold text-indigo-700 hover:bg-indigo-50 border-t border-gray-100">
                                                        📎 Subir documentos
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

               <!-- crear garantia -->
                <div v-if="EstadomodalCrearGarantia" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormCrearGarantia">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Crear Garantia
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <select id="proveedor" v-model="formCrearGarantia.proveedor"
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
                                                    <input type="text" id="telefono_cliente" maxlength="30" v-model="formCrearGarantia.telefono_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.telefono_cliente" class="text-red-500 text-xs italic">{{ errores.telefono_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formCrearGarantia.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.nombre_cliente" class="text-red-500 text-xs italic">{{ errores.nombre_cliente }}</div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="referencia"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Referencia:</label>
                                                    <input type="text" id="referencia" v-model="formCrearGarantia.referencia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="errores.referencia" class="text-red-500 text-xs italic">{{ errores.referencia }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="tienda"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Tienda:</label>
                                                    <select id="tienda" v-model="formCrearGarantia.tienda"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona una tienda</option>
                                                        <option v-for="t in tiendas" :key="t" :value="t">
                                                            {{ t }}
                                                        </option>
                                                    </select>
                                                    <div v-if="errores.tienda" class="text-red-500 text-xs italic">{{ errores.tienda }}</div>
                                                </div>
                                                
                                            </div>
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Plantilla PDF:</label>

                                            <div class="grid md:grid-cols-4 sm:grid-cols-1 gap-4">
                                                <div class="mb-4" v-for="file in pdfFiles" :key="file">
                                                    <a :href="'/pdfs/garantias-templates/' + file" target="_blank" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded m-1 block" :download="file">
                                                        {{ file }}
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="documento_pdf" class="block text-gray-700 text-sm font-bold mb-2">
                                                        Documento garantias:
                                                    </label>

                                                    <div
                                                        ref="dropZoneRef"
                                                        :class="[
                                                            'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                            isOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                        ]"
                                                    >
                                                    
                                                        <input
                                                            id="documento_pdf"
                                                            type="file"
                                                            accept="application/pdf"
                                                            class="absolute inset-0 opacity-0 cursor-pointer"
                                                            @change="handleInput"
                                                        />
                                                        <span class="text-gray-500 text-sm">
                                                            Arrastra y suelta tu PDF o haz clic para seleccionar
                                                        </span>
                                                    </div>

                                                    <p v-if="formCrearGarantia.documento_pdf" class="mt-2 text-xs text-gray-600">
                                                        Seleccionado: {{ formCrearGarantia.documento_pdf.name }}
                                                    </p>

                                                    <div v-if="errores.documento_pdf" class="text-red-500 text-xs italic">
                                                        {{ errores.documento_pdf }}
                                                    </div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="imagen_ficha" class="block text-gray-700 text-sm font-bold mb-2">
                                                        Imagen ficha ténica:
                                                    </label>

                                                    <div
                                                        ref="dropZoneRef"
                                                        :class="[
                                                            'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                            ImgeisOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                        ]"
                                                    >
                                                    
                                                        <input
                                                            id="imagen_ficha"
                                                            type="file"
                                                            accept="image/png, image/jpg, image/jpeg"
                                                            class="absolute inset-0 opacity-0 cursor-pointer"
                                                            @change="handleInputImg"
                                                        />
                                                        <span class="text-gray-500 text-sm">
                                                            Arrastra y suelta tu imagen de ficha tecnica o haz clic para seleccionar
                                                        </span>
                                                    </div>

                                                    <p v-if="formCrearGarantia.imagen_ficha" class="mt-2 text-xs text-gray-600">
                                                        Seleccionado: {{ formCrearGarantia.imagen_ficha.name }}
                                                    </p>

                                                    <div v-if="errores.imagen_ficha" class="text-red-500 text-xs italic">
                                                        {{ errores.imagen_ficha }}
                                                    </div>
                                                </div>

                                         
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Crear Garantia
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadomodalCrearGarantia = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- editar garantia -->
                <div v-if="EstadomodalEditarGarantia" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormEditarGarantia">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar Garantia
                                            </h3>
                                            <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                                <div class="mb-4">
                                                    <label for="proveedor"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Proveedor:</label>
                                                    <select id="proveedor" v-model="formEditarGarantia.proveedor"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona un proveedor</option>
                                                        <option v-for="proveedor in proveedores" :key="proveedor" :value="proveedor">
                                                            {{ proveedor }}
                                                        </option>
                                                    </select>
                                                    <div v-if="erroresEditar.proveedor" class="text-red-500 text-xs italic">{{ erroresEditar.proveedor }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="telefono_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Teléfono Cliente:</label>
                                                    <input type="text" id="telefono_cliente" maxlength="30" v-model="formEditarGarantia.telefono_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditar.telefono_cliente" class="text-red-500 text-xs italic">{{ erroresEditar.telefono_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="nombre_cliente"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Nombre Cliente:</label>
                                                    <input type="text" id="nombre_cliente" v-model="formEditarGarantia.nombre_cliente"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditar.nombre_cliente" class="text-red-500 text-xs italic">{{ erroresEditar.nombre_cliente }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="referencia"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Referencia:</label>
                                                    <input type="text" id="referencia" v-model="formEditarGarantia.referencia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                    <div v-if="erroresEditar.referencia" class="text-red-500 text-xs italic">{{ erroresEditar.referencia }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="tienda"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Tienda:</label>
                                                    <select id="tienda" v-model="formEditarGarantia.tienda"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option value="" disabled>Selecciona una tienda</option>
                                                        <option v-for="t in tiendas" :key="t" :value="t">
                                                            {{ t }}
                                                        </option>
                                                    </select>
                                                    <div v-if="erroresEditar.tienda" class="text-red-500 text-xs italic">{{ erroresEditar.tienda }}</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label for="estado_garantia"
                                                        class="block text-gray-700 text-sm font-bold mb-2">Estado Garantía:</label>
                                                    <select id="estado_garantia" v-model="formEditarGarantia.estado_garantia"
                                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                        <option v-for="estado in ['pendiente','completada','rechazada']" :key="estado" :value="estado">
                                                            {{ estado.charAt(0).toUpperCase() + estado.slice(1) }}
                                                        </option>
                                                    </select>
                                                    <div v-if="erroresEditar.estado_garantia" class="text-red-500 text-xs italic">{{erroresEditar.estado_garantia }}</div>
                                                </div>
                                            
                                                
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                        Editar Garantia
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadomodalEditarGarantia = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- editar pdf -->
                <div v-if="EstadomodalEditarPdf" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormEditarPdf">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar documento garantia (PDF)
                                            </h3>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                    <div class="mb-4">
                                                        <label for="documento_pdf" class="block text-gray-700 text-sm font-bold mb-2">
                                                            Documento garantias:
                                                        </label>

                                                        <div
                                                            ref="dropZoneRef"
                                                            :class="[
                                                                'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                                EditPdfisOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                            ]"
                                                        >
                                                        
                                                            <input
                                                                id="documento_pdf"
                                                                type="file"
                                                                accept="application/pdf"
                                                                class="absolute inset-0 opacity-0 cursor-pointer"
                                                                @change="handleInputEditarPdf"
                                                            />
                                                            <span class="text-gray-500 text-sm">
                                                                Arrastra y suelta tu PDF o haz clic para seleccionar
                                                            </span>
                                                        </div>

                                                        <p v-if="formEditarPdf.documento_pdf" class="mt-2 text-xs text-gray-600">
                                                            Seleccionado: {{ formEditarPdf.documento_pdf.name }}
                                                        </p>

                                                        <div v-if="erroresEditar.documento_pdf" class="text-red-500 text-xs italic">
                                                            {{ erroresEditar.documento_pdf }}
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
                                        Editar garantia (PDF)
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadomodalEditarPdf = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- editar imagen -->
                <div v-if="EstadomodalEditarImg" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
                    role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>
                        <div
                            class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <form @submit.prevent="sendFormEditarImg">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="">
                                        <div>
                                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                Editar ficha tecnica (Imagen)
                                            </h3>
                                            <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                                    <div class="mb-4">
                                                        <label for="ficha_tecnica" class="block text-gray-700 text-sm font-bold mb-2">
                                                            Ficha tecnica:
                                                        </label>

                                                        <div
                                                            ref="dropZoneRef"
                                                            :class="[
                                                                'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                                EditImgisOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                            ]"
                                                        >
                                                        
                                                            <input
                                                                id="ficha_tecnica"
                                                                type="file"
                                                                accept="application/pdf"
                                                                class="absolute inset-0 opacity-0 cursor-pointer"
                                                                @change="handleInputEditarImg"
                                                            />
                                                            <span class="text-gray-500 text-sm">
                                                                Arrastra y suelta tu imagen o haz clic para seleccionar
                                                            </span>
                                                        </div>

                                                        <p v-if="formEditarImg.imagen_ficha" class="mt-2 text-xs text-gray-600">
                                                            Seleccionado: {{ formEditarImg.imagen_ficha.name }}
                                                        </p>

                                                        <div v-if="erroresEditar.imagen_ficha" class="text-red-500 text-xs italic">
                                                            {{ erroresEditar.imagen_ficha }}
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
                                        Editar ficha tecnica
                                    </button>
                                    <button type="button"
                                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                        @click="EstadomodalEditarImg = false">
                                        Cerrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>



                <!-- ===== MODAL COMBINADO: SUBIR DOCUMENTOS ===== -->
                <div v-if="EstadomodalSubirDocumentos" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-subir-title" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div class="fixed inset-0 bg-gray-600 bg-opacity-75 transition-opacity" @click="EstadomodalSubirDocumentos = false"></div>
                        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden z-10">

                            <!-- Header -->
                            <div class="bg-indigo-600 px-6 py-4 flex items-center justify-between">
                                <h3 class="text-white text-lg font-bold" id="modal-subir-title">📎 Subir documentos de garantía</h3>
                                <button @click="EstadomodalSubirDocumentos = false" class="text-indigo-200 hover:text-white transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <!-- Body: 2 paneles -->
                            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200">

                                <!-- Panel izquierdo: Documento garantía -->
                                <div class="p-6 flex flex-col gap-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-2xl">📄</span>
                                        <div>
                                            <p class="font-semibold text-gray-800">Documento de garantía</p>
                                            <p class="text-xs text-gray-500">PDF o foto del documento</p>
                                        </div>
                                    </div>

                                    <label
                                        class="flex flex-col items-center justify-center border-2 border-dashed border-cyan-300 rounded-xl p-6 cursor-pointer bg-cyan-50 hover:bg-cyan-100 transition min-h-[140px] relative"
                                    >
                                        <input
                                            type="file"
                                            accept="application/pdf,image/jpeg,image/png,image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer"
                                            @change="handleInputSubirDoc"
                                        />
                                        <svg class="h-8 w-8 text-cyan-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <span class="text-sm text-cyan-600 font-medium text-center">
                                            <span v-if="formSubirDocumentos.documento_pdf">✅ {{ formSubirDocumentos.documento_pdf.name }}</span>
                                            <span v-else>Arrastra o pulsa para seleccionar<br><span class="text-xs text-gray-400">PDF, JPG, PNG</span></span>
                                        </span>
                                    </label>

                                    <div v-if="erroresSubir.documento_pdf" class="text-red-500 text-xs">{{ erroresSubir.documento_pdf }}</div>
                                </div>

                                <!-- Panel derecho: Ficha técnica -->
                                <div class="p-6 flex flex-col gap-3">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-2xl">🖼️</span>
                                        <div>
                                            <p class="font-semibold text-gray-800">Ficha técnica</p>
                                            <p class="text-xs text-gray-500">Foto de la ficha del recambio</p>
                                        </div>
                                    </div>

                                    <label
                                        class="flex flex-col items-center justify-center border-2 border-dashed border-emerald-300 rounded-xl p-6 cursor-pointer bg-emerald-50 hover:bg-emerald-100 transition min-h-[140px] relative"
                                    >
                                        <input
                                            type="file"
                                            accept="image/jpeg,image/png,image/jpg"
                                            class="absolute inset-0 opacity-0 cursor-pointer"
                                            @change="handleInputSubirImg"
                                        />
                                        <svg class="h-8 w-8 text-emerald-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-sm text-emerald-600 font-medium text-center">
                                            <span v-if="formSubirDocumentos.imagen_ficha">✅ {{ formSubirDocumentos.imagen_ficha.name }}</span>
                                            <span v-else>Arrastra o pulsa para seleccionar<br><span class="text-xs text-gray-400">JPG, PNG</span></span>
                                        </span>
                                    </label>

                                    <div v-if="erroresSubir.imagen_ficha" class="text-red-500 text-xs">{{ erroresSubir.imagen_ficha }}</div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                <button
                                    type="button"
                                    @click="EstadomodalSubirDocumentos = false"
                                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm hover:bg-gray-100 transition"
                                >
                                    Cancelar
                                </button>
                                <button
                                    type="button"
                                    @click="sendFormSubirDocumentos"
                                    :disabled="!formSubirDocumentos.documento_pdf && !formSubirDocumentos.imagen_ficha"
                                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed transition"
                                >
                                    Subir documentos
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ===== END MODAL COMBINADO ===== -->


                <!-- modals ver documentos e imagenes -->
                <div v-if="modalShowDoc" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                      
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                    
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Visualización de Documento PDF
                                    </h3>
                                    <div class="mt-2">
                                        <!-- <iframe :src="'storage/app/pdfs/'+itemToShowDoc.telefono_cliente+'/'+itemToShowDoc.documento_pdf" width="100%" height="800px"></iframe> -->
                                        <iframe :src="`/media/garantias/pdfs/${itemToShowDoc.documento_pdf}`"  width="100%" height="800px"/>

                                        <!-- itemToShowDoc.documento_pdf = item.documento_pdf; -->
                                        <!-- itemToShowDoc.telefono_cliente = item.telefono_cliente; -->
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="modalShowDoc = false">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div v-if="modalShowImg" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Visualización de Imagen
                                    </h3>
                                    <div class="mt-2">
                                        <img :src="`/media/garantias/images/${itemToShowImg.imagen_ficha}`"  style=" width: auto; height: auto;" />

                                        <!-- <iframe :src="`/media/garantias/images/${itemToShowImg.telefono_cliente}/${itemToShowImg.imagen_ficha}`"  width="100%" height="600px"/> -->
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="modalShowImg = false">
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
