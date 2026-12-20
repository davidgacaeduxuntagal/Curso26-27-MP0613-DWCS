<?php
/*
 * public/devolver.php: entrega un objeto a su dueño (solo conserjes, solo por POST y con token CSRF).
 * Guarda quién lo recoge y la fecha. Un objeto ya devuelto no se puede devolver otra vez.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\Etiqueta;
use Perdidos\ObjetoRepositorio;
use Perdidos\Sesion;

// solo por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irA('index.php');
}

// control de acceso: solo un conserje identificado
if (Sesion::conserje() === null) {
    Sesion::mensaje('aviso', 'Inicia sesión como conserje para entregar objetos.');
    irA('login.php');
}

// comprobar el token CSRF
if (!Sesion::tokenValido($_POST['token'] ?? null)) {
    Sesion::mensaje('error', 'El formulario ha caducado. Vuelve a intentarlo.');
    irA('index.php');
}

// validar el código (campo oculto: se puede manipular) y el nombre de quien lo recoge (obligatorio)
$codigo = campo($_POST, 'codigo');
if (!Etiqueta::esValido($codigo)) {
    Sesion::mensaje('error', 'El código del objeto no es válido.');
    irA('index.php');
}
$persona = campo($_POST, 'persona');
$largo = mb_strlen($persona);
if ($largo < 3 || $largo > 80) {
    Sesion::mensaje('error', 'Escribe el nombre de quien recoge el objeto (de 3 a 80 caracteres).');
    irA('detalle.php?codigo=' . $codigo);
}

// marcar como devuelto (solo si seguía en custodia) y volver a la ficha con el resultado
if ((new ObjetoRepositorio(Conexion::pdo()))->marcarDevuelto($codigo, $persona)) {
    Sesion::mensaje('ok', "Objeto entregado a $persona.");
} else {
    Sesion::mensaje('error', 'Este objeto no se puede entregar: no existe o ya se había devuelto.');
}
irA('detalle.php?codigo=' . $codigo);
