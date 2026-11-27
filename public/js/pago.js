document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('checkout-pago');
    if (!form) return;
    const el = id => document.getElementById(id);
    const card = el('pago-tarjeta'), yape = el('pago-yape'), error = el('pago-error');
    const medio = () => form.querySelector('input[name="medio"]:checked').value;
    function sync() {
        const tarjeta = medio() === 'tarjeta';
        form.classList.toggle('pago-yape-activo', !tarjeta);
        card.hidden = !tarjeta; yape.hidden = tarjeta;
        card.querySelectorAll('input').forEach(i => { i.disabled = !tarjeta; i.required = tarjeta; });
        yape.querySelectorAll('input').forEach(i => { i.disabled = tarjeta; i.required = !tarjeta; });
        const factura = el('tipo-comprobante').value === 'factura';
        el('documento-label').textContent = factura ? 'RUC' : 'DNI';
        el('razon-label').textContent = factura ? 'Razón social' : 'Nombre completo';
        el('documento').maxLength = factura ? 11 : 8;
        el('documento').pattern = factura ? '[0-9]{11}' : '[0-9]{8}';
        el('fiscal-bloque').hidden = !factura;
        el('fiscal').disabled = !factura; el('fiscal').required = factura;
        el('credencial-pago').value = ''; error.hidden = true;
    }
    form.querySelectorAll('input[name="medio"], #tipo-comprobante').forEach(i => i.addEventListener('change', sync));
    form.addEventListener('submit', event => {
        let credencial = '';
        if (medio() === 'tarjeta') {
            const numero = el('tarjeta-numero').value.replace(/\s/g, '');
            const titular = el('tarjeta-titular').value.trim().toUpperCase();
            const fecha = /^(0[1-9]|1[0-2])\/(\d{2})$/.exec(el('tarjeta-fecha').value);
            const hoy = new Date();
            const vigente = fecha && new Date(2000 + Number(fecha[2]), Number(fecha[1]), 1) > hoy;
            if (titular === 'CLIENTE PRUEBA' && vigente && el('tarjeta-cvv').value === '123') {
                if (numero === '4242424242424242') credencial = 'card_ok';
                if (numero === '4000000000000002') credencial = 'card_fail';
            }
        } else {
            if (el('yape-codigo').value === '123456') {
                if (el('yape-celular').value === '111111111') credencial = 'yape_ok';
                if (el('yape-celular').value === '111111113') credencial = 'yape_fail';
            }
        }
        if (!credencial) {
            event.preventDefault(); error.textContent = 'Utiliza las credenciales de ejemplo y verifica los campos.'; error.hidden = false; return;
        }
        el('credencial-pago').value = credencial;
        // Sensitive-looking inputs have no name and are cleared before posting.
        [...card.querySelectorAll('input'), ...yape.querySelectorAll('input')].forEach(i => { i.value = ''; i.disabled = true; });
        form.querySelector('button[type="submit"], aside button')?.setAttribute('disabled', 'disabled');
    });
    sync();
});
