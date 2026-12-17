<?php
/*
 * arranque.php: lo incluyen todas las páginas de public/ y ajax.php. Carga la configuración y las clases (autoload
 * de Composer), inicia la sesión, define las funciones comunes y configura Jaxon: a qué URL van las peticiones
 * (ajax.php) y qué clases puede llamar el navegador. No escribe nada: ajax.php envía cabeceras después de incluirlo.
 */
// TODO: cargar config.php y vendor/autoload.php (Composer: Jaxon y nuestras clases)

// TODO: zona horaria e iniciar la sesión con opciones seguras (Sesion::iniciar)

// TODO: función e(): escapar un texto para HTML (también el HTML que se envía por AJAX)

// TODO: función campo(): un campo de texto del formulario que llega a Jaxon como array (o '' si no llega o no es texto)

// TODO: función fragmento(): el HTML de una vista de vistas/ con sus datos (para enviarlo por AJAX)

// TODO: función bloque(): añadir a la respuesta de Jaxon la orden de poner ese HTML en el elemento con ese id
    // TODO: solo si ha cambiado: si este navegador ya tiene ese mismo HTML, no se envía

// TODO: Jaxon: las peticiones van a ajax.php y el navegador puede llamar a los métodos públicos de PanelProfesor
// TODO: y los de PantallaAlumno
