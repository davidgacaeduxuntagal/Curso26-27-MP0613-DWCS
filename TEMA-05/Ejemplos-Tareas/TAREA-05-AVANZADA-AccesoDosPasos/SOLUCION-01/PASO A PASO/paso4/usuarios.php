<?php
/*
 * usuarios.php — Los usuarios de la secretaría virtual (no hay base de datos)
 *  De la contraseña solo se guarda el hash de password_hash(). Las de prueba son Rodeira-1 (uxia) y Rodeira-2 (breixo).
 *  Este fichero no se ejecuta solo: devuelve el array a quien hace require.
 */
return [
    'uxia' => [
        'hash' => '$2y$10$B8rdoqgcawIMDl9aqnLjm.PiETGtUSAb6s0AKHlLV8vA7rlNLP6b6',
        'nombre' => 'Uxía Rey',
        'rol' => 'alumnado',
    ],
    'breixo' => [
        'hash' => '$2y$10$vN3RxJDLuN5qiiIm3cAyd.CgKNwAoPNjY5YONTOaN68vnJrJ9gH1C',
        'nombre' => 'Breixo Varela',
        'rol' => 'profesorado',
    ],
];
