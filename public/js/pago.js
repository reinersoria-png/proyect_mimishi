// Validaciones exclusivamente locales: no se envían datos de tarjeta ni códigos Yape.
function validarTarjetaLocal(numero, titular, fecha, cvv, hoy = new Date()) {
    const digitos = numero.replace(/\s/g, '');
    if (!/^[0-9]{16}$/.test(digitos)) return { error: 'Ingresa un número de tarjeta de 16 dígitos.' };
    if (/^([0-9])\1{15}$/.test(digitos)) return { error: 'El número de tarjeta no es válido.' };
    let suma = 0;
    for (let i = 0; i < digitos.length; i++) {
        let n = Number(digitos[i]);
        if (i % 2 === 0) { n *= 2; if (n > 9) n -= 9; }
        suma += n;
    }
    if (suma % 10 !== 0) return { error: 'Verifica el número de tarjeta; no supera la validación de dígitos.' };
    const nombre = titular.trim();
    if (nombre.length < 3 || nombre.length > 100 || !/^[\p{L}\p{M} .’'-]+$/u.test(nombre) || (nombre.match(/\p{L}/gu) || []).length < 3) {
        return { error: 'Ingresa un nombre de titular válido, sin números.' };
    }
    const vencimiento = /^(0[1-9]|1[0-2])\/([0-9]{2})$/.exec(fecha);
    if (!vencimiento) return { error: 'Ingresa el vencimiento en formato MM/AA.' };
    const anio = 2000 + Number(vencimiento[2]);
    const mes = Number(vencimiento[1]);
    if (anio < hoy.getFullYear() || (anio === hoy.getFullYear() && mes < hoy.getMonth() + 1)) {
        return { error: 'La tarjeta está vencida.' };
    }
    if (!/^[0-9]{3}$/.test(cvv)) return { error: 'El código de seguridad debe tener 3 dígitos.' };
    // Número reservado para comprobar el rechazo en el simulador.
    return { credencial: digitos === '4000000000000002' ? 'card_fail' : 'card_ok' };
}

function validarYapeLocal(celular, codigo) {
    if (!/^9[0-9]{8}$/.test(celular)) return { error: 'Ingresa un celular peruano de 9 dígitos que empiece por 9.' };
    if (!/^[0-9]{6}$/.test(codigo)) return { error: 'Ingresa un código de 6 dígitos.' };
    // Código reservado para comprobar el rechazo en el simulador.
    return { credencial: codigo === '000000' ? 'yape_fail' : 'yape_ok' };
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('checkout-pago');
    if (!form) return;
    const el = id => document.getElementById(id);
    const card = el('pago-tarjeta'), yape = el('pago-yape'), error = el('pago-error');
    const medio = () => form.querySelector('input[name="medio"]:checked').value;
    const soloDigitos = (valor, max) => valor.replace(/[^0-9]/g, '').slice(0, max);
    const ocultarError = () => { error.hidden = true; error.textContent = ''; };
    el('tarjeta-numero').addEventListener('input', e => {
        e.target.value = soloDigitos(e.target.value, 16).replace(/(.{4})(?=.)/g, '$1 ');
    });
    el('tarjeta-fecha').addEventListener('input', e => {
        const v = soloDigitos(e.target.value, 4);
        e.target.value = v.length > 2 ? v.slice(0,2) + '/' + v.slice(2) : v;
    });
    for (const [id, max] of [['tarjeta-cvv',3], ['yape-celular',9], ['yape-codigo',6]]) {
        el(id).addEventListener('input', e => { e.target.value = soloDigitos(e.target.value, max); });
    }
    el('documento').addEventListener('input', e => { e.target.value = soloDigitos(e.target.value, e.target.maxLength); });
    function sync() {
        const tarjeta = medio() === 'tarjeta';
        form.classList.toggle('pago-yape-activo', !tarjeta);
        card.hidden = !tarjeta; yape.hidden = tarjeta;
        card.querySelectorAll('input').forEach(i => { i.disabled = !tarjeta; i.required = tarjeta; if (!tarjeta) i.value = ''; });
        yape.querySelectorAll('input').forEach(i => { i.disabled = tarjeta; i.required = !tarjeta; if (tarjeta) i.value = ''; });
        const factura = el('tipo-comprobante').value === 'factura';
        el('documento-label').textContent = factura ? 'RUC' : 'DNI';
        el('razon-label').textContent = factura ? 'Razón social' : 'Nombre completo';
        el('documento').maxLength = factura ? 11 : 8;
        el('documento').pattern = factura ? '[0-9]{11}' : '[0-9]{8}';
        if (el('documento').value.length > el('documento').maxLength) el('documento').value = '';
        el('fiscal-bloque').hidden = !factura;
        el('fiscal').disabled = !factura; el('fiscal').required = factura;
        el('credencial-pago').value = ''; ocultarError();
    }
    form.querySelectorAll('input[name="medio"], #tipo-comprobante').forEach(i => i.addEventListener('change', sync));
    form.addEventListener('input', ocultarError);
    form.addEventListener('submit', event => {
        if (form.dataset.enviando === '1') { event.preventDefault(); return; }
        const resultado = medio() === 'tarjeta'
            ? validarTarjetaLocal(el('tarjeta-numero').value, el('tarjeta-titular').value, el('tarjeta-fecha').value, el('tarjeta-cvv').value)
            : validarYapeLocal(el('yape-celular').value, el('yape-codigo').value);
        if (resultado.error) {
            event.preventDefault(); error.textContent = resultado.error; error.hidden = false;
            error.scrollIntoView({block:'nearest'}); return;
        }
        el('credencial-pago').value = resultado.credencial;
        [...card.querySelectorAll('input'), ...yape.querySelectorAll('input')].forEach(i => { i.value = ''; i.disabled = true; });
        form.dataset.enviando = '1';
        form.querySelector('button[type="submit"], aside button')?.setAttribute('disabled', 'disabled');
    });
    // Al volver desde el historial del navegador no dejar el formulario bloqueado.
    window.addEventListener('pageshow', event => {
        if (!event.persisted) return;
        delete form.dataset.enviando;
        const boton = form.querySelector('button[type="submit"], aside button');
        if (boton && form.querySelector('select[name="horario_id"]')?.options.length > 1) boton.disabled = false;
        sync();
    });
    sync();
});
