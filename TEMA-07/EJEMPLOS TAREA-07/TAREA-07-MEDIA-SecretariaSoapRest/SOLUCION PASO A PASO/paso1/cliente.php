<?php
/*
 * cliente.php — La web de las familias: un CLIENTE de los servicios de la secretaría (no toca la base de datos:
 * todo lo pide por SOAP o por REST a través de la interfaz ClienteNotas). La incluye public/index.php:
 *   GET  /        sin sesión, el formulario de entrada; con sesión, los hijos y la tabla de notas
 *                 (?nia=10230001&evaluacion=2)
 *   POST /entrar  pide un token al servicio (login) y lo guarda en la sesión
 *   POST /salir   cierra la sesión
 */

// TODO: función conectar(string $servicio): ClienteNotas -> el cliente del servicio elegido (local si SERVICIO_LOCAL)
    // TODO: por REST: ClienteRest con cURL o, en local, ClienteRestLocal (llama a ApiRest sin pasar por la red)

// TODO: función comprobarCsrf(): void -> 400 si el token del formulario no coincide con el de la sesión

// TODO: iniciar la sesión (con nombre propio), crear el token CSRF y recoger el mensaje flash

// TODO: POST /entrar: validar el formulario, pedir el token al servicio y guardarlo en la sesión (PRG)
    // TODO: el servicio elegido en el formulario (lista blanca: 'soap' o 'rest'; si no, el de config.php)

// TODO: POST /salir: cerrar la sesión y volver al formulario de entrada

// TODO: cualquier otra ruta (o /entrar y /salir con GET): 404

// TODO: sin sesión (o con una sesión incompleta): el formulario de entrada
    // TODO: con el servicio de config.php marcado

// TODO: con sesión: leer y validar ?nia (8 cifras) y ?evaluacion (entero; por defecto la 1ª)

// TODO: pedir al servicio los hijos y las notas (si el token ya no vale, volver a entrar)

// TODO: mostrar la vista con los hijos, la tabla de notas y la media
    // TODO: qué servicio se usa y los últimos mensajes (con el token recortado: no se enseña entero)
