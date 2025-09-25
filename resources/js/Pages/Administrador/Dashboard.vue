<script setup>

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

import { Head, usePage } from '@inertiajs/vue3';

import { 
    CurrencyDollarIcon, 
    UsersIcon, 
    ClipboardDocumentListIcon, 
    ClipboardDocumentCheckIcon,
    DocumentTextIcon,
    ExclamationTriangleIcon,
    CheckCircleIcon,
    CurrencyEuroIcon,
    InboxStackIcon,
    UserIcon,
    KeyIcon,
    CalculatorIcon,
} from '@heroicons/vue/24/outline'

//reactive -> para formularios
//ref --> variables con `.value`
//computed-> datos del backend
//importamos el page para poder usar los elementos del backend
const page = usePage();
const items = [
    {
        title: 'Listado de Proveedores',
        description: 'Administra los proveedores disponibles y activos en la empresa',
        action: 'Ver Proveedores',
        link: route('admin.proveedoresList'),
        icon: UsersIcon
    },
    {
        title: 'Vales de Crédito',
        description: 'Genera vales de crédito para los clientes',
        action: 'Ver Vales',
        link: route('admin.vales.index'),
        icon: CurrencyDollarIcon
    },
    {
        title: 'Pizarra Virtual Deudas',
        description: 'Inserta y gestiona deudas de clientes morosos',
        action: 'Ver Morosos',
        link: route('admin.deudas.index'),
        icon: ExclamationTriangleIcon
    },
    {
        title: 'Gestión de Presupuestos',
        description: 'Administra solicitudes y referencias de clientes',
        action: 'Registrar Solicitud',
        link: route('admin.presupuesto.index'),
        icon: DocumentTextIcon
    },
    {
        title: 'Gestión de Garantías',
        description: 'Registra y actualiza las garantías de productos',
        action: 'Registrar Garantía',
        link: route('admin.garantia.index'),
        icon: CheckCircleIcon
    },
    {
        title: 'Gestión de Pedidos',
        description: 'Registra y administra pedidos de clientes y proveedores',
        action: 'Registrar Pedido',
        link: route('admin.pedidos.index'),
        icon: ClipboardDocumentListIcon
    },
    {
        title: 'Gestión de Abonos',
        description: 'Registra y administra abonos realizados',
        action: 'Registrar Abono',
        link: route('admin.abonos.index'),
        icon: CurrencyEuroIcon
    },
    {
        title: 'Material Kata',
        description: 'Registra y administra el material de kata',
        action: 'Registrar meterial',
        link: route('admin.MaterialKata.index'),
        // link: '#',
        icon: InboxStackIcon
    },
    {
        title: 'Perfiles de usuario',
        description: 'Registra y administra los usuarios de la aplicacion',
        action: 'Registrar usuario',
        link: route('admin.usuarios.index'),
        // link: '#',
        icon: UserIcon
    },
    {
        title: 'Gestor de proveedores',
        description: 'Registra y administra las contraseñas de las plataformas de los proveedores',
        action: 'Registrar usuario/contraseña',
        link: route('admin.proveedor.index'),
        // link: '#',
        icon: KeyIcon
    },
    {
        title: 'Calculadora de precios',
        description: 'Consulta la calculadora de precios y registra nuevas familias',
        action: 'Consultar precios y registrar familias',
        link: route('admin.calculadora.index'),
        icon: CalculatorIcon
    },
]
</script>

<template>
    <Head title="Inicio" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inicio</h2>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido  {{ $page.props.auth.user.name }}.</h2>
                <!-- cards -->
                <div class="dark:bg-gray-800 flex justify-between items-center">
                    <section class="grid gap-6 md:grid-cols-4 p-4 mx-auto w-full">
                        <!-- Vales Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Vales
                                    <component
                                        :is="CurrencyDollarIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Activos</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.vales.activos }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Vencidos</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.vales.vencidos }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Usados</dt>
                                    <dd class="text-sm font-light text-gray-500 dark:text-gray-400">{{ $page.props.stats.vales.usados }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Deudas Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Deudas
                                    <component
                                        :is="ExclamationTriangleIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Activas</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.deudas.activas }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Pendientes</dt>
                                    <dd class="text-sm font-light text-yellow-500 dark:text-yellow-400">{{ $page.props.stats.deudas.pendientes }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Vencidas</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.deudas.vencidas }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Presupuestos Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Presupuestos
                                    <component
                                        :is="DocumentTextIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div>
                            <dt class="text-xl font-medium text-gray-500 dark:text-gray-400">Total: <span class="ml-2 text-black text-3xl">{{ $page.props.stats.presupuestos }}</span></dt>
                        </div>

                        <!-- Garantias Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Garantías
                                    <component
                                        :is="CheckCircleIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Completadas</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.garantias.completadas }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Pendientes</dt>
                                    <dd class="text-sm font-light text-yellow-500 dark:text-yellow-400">{{ $page.props.stats.garantias.pendientes }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Rechazadas</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.garantias.rechazadas }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Pedidos Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Pedidos
                                    <component
                                        :is="ClipboardDocumentListIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div>                            
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Confirmados</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.pedidos.confirmados }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">No Confirmados</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.pedidos.no_confirmados }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Abonos Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Abonos
                                    <component
                                        :is="CurrencyEuroIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div> 
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Confirmados</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.abonos.confirmados }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Pendientes</dt>
                                    <dd class="text-sm font-light text-yellow-500 dark:text-yellow-400">{{ $page.props.stats.abonos.pendientes }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Materiales Card -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Materiales Kata
                                    <component
                                        :is="InboxStackIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div> 
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Confirmados</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.materiales.confirmados }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">No Confirmados</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.materiales.no_confirmados }}</dd>
                                </div>
                            </div>
                        </div>

                        <!-- Usuarios -->
                        <div class="p-6 bg-white shadow rounded-2xl dark:bg-gray-900">
                            <div class="flex justify-between">
                                <h3 class="text-md font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    Perfiles de usuario
                                    <component
                                        :is="UserIcon"
                                        class="h-7 w-7 text-orange-600 ml-2"
                                    />
                                </h3>
                            </div> 
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Taller</dt>
                                    <dd class="text-sm font-light text-green-500 dark:text-green-400">{{ $page.props.stats.usuarios.users }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Administradores</dt>
                                    <dd class="text-sm font-light text-red-500 dark:text-red-400">{{ $page.props.stats.usuarios.admins }}</dd>
                                </div>
                            </div>
                        </div>


                    </section>
                        
                </div>
                <!-- end cards -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight  py-2  mb-3">¿Qué quieres hacer hoy?</h2>
                    <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-1 gap-6 py-6 ">
                        <!-- Card Component Example -->
                        <div>
                            <a
                                :href="items[0].link"
                                class="flex flex-col items-center justify-center bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition bg-orange-50 hover:bg-orange-500 cursor-pointer group"
                            >
                                <component
                                    :is="items[0].icon"
                                    class="h-12 w-12 text-orange-600 group-hover:text-orange-700 group-hover:text-white mb-4 transition"
                                />
                                <h3 class="text-lg font-semibold text-gray-800 mb-1 group-hover:text-white">
                                    {{ items[0].title }}
                                </h3>
                                <p class="text-gray-500 text-sm mb-4 text-center group-hover:text-white">
                                    {{ items[0].description }}
                                </p>
                                <p class="mt-auto inline-block text-orange-500 font-medium text-sm group-hover:underline group-hover:text-white text-orange-100">
                                    {{ items[0].action }}
                                </p>
                            </a>

                        </div>

                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- Card Component Example -->
                        <div
                            v-for="(item, index) in items.slice(1)"
                            :key="item.title"
                        >
                            <a
                                :href="item.link"
                                class="flex flex-col items-center justify-center bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition bg-orange-50 hover:bg-orange-500 cursor-pointer group"
                            >
                            <component
                                    :is="item.icon"
                                    class="h-12 w-12 text-orange-600 group-hover:text-orange-700 group-hover:text-white mb-4 transition"
                                />
                                <h3 class="text-lg font-semibold text-gray-800 mb-1 group-hover:text-white">
                                    {{ item.title }}
                                </h3>
                                <p class="text-gray-500 text-sm mb-4 text-center group-hover:text-white">
                                    {{ item.description }}
                                </p>
                                <p class="mt-auto inline-block text-orange-500 font-medium text-sm group-hover:underline group-hover:text-white text-orange-100">
                                    {{ item.action }}
                                </p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>



