<script setup>
import { ref, computed } from 'vue';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

import { Head, usePage } from '@inertiajs/vue3';

import {
    HomeIcon,
    ArrowLeftIcon,
} from '@heroicons/vue/24/outline'

const page = usePage();

const proovedoresArray =  computed(() => page.props?.proveedores ?? []);

// const proovedoresArray = [
//     { nombre: "Docnet", logo: "logo_docnet.png", link: "https://b2b.docnet.es/Login.aspx"},
//     { nombre: "Partslink24", logo: "logo_partslink24.png", link: "https://www.partslink24.com/partslink24/user/login.do"},
//     { nombre: "Recambio Fácil", logo: "logo_recambiofacil.png", link: "https://www.recambiofacil.com/"},
//     { nombre: "Recalvi", logo: "logo_recalvi.png", link: "http://catalogoonline.recalvi.es/auth/login"},
//     { nombre: "Davasa", logo: "logo_davasa.png", link: "https://b2b.davasaautomocion.com/auth/login"},
//     { nombre: "AJS Parts", logo: "logo_ajs_parts.png", link: "https://www.ajsparts.pl/"},
//     { nombre: "Motul", logo: "logo_motul.png", link: "https://new.motul.com/es-ES/lubricants"},
//     { nombre: "Taros Trade", logo: "logo_taros_trade.png", link: "https://www.tarostrade.es/"},
//     { nombre: "Autostar", logo: "logo_autostar.png", link: "https://www.autostarcarspareparts.com/tienda//"},
//     { nombre: "Redd", logo: "logo_redd.png", link: "https://pro.redd.es/app/login"},
//     { nombre: "Top Recambios", logo: "logo_top_recambios.png", link: "https://toprecambios.com/profesional/login.php"},
//     { nombre: "Comercial Rojas", logo: "logo_rojas.png", link: "https://www.comercialrojas.com/index.asp?reloadtop=1"},
//     { nombre: "RealOEM", logo: "logo_realoem.png", link: "https://www.realoem.com/bmw/select.do?lang=es"},
//     { nombre: "Pool Line", logo: "logo_pool_line.png", link: "https://www.pool-line.com/es/"},
//     { nombre: "Fare-auto", logo: "logo_fare_auto.png", link: "https://www.fare-auto.com/online-catalogue/"},
//     { nombre: "Infiniauto", logo: "logo_infiniauto.png", link: "https://www.infiniauto.pt/"},
//     { nombre: "Ütsch", logo: "logo_utsch.png", link: "https://www.utsch.es/soporte"},
//     { nombre: "Indecoauto", logo: "logo_indecoauto.png", link: "https://webshop.indecoauto.com/"},
//     { nombre: "Ainde", logo: "logo_ainde.png", link: "https://ainde.com/tienda/alternador-12-v-215-a/1301"},
//     { nombre: "Tyre24", logo: "logo_tyre24.png", link: "https://tyre24.alzura.com/es/es/error/unauthorized?next=L2VzL2VzL29yZGVyLWNhcnQvZGlzcGxheS1jYXJ0"},
//     { nombre: "Febest Ibérica", logo: "logo_iberica.png", link: "https://febestiberica.com/"},
//     { nombre: "Grupo Soledad", logo: "logo_grupo_soledad.png", link: "https://www.gruposoledad.com/b2b/new/login"},
//     { nombre: "MSMC", logo: "logo_msmc.png", link: "https://msmc.es/"},
//     { nombre: "EA Alliance", logo: "logo_alliance.png", link: "https://www.eaalliance.es/es/iniciar-sesion"},
// ];

import { watch } from 'vue';

const searchQuery = ref('');
const proveedoresFiltrados = ref([]);

watch(
    () => [searchQuery.value, proovedoresArray.value],
    ([newSearchQuery, newProveedoresArray]) => {
        if (!newSearchQuery) {
            proveedoresFiltrados.value = newProveedoresArray;
        } else {
            proveedoresFiltrados.value = newProveedoresArray.filter(proveedor =>
                proveedor.nombre_proveedor.toLowerCase().includes(newSearchQuery.toLowerCase())
            );
        }
    },
    { immediate: true }
);
</script>

<template>

    <Head title="Lista de proveedores" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Listado de proveedores</h2>
        </template>

        <div class="py-12">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido {{$page.props.auth.user.name }}.</h2> -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center">
                        <h1 class="font-semibold font-medium text-2xl text-gray-800 leading-tight py-2 mb-3">
                            Enlaces de Plataformas de Recambios
                        </h1>
                        <a :href="route('admin.dashboard')" class="bg-gray-200 hover:bg-orange-400 hover:text-black font-bold py-1 px-4 mb-4 rounded inline-flex items-center">
                            <component
                                :is="ArrowLeftIcon"
                                class="h-12 w-8 mx-3 text-orange-600 hover:text-orange-700 "
                            />                            
                            <span>Atrás</span>
                        </a>
                    </div>
                    

                    <input type="text" v-model="searchQuery" @keyup="filtrarProveedores" placeholder="Buscar proveedor...  " 
                        class="w-full mb-6 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring-orange-500">

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div v-for="proveedor in proveedoresFiltrados" :key="proveedor.nombre"
                            class="flex flex-col items-center justify-center bg-white border border-gray-100 rounded-xl p-6 shadow-sm hover:shadow-md transition bg-orange-100 hover:bg-orange-300 cursor-pointer group">
                            <a :href="proveedor.enlace_proveedor" target="_blank">
                                <img :src="`/media/proveedores-imgs/${proveedor.imagen_proveedor}`" :alt="proveedor.nombre_proveedor" class="h-20 w-auto object-contain mb-4" />

                                <h3 class="text-lg font-semibold text-gray-800 mb-1">
                                    {{ proveedor.nombre_proveedor}}
                                </h3>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
