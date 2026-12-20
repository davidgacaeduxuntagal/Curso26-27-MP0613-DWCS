<?php
/*
 * >>> PASO 3 de 4: comprobar la contraseña con password_verify(), guardar al socio en la sesión (regenerando el id), zona de socios protegida y cierre de sesión completo <<<
 *
 * TAREA-05 BÁSICA: Área de socios del Club de Remo de Rodeira
 *  - usuarios.php: las personas que pueden entrar. NUNCA se guarda la contraseña, solo su hash.
 *    Los hashes se han generado una vez con:
 *        php -r "echo password_hash('Remo-2025', PASSWORD_DEFAULT), PHP_EOL;"
 *    (cada ejecución da un hash distinto porque lleva una "sal" aleatoria; todos valen).
 *    Contraseñas de prueba: uxia / Remo-2025, antia / Bateleira-3, noa / Ciaboga-12 (socias)
 *    y brais / Traineira-7 (directiva).
 */
// array de usuarios: usuario => nombre, hash de la contraseña (password_hash) y rol
const USUARIOS = [
    'uxia' => [
        'nombre' => 'Uxía Lorenzo Piñeiro',
        'hash'   => '$2y$10$Vfp0xQflOGSdtZM4sMjaaOv8oPm1H2K8HRAqTXKB8YYWvfqWlY/mK',
        'rol'    => 'socio',
    ],
    'antia' => [
        'nombre' => 'Antía Graña Soliño',
        'hash'   => '$2y$10$5.WzB64Wt.SxvQ84Ly/ba.RgtrXFTCHDOX85KsvfuClpSog0gS.SW',
        'rol'    => 'socio',
    ],
    'noa' => [
        'nombre' => 'Noa Rial Vidal',
        'hash'   => '$2y$10$OWZntWwwG6zuJcM0ruYysesxNjVESOcAEiRf8L8RGYN1LIH/xKUCW',
        'rol'    => 'socio',
    ],
    'brais' => [
        'nombre' => 'Brais Costas Pazos',
        'hash'   => '$2y$10$KoMjvSBUQ8Je5m2OOvQJ4.oCs3k9sucZwon3vT1FYHItbJsYijpaW',
        'rol'    => 'directiva',
    ],
];

// hash ficticio (de una contraseña aleatoria que nadie conoce) para verificar cuando el usuario no existe
// Así password_verify() se ejecuta SIEMPRE y la respuesta tarda lo mismo exista o no el usuario: nadie puede
// averiguar por el tiempo de respuesta qué nombres de usuario son válidos. Tiene el mismo coste (10) que los demás.
const HASH_FICTICIO = '$2y$10$gLEcmixWcJQQGIL/XIQ3SuaK2bhnaLMRHqCFuZSm3Erfjrrpo8iye';
