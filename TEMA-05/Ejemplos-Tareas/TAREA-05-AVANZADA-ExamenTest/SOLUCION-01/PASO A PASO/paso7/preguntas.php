<?php
/*
 * preguntas.php — Las preguntas del examen (no hay base de datos): texto, cuatro opciones y cuál es la correcta
 *  Este fichero no se ejecuta solo: devuelve el array a quien hace require.
 */
return [
    [
        'texto' => '¿Dónde se guardan los datos de $_SESSION?',
        'opciones' => [
            'En una cookie del navegador, cifrados',
            'En el servidor; el navegador solo guarda el identificador de la sesión',
            'En la URL de cada enlace',
            'En el almacenamiento local del navegador',
        ],
        'correcta' => 1,
    ],
    [
        'texto' => '¿Qué hay que hacer antes de leer o escribir en $_SESSION?',
        'opciones' => [
            'Llamar a session_start()',
            'Llamar a setcookie()',
            'Nada: $_SESSION siempre está disponible',
            'Llamar a session_destroy()',
        ],
        'correcta' => 0,
    ],
    [
        'texto' => '¿En qué momento de la página hay que llamar a setcookie()?',
        'opciones' => [
            'Al final, cuando ya se sabe qué se ha escrito',
            'Da igual, mientras sea dentro de <body>',
            'Antes de enviar cualquier salida, porque la cookie viaja en las cabeceras',
            'Solo se puede llamar desde JavaScript',
        ],
        'correcta' => 2,
    ],
    [
        'texto' => '¿Para qué sirve session_regenerate_id(true) cuando un usuario se identifica?',
        'opciones' => [
            'Para borrar todas las variables de la sesión',
            'Para que la sesión dure más tiempo',
            'Para cifrar los datos de la sesión',
            'Para cambiar el identificador y evitar la fijación de sesión',
        ],
        'correcta' => 3,
    ],
    [
        'texto' => 'Una cookie creada con la opción httponly...',
        'opciones' => [
            'solo se envía por HTTP, nunca por HTTPS',
            'no se puede leer desde JavaScript',
            'no caduca nunca',
            'no se puede borrar desde PHP',
        ],
        'correcta' => 1,
    ],
    [
        'texto' => '¿Qué se consigue con el patrón POST - redirección - GET?',
        'opciones' => [
            'Que recargar la página no repita el envío del formulario',
            'Que los datos del formulario viajen cifrados',
            'Que la página cargue más rápido',
            'Que el formulario se valide en el navegador',
        ],
        'correcta' => 0,
    ],
];
