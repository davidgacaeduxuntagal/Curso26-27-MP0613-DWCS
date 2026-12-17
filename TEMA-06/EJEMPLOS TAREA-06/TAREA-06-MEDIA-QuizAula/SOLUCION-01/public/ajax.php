<?php
/*
 * public/ajax.php: atiende TODAS las peticiones de Jaxon (core.request.uri = 'ajax.php' en arranque.php). Las
 * páginas solo escriben el JavaScript (getJs, getScript); cuando el navegador llama a JaxonPanelProfesor.abrir(),
 * la petición llega aquí, Jaxon crea un objeto PanelProfesor, llama a abrir() y envía en JSON las órdenes que ese
 * método ha añadido a la respuesta ($this->response).
 * Mira en las herramientas del navegador (F12 > Red) las peticiones a ajax.php (un único parámetro, jxncall, con
 * un JSON: clase, método y argumentos) y sus respuestas.
 */
// arranque: la sesión y las clases registradas (igual que en las páginas)
require __DIR__ . '/../arranque.php';

use Jaxon\Exception\RequestException;
use QuizAula\QuizException;

// una regla del juego que no se cumple (QuizException): Jaxon captura las excepciones de nuestros métodos; con esta función, su mensaje (que es para el usuario) se muestra con un alert
$jaxon->callback()->error(function (QuizException $e) use ($jaxon): void {
    $jaxon->getResponse()->alert($e->getMessage());
}, QuizException::class);

// procesar la petición de Jaxon; si no lo es o está mal hecha, código 400; si falla otra cosa, un aviso sin detalles técnicos
try {
    if (!$jaxon->canProcessRequest()) {              // alguien abre ajax.php en el navegador
        http_response_code(400);
        exit('Este script solo atiende peticiones de Jaxon.');
    }
    $jaxon->processRequest();                      // llama al método y envía la respuesta (JSON)
} catch (RequestException | TypeError $e) {
    // una clase o un método que no existen (o que no se pueden llamar: privados, heredados...) o unos argumentos
    // que no son una lista: la petición la ha escrito alguien a mano
    error_log('ajax.php: ' . $e->getMessage());
    http_response_code(400);
    exit('Petición no válida.');
} catch (Throwable $e) {
    // un fallo inesperado (MariaDB parada...): el detalle, solo en el registro
    error_log('ajax.php: ' . $e->getMessage());
    $jaxon->getResponse()->alert('No se ha podido completar la operación.');
    $jaxon->httpResponse();                        // envía la respuesta
}
