<?php
// goto salta a una etiqueta. Existe, pero NO es recomendable: hace el código difícil de seguir
$a = 1;
goto salto;
$a++;        // esta sentencia no se ejecuta
salto:
echo $a;     // el valor obtenido es 1
