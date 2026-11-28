const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');
const sandbox = { document: { addEventListener() {} } };
vm.createContext(sandbox);
vm.runInContext(fs.readFileSync(path.join(__dirname,'../../public/js/pago.js'),'utf8'), sandbox);
const card = sandbox.validarTarjetaLocal, yape = sandbox.validarYapeLocal;
const hoy = new Date(2026,10,27);
const casos = [
 ['Tarjeta Visa ficticia, titular y CVV variables',()=>assert.equal(card('4242 4242 4242 4242','Ana Pérez','12/28','987',hoy).credencial,'card_ok')],
 ['Tarjeta Mastercard ficticia',()=>assert.equal(card('5555555555554444','Luis García','01/29','456',hoy).credencial,'card_ok')],
 ['Tarjeta de rechazo reservado',()=>assert.equal(card('4000000000000002','Ana Pérez','12/28','456',hoy).credencial,'card_fail')],
 ['Tarjeta de 15 dígitos',()=>assert.ok(card('424242424242424','Ana Pérez','12/28','456',hoy).error)],
 ['Tarjeta con checksum incorrecto',()=>assert.ok(card('4242424242424243','Ana Pérez','12/28','456',hoy).error)],
 ['Tarjeta con dígitos repetidos',()=>assert.ok(card('0000000000000000','Ana Pérez','12/28','456',hoy).error)],
 ['Mes inválido',()=>assert.ok(card('4242424242424242','Ana Pérez','13/28','456',hoy).error)],
 ['Tarjeta vencida',()=>assert.ok(card('4242424242424242','Ana Pérez','10/26','456',hoy).error)],
 ['Tarjeta vigente durante su mes de vencimiento',()=>assert.equal(card('4242424242424242','Ana Pérez','11/26','456',hoy).credencial,'card_ok')],
 ['CVV corto',()=>assert.ok(card('4242424242424242','Ana Pérez','12/28','45',hoy).error)],
 ['Titular con números',()=>assert.ok(card('4242424242424242','Ana 123','12/28','456',hoy).error)],
 ['Yape con número y código variables',()=>assert.equal(yape('900000001','654321').credencial,'yape_ok')],
 ['Yape con otro número y código',()=>assert.equal(yape('999000002','012345').credencial,'yape_ok')],
 ['Yape de rechazo reservado',()=>assert.equal(yape('900000001','000000').credencial,'yape_fail')],
 ['Yape no empieza con 9',()=>assert.ok(yape('800000001','654321').error)],
 ['Yape con 8 dígitos',()=>assert.ok(yape('90000001','654321').error)],
 ['Yape con 10 dígitos',()=>assert.ok(yape('9000000011','654321').error)],
 ['Yape con código corto',()=>assert.ok(yape('900000001','12345').error)],
 ['Yape con código alfanumérico',()=>assert.ok(yape('900000001','ABC123').error)],
];
for(const [nombre, fn] of casos) test(nombre, fn);
