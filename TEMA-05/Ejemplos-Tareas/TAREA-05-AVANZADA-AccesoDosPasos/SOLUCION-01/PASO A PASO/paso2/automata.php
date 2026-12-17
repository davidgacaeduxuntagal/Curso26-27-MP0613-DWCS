<?php
/*
 * automata.php — El autómata del ACCESO (DIAGRAMA ESTADO-TRANSICION/Automata-AccesoDosPasos.pdf)
 *  Es el autómata de la sesión de un navegador: anónimo, esperando el código, dentro o bloqueado. El estado y sus
 *  variables están en $_SESSION. Dos de los eventos son internos y los produce el paso del tiempo.
 */
// constantes del autómata: estados (ST), la página de cada estado y eventos entrantes (EE)
const ST0 = 0;      // Anónimo
const ST1 = 1;      // Esperando el código (la contraseña era correcta)
const ST2 = 2;      // Dentro
const ST3 = 3;      // Bloqueado
const PAGINAS = [ST0 => 'index.php', ST1 => 'codigo.php', ST2 => 'privado.php', ST3 => 'index.php'];

const EE1 = 1;      // Entrar (usuario y contraseña)
const EE2 = 2;      // Verificar (el código)
const EE3 = 3;      // Reenviar (un código nuevo)
const EE4 = 4;      // Cancelar
const EE5 = 5;      // Salir
const EE6 = 6;      // FinBloqueo: evento INTERNO (ha pasado el tiempo de bloqueo)
const EE7 = 7;      // Inactividad: evento INTERNO (demasiado tiempo sin pedir ninguna página)

// TODO: tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)

// TODO: transitar(int $evento, array $datos): void -> atiende un evento: el estado se lee de la sesión, la tabla dice la transición y el estado nuevo vuelve a la sesión; el aviso queda como mensaje flash
                // TODO: AC2 (contar el fallo). PL2 se ha llegado a MAX_FALLOS -> AC3 bloquear
                // TODO: PL3: este navegador es de confianza para ese usuario (cookie firmada): no hace falta el segundo paso
        // TODO: T2: ST1 + Verificar. Antes: AC5 (leer el código). PL4 el código no ha caducado, PL5 es el correcto -> AC6 entrar
                // TODO: AC2 (contar el fallo). PL2 se ha llegado a MAX_FALLOS -> AC3 bloquear
                // TODO: PL6: ha marcado «confiar en este navegador» -> AC7 poner la cookie firmada
        // TODO: T3: ST1 + Reenviar: AC4 otro código (el anterior deja de valer)
        // TODO: T5: ST2 + Salir: AC9 cerrar la sesión
            // TODO: PL7: ha marcado «olvidar este navegador» -> AC10 borrar la cookie de confianza
        // TODO: T6: ST3 + FinBloqueo (evento interno): se puede volver a intentar
        // TODO: T7: ST2 + Inactividad (evento interno): AC9 cerrar la sesión

// TODO: nuevoCodigo(string $usuario): void -> AC4: un código de 6 cifras con caducidad; queda en la sesión como acceso "pendiente"

// TODO: entrar(string $usuario): void -> AC6: identificador de sesión nuevo, el usuario en la sesión y los contadores a cero

// TODO: salir(): void -> AC9: fuera el usuario de la sesión e identificador nuevo

// TODO: quedan(int $n): string -> "Te quedan 2 intentos." o "Te queda 1 intento."

// TODO: bloquear(): void -> AC3: anota hasta cuándo dura el bloqueo y olvida el acceso a medias

// TODO: firma(string $usuario, int $caduca): string -> hash_hmac() de los datos de la cookie con la clave del servidor

// TODO: confiarEnNavegador(string $usuario): void -> AC7: cookie "usuario|caduca|firma" (30 días, httponly, samesite Strict)

// TODO: confianzaHasta(string $usuario): int -> PL3: hasta cuándo es de confianza este navegador para ese usuario (0 si no lo es): la cookie es suya, no ha caducado y la firma es auténtica
