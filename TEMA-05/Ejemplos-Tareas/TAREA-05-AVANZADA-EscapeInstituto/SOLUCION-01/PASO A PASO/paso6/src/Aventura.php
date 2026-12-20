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

    // las reglas del vestíbulo: CODIGO_ALARMA y MAX_FALLOS
    public const CODIGO_ALARMA = '0613';
    public const MAX_FALLOS = 3;
    // MAX_PASOS: en cuántos movimientos aparece el conserje
    public const MAX_PASOS = 20;

    // automata(): Automata -> el motor con las tablas de este juego
    public static function automata(): Automata
    {
        // el tercer parámetro: los eventos internos
        return new Automata(self::tabla(), self::transiciones(), [self::RONDA]);
    }

    // tabla(): array -> la tabla de eventos-estados: [estado][evento] => transición (lo que no está es ---)
    private static function tabla(): array
    {
        $tabla = [
            self::PORTADA => [self::EMPEZAR => 'T1'],
            self::AULA => [self::REGISTRAR => 'T2', self::ABRIR => 'T3'],
            // las filas del pasillo, la conserjería y la biblioteca
            self::PASILLO => [self::IR_CONSERJERIA => 'T4', self::IR_BIBLIOTECA => 'T5', self::IR_VESTIBULO => 'T6'],
            self::CONSERJERIA => [self::REGISTRAR => 'T7', self::LEER => 'T8', self::VOLVER => 'T9'],
            self::BIBLIOTECA => [self::REGISTRAR => 'T10', self::VOLVER => 'T9'],
            // las filas del vestíbulo y de los dos finales
            self::VESTIBULO => [self::TECLEAR => 'T11', self::ABRIR => 'T12', self::VOLVER => 'T9'],
            self::LIBRE => [self::REINICIAR => 'T14'],
            self::PILLADO => [self::REINICIAR => 'T14'],
        ];
        // la columna del evento interno: el conserje puede aparecer en cualquier sala
        foreach (array_keys(self::SALAS) as $sala) {
            $tabla[$sala][self::RONDA] = 'T13';
        }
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
            // T4 a T10: moverse por el pasillo, la conserjería (linterna y tablón) y la biblioteca (a oscuras sin linterna; la llave)
            'T4' => [['a' => self::CONSERJERIA, 'di' => 'Entras en la conserjería.']],
            'T5' => [['a' => self::BIBLIOTECA, 'di' => 'Entras en la biblioteca.']],
            'T6' => [['a' => self::VESTIBULO, 'di' => 'Bajas las escaleras hasta el vestíbulo.']],
            // T7: CONSERJERIA + Registrar. PL3 ya tiene la linterna; si no, AC3 cogerla
            'T7' => [
                ['si' => fn (Partida $p) => !$p->tiene('linterna'), 'haz' => fn (Partida $p) => $p->coger('linterna'),
                    'di' => 'En un cajón encuentras una linterna que funciona.'],
                ['di' => 'En los cajones solo quedan impresos de matrícula.'],
            ],
            // T8: CONSERJERIA + Leer
            'T8' => [
                ['di' => 'En el tablón hay una nota: «Alarma: el código es el número del módulo de servidor».'],
            ],
            // T9: CONSERJERIA, BIBLIOTECA o VESTIBULO + Volver
            'T9' => [['a' => self::PASILLO, 'di' => 'Vuelves al pasillo.']],
            // T10: BIBLIOTECA + Registrar. PL3 tiene la linterna, PL4 ya tiene la llave; si no, AC4 cogerla
            'T10' => [
                ['si' => fn (Partida $p) => !$p->tiene('linterna'), 'di' => 'Está completamente a oscuras: no ves nada.'],
                ['si' => fn (Partida $p) => !$p->tiene('llave de la puerta principal'),
                    'haz' => fn (Partida $p) => $p->coger('llave de la puerta principal'),
                    'di' => 'Con la linterna descubres un libro hueco: dentro está la llave de la puerta principal.'],
                ['di' => 'Ya no queda nada escondido.'],
            ],
            // T11 (teclear el código de la alarma), T12 (abrir la puerta principal) y T14 (jugar otra vez)
            // T11: VESTIBULO + Teclear. PL5 la alarma ya está desactivada, PL6 el código es correcto (AC5 desactivarla), PL7 ya había fallado dos veces (AC6 contar el fallo)
            'T11' => [
                ['si' => fn (Partida $p) => $p->marcada('alarma desactivada'), 'di' => 'La alarma ya está desactivada.'],
                ['si' => fn (Partida $p, array $d) => ($d['codigo'] ?? null) === self::CODIGO_ALARMA,
                    'haz' => fn (Partida $p) => $p->marcar('alarma desactivada'),
                    'di' => 'El teclado pita dos veces y la luz roja se apaga: alarma desactivada.'],
                ['si' => fn (Partida $p) => $p->fallos >= self::MAX_FALLOS - 1, 'a' => self::PILLADO,
                    'haz' => fn (Partida $p) => $p->fallos++,
                    'di' => 'Tercer código incorrecto: la alarma empieza a sonar.'],
                ['haz' => fn (Partida $p) => $p->fallos++, 'di' => 'Código incorrecto. El teclado pita una vez.'],
            ],
            // T12: VESTIBULO + Abrir. PL4 tiene la llave, PL5 la alarma está desactivada
            'T12' => [
                ['si' => fn (Partida $p) => !$p->tiene('llave de la puerta principal'), 'di' => 'La puerta principal está cerrada con llave.'],
                ['si' => fn (Partida $p) => !$p->marcada('alarma desactivada'), 'a' => self::PILLADO,
                    'di' => 'Abres la puerta... y salta la alarma.'],
                ['a' => self::LIBRE, 'di' => 'La llave gira, la puerta se abre y no suena nada.'],
            ],
            // T14: LIBRE o PILLADO + Reiniciar: AC7 vaciar la partida
            'T14' => [['a' => self::PORTADA, 'haz' => fn (Partida $p) => $p->empezar(''), 'di' => '']],
            // T13: cualquier sala + Ronda (evento interno). PL8 se han agotado los movimientos. No tiene camino "en otro caso": si no se cumple, no pasa nada
            'T13' => [
                ['si' => fn (Partida $p) => $p->pasos >= self::MAX_PASOS, 'a' => self::PILLADO,
                    'di' => 'Se enciende la luz: el conserje hace la ronda de las diez y te encuentra.'],
            ],
        ];
    }

    // nombre(array $datos): ?string -> PL1: el nombre del jugador (de 3 a 20 letras) o null si no es válido
    private static function nombre(array $datos): ?string
    {
        $nombre = is_string($datos['nombre'] ?? null) ? trim($datos['nombre']) : '';
        return preg_match('/^[\p{L} ]{3,20}$/u', $nombre) ? $nombre : null;
    }
}
