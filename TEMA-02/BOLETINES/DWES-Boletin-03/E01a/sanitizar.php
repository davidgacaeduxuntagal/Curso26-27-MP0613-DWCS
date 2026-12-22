<?php
/* 
 *  Comprobar formato (no comprueba rangos) entero válido
 *  en entrada formulario
 *
*/
function formatoEnteroValido($cadena) {
    if ( is_string($cadena) && preg_match("/^[+-]?\d{1,18}$/", $cadena) === 1 ) {
        return $cadena;
    } else {
        return "NOVALIDO";
    }
}

?>