const fecha = new Intl.DateTimeFormat('es-ES', {
    day: '2-digit', month: '2-digit', year: 'numeric', timeZone: 'Europe/Madrid',
});
const moneda = new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' });

export function fechaPedido(valor) {
    return valor ? fecha.format(new Date(valor)) : '—';
}

export function importePedido(centimos) {
    return centimos == null ? '—' : moneda.format(centimos / 100);
}
