<?php
/*
 * buscar.php — La dirección a la que llama htmx (hx-get="buscar.php").
 *  - Si la petición la hace htmx: devuelve SOLO el HTML que cambia (un fragmento, sin <html> ni <head>).
 *  - Si no (alguien recarga o comparte la URL buscar.php?q=..., o sin JavaScript): la página entera, igual que index.php.
 */
// TODO: cargar las funciones y las vistas

// TODO: Vary: HX-Request avisa a las cachés (la del navegador, un proxy) de que esta URL devuelve dos cosas distintas según esa cabecera

// TODO: si no la pide htmx, la página entera: es exactamente lo que hace index.php

// TODO: leer y validar los filtros, igual que en index.php

// TODO: «Cargar más» (?pagina=2, 3...): solo las 10 filas de esa página y la nueva fila «Cargar más»; sustituyen a la fila del botón

// TODO: una búsqueda nueva: el fragmento que va DENTRO de #resultados (el resumen y la tabla con los 10 primeros)
