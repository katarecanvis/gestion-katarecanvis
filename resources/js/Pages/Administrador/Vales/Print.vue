<script setup>
import { ref, computed, reactive } from 'vue';
import PrintLayout from '@/Layouts/PrintLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
import { ChevronDownIcon } from '@heroicons/vue/20/solid'

//importamos el page para poder usar los elementos del backend
const page = usePage();
const valeData = computed(() => page.props?.valeData ?? []);

const printPage = () => {
    window.print();
};
// console.log($page.props.valeData.id);
// console.log($page.props.valeData.codigo_vale);
// console.log(page.props.valeData)
</script>

<template>
    <!-- <Head title="Imprimir vale " /> -->
    <Head :title="`Imprimir vale #${page.props.valeData.codigo_vale}`"  />
    <PrintLayout>
        <div class="max-w-9xl mx-auto sm:px-4 mt-0">
            <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1 py-2 my-1 ">Bienvenido  {{ $page.props.auth.user.name }}.</h2> -->
            <!-- <div class="sm:rounded-lg h-[100%]" style=" min-height: 240mm;"> -->
            <div class="sm:rounded-lg h-[100%]" >
                <!-- <h2 class="font-semibold text-xl text-gray-800 leading-tight  py-2  mb-3">¿Qué quieres hacer hoy?</h2> -->
                <!-- Invoice -->
                <!-- <div class=" px-4 sm:px-6  mx-auto my-4 sm:my-10"> -->
                <div class=" ">
                    <!-- <div class="sm:w-11/12 lg:w-9/10 mx-auto"> -->
                    <div class="mt-[-50px]">
                        <!-- Card -->
                        <!-- <div class="flex flex-col p-4 sm:p-10 bg-white shadow-md rounded-xl dark:bg-neutral-800"> -->
                        <div class="flex flex-col sm:p-0 md:p-10 md:bg-white md:shadow-md rounded-xl dark:bg-neutral-800">
                            <!-- Grid -->
                            <div class="flex justify-between">
                                <div>
                                    <Link :href="route('admin.dashboard')">
                                        <ApplicationLogo
                                            class="block h-9 w-auto fill-current text-gray-800"
                                        />
                                    </Link>

                                    <h1 class="mt-2 text-lg md:text-xl text-center font-semibold text-black dark:text-white">
                                        Recamvis</h1>
                                </div>
                                <!-- Col -->
                                <div class="text-end">
                                    <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 dark:text-neutral-200">
                                        Vale #{{ $page.props.valeData.codigo_vale }}</h2>
                                    <span class="mt-1 block text-gray-500 dark:text-neutral-500">{{ $page.props.valeData.id }}</span>
                                    <address class="mt-4 not-italic text-gray-800 dark:text-neutral-200">
                                        C/ Font de Sant Llorenç, 3<br>
                                        Vilafranca del Penedès<br>
                                        Barcelona, 08720<br>
                                    </address>
                                </div>
                                <!-- Col -->
                            </div>
                            <!-- End Grid -->

                            <!-- Grid -->
                            <div class=" grid grid-cols-1 sm:grid-cols-[30%_60%] gap-3">
                                <!-- Col -->
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800 dark:text-neutral-200">Cliente:</h3>
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">{{ $page.props.valeData.nombre_cliente}} </h3>
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">Telf: {{ $page.props.valeData.telefono}} </h3>
                                    <address class="mt-2 not-italic text-gray-500 dark:text-neutral-500">
                                        {{ $page.props.valeData.descripcion}}<br>
                                    </address>
                                </div>

                                <!-- Col -->
                                <div class="sm:text-end">
                                    <!-- Grid -->
                                    <div class="grid grid-cols-2 sm:grid-cols-1 gap-3 sm:gap-2">
                                        <dl class="grid sm:grid-cols-5 gap-x-3">
                                            <dt class="col-span-3 font-semibold text-gray-800 dark:text-neutral-200">
                                                Fecha de creación:</dt>
                                            <dd class="col-span-2 text-gray-500 dark:text-neutral-500"> {{ new Date($page.props.valeData.fecha_creacion).toLocaleDateString('es-ES') }}</dd>
                                        </dl>
                                        <dl class="grid sm:grid-cols-5 gap-x-3">
                                            <dt class="col-span-3 font-semibold text-gray-800 dark:text-neutral-200">Fecha de caducidad:</dt>
                                            <dd class="col-span-2 text-gray-500 dark:text-neutral-500">{{ new Date($page.props.valeData.fecha_vencimiento).toLocaleDateString('es-ES') }}</dd>
                                        </dl>
                                    </div>
                                    <!-- End Grid -->
                                </div>

                            </div>
                            <!-- End Grid -->

                            <!-- Table -->
                            <!-- <div class="mt-6">
                                <div class="border border-gray-200 p-4 rounded-lg space-y-4 dark:border-neutral-700">

                                </div>
                            </div> -->
                            <!-- End Table -->
                            <div class=" grid grid-cols-2 md:grid-cols-3 text-lg">
                                <div class="">
                                    <p class="w-full">Cantidad inicial: </p>
                                    <p class="w-full">{{ $page.props.valeData.cantidad_inicial / 100 }}€</p>
                                </div>
                                <div class="">
                                    <p class="w-full">Cantidad actual: </p>
                                    <p class="w-full">{{ $page.props.valeData.cantidad_actual / 100 }}€</p>
                                </div>
                                <div class="sm:mt-4 md:mt-0">
                                    <p class="w-full">Estado del vale: </p>
                                    <p class="w-full text-red-600" v-if="$page.props.valeData.estado_vale == 'usado'">{{ $page.props.valeData.estado_vale.charAt(0).toUpperCase() + $page.props.valeData.estado_vale.slice(1) }}</p>
                                    <p class="w-full text-green-600" v-else>{{ $page.props.valeData.estado_vale.charAt(0).toUpperCase() + $page.props.valeData.estado_vale.slice(1) }}</p>
                                </div>
                            </div>


                            <div class="sm:mt-8">
                                <h4 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">Muchas gracias♥️!</h4>
                                <p class="text-gray-500 dark:text-neutral-500">
                                    Si tiene alguna pregunta sobre este vale, utilice la siguiente información de contacto:
                                </p>
                                <div class="mt-2">
                                    <p class="block text-sm font-medium text-gray-800 dark:text-neutral-200">
                                        katarecanvis@gmail.com</p>
                                    <p class="block text-sm font-medium text-gray-800 dark:text-neutral-200">
                                        +34 931 39 33 52
                                    </p>
                                </div>
                            </div>
                            <!-- <p class="mt-5 text-sm text-gray-500 dark:text-neutral-500">© 2022 Preline.</p> -->
                        </div>
                        <!-- End Card -->

                        <!-- Buttons -->
                        <div class="flex justify-end gap-x-3 md:block  sm:flex sm:hidden">
                            <!-- <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50 dark:bg-transparent dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                href="#">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" x2="12" y1="15" y2="3" />
                                </svg>
                                Invoice PDF
                            </a> -->
                            <button @click="printPage" class="py-2 px-3 my-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                                type="button">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 6 2 18 2 18 9" />
                                    <path
                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                    <rect width="12" height="8" x="6" y="14" />
                                </svg>
                                Imprimir
                            </button>
                        </div>
                        <!-- End Buttons -->
                    </div>
                </div>
                <!-- End Invoice -->
            </div>
        </div>
    </PrintLayout>
</template>
