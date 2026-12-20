<?php
/*
 * ej12_enumeraciones.php — Enumeraciones (PHP 8.1): puras y con valor
 * ENLACE: https://www.php.net/manual/es/language.enumerations.php
 */
declare(strict_types=1);

// #region pura
enum Palo                                 // enumeración pura: solo los casos
{
    case Oros;
    case Copas;
    case Espadas;
    case Bastos;

    public function color(): string       // los enums pueden tener métodos
    {
        return match ($this) {
            self::Oros, self::Copas => 'rojo',
            self::Espadas, self::Bastos => 'negro',
        };
    }
}
$palo = Palo::Copas;
echo $palo->name, " es ", $palo->color(), "\n";   // Copas es rojo
var_dump($palo === Palo::Copas);          // bool(true): cada caso es un objeto único
var_dump($palo instanceof Palo);          // bool(true)
echo count(Palo::cases()), "\n";          // 4
// #endregion

// #region valor
enum EstadoPedido: string                 // enum con valor (backed enum): string o int
{
    case Pendiente = 'pendiente';
    case Pagado = 'pagado';
    case Enviado = 'enviado';
    case Cancelado = 'cancelado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Pendiente => 'Pendiente de pago',
            self::Pagado => 'Pagado, preparando el envío',
            self::Enviado => 'En camino',
            self::Cancelado => 'Cancelado',
        };
    }

    public function puedePasarA(self $nuevo): bool   // una pequeña máquina de estados
    {
        return in_array($nuevo, match ($this) {
            self::Pendiente => [self::Pagado, self::Cancelado],
            self::Pagado => [self::Enviado, self::Cancelado],
            self::Enviado, self::Cancelado => [],
        }, true);
    }
}
$estado = EstadoPedido::from('pagado');   // de la base de datos (o de un formulario) al enum
echo $estado->value, "\n";                // pagado (para guardarlo)
echo $estado->etiqueta(), "\n";           // Pagado, preparando el envío
var_dump($estado->puedePasarA(EstadoPedido::Pendiente));   // bool(false)
var_dump(EstadoPedido::tryFrom('perdido'));                // NULL
try {
    EstadoPedido::from('perdido');
} catch (ValueError $e) {
    echo $e->getMessage(), "\n";          // "perdido" is not a valid backing value for enum EstadoPedido
}
echo json_encode(['estado' => $estado]), "\n";             // {"estado":"pagado"}
echo implode(', ', array_map(fn($c) => $c->value, EstadoPedido::cases())), "\n";
// pendiente, pagado, enviado, cancelado
// #endregion

// #region constante
interface ConPorcentaje
{
    public function porcentaje(): int;
}
enum TipoIva: int implements ConPorcentaje    // un enum puede implementar interfaces y tener constantes
{
    case General = 21;
    case Reducido = 10;
    case Superreducido = 4;

    const POR_DEFECTO = self::General;

    public function porcentaje(): int
    {
        return $this->value;
    }
}
echo TipoIva::POR_DEFECTO->name, " ", TipoIva::Superreducido->porcentaje(), "%\n";   // General 4%
// #endregion
