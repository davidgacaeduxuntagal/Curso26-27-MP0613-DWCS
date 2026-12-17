/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * inscripcion.js: ayuda a rellenar el formulario de inscripción.
 *  - Repite en el navegador la validación del servidor con las MISMAS reglas: llegan de config.php en la constante
 *    REGLAS (json_encode en index.php). Los mensajes se ponen con setCustomValidity().
 *  - Pregunta a comprobar.php (fetch, AJAX) si el correo ya está inscrito y cuántas plazas quedan en el turno.
 *  - No sustituye a la validación del servidor: se puede desactivar o saltar (F12, curl...).
 */
'use strict';

// reglas que llegan de PHP en la constante REGLAS y elementos de la página que se usan
const { nombreMin, nombreMax, cursos, turnos } = REGLAS;
const formulario = document.querySelector('#inscripcion');
const nombre = formulario.elements.nombre;
const correo = formulario.elements.correo;
const curso = formulario.elements.curso;
const turno = formulario.elements.turno;
const infoCorreo = document.querySelector('#info-correo');
const infoTurno = document.querySelector('#info-turno');

// lo último que ha dicho el servidor sobre el correo y sobre el turno elegidos
let correoInscrito = false;
let turnoCompleto = false;

// función validarNombre(): la misma regla que el servidor (sin espacios de más, entre nombreMin y nombreMax caracteres)
function validarNombre() {
    const limpio = nombre.value.trim().replace(/\s+/g, ' ');
    const largo = [...limpio].length;            // caracteres, como mb_strlen() en PHP
    nombre.setCustomValidity(largo < nombreMin || largo > nombreMax
        ? `Escribe tu nombre y apellidos (entre ${nombreMin} y ${nombreMax} caracteres).`
        : '');                                    // '' = el campo es válido
}

// función validarCorreo(): el formato lo comprueban type="email" y pattern; aquí, si ya está inscrito
function validarCorreo() {
    correo.setCustomValidity(correoInscrito
        ? 'Ese correo ya está inscrito en el obradoiro: solo se puede elegir un turno.'
        : '');
}

// función validarTurno(): ¿el turno admite el curso elegido? ¿quedan plazas? (reglas que HTML5 no sabe expresar)
function validarTurno() {
    // Object.hasOwn: solo los turnos de REGLAS (turnos['constructor'] también "existe" en un objeto)
    const elegido = Object.hasOwn(turnos, turno.value) ? turnos[turno.value] : null;
    let mensaje = '';
    if (elegido && Object.hasOwn(cursos, curso.value) && !elegido.cursos.includes(curso.value)) {
        const admitidos = elegido.cursos.map((clave) => cursos[clave]).join(', ');
        mensaje = `El turno «${elegido.nombre}» es solo para: ${admitidos}.`;
    } else if (elegido && turnoCompleto) {
        mensaje = `No quedan plazas en el turno «${elegido.nombre}».`;
    }
    turno.setCustomValidity(mensaje);
}

// función asíncrona comprobarEnServidor(): fetch a comprobar.php con el turno y el correo (si su formato es válido)
async function comprobarEnServidor() {
    const parametros = new URLSearchParams();
    if (turno.value !== '') {
        parametros.set('turno', turno.value);
    }
    if (correo.value !== '' && correo.validity.valid) {
        parametros.set('correo', correo.value.trim());
    }
    if (parametros.toString() === '') {
        return;                                   // no hay nada que preguntar
    }
    try {
        const respuesta = await fetch(`${formulario.dataset.comprobar}?${parametros}`);
        const datos = await respuesta.json();
        if (!respuesta.ok) {                      // 400 o 500: el servidor explica el error en datos.error
            throw new Error(datos.error ?? `HTTP ${respuesta.status}`);
        }
        // la respuesta puede llegar tarde: solo vale si sigue elegido el mismo turno
        if ('libres' in datos && datos.turno === turno.value) {
            turnoCompleto = datos.libres === 0;
            infoTurno.textContent = turnoCompleto
                ? 'Este turno está completo.'
                : `Quedan ${datos.libres} de ${datos.plazas} plazas.`;
        }
        if ('inscrito' in datos) {
            correoInscrito = datos.inscrito;
            infoCorreo.textContent = datos.inscrito ? 'Ese correo ya está inscrito.' : 'Correo no inscrito todavía.';
        }
    } catch (error) {
        // si no se puede comprobar, no se bloquea el envío: el servidor lo comprobará otra vez al guardar
        console.error('No se ha podido comprobar:', error);
        const aviso = 'Ahora no se puede comprobar: se comprobará al enviar.';
        if (parametros.has('turno')) {
            infoTurno.textContent = aviso;
        }
        if (parametros.has('correo')) {
            infoCorreo.textContent = aviso;
        }
    }
    validarCorreo();
    validarTurno();
}

// eventos: validar mientras se escribe ('input') y preguntar al servidor al cambiar el correo o el turno ('change')
nombre.addEventListener('input', validarNombre);
correo.addEventListener('input', () => {
    correoInscrito = false;                       // ha cambiado: lo que dijo el servidor ya no vale
    infoCorreo.textContent = '';
    validarCorreo();
});
correo.addEventListener('change', comprobarEnServidor);
curso.addEventListener('change', validarTurno);
turno.addEventListener('change', () => {
    turnoCompleto = false;
    infoTurno.textContent = '';
    validarTurno();
    comprobarEnServidor();
});

// al cargar la página (puede venir rellena tras un error del servidor): validar y preguntar al servidor
validarNombre();
validarTurno();
comprobarEnServidor();
