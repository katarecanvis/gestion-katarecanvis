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
const mensajeExitoToast =  computed(() => page.props.flash?.successToast);
const mensajeErrorToast =  computed(() => page.props.flash?.errorToast);

const errores = ref('');
const erroresEditarProveedor = ref('');
const erroresEditarPass = ref('');
const erroresEditarImagen = ref('');

const searchQuery = ref('')
const modalCrearProveedor = ref(false)
const EstadoshowModalEditar  = ref(false)

const EstadoshowModalEditarPass  = ref(false)
const EstadoshowModalEliminar = ref(false)

const modalEditarProveedorImagen = ref(false)
// const EstadoshowModalProductos = ref(false)

// Datos de ejemplo para vales de crédito
// const gestorPasswords = computed(() => page.props?.gestorPasswords ?? []);


const gestorPasswordsUnfiltered =  computed(() => page.props?.gestorPasswords ?? []);
const gestorPasswords = computed(() => {
    return gestorPasswordsUnfiltered.value.map(item => ({
        ...item,
        password_masket: '********',
        // usuario_registra: item.user ? item.user.name : 'N/A' // Ajusta 'name' al atributo correcto del modelo User
    }))
});


// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Nombre Usuario', value: 'nombre_usuario', sortable: true },
    { text: 'Nombre Proveedor', value: 'nombre_proveedor', sortable: true },
    { text: 'Password', value: 'password_masket', sortable: true },
    { text: 'Enlace Proveedor', value: 'enlace_proveedor', sortable: true },
    { text: 'Imagen Proveedor', value: 'imagen_proveedor', sortable: true },
    { text: 'Fecha registro', value: 'created_at', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];

/* protected $fillable = [
        'nombre_usuario',
        'nombre_proveedor',
        'password',
        'enlace_proveedor',
    ];
*/

/* crear proveedor */
const formCreateProveedorPass = reactive({
    nombre_usuario: '',
    nombre_proveedo:'',
    password:'',
    enlace_proveedor:'',
    imagen_proveedor: null,
})

function sendFormCrearProveedorPass(){
    router.post(route('admin.proveedor.store'), formCreateProveedorPass, {
        onSuccess: () => {
            modalCrearProveedor.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Proveedor creado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            //limpiamos el objeto
            Object.keys(formCreateProveedorPass).forEach(key => { formCreateProveedorPass[key] = ''});

            errores.value = {}; // Limpiar errores
        },
        onError: (err) => {
            errores.value = err; 

        },
        onFinish: () => {
        }
    });
}


/* editar proveedor */
const formEditarProveedor = reactive({
    id: '',
    nombre_usuario: '',
    nombre_proveedor:'',
    password:'',
    enlace_proveedor:'',
})
function openModalEditProveedor(proveedor){
    EstadoshowModalEditar.value = true;
    formEditarProveedor.id = proveedor.id;
    formEditarProveedor.nombre_usuario = proveedor.nombre_usuario;
    formEditarProveedor.nombre_proveedor = proveedor.nombre_proveedor;
    formEditarProveedor.password = proveedor.password;
    formEditarProveedor.enlace_proveedor = proveedor.enlace_proveedor;
}
function sendFormEditarProveedor(){
    router.post(route('admin.proveedor.update',formEditarProveedor.id), formEditarProveedor, {
        onSuccess: () => {
            EstadoshowModalEditar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Proveedor modificado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            //limpiamos el objeto
            Object.keys(formEditarProveedor).forEach(key => { formEditarProveedor[key] = ''});
            erroresEditarProveedor.value = {}; // Limpiar erroresEditarProveedor
        },
        onError: (err) => {
            erroresEditarProveedor.value = err; 

        },
        onFinish: () => {
        }
    });
}

/* editar contraseña */
const formEditarPass = reactive({
    id: '',
    password: '',
})

function openModalEditPass(proveedor){
    EstadoshowModalEditarPass.value = true;
    formEditarPass.id = proveedor.id;
    formEditarPass.password = ''; // Limpiar contraseña
    erroresEditarPass.value = {}; // Limpiar errores
}

function sendFormCambiarPass(){
    router.post(route('admin.proveedor.updatePass',formEditarPass.id), formEditarPass, {
        onSuccess: () => {
            EstadoshowModalEditarPass.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Contraseña modificada correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })

            //limpiamos el objeto
            Object.keys(formEditarPass).forEach(key => { formEditarPass[key] = ''});
            erroresEditarPass.value = {}; // Limpiar erroresEditarPass
        },
        onError: (err) => {
            erroresEditarPass.value = err; 

        },
        onFinish: () => {
        }
    });
}

/*Editar imagen */
const formEditarProveedorPassImagen = reactive({
    id: '',
    imagen_proveedor: ''
})

function openModalEditarImagen(item){
    formEditarProveedorPassImagen.id = item.id;
    formEditarProveedorPassImagen.imagen_proveedor = item.imagen_proveedor 
    modalEditarProveedorImagen.value = true;
}

function sendFormEditarProveedorPassImagen(){
    router.post(route('admin.proveedorImg.edit', formEditarProveedorPassImagen.id), formEditarProveedorPassImagen, {
        onSuccess: () => {
            EstadoshowModalEliminar.value = false;
            if(!page.props.flash.errorToast){
                Swal.fire({
                    toast: true,
                    position: 'top-end',   // esquina superior derecha
                    icon: 'success',
                    title: mensajeExitoToast.value ?? 'Imagen editada correctamente',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                })
            }else{
                Swal.fire({
                    toast: true,
                    position: 'top-end',   // esquina superior derecha
                    icon: 'error',
                    title: mensajeErrorToast.value ?? 'No es posible editar',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                })
            }
            //limpiamos el objeto
            Object.keys(formEditarProveedorPassImagen).forEach(key => { formEditarProveedorPassImagen[key] = ''});
            erroresEditarImagen.value = {}; // Limpiar erroresEliminar
            modalEditarProveedorImagen.value = false;
        },
        onError: (err) => {
            erroresEditarImagen.value = err; 

        },
        onFinish: () => {
        }
    });
}


/* eliminar proveedor */
const formEliminar = reactive({
    id: '',
})

function openModalDelUsuario(proveedor){
    EstadoshowModalEliminar.value = true;
    formEliminar.id = proveedor.id;
}

function sendFormEliminar(){
    router.post(route('admin.proveedor.destroy', formEliminar.id), formEliminar, {
        onSuccess: () => {
            EstadoshowModalEliminar.value = false;
            if(!page.props.flash.errorToast){
                Swal.fire({
                    toast: true,
                    position: 'top-end',   // esquina superior derecha
                    icon: 'success',
                    title: mensajeExitoToast.value ?? 'Proveedor eliminado correctamente',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                })
            }else{
                Swal.fire({
                    toast: true,
                    position: 'top-end',   // esquina superior derecha
                    icon: 'error',
                    title: mensajeErrorToast.value ?? 'No es posible eliminar',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                })
            }
            //limpiamos el objeto
            Object.keys(formEliminar).forEach(key => { formEliminar[key] = ''});
            erroresEliminar.value = {}; // Limpiar erroresEliminar
        },
        onError: (err) => {
            erroresEliminar.value = err; 

        },
        onFinish: () => {
        }
    });
}

/* funcion copiar password */
async function copyPassToClipboard(password){
    try {
        // Verificar si la contraseña está vacía o es nula
        if (!password || password.trim() === '') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'No hay contraseña para copiar',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            return;
        }

        // Verificar si el navegador soporta la API del portapapeles
        if (!navigator.clipboard) {
            // Fallback para navegadores más antiguos
            const textArea = document.createElement('textarea');
            textArea.value = password;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
        } else {
            // Método moderno
            await navigator.clipboard.writeText(password);
        }

        // Mostrar notificación de éxito
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Contraseña copiada correctamente',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });

    } catch (error) {
        console.error('Error al copiar la contraseña:', error);
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: 'Error al copiar la contraseña',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    }
}

function handleInputImg(e) {
  formCreateProveedorPass.imagen_proveedor = e.target.files?.[0] ?? null
}

function handleInputImgEdit(e) {
    formEditarProveedorPassImagen.imagen_proveedor = e.target.files?.[0] ?? null
}

//modal ver imagen
const modalShowImg = ref(false);
const formVerImagen = reactive({
    imagen_proveedor: null,
})

function openModalVerImagen(proveedor){
    modalShowImg.value = true;
    formVerImagen.imagen_proveedor = proveedor.imagen_proveedor;
}

</script>

<template>
    <Head title="Gestion de contraseñas de proveedores" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de gestion de contraseñas de proveedores</h2>
        </template>

        <div class="py-12">
            <!-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> -->
            <div class="max-w-[85%] mx-auto sm:px-6 lg:px-8">
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido {{$page.props.auth.user.name }}.</h2> -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <div class="flex justify-between items-center">
                        <h1 class="font-semibold font-medium text-2xl text-gray-800 leading-tight py-2 mb-3">
                            Gestion de contraseñas de proveedores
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
                        <!-- Botón crear usuario a la izquierda -->
                        <button
                            class="bg-green-200 hover:bg-green-400 text-gray-800 font-bold py-3 px-4 rounded inline-flex items-center"
                            @click="modalCrearProveedor= true"
                        >
                            <span>Crear nuevo proveedor</span>
                        </button>
                    </div>

                    <div class="flex justify-end pt-4">
                        <input type="text" v-model="searchQuery"
                            placeholder="Buscar usuario...  "
                            class="w-[60%] mb-1 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    </div>
                   
                    <div class="pb-10">
                        <EasyDataTable 
                            class="space-y-4 my-11"
                            :headers="tableHeaders" 
                            :items="gestorPasswords"
                            :search-field="['nombre_usuario','nombre_proveedor','enlace_proveedor']"
                            :search-value="searchQuery"
                            :rows-per-page="20" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
                            alternating
                        >
                      
                            <template #item-created_at="item">
                                {{ new Date(item.created_at).toLocaleDateString('es-ES') }}
                            </template>

                            <template #item-password_masket="item">
                                <div class="flex items-center gap-2">
                                    <span>{{ item.password_masket }}</span>
                                    <button
                                        class="bg-gray-200 hover:bg-orange-400 text-gray-800 font-bold py-1 px-2 rounded text-xs"
                                        @click="copyPassToClipboard(item.password)"
                                        title="Copiar contraseña"
                                    >
                                        Copiar
                                    </button>
                                </div>
                            </template>

                            <template #item-enlace_proveedor="item">
                                <a :href="item.enlace_proveedor" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">
                                    {{ item.enlace_proveedor }}
                                </a>
                            </template>

                            <template #item-imagen_proveedor="item">
                                <div class="flex flex-col gap-2">
                                    <button @click="openModalVerImagen(item)" class="bg-gray-200 hover:bg-blue-400 text-gray-800 font-bold py-1 px-2 rounded text-xs">
                                        Ver Imagen
                                    </button>
                                    <button @click="openModalEditarImagen(item)" class="bg-gray-200 hover:bg-green-400 text-gray-800 font-bold py-1 px-2 rounded text-xs">
                                        Editar Imagen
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
                                                    <button @click="openModalEditProveedor(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Editar
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="openModalEditPass(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Cambiar contraseña
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="openModalDelUsuario(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200">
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
            </div>
        </div>

        <!-- modal Crear proveedor  -->
        <div v-if="modalCrearProveedor" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormCrearProveedorPass">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Crear proveedor
                                    </h3>

                                    <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="nombre_usuario"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre de usuario:</label>
                                            <input type="text" id="nombre_usuario" v-model="formCreateProveedorPass.nombre_usuario"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.nombre_usuario" class="text-red-500 text-xs italic">{{ errores.nombre_usuario }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="nombre_proveedor"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre del proveedor:</label>
                                            <input type="text" id="nombre_proveedor" v-model="formCreateProveedorPass.nombre_proveedor"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.nombre_proveedor" class="text-red-500 text-xs italic">{{ errores.nombre_proveedor }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="password"
                                                class="block text-gray-700 text-sm font-bold mb-2">Contraseña:</label>
                                            <input type="password" id="password" v-model="formCreateProveedorPass.password"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.password" class="text-red-500 text-xs italic">{{ errores.password }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="enlace_proveedor"
                                                class="block text-gray-700 text-sm font-bold mb-2">Enlace del proveedor:</label>
                                            <input type="text" id="enlace_proveedor" v-model="formCreateProveedorPass.enlace_proveedor"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.enlace_proveedor" class="text-red-500 text-xs italic">{{ errores.enlace_proveedor }}</div>
                                        </div>
                                    </div>
                                    <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="imagen_ficha" class="block text-gray-700 text-sm font-bold mb-2">
                                                Imagen logo proveedor:
                                            </label>

                                            <div
                                                ref="dropZoneRef"
                                                :class="[
                                                    'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                    ImgeisOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                ]"
                                            >
                                                <input
                                                    id="imagen_proveedor"
                                                    type="file"
                                                    accept="image/jpeg,image/png,image/jpg"
                                                    class="absolute inset-0 opacity-0 cursor-pointer"
                                                    @change="handleInputImg"
                                                />
                                                <span class="text-gray-500 text-sm">
                                                    Arrastra y suelta tu imagen de ficha tecnica o haz clic para seleccionar
                                                </span>
                                            </div>

                                            <p v-if="formCreateProveedorPass.imagen_proveedor" class="mt-2 text-xs text-gray-600">
                                                Seleccionado: {{ formCreateProveedorPass.imagen_proveedor.name }}
                                            </p>

                                            <div v-if="errores.imagen_proveedor" class="text-red-500 text-xs italic">
                                                {{ errores.imagen_proveedor }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Crear proveedor
                            </button>
                            <button type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                @click="modalCrearProveedor = false">
                                Cerrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal editar proveedor -->
        <div v-if="EstadoshowModalEditar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormEditarProveedor">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Editar proveedor
                                    </h3>
                                    <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="nombre_usuario"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre de usuario:</label>
                                            <input type="text" id="nombre_usuario" v-model="formEditarProveedor.nombre_usuario"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarProveedor.nombre_usuario" class="text-red-500 text-xs italic">{{ erroresEditarProveedor.nombre_usuario }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="nombre_proveedor"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre del proveedor:</label>
                                            <input type="text" id="nombre_proveedor" v-model="formEditarProveedor.nombre_proveedor"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarProveedor.nombre_proveedo" class="text-red-500 text-xs italic">{{ erroresEditarProveedor.nombre_proveedo }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="enlace_proveedor"
                                                class="block text-gray-700 text-sm font-bold mb-2">Enlace del proveedor:</label>
                                            <input type="text" id="enlace_proveedor" v-model="formEditarProveedor.enlace_proveedor"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarProveedor.enlace_proveedor" class="text-red-500 text-xs italic">{{ erroresEditarProveedor.enlace_proveedor }}</div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Editar proveedor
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

        <!-- modal editar contraseña  -->
        <div v-if="EstadoshowModalEditarPass" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormCambiarPass">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Editar contraseña
                                    </h3>
                                    <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="password"
                                                class="block text-gray-700 text-sm font-bold mb-2">Contraseña:</label>
                                            <input type="password" placeholder="la contraseña debe ser minimo 6 caracteres" id="password" v-model="formEditarPass.password"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarPass.password" class="text-red-500 text-xs italic">{{erroresEditarPass.password }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Cambiar contraseña
                            </button>
                            <button type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                @click="EstadoshowModalEditarPass = false">
                                Cerrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal eliminar proveedor  -->
        <div v-if="EstadoshowModalEliminar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormCambiarPass">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <div class="flex items-center">
                                        <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        <h3 class="text-2xl leading-6 font-medium text-gray-900" id="modal-title">
                                            Confirmar eliminación
                                        </h3>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-xl text-gray-500">
                                            ¿Estás seguro de que quieres eliminar este proveedor? <br>
                                            Esta acción no se puede deshacer.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm"
                                @click="sendFormEliminar()"
                            >
                                    Eliminar
                            </button>

                            <button type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm"
                                @click="EstadoshowModalEliminar = false"
                            >
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal ver imagen -->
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
                                <img :src="`/media/proveedores-imgs/${formVerImagen.imagen_proveedor}`"  style=" width: auto; height: auto;" />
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

        <!-- modal editar imagen -->
        <div v-if="modalEditarProveedorImagen" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormEditarProveedorPassImagen">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Editar imagen
                                    </h3>
                                    <div class="grid md:grid-cols-1 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="imagen_ficha" class="block text-gray-700 text-sm font-bold mb-2">
                                                Imagen logo proveedor:
                                            </label>

                                            <div
                                                ref="dropZoneRef"
                                                :class="[
                                                    'relative border-2 border-dashed rounded-md p-6 flex items-center justify-center bg-gray-50 cursor-pointer transition',
                                                    ImgeisOverDropZone ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-100'
                                                ]"
                                            >
                                                <input
                                                    id="imagen_proveedor"
                                                    type="file"
                                                    accept="image/jpeg,image/png,image/jpg"
                                                    class="absolute inset-0 opacity-0 cursor-pointer"
                                                    @change="handleInputImgEdit"
                                                />
                                                <span class="text-gray-500 text-sm">
                                                    Arrastra y suelta tu imagen de ficha tecnica o haz clic para seleccionar
                                                </span>
                                            </div>

                                            <p v-if="formEditarProveedorPassImagen.imagen_proveedor" class="mt-2 text-xs text-gray-600">
                                                Seleccionado: {{ formEditarProveedorPassImagen.imagen_proveedor.name }}
                                            </p>

                                            <div v-if="erroresEditarImagen.imagen_proveedor" class="text-red-500 text-xs italic">
                                                {{ erroresEditarImagen.imagen_proveedor }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Editar imagen 
                            </button>
                            <button type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                @click="modalEditarProveedorImagen = false">
                                Cerrar
                            </button>
                        </div>
                    </form>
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