<?php
/*
 * >>> PASO 1 de 6: descomposición del problema (solo TODOs, sin código PHP) <<<
 *
 * TAREA-05 MEDIA: Reserva de pistas del polideportivo municipal de Cangas
 *  - Aplicación por capas: public/ (controladores: lo único accesible desde el navegador), views/ (vistas PHP
 *    que solo muestran datos), src/ (clases del namespace Polideportivo\ cargadas con el autoload PSR-4 de
 *    Composer): Modelo\ (objetos de datos readonly), Repositorio\ (todo el SQL, con PDO), Servicio\ (las
 *    reglas de las reservas), Conexion, Sesion, Calendario y ReservaException.
 *  - En la sesión solo se guardan el id del usuario, el token CSRF y el mensaje flash.
 *  - public/index.php: el cuadrante de un día (filas = horas, columnas = pistas).
 */

// TODO: leer el día de la URL (?fecha=aaaa-mm-dd) y validarlo; si falta o no vale, el de hoy (con un aviso si no valía)

// TODO: pedir los datos a los repositorios: las pistas y las reservas de ese día ([pistaId][hora] => Reserva)

// TODO: horas que ya han empezado (hoy): no se pueden reservar

// TODO: mostrar la vista con esos datos (el controlador no escribe HTML)
