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
const erroresEditarUsuario = ref('');
const erroresEditarPass = ref('');

const searchQuery = ref('')
const modalCrearUsuario = ref(false)
const EstadoshowModalEditar  = ref(false)
const EstadoshowModalEditarPass  = ref(false)
const EstadoshowModalEliminar = ref(false)

const EstadoModalEliminarUsuario = ref(false)
// const EstadoshowModalProductos = ref(false)

// Datos de ejemplo para vales de crédito
const usuarios = computed(() => page.props?.usuarios ?? []);

// Configuración de la tabla
const tableHeaders = [
    { text: 'ID', value: 'id', sortable: true },
    { text: 'Nombre', value: 'name', sortable: true },
    { text: 'Email', value: 'email', sortable: true },
    { text: 'Tipo de Perfil', value: 'tipo_perfil', sortable: true },
    { text: 'Fecha de Creación', value: 'created_at', sortable: true },
    { text: 'Acciones', value: 'actions', sortable: false }
];
/* crear usuario */
const formCreateUsuario = reactive({
    name: '',
    email: '',
    password: '',
    tipo_perfil: '',
})

function sendFormCrearUsuario(){
    router.post(route('admin.usuario.store'), formCreateUsuario, {
        onSuccess: () => {
            modalCrearUsuario.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Usuario creado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            //limpiamos el objeto
            Object.keys(formCreateUsuario).forEach(key => { formCreateUsuario[key] = ''});

            errores.value = {}; // Limpiar errores
        },
        onError: (err) => {
            errores.value = err; 

        },
        onFinish: () => {
        }
    });
}

/* editar usuario */
const formEditarUsuario = reactive({
    id: '',
    name: '',
    email: '',
    password: '',
    tipo_perfil: '',
})
function openModalEditUsuario(usuario){
    EstadoshowModalEditar.value = true;
    formEditarUsuario.id = usuario.id;
    formEditarUsuario.name = usuario.name;
    formEditarUsuario.email = usuario.email;
    formEditarUsuario.tipo_perfil = usuario.tipo_perfil;
}
function sendFormEditarUsuario(){
    router.post(route('admin.usuario.update',formEditarUsuario.id), formEditarUsuario, {
        onSuccess: () => {
            EstadoshowModalEditar.value = false;
            Swal.fire({
                toast: true,
                position: 'top-end',   // esquina superior derecha
                icon: 'success',
                title: mensajeExitoToast.value ?? 'Usuario modificado correctamente',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            })
            //limpiamos el objeto
            Object.keys(formEditarUsuario).forEach(key => { formEditarUsuario[key] = ''});

            erroresEditarUsuario.value = {}; // Limpiar erroresEditarUsuario
        },
        onError: (err) => {
            erroresEditarUsuario.value = err; 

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
function openModalEditUsuarioPass(usuario){
    EstadoshowModalEditarPass.value = true;
    formEditarPass.id = usuario.id;
    formEditarPass.password = ''; // Limpiar contraseña
    erroresEditarPass.value = {}; // Limpiar errores
}
function sendFormCambiarPass(){
    router.post(route('admin.usuario.updatePass',formEditarPass.id), formEditarPass, {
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

/* eliminar usuario */
const formEliminar = reactive({
    id: '',
})

function openModalDelUsuario(usuario){
    EstadoshowModalEliminar.value = true;
    formEliminar.id = usuario.id;
}

function sendFormEliminar(){
    router.post(route('admin.usuario.destroy', formEliminar.id), formEliminar, {
        onSuccess: () => {
            EstadoshowModalEliminar.value = false;
            if(!page.props.flash.errorToast){
                Swal.fire({
                    toast: true,
                    position: 'top-end',   // esquina superior derecha
                    icon: 'success',
                    title: mensajeExitoToast.value ?? 'Contraseña modificada correctamente',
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

</script>

<template>
    <Head title="Usuarios kata" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pizarra de gestion de usuarios</h2>
        </template>

        <div class="py-12">
            <!-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> -->
            <div class="max-w-[85%] mx-auto sm:px-6 lg:px-8">
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido {{$page.props.auth.user.name }}.</h2> -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <div class="flex justify-between items-center">
                        <h1 class="font-semibold font-medium text-2xl text-gray-800 leading-tight py-2 mb-3">
                            Gestion de usuarios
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
                            @click="modalCrearUsuario= true"
                        >
                            <span>Crear nuevo usuario</span>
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
                            :items="usuarios"
                            :search-field="['name','email','password','tipo_perfil',]"
                            :search-value="searchQuery"
                            :rows-per-page="20" :rows-items="[10, 20, 50, 100]" 
                            :loading="false"
                            table-class-name="customize-table"  
                            alternating
                        >
                      
                            <template #item-created_at="item">
                                {{ new Date(item.created_at).toLocaleDateString('es-ES') }}
                            </template>
                            <template #item-tipo_perfil="item">
                                <span :class="{
                                    'px-2 py-1 rounded-full text-xs font-medium': true,
                                    'bg-green-100 text-green-800': item.tipo_perfil === 'user',
                                    'bg-orange-100 text-orange-800': item.tipo_perfil === 'admin',
                                }">
                                    {{ item.tipo_perfil=='user'? 'Taller' : 'Administrador'  }}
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
                                                    <button @click="openModalEditUsuario(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
                                                        Editar
                                                    </button>
                                                </MenuItem>

                                                <MenuItem>
                                                    <button @click="openModalEditUsuarioPass(item)" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-200 ">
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

        <!-- modal crear usuario  -->
        <div v-if="modalCrearUsuario" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormCrearUsuario">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Crear usuario
                                    </h3>
                                    <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="name"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre:</label>
                                            <input type="text" id="name" v-model="formCreateUsuario.name"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.name" class="text-red-500 text-xs italic">{{ errores.name }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="email"
                                                class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                                            <input type="email" id="email" v-model="formCreateUsuario.email"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.email" class="text-red-500 text-xs italic">{{errores.email }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="password"
                                                class="block text-gray-700 text-sm font-bold mb-2">Contraseña:</label>
                                            <input type="password" id="password" v-model="formCreateUsuario.password"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="errores.password" class="text-red-500 text-xs italic">{{errores.password }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="tipo_perfil"
                                                class="block text-gray-700 text-sm font-bold mb-2">Tipo de Perfil:</label>
                                            <select id="tipo_perfil" v-model="formCreateUsuario.tipo_perfil"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <option value="" disabled>Selecciona un tipo de perfil</option>
                                                <option value="admin">Administrador</option>
                                                <option value="user">Usuario / Taller</option>
                                            </select>
                                            <div v-if="errores.tipo_perfil" class="text-red-500 text-xs italic">{{ errores.tipo_perfil }}</div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Crear usuario
                            </button>
                            <button type="button"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm"
                                @click="modalCrearUsuario = false">
                                Cerrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- modal editar usuario  -->
        <div v-if="EstadoshowModalEditar" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true">
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                    aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <form @submit.prevent="sendFormEditarUsuario">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Editar usuario
                                    </h3>
                                    <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                                        <div class="mb-4">
                                            <label for="name"
                                                class="block text-gray-700 text-sm font-bold mb-2">Nombre:</label>
                                            <input type="text" id="name" v-model="formEditarUsuario.name"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarUsuario.name" class="text-red-500 text-xs italic">{{ erroresEditarUsuario.name }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="email"
                                                class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                                            <input type="email" id="email" v-model="formEditarUsuario.email"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                            <div v-if="erroresEditarUsuario.email" class="text-red-500 text-xs italic">{{erroresEditarUsuario.email }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="tipo_perfil"
                                                class="block text-gray-700 text-sm font-bold mb-2">Tipo de Perfil:</label>
                                            <select id="tipo_perfil" v-model="formEditarUsuario.tipo_perfil"
                                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                                <option value="" disabled>Selecciona un tipo de perfil</option>
                                                <option value="admin">Administrador</option>
                                                <option value="user">Usuario / Taller</option>
                                            </select>
                                            <div v-if="erroresEditarUsuario.tipo_perfil" class="text-red-500 text-xs italic">{{ erroresEditarUsuario.tipo_perfil }}</div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-green-300 shadow-sm px-4 py-2 bg-white text-base font-medium ml-3 text-green-700 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                Editar usuario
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

        <!-- modal eliminar usuario  -->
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
                                            ¿Estás seguro de que quieres eliminar este usuario? <br>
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