<?php
/*
 * >>> PASO 1 de 4: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - usuarios.php: las personas que pueden entrar. NUNCA se guarda la contraseña, solo su hash.
 *    Los hashes se han generado una vez con:
 *        php -r "echo password_hash('Remo-2025', PASSWORD_DEFAULT), PHP_EOL;"
 *    (cada ejecución da un hash distinto porque lleva una "sal" aleatoria; todos valen).
 *    Contraseñas de prueba: uxia / Remo-2025, antia / Bateleira-3, noa / Ciaboga-12 (socias)
 *    y brais / Traineira-7 (directiva).
 */
// TODO: array de usuarios: usuario => nombre, hash de la contraseña (password_hash) y rol

// TODO: hash ficticio (de una contraseña aleatoria que nadie conoce) para verificar cuando el usuario no existe
