<script setup>

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DashboardShortcuts from '@/Components/DashboardShortcuts.vue';

import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

import { 
    CurrencyDollarIcon, 
    UsersIcon, 
    ClipboardDocumentListIcon, 
    ArchiveBoxIcon,
    ExclamationTriangleIcon,
    CheckCircleIcon,
    CurrencyEuroIcon,
    InboxStackIcon,
    CalculatorIcon
} from '@heroicons/vue/24/outline'

const page = usePage();
const errorPermisos =  computed(() => page.props.flash?.errorPermisos);

const operationalItems = [
    {
        title: 'Proveedores',
        fullWidth: true,
        description: 'Administra los proveedores disponibles y activos en la empresa',
        action: 'Ver Proveedores',
        link: route('app.proveedoresList'),
        icon: UsersIcon
    },
    {
        title: 'Pedidos',
        description: 'Registra y administra pedidos de clientes y proveedores',
        action: 'Gestionar pedidos',
        link: route('app.pedidos.index'),
        icon: ClipboardDocumentListIcon
    },
    {
        title: 'Garantías',
        description: 'Registra y actualiza las garantías de productos',
        action: 'Registrar Garantía',
        link: route('app.garantia.index'),
        icon: CheckCircleIcon
    },
    {
        title: 'Abonos',
        description: 'Registra y administra abonos realizados',
        action: 'Gestionar abonos',
        link: route('app.abonos.index'),
        icon: CurrencyEuroIcon
    },

    {
        title: 'Vales',
        description: 'Genera vales de crédito para los clientes',
        action: 'Ver Vales',
        link: route('app.vales.index'),
        icon: CurrencyDollarIcon
    },
    {
        title: 'Material Kata',
        description: 'Registra y administra el material de kata',
        action: 'Registrar material',
        link: route('app.MaterialKata.index'),
        icon: InboxStackIcon
    },
    {
        title: 'Deudas',
        description: 'Inserta y gestiona deudas de clientes morosos',
        action: 'Ver Morosos',
        link: route('app.deudas.index'),
        icon: ExclamationTriangleIcon
    },
    {
        title: 'Calculadora de precios',
        description: 'Consulta la calculadora de precios y registra nuevas familias',
        action: 'Consultar precios y registrar familias',
        link: route('app.calculadora.index'),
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
</script>

<template>
    <Head title="Inicio" />
    <AuthenticatedLayout>
        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
            <div v-if="errorPermisos" role="alert" class="rounded-lg bg-red-50 p-4 text-red-800">
                {{ errorPermisos }}
            </div>
            <section aria-labelledby="operativa-title" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                <h2 id="operativa-title" class="text-2xl font-semibold text-gray-900">¿Qué quieres hacer hoy?</h2>
                <DashboardShortcuts :items="operationalItems" />
            </section>
        </div>
    </AuthenticatedLayout>
</template>
