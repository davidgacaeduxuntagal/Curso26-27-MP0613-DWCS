<?php
/*
 * 13-tarea-valoraciones/public/listado.php
 * Listado de productos con su valoración (estrellas) y un formulario para votar cada uno, todo con Jaxon:
 *   botón Votar -> envVoto(id) en votar.js -> jaxon_miVoto(id, puntos) -> PHP guarda el voto y responde con
 *   call('votoValido', {pro: id}) -> votoValido() llama a jaxon_pintarEstrellas(id) -> PHP responde con
 *   assign('votos_id', 'innerHTML', estrellas).
 * Solo con sesión. El usuario que vota es el de la sesión (no se envía desde el navegador).
 */
declare(strict_types=1);

use Clases\Producto;

$jaxon = require __DIR__ . '/../include/votar.php';
procesarJaxon($jaxon);                  // antes de escribir nada

if (!isset($_SESSION['usu'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$filas = [];
try {
    foreach ((new Producto())->listadoProductos() as $p) {
        $filas[] = ['id' => (int) $p->id, 'nombre' => $p->nombre, 'estrellas' => estrellasHtml((int) $p->id)];
    }
} catch (PDOException $ex) {
    error_log('listado.php: ' . $ex->getMessage());
    $error = 'No se puede conectar con la base de datos (¿has cargado sql/votos.sql?).';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha384-nRgPTkuX86pH8yjPJUAFuASXQSSl2/bBUiNV47vSYpKFxHJhbcrGnmlYpYJMeD7a" crossorigin="anonymous">
    <title>Valoraciones de productos</title>
    <script src="votar.js"></script>
</head>
<body style="background:#00bfa5;">
<div class="d-flex justify-content-end align-items-center gap-2 m-2">
    <i class="fa-solid fa-user fa-2x"></i>
    <span class="fw-bold text-white"><?= e($_SESSION['usu']) ?></span>
    <form method="post" action="cerrar.php" class="m-0">
        <button class="btn btn-warning">Salir</button>
    </form>
</div>
<div class="container mt-3">
    <h4 class="text-center fw-bold">Productos online</h4>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <table class="table table-striped table-dark align-middle">
        <thead>
        <tr><th class="text-center">Código</th><th>Nombre</th><th>Valoración</th><th colspan="2" class="text-center">Valorar</th></tr>
        </thead>
        <tbody>
        <?php foreach ($filas as $f): ?>
            <tr>
                <th scope="row" class="text-center"><?= $f['id'] ?></th>
                <td><?= e($f['nombre']) ?></td>
                <!-- estrellasHtml() solo contiene números y etiquetas fijas: se escribe tal cual -->
                <td id="votos_<?= $f['id'] ?>"><?= $f['estrellas'] ?></td>
                <td>
                    <select class="form-select form-select-sm" id="spuntos_<?= $f['id'] ?>" aria-label="Puntos">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </td>
                <td><button type="button" class="btn btn-info btn-sm" onclick="envVoto(<?= $f['id'] ?>)">Votar</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
echo $jaxon->getCss(), "\n", $jaxon->getJs(), "\n", $jaxon->getScript(), "\n";
?>
</body>
</html>
