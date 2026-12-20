<?php
/* 03-disparadores/reloj.php — La hora del servidor (para el sondeo con "every 5s" y los disparadores combinados). */
declare(strict_types=1);

require __DIR__ . '/funciones.php';
echo 'Hora del servidor: <strong>', hora(), '</strong>';
