<?php
/*
 * src/ErrorServicio.php — Excepción de la capa de servicio. Su mensaje es para el usuario (nada técnico):
 * la API REST lo pone en el "detail" del problem+json y el servicio SOAP, en el faultstring.
 */

// TODO: final class ErrorServicio extends Exception: un TipoError y un mensaje para el usuario
