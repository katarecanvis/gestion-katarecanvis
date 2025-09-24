<script setup>
import { ref, computed } from 'vue';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

import { Head, usePage } from '@inertiajs/vue3';

import {
    HomeIcon,
    ArrowLeftIcon,
} from '@heroicons/vue/24/outline'

import { watch } from 'vue';

const page = usePage();
const proovedoresArray =  computed(() => page.props?.proveedores ?? []);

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
