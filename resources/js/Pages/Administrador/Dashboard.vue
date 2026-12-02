<script setup>

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardShortcuts from '@/Components/DashboardShortcuts.vue';

import { Head } from '@inertiajs/vue3';

import { 
    CurrencyDollarIcon, 
    UsersIcon, 
    ClipboardDocumentListIcon, 
    ArchiveBoxIcon,
    ExclamationTriangleIcon,
    CheckCircleIcon,
    CurrencyEuroIcon,
    InboxStackIcon,
    UserIcon,
    KeyIcon,
    CalculatorIcon,
} from '@heroicons/vue/24/outline'

const operationalItems = [
    {
        title: 'Proveedores',
        fullWidth: true,
        description: 'Administra los proveedores disponibles y activos en la empresa',
        action: 'Ver Proveedores',
        link: route('admin.proveedoresList'),
        icon: UsersIcon
    },
    {
        title: 'Pedidos',
        description: 'Registra y administra pedidos de clientes y proveedores',
        action: 'Gestionar pedidos',
        link: route('admin.pedidos.index'),
        icon: ClipboardDocumentListIcon
    },
    {
        title: 'Garantías',
        description: 'Registra y actualiza las garantías de productos',
        action: 'Registrar Garantía',
        link: route('admin.garantia.index'),
        icon: CheckCircleIcon
    },
    {
        title: 'Abonos',
        description: 'Registra y administra abonos realizados',
        action: 'Gestionar abonos',
        link: route('admin.abonos.index'),
        icon: CurrencyEuroIcon
    },

    {
        title: 'Vales',
        description: 'Genera vales de crédito para los clientes',
        action: 'Ver Vales',
        link: route('admin.vales.index'),
        icon: CurrencyDollarIcon
    },
    {
        title: 'Material Kata',
        description: 'Registra y administra el material de kata',
        action: 'Registrar material',
        link: route('admin.MaterialKata.index'),
        icon: InboxStackIcon
    },
    {
        title: 'Deudas',
        description: 'Inserta y gestiona deudas de clientes morosos',
        action: 'Ver Morosos',
        link: route('admin.deudas.index'),
        icon: ExclamationTriangleIcon
    },
    {
        title: 'Calculadora de precios',
        description: 'Consulta la calculadora de precios y registra nuevas familias',
        action: 'Consultar precios y registrar familias',
        link: route('admin.calculadora.index'),
        icon: CalculatorIcon
    },
    {
        title: 'Almacén',
        description: 'Consulta los pasos para recibir material y validar entradas y salidas',
        action: 'Ver procedimientos',
        link: route('app.almacen.index'),
        icon: ArchiveBoxIcon
    },
]

const adminItems = [
    {
        title: 'Perfiles de usuario',
        description: 'Registra y administra los usuarios de la aplicacion',
        action: 'Registrar usuario',
        link: route('admin.usuarios.index'),
        icon: UserIcon
    },
    {
        title: 'Gestor de proveedores',
        description: 'Registra y administra las contraseñas de las plataformas de los proveedores',
        action: 'Registrar usuario/contraseña',
        link: route('admin.proveedor.index'),
        icon: KeyIcon
    },
]
</script>

<template>
    <Head title="Panel de administración" />
    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-900">Panel de administración</h1>
        </template>

        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
            <section aria-labelledby="resumen-title" class="space-y-4">
                <h2 id="resumen-title" class="text-xl font-semibold text-gray-900">Resumen de gestión</h2>
                <div class="dark:bg-gray-800 flex justify-between items-center">
                    <section class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 mx-auto w-full">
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
            </section>

            <section aria-labelledby="operativa-title" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                <h2 id="operativa-title" class="text-2xl font-semibold text-gray-900">Operativa</h2>
                <DashboardShortcuts :items="operationalItems" />
            </section>

            <section aria-labelledby="administracion-title" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                <h2 id="administracion-title" class="text-xl font-semibold text-gray-900">Administración</h2>
                <DashboardShortcuts :items="adminItems" />
            </section>

        </div>
    </AuthenticatedLayout>
</template>
