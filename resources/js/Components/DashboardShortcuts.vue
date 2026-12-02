<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    items: { type: Array, required: true },
});
</script>

<template>
    <ul class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <li v-for="item in items" :key="item.title" :class="{ 'col-span-full': item.fullWidth }">
            <Link
                :href="item.link"
                class="group flex h-full flex-col items-center justify-center rounded-xl border border-gray-200 bg-white p-6 text-center shadow-sm transition hover:border-orange-200 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-700"
            >
                <component :is="item.icon" aria-hidden="true" class="mb-4 h-12 w-12 text-orange-600" />
                <span class="mb-1 text-lg font-semibold text-gray-800">{{ item.title }}</span>
                <span class="mb-4 text-sm text-gray-500">{{ item.description }}</span>
                <span class="mt-auto text-sm font-medium text-orange-500 group-hover:underline">{{ item.action }}</span>
            </Link>
        </li>
    </ul>
</template>
