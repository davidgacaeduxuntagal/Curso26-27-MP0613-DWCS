<?php
/*
 * QuizAula\QuizException: una regla del juego que no se cumple (abrir una pregunta que ya está abierta, responder
 * dos veces...). Su mensaje es para el usuario: panel.php y pantalla.php lo envían en la caja #aviso.
 */
declare(strict_types=1);

namespace QuizAula;

use RuntimeException;

// final class QuizException extends RuntimeException (sin nada más: basta con el mensaje)
final class QuizException extends RuntimeException
{
}
