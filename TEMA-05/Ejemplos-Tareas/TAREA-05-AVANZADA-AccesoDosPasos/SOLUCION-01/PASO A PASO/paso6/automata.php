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

// tabla de eventos-estados: AUTOMATA[estado][evento] = número de transición (null es ---)
const AUTOMATA = [
    //       Entrar       Verificar    Reenviar     Cancelar     Salir        FinBloqueo   Inactividad
    ST0 => [EE1 => 1,    EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => null, EE7 => null],
    ST1 => [EE1 => null, EE2 => 2,    EE3 => 3,    EE4 => 4,    EE5 => null, EE6 => null, EE7 => null],
    ST2 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => 5,    EE6 => null, EE7 => 7],
    ST3 => [EE1 => null, EE2 => null, EE3 => null, EE4 => null, EE5 => null, EE6 => 6,    EE7 => null],
];

// transitar(int $evento, array $datos): void -> atiende un evento: el estado se lee de la sesión, la tabla dice la transición y el estado nuevo vuelve a la sesión; el aviso queda como mensaje flash
function transitar(int $evento, array $datos = []): void
{
    $estado = estado();
    $transicion = AUTOMATA[$estado][$evento] ?? null;
    $aviso = '';
    switch ($transicion) {
        // T1: ST0 + Entrar. Antes: AC1 (leer usuario y contraseña). PL1 credenciales correctas
        case 1:
            $usuario = entrada($datos, 'usuario');
            $clave = is_string($datos['clave'] ?? null) ? $datos['clave'] : '';
            $ficha = usuarios()[$usuario] ?? null;
            // password_verify() se ejecuta SIEMPRE (con un hash de relleno si el usuario no existe): así la respuesta
            // tarda lo mismo exista o no el usuario y no se puede averiguar qué usuarios hay midiendo el tiempo
            $pl1 = password_verify($clave, $ficha['hash'] ?? HASH_RELLENO) && $ficha !== null;
            if (!$pl1) {
                // AC2 (contar el fallo). PL2 se ha llegado a MAX_FALLOS -> AC3 bloquear
                $_SESSION['fallos']++;
                $pl2 = $_SESSION['fallos'] >= MAX_FALLOS;
                if ($pl2) {
                    bloquear();
                    $estado = ST3;
                    $aviso = 'Demasiados intentos fallidos.';
                } else {
                    // el mismo mensaje si falla el usuario o la contraseña: no se dice cuál de los dos
                    $aviso = 'Usuario o contraseña incorrectos. ' . quedan(MAX_FALLOS - $_SESSION['fallos']);
                }
            } else {
                // PL3: este navegador es de confianza para ese usuario (cookie firmada): no hace falta el segundo paso
                $pl3 = navegadorDeConfianza($usuario);
                if ($pl3) {
                    entrar($usuario);
                    $estado = ST2;
                } else {
                    $_SESSION['fallos'] = 0;                  // la contraseña era correcta: los intentos del código empiezan de cero
                    nuevoCodigo($usuario);                    // AC4: generar el código y "enviarlo"
                    $estado = ST1;
                }
            }
            break;

        // T2: ST1 + Verificar. Antes: AC5 (leer el código). PL4 el código no ha caducado, PL5 es el correcto -> AC6 entrar
        case 2:
            $codigo = entrada($datos, 'codigo');
            $pl4 = time() < $_SESSION['pendiente']['caduca'];
            $pl5 = $pl4 && hash_equals($_SESSION['pendiente']['codigo'], $codigo);
            if (!$pl4) {
                unset($_SESSION['pendiente']);
                $estado = ST0;
                $aviso = 'El código ha caducado: vuelve a identificarte.';
            } elseif (!$pl5) {
                // AC2 (contar el fallo). PL2 se ha llegado a MAX_FALLOS -> AC3 bloquear
                $_SESSION['fallos']++;
                $pl2 = $_SESSION['fallos'] >= MAX_FALLOS;
                if ($pl2) {
                    bloquear();
                    $estado = ST3;
                    $aviso = 'Demasiados intentos fallidos.';
                } else {
                    $aviso = 'Código incorrecto. ' . quedan(MAX_FALLOS - $_SESSION['fallos']);
                }
            } else {
                $usuario = $_SESSION['pendiente']['usuario'];
                entrar($usuario);
                // PL6: ha marcado «confiar en este navegador» -> AC7 poner la cookie firmada
                $pl6 = isset($datos['confiar']);
                if ($pl6) {
                    confiarEnNavegador($usuario);
                }
                $estado = ST2;
            }
            break;

        // T3: ST1 + Reenviar: AC4 otro código (el anterior deja de valer)
        case 3:
            nuevoCodigo($_SESSION['pendiente']['usuario']);
            $aviso = 'Te hemos enviado un código nuevo. El anterior ya no vale.';
            break;

        // T4: ST1 + Cancelar: AC8 olvidar el acceso a medias
        case 4:
            unset($_SESSION['pendiente']);
            $estado = ST0;
            break;

        // T5: ST2 + Salir: AC9 cerrar la sesión
        case 5:
            // PL7: ha marcado «olvidar este navegador» -> AC10 borrar la cookie de confianza
            $pl7 = isset($datos['olvidar']);
            if ($pl7) {
                setcookie(COOKIE_CONFIANZA, '', ['expires' => time() - 3600, 'httponly' => true, 'samesite' => 'Strict']);
            }
            salir();
            $estado = ST0;
            $aviso = 'Has cerrado la sesión.';
            break;

        // T6: ST3 + FinBloqueo (evento interno): se puede volver a intentar
        case 6:
            unset($_SESSION['bloqueado_hasta'], $_SESSION['pendiente']);
            $_SESSION['fallos'] = 0;
            $estado = ST0;
            $aviso = 'Ya puedes volver a intentarlo.';
            break;

        // T7: ST2 + Inactividad (evento interno): AC9 cerrar la sesión
        case 7:
            salir();
            $estado = ST0;
            $aviso = 'Sesión cerrada por inactividad.';
            break;

        // --- : ese evento no se espera en ese estado (no pisa el aviso de un evento interno que acabe de ocurrir)
        default:
            $aviso = $_SESSION['aviso'] ?? 'Eso no se puede hacer ahora.';
    }
    $_SESSION['estado'] = $estado;
    if ($aviso !== '') {
        $_SESSION['aviso'] = $aviso;                          // mensaje flash: lo mostrará la página siguiente
    }
}

// nuevoCodigo(string $usuario): void -> AC4: un código de 6 cifras con caducidad; queda en la sesión como acceso "pendiente"
function nuevoCodigo(string $usuario): void
{
    // SIMULACIÓN: en una aplicación real el código se enviaría por correo o SMS y aquí solo se guardaría su hash.
    // Como no enviamos nada, se guarda tal cual para que buzon.php pueda enseñarlo
    $_SESSION['pendiente'] = [
        'usuario' => $usuario,
        'codigo' => sprintf('%06d', random_int(0, 999999)),   // random_int(): aleatorio de calidad criptográfica
        'caduca' => time() + SEGUNDOS_CODIGO,
    ];
}

// entrar(string $usuario): void -> AC6: identificador de sesión nuevo, el usuario en la sesión y los contadores a cero
function entrar(string $usuario): void
{
    session_regenerate_id(true);       // al cambiar de privilegios, identificador nuevo: evita la fijación de sesión
    unset($_SESSION['pendiente']);
    $_SESSION['usuario'] = $usuario;
    $_SESSION['fallos'] = 0;
    $_SESSION['ultimo'] = time();
}

// salir(): void -> AC9: fuera el usuario de la sesión e identificador nuevo
function salir(): void
{
    unset($_SESSION['usuario'], $_SESSION['ultimo']);
    session_regenerate_id(true);
}

// quedan(int $n): string -> "Te quedan 2 intentos." o "Te queda 1 intento."
function quedan(int $n): string
{
    return $n === 1 ? 'Te queda 1 intento.' : "Te quedan $n intentos.";
}

// bloquear(): void -> AC3: anota hasta cuándo dura el bloqueo y olvida el acceso a medias
function bloquear(): void
{
    unset($_SESSION['pendiente']);
    $_SESSION['bloqueado_hasta'] = time() + SEGUNDOS_BLOQUEO;
}

// firma(string $usuario, int $caduca): string -> hash_hmac() de los datos de la cookie con la clave del servidor
function firma(string $usuario, int $caduca): string
{
    return hash_hmac('sha256', "$usuario|$caduca", CLAVE_SERVIDOR);
}

// confiarEnNavegador(string $usuario): void -> AC7: cookie "usuario|caduca|firma" (30 días, httponly, samesite Strict)
function confiarEnNavegador(string $usuario): void
{
    $caduca = time() + DIAS_CONFIANZA * 86400;
    setcookie(COOKIE_CONFIANZA, "$usuario|$caduca|" . firma($usuario, $caduca),
        ['expires' => $caduca, 'httponly' => true, 'samesite' => 'Strict']);
}

// confianzaHasta(string $usuario): int -> PL3: hasta cuándo es de confianza este navegador para ese usuario (0 si no lo es): la cookie es suya, no ha caducado y la firma es auténtica
function confianzaHasta(string $usuario): int
{
    $cookie = $_COOKIE[COOKIE_CONFIANZA] ?? '';
    $partes = is_string($cookie) ? explode('|', $cookie) : [];
    if (count($partes) !== 3 || $partes[0] !== $usuario || !ctype_digit($partes[1]) || (int) $partes[1] < time()) {
        return 0;
    }
    // la caducidad viaja en la cookie, pero está dentro de la firma: quien la cambie, invalida la firma
    return hash_equals(firma($usuario, (int) $partes[1]), $partes[2]) ? (int) $partes[1] : 0;
}

function navegadorDeConfianza(string $usuario): bool
{
    return confianzaHasta($usuario) > 0;
}
