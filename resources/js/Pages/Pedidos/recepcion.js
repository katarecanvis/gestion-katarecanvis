import { computed, ref } from 'vue';

export const estadosRecepcion = {
    pendiente: { texto: 'Pendiente', color: 'bg-red-600', etiqueta: 'bg-red-50 text-red-800' },
    parcial: { texto: 'Recepción parcial', color: 'bg-amber-500', etiqueta: 'bg-amber-50 text-amber-900' },
    completa: { texto: 'Recepción completa', color: 'bg-green-600', etiqueta: 'bg-green-50 text-green-800' },
    sin_registro: { texto: 'Sin recepción registrada', color: 'bg-gray-400', etiqueta: 'bg-gray-100 text-gray-700' },
};

export function resumirRecepcion(pedido) {
    const lineas = (pedido.referencias ?? []).map(linea => {
        const solicitadas = Number(linea.cantidad) || 0;
        const recibidas = linea.cantidad_recibida ?? 0;
        const pendientes = solicitadas - recibidas;
        const estado = solicitadas > 0 && pendientes === 0 ? 'completa' : recibidas > 0 ? 'parcial' : 'pendiente';
        return { ...linea, solicitadas, recibidas, pendientes, estado };
    });
    const solicitadas = lineas.reduce((total, linea) => total + linea.solicitadas, 0);
    const recibidas = lineas.reduce((total, linea) => total + linea.recibidas, 0);
    const completas = lineas.filter(linea => linea.estado === 'completa').length;
    const historico = Number(pedido.confirmado) > 0 &&
        (lineas.length === 0 || lineas.some(linea => linea.cantidad_recibida == null));
    const estado = historico ? 'sin_registro' :
        completas && completas === lineas.length ? 'completa' : recibidas > 0 ? 'parcial' : 'pendiente';

    return {
        lineas, solicitadas, recibidas, completas, estado, historico,
        pendientes: solicitadas - recibidas,
        porcentaje: lineas.length ? Math.floor(completas * 100 / lineas.length) : 0,
        porcentajeUnidades: solicitadas ? Math.floor(recibidas * 100 / solicitadas) : 0,
    };
}

export function usarListadoRecepcion(pedidosData) {
    const filtroTienda = ref('');
    const filtroRecepcion = ref('');
    const pedidoSeleccionado = ref(null);
    const pedidoEnRecepcion = computed(() => pedidosData.value.find(pedido => pedido.id === pedidoSeleccionado.value));
    const pedidosFiltrados = computed(() => pedidosData.value.map(pedido => ({
        ...pedido,
        tienda_visible: pedido.tienda ?? 'Sin asignar',
        recepcion: resumirRecepcion(pedido),
        referencias_search: (pedido.referencias ?? []).map(linea => linea.nombre).join(' '),
        usuario_registra: pedido.user?.name ?? 'N/A',
    })).filter(pedido =>
        (!filtroTienda.value || pedido.tienda_visible === filtroTienda.value) &&
        (!filtroRecepcion.value || pedido.recepcion.estado === filtroRecepcion.value)
    ));

    return { filtroTienda, filtroRecepcion, pedidoSeleccionado, pedidoEnRecepcion, pedidosFiltrados };
}
