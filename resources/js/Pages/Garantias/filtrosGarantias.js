import { computed, ref } from 'vue';

export const tiendasGarantias = ['VILAFRANCA', 'VENDRELL', 'TARRAGONA', 'IGUALADA', 'LOGISTICA'];
export const estadosGarantias = {
    pendiente: 'Pendiente',
    rechazada: 'Rechazada',
    completada: 'Completada',
};

export function usarFiltrosGarantias() {
    const filtroTienda = ref('');
    const filtroEstado = ref('');
    const searchQuery = ref('');

    const opcionesFiltro = computed(() => {
        const opciones = [];
        if (filtroTienda.value) {
            opciones.push({
                field: 'tienda',
                comparison: 'in',
                criteria: filtroTienda.value === 'LOGISTICA' ? ['LOGISTICA', 'VILA-LOGISTICA'] : [filtroTienda.value],
            });
        }
        if (filtroEstado.value) {
            opciones.push({ field: 'estado_garantia', comparison: '=', criteria: filtroEstado.value });
        }
        return opciones;
    });

    function limpiarFiltros() {
        filtroTienda.value = '';
        filtroEstado.value = '';
        searchQuery.value = '';
    }

    return { filtroTienda, filtroEstado, searchQuery, opcionesFiltro, limpiarFiltros };
}
