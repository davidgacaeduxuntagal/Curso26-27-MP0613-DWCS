<?php
/*
 * Escape\Aventura — La DEFINICIÓN del juego: es el autómata de DIAGRAMA ESTADO-TRANSICION/Automata-EscapeInstituto.pdf
 *  escrito como datos. Aquí no hay ni un if: los estados y los eventos son constantes, la tabla de eventos-estados
 *  es un array y cada fila de la tabla de transiciones es un camino con su predicado, su nuevo estado, sus
 *  acciones y su salida. Quien ejecuta todo esto es Escape\Automata.
 */
// namespace Escape
namespace Escape;

// class Aventura: estados, eventos, textos, tabla de eventos-estados y tabla de transiciones
final class Aventura
{
    // los estados (las salas, la portada y los dos finales)
    public const PORTADA = 0;
    public const AULA = 1;
    public const PASILLO = 2;
    public const CONSERJERIA = 3;
    public const BIBLIOTECA = 4;
    public const VESTIBULO = 5;
    public const LIBRE = 6;            // final: ha salido
    public const PILLADO = 7;          // final: le han pillado

    // los eventos entrantes y el texto del botón de cada uno
    public const EMPEZAR = 1;
    public const REGISTRAR = 2;
    public const ABRIR = 3;
    public const IR_CONSERJERIA = 4;
    public const IR_BIBLIOTECA = 5;
    public const IR_VESTIBULO = 6;
    public const VOLVER = 7;
    public const LEER = 8;
    public const TECLEAR = 9;
    public const REINICIAR = 10;
    public const RONDA = 11;           // evento INTERNO: el conserje hace la ronda
    public const BOTONES = [
        self::EMPEZAR => 'Empezar',
        self::REGISTRAR => 'Registrar la sala',
        self::ABRIR => 'Abrir la puerta',
        self::IR_CONSERJERIA => 'Ir a la conserjería',
        self::IR_BIBLIOTECA => 'Ir a la biblioteca',
        self::IR_VESTIBULO => 'Bajar al vestíbulo',
        self::VOLVER => 'Volver al pasillo',
        self::LEER => 'Leer el tablón',
        self::TECLEAR => 'Teclear el código',
        self::REINICIAR => 'Jugar otra vez',
    ];

    // SALAS: el nombre y la descripción de cada sala
    public const SALAS = [
        self::AULA => ['Aula de 2.º DAW', 'Los ordenadores están apagados. La puerta tiene un lector de tarjetas.'],
        self::PASILLO => ['Pasillo del primer piso', 'Solo hay luces de emergencia. Ves las puertas de la conserjería y de la biblioteca, y las escaleras que bajan al vestíbulo.'],
        self::CONSERJERIA => ['Conserjería', 'Hay un mostrador con cajones y un tablón de anuncios.'],
        self::BIBLIOTECA => ['Biblioteca', 'Las persianas están bajadas: no entra ni la luz de la calle.'],
        self::VESTIBULO => ['Vestíbulo', 'La puerta principal está cerrada. A su lado parpadea el teclado de la alarma.'],
    ];

    // TODO: las reglas del vestíbulo: CODIGO_ALARMA y MAX_FALLOS
    // TODO: MAX_PASOS: en cuántos movimientos aparece el conserje

    // automata(): Automata -> el motor con las tablas de este juego
    public static function automata(): Automata
    {
        // TODO: el tercer parámetro: los eventos internos
        return new Automata(self::tabla(), self::transiciones());
    }

    // tabla(): array -> la tabla de eventos-estados: [estado][evento] => transición (lo que no está es ---)
    private static function tabla(): array
    {
        $tabla = [
            self::PORTADA => [self::EMPEZAR => 'T1'],
            self::AULA => [self::REGISTRAR => 'T2', self::ABRIR => 'T3'],
            // TODO: las filas del pasillo, la conserjería y la biblioteca
            // TODO: las filas del vestíbulo y de los dos finales
        ];
        // TODO: la columna del evento interno: el conserje puede aparecer en cualquier sala
        return $tabla;
    }

    // transiciones(): array -> la tabla de transiciones: cada transición, con sus caminos en orden
    private static function transiciones(): array
    {
        return [
            // T1: PORTADA + Empezar. PL1 nombre válido -> AC1 partida nueva
            'T1' => [
                ['si' => fn (Partida $p, array $d) => self::nombre($d) !== null, 'a' => self::AULA,
                    'haz' => fn (Partida $p, array $d) => $p->empezar(self::nombre($d)),
                    'di' => 'Te has quedado dormido en la última fila. Son las nueve de la noche y el instituto está cerrado.'],
                ['di' => 'Escribe tu nombre (de 3 a 20 letras).'],
            ],
            // T2: AULA + Registrar. PL2 ya tiene la tarjeta; si no, AC2 cogerla
            'T2' => [
                ['si' => fn (Partida $p) => !$p->tiene('tarjeta de profesor'),
                    'haz' => fn (Partida $p) => $p->coger('tarjeta de profesor'),
                    'di' => 'En la mesa del profesor hay una tarjeta magnética olvidada. Te la guardas.'],
                ['di' => 'No hay nada más que merezca la pena.'],
            ],
            // T3: AULA + Abrir. PL2 tiene la tarjeta
            'T3' => [
                ['si' => fn (Partida $p) => $p->tiene('tarjeta de profesor'), 'a' => self::PASILLO,
                    'di' => 'Pasas la tarjeta por el lector y la puerta se abre. Sales al pasillo.'],
                ['di' => 'La puerta está cerrada: hace falta una tarjeta.'],
            ],
            // TODO: T4 a T10: moverse por el pasillo, la conserjería (linterna y tablón) y la biblioteca (a oscuras sin linterna; la llave)
            // TODO: T11 (teclear el código de la alarma), T12 (abrir la puerta principal) y T14 (jugar otra vez)
            // TODO: T13: cualquier sala + Ronda (evento interno). PL8 se han agotado los movimientos. No tiene camino "en otro caso": si no se cumple, no pasa nada
        ];
    }

    // nombre(array $datos): ?string -> PL1: el nombre del jugador (de 3 a 20 letras) o null si no es válido
    private static function nombre(array $datos): ?string
    {
        $nombre = is_string($datos['nombre'] ?? null) ? trim($datos['nombre']) : '';
        return preg_match('/^[\p{L} ]{3,20}$/u', $nombre) ? $nombre : null;
    }
}
