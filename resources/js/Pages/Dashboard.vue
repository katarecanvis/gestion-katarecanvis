<script setup>

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

import { Head } from '@inertiajs/vue3';

import { 
    CurrencyDollarIcon, 
    UsersIcon, 
    ClipboardDocumentListIcon, 
    ClipboardDocumentCheckIcon,
    DocumentTextIcon,
    ExclamationTriangleIcon,
    CheckCircleIcon,
    CurrencyEuroIcon
} from '@heroicons/vue/24/outline'

//reactive -> para formularios
//ref --> variables con `.value`
//computed-> datos del backend

const items = [
    {
        title: 'Listado de Proveedores',
        description: 'Administra los proveedores disponibles y activos en la empresa',
        action: 'Ver Proveedores',
        link: route('proveedoresList'),
        icon: UsersIcon
    },
    {
        title: 'Vales de Crédito',
        description: 'Genera vales de crédito para los clientes',
        action: 'Ver Vales',
        link: route('vales.index'),
        icon: CurrencyDollarIcon
    },
    {
        title: 'Pizarra Virtual Deudas',
        description: 'Inserta y gestiona deudas de clientes morosos',
        action: 'Ver Morosos',
        link: route('deudas.index'),
        icon: ExclamationTriangleIcon
    },
    {
        title: 'Gestión de Presupuestos',
        description: 'Administra solicitudes y referencias de clientes',
        action: 'Registrar Solicitud',
        link: route('presupuesto.index'),
        icon: DocumentTextIcon
    },
    {
        title: 'Gestión de Garantías',
        description: 'Registra y actualiza las garantías de productos',
        action: 'Registrar Garantía',
        link: route('garantia.index'),
        icon: CheckCircleIcon
    },
    {
        title: 'Gestión de Pedidos',
        description: 'Registra y administra pedidos de clientes y proveedores',
        action: 'Registrar Pedido',
        link: route('pedidos.index'),
        icon: ClipboardDocumentListIcon
    },
{
        title: 'Gestión de Abonos',
        description: 'Registra y administra abonos realizados por los clientes',
        action: 'Registrar Abono',
        // link: route('abonos.index'),
        link: '#',
        icon: CurrencyEuroIcon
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



