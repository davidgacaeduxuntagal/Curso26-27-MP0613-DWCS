<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP; el contrato openapi.yaml y la base de datos ya están) <<<
 *
 * TAREA-07 MEDIA: API REST de préstamos de portátiles del IES de Rodeira — controlador frontal
 *  - TODAS las peticiones pasan por este fichero:  php -S 127.0.0.1:8000 -t public public/index.php
 *  - el enrutador elige el método del controlador según MÉTODO + RUTA; los controladores usan los repositorios
 *    (SQL), el validador y la autenticación, y devuelven un objeto Respuesta (JSON o application/problem+json);
 *  - cualquier ErrorHttp se convierte aquí en su respuesta de error; cualquier otro error, en un 500 sin
 *    detalles técnicos (el detalle va al registro de errores con error_log).
 */

// TODO: cargar el autoload de Composer (PSR-4: Prestamos\ → src/) y la configuración

// TODO: try: todo lo que sigue puede lanzar ErrorHttp (4xx) o cualquier otro error (500)
    // TODO: leer la petición y abrir la base de datos
    // TODO: autenticación: salvo la raíz, la documentación y POST /api/v1/tokens, todo exige un token Bearer válido (401)
    // TODO: crear los controladores con sus repositorios
    // TODO: registrar las rutas: la raíz (qué hay en la API), el contrato openapi.yaml y los portátiles
    // TODO: rutas de los tokens: iniciar y cerrar sesión
    // TODO: rutas de los préstamos: listar, crear y consultar
    // TODO: rutas para cambiar (PATCH) y anular (DELETE) un préstamo
    // TODO: ejecutar la acción de la ruta (404 o 405 si no hay)

// TODO: enviar la respuesta
