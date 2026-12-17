<?php
/*
 * public/alta.php: registrar un objeto que alguien ha traído a la conserjería (solo conserjes).
 * GET: muestra el formulario. POST: valida; si hay errores, los guarda en la sesión con lo escrito y redirige
 * aquí mismo (PRG); si todo está bien, genera el código EAN-13, guarda el objeto y va a su ficha.
 */
// tipos estrictos, arranque.php (autoload de Composer, configuración y sesión) y las clases que se usan
declare(strict_types=1);

require __DIR__ . '/../arranque.php';

use Perdidos\Conexion;
use Perdidos\Objeto;
use Perdidos\ObjetoRepositorio;
use Perdidos\Plantillas;
use Perdidos\Sesion;

// control de acceso: solo un conserje identificado (si no, al login con un aviso)
if (Sesion::conserje() === null) {
    Sesion::mensaje('aviso', 'Inicia sesión como conserje para registrar objetos.');
    irA('login.php');
}

// al enviar el formulario: token CSRF, leer y validar los campos (Objeto::validar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Sesion::tokenValido($_POST['token'] ?? null)) {
        Sesion::mensaje('error', 'El formulario ha caducado. Vuelve a intentarlo.');
        irA('alta.php');
    }
    $valores = [
        'descripcion'    => campo($_POST, 'descripcion'),
        'categoria'      => campo($_POST, 'categoria'),
        'lugar'          => campo($_POST, 'lugar'),
        'fecha_hallazgo' => campo($_POST, 'fecha_hallazgo'),
    ];
    $errores = Objeto::validar($valores);

    // con errores: a la sesión (errores y valores) y otra vez aquí, por GET
    if ($errores !== []) {
        Sesion::flash('errores', $errores);
        Sesion::flash('valores', $valores);
        irA('alta.php');
    }

    // todo correcto: el código lo pone el servidor (no viene del formulario) y no puede repetirse
    $repo = new ObjetoRepositorio(Conexion::pdo());
    $codigo = $repo->codigoNuevo();
    $repo->insertar(new Objeto(
        codigo: $codigo,
        descripcion: $valores['descripcion'],
        categoria: $valores['categoria'],
        lugar: $valores['lugar'],
        fechaHallazgo: new DateTimeImmutable($valores['fecha_hallazgo']),
    ));
    Sesion::mensaje('ok', "Objeto registrado con el código $codigo. Imprime la etiqueta y pégala en la bolsa.");
    irA('detalle.php?codigo=' . $codigo);
}

// mostrar el formulario con los errores y los valores que dejó el POST anterior (o los iniciales)
(new Plantillas())->mostrar('alta', [
    'categorias' => Objeto::CATEGORIAS,
    'errores'    => Sesion::sacar('errores') ?? [],
    'valores'    => Sesion::sacar('valores')
        ?? ['descripcion' => '', 'categoria' => '', 'lugar' => '', 'fecha_hallazgo' => date('Y-m-d')],
]);
