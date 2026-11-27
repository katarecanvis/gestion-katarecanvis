<script setup>
import { Dialog, DialogPanel, DialogTitle } from '@headlessui/vue';
import { fechaPedido, importePedido } from './formatoPedido';

defineProps({ pedido: { type: Object, required: true } });
defineEmits(['cerrar', 'referencias']);
</script>

<template>
    <Dialog :open="true" class="relative z-50" @close="$emit('cerrar')">
        <div class="fixed inset-0 bg-gray-900/60" aria-hidden="true"></div>
        <div class="fixed inset-x-0 inset-y-[5%] flex min-h-0 items-center justify-center px-3">
            <DialogPanel class="flex max-h-full w-full min-w-0 max-w-2xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">
                <header class="shrink-0 border-b border-gray-200 p-4">
                    <DialogTitle class="text-lg font-semibold text-gray-900">Detalle del pedido #{{ pedido.id }}</DialogTitle>
                </header>
                <section tabindex="0" aria-label="Datos del pedido" class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain p-4">
                    <dl class="grid gap-x-4 gap-y-3 break-words text-sm sm:grid-cols-2">
                        <div><dt class="font-medium text-gray-600">Proveedor</dt><dd>{{ pedido.proveedor }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Tienda</dt><dd>{{ pedido.tienda ?? 'Sin asignar' }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Cliente</dt><dd>{{ pedido.nombre_cliente }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Teléfono</dt><dd>{{ pedido.telefono_cliente }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Precio total</dt><dd>{{ importePedido(pedido.precio_final) }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Paga y señal</dt><dd>{{ importePedido(pedido.paga_senial) }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Fecha de registro</dt><dd>{{ fechaPedido(pedido.created_at) }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Registrado por</dt><dd>{{ pedido.user?.name ?? pedido.usuario_registra }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Recepción en almacén</dt><dd>{{ fechaPedido(pedido.recibido_almacen_at) }}</dd></div>
                        <div><dt class="font-medium text-gray-600">Recepción en tienda</dt><dd>{{ fechaPedido(pedido.recibido_tienda_at) }}</dd></div>
                    </dl>
                    <h3 class="mb-2 mt-4 text-sm font-semibold text-gray-900">Referencias</h3>
                    <p v-if="!pedido.referencias?.length" class="text-sm text-gray-600">Sin referencias.</p>
                    <ul v-else class="divide-y divide-gray-100 rounded-lg border border-gray-200">
                        <li v-for="linea in pedido.referencias" :key="linea.linea_id"
                            class="flex flex-wrap justify-between gap-2 break-all px-3 py-2 text-sm">
                            <div>
                                <p class="font-medium text-gray-900">{{ linea.nombre || 'Referencia sin código' }}</p>
                                <p v-if="linea.descripcion" class="text-gray-600">{{ linea.descripcion }}</p>
                            </div>
                            <span class="text-gray-700">{{ linea.cantidad }} ud. · {{ importePedido(linea.precio) }} / ud.</span>
                        </li>
                    </ul>
                </section>
                <footer class="flex shrink-0 flex-wrap justify-end gap-2 border-t border-gray-200 bg-gray-50 p-4">
                    <button type="button" class="rounded-md px-3 py-2 text-sm font-medium text-indigo-800 hover:bg-indigo-50"
                        @click="$emit('referencias')">Consultar recepción</button>
                    <button type="button" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100"
                        @click="$emit('cerrar')">Cerrar</button>
                </footer>
            </DialogPanel>
        </div>
    </Dialog>
</template>
