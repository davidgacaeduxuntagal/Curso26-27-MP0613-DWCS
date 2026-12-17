<?php
/*
 * 05-fetch-json-tienda/index.php
 * AJAX "a mano" con fetch y JSON sobre la base de datos de la tienda: al elegir una familia, JavaScript pide sus
 * productos a productos.php y rellena la tabla SIN recargar la página.
 *
 *  - PHP genera la página con la lista de familias (una consulta normal, como en las unidades anteriores).
 *  - JavaScript, en el evento change del <select>, llama a fetch('productos.php?familia=...'), espera la
 *    respuesta (await), la convierte en objeto con respuesta.json() y crea las filas de la tabla.
 *  - Las filas se crean con textContent: los nombres de los productos se escriben como texto, nunca como HTML.
 *
 * Necesita la base de datos "proyecto" (scripts de ../datos).
 * Cómo probarlo: en la carpeta CODIGO EJEMPLOS, php -S localhost:8000
 * y abre http://localhost:8000/05-fetch-json-tienda/
 * En las herramientas del navegador (F12) > Red verás cada petición a productos.php y el JSON que devuelve.
 */
declare(strict_types=1);

require __DIR__ . '/conexion.php';

$error = '';
try {
    $familias = conectar()->query('SELECT cod, nombre FROM familias ORDER BY nombre')->fetchAll();
} catch (PDOException $ex) {
    error_log('index.php: ' . $ex->getMessage());
    $familias = [];
    $error = 'No se puede conectar con la base de datos.';
}

/** Escapa un texto para escribirlo en HTML (contenido o atributo). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Productos por familia (fetch + JSON)</title>
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1 class="h3">Productos por familia</h1>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <label for="familia" class="form-label">Familia</label>
    <select id="familia" class="form-select mb-3" style="max-width: 24rem;">
        <option value="">-- Elige una familia --</option>
        <?php foreach ($familias as $f): ?>
            <option value="<?= e($f['cod']) ?>"><?= e($f['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <p id="estado" class="text-muted"></p>
    <table class="table table-striped">
        <thead><tr><th>Código</th><th>Producto</th><th class="text-end">PVP</th></tr></thead>
        <tbody id="productos"></tbody>
    </table>
</div>

<script>
    const selector = document.getElementById('familia');
    const estado = document.getElementById('estado');
    const cuerpo = document.getElementById('productos');
    const euros = new Intl.NumberFormat('es-ES', {style: 'currency', currency: 'EUR'});

    selector.addEventListener('change', () => cargarProductos(selector.value));

    async function cargarProductos(familia) {
        cuerpo.replaceChildren();                     // vacía la tabla
        if (familia === '') {
            estado.textContent = '';
            return;
        }
        estado.textContent = 'Cargando...';
        try {
            const respuesta = await fetch('productos.php?familia=' + encodeURIComponent(familia));
            const datos = await respuesta.json();     // {"ok": ..., "familia": {...}, "productos": [...]}
            if (!respuesta.ok) {                      // 400, 404, 500: el JSON trae el mensaje de error
                estado.textContent = datos.error;
                return;
            }
            for (const p of datos.productos) {
                const fila = cuerpo.insertRow();
                fila.insertCell().textContent = p.nombre_corto;
                fila.insertCell().textContent = p.nombre;
                const celdaPvp = fila.insertCell();
                celdaPvp.textContent = euros.format(p.pvp);
                celdaPvp.className = 'text-end';
            }
            estado.textContent = `${datos.productos.length} productos en «${datos.familia.nombre}»`;
        } catch (error) {                             // sin conexión, o la respuesta no era JSON
            estado.textContent = 'No se ha podido obtener la lista de productos.';
        }
    }
</script>
</body>
</html>
