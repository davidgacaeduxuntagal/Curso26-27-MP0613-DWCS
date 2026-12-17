<?php
/*
 * src/Modelo/Estado.php: los estados de una incidencia. Los valores son los del ENUM de la tabla incidencias.
 */
// TODO: enum Estado: string con los casos Abierta ('abierta'), EnCurso ('en_curso') y Resuelta ('resuelta')
    // TODO: public etiqueta(): string -> el texto para la página ("En curso")
    // TODO: public static desde(mixed $valor): ?self -> lista blanca: el estado de un valor que llega del navegador, o null
    // TODO: public siguiente(): ?self -> el único estado al que se puede pasar (abierta -> en curso -> resuelta)
