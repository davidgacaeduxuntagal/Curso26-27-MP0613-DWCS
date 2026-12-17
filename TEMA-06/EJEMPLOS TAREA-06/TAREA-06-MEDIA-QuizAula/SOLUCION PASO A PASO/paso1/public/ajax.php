<?php
/*
 * public/ajax.php: atiende TODAS las peticiones de Jaxon (core.request.uri = 'ajax.php' en arranque.php). Las
 * páginas solo escriben el JavaScript (getJs, getScript); cuando el navegador llama a JaxonPanelProfesor.abrir(),
 * la petición llega aquí, Jaxon crea un objeto PanelProfesor, llama a abrir() y envía en JSON las órdenes que ese
 * método ha añadido a la respuesta ($this->response).
 * Mira en las herramientas del navegador (F12 > Red) las peticiones a ajax.php (un único parámetro, jxncall, con
 * un JSON: clase, método y argumentos) y sus respuestas.
 */
// TODO: arranque: la sesión y las clases registradas (igual que en las páginas)

// TODO: una regla del juego que no se cumple (QuizException): Jaxon captura las excepciones de nuestros métodos; con esta función, su mensaje (que es para el usuario) se muestra con un alert

// TODO: procesar la petición de Jaxon; si no lo es o está mal hecha, código 400; si falla otra cosa, un aviso sin detalles técnicos
