<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>


<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
      
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <div class="justify-center">
                <div class="flex justify-center">
                    <Link href="/" class="flex justify-center">
                        <!-- <ApplicationLogo class="w-20 h-20 fill-current text-gray-500" /> -->
                        <ApplicationLogo class="w-20 h-10 fill-current text-gray-500 my-6" style="width: 360px; height: 100px;" />
                    </Link>
                </div>
            </div>
            <div class="flex justify-center">
                <p class="text-4xl font-bold text-black text-center">Recanvis</p>
            </div>
            <slot />
        </div>
    </div>
</template>