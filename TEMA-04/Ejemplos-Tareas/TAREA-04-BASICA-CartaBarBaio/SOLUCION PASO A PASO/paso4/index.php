<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-04 BÁSICA: La carta del Bar Baio
 *  - una única página (GET) que lee la carta de la base de datos barbaio con PDO, solo lectura
 *  - los filtros (categoría, solo vegetarianos, precio máximo) se aplican con UNA consulta preparada cuyo WHERE se
 *    construye añadiendo condiciones con marcadores
 *  - conexion.php: conectar(); consultas.php: el SQL; funciones.php: e(), euros()...; config.php: datos de conexión
 */
declare(strict_types=1);

// incluir conexion.php, consultas.php y funciones.php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/consultas.php';
require_once __DIR__ . '/funciones.php';

// valores iniciales: platos, categorías del select, categoría elegida, errores de los filtros y error de la base de datos
$platos = [];
$categorias = [];
$categoria = null;                                   // null = todas las categorías
$errores = [];
$errorBd = '';

// 1) leer los filtros del formulario (GET): categoría, solo vegetarianos (un checkbox solo llega si está marcado) y precio máximo
$categoriaTexto = campoGet('categoria');
$soloVegetarianos = isset($_GET['vegetariano']);
$precioTexto = campoGet('precio_max');

// 2) validar el precio máximo: un número >= 0 (se admite la coma decimal); si no lo es, error y no se filtra por precio
$precioMax = null;                                   // null = sin límite de precio
if ($precioTexto !== '') {
    $precio = filter_var(str_replace(',', '.', (string) $precioTexto), FILTER_VALIDATE_FLOAT,
        ['options' => ['min_range' => 0]]);
    if ($precio === false) {
        $errores[] = 'El precio máximo debe ser un número mayor o igual que 0 (por ejemplo, 9,50)';
    } else {
        $precioMax = $precio;
    }
}

// 3) consultar la base de datos; si salta una PDOException (servidor parado, contraseña...), mensaje amable sin detalles técnicos
try {
    $pdo = conectar();

    // 3a) categorías para el select y validar la elegida: un entero que esté en la lista; si no, error y toda la carta
    $categorias = categorias($pdo);
    if ($categoriaTexto !== '') {
        $id = filter_var($categoriaTexto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || !isset($categorias[$id])) {
            $errores[] = 'Categoría no válida: se muestra toda la carta';
        } else {
            $categoria = $id;
        }
    }

    // 3b) platos disponibles que cumplen los filtros (buscarPlatos de consultas.php)
    $platos = buscarPlatos($pdo, $categoria, $soloVegetarianos, $precioMax);
} catch (PDOException $e) {
    error_log('Carta del Bar Baio: ' . $e->getMessage());     // el detalle técnico, solo en el registro del servidor
    $errorBd = 'La carta no está disponible en este momento. Inténtelo de nuevo más tarde.';
}

// 4) agrupar los platos por categoría y calcular el resumen: número de platos y precio medio
$carta = agruparPorCategoria($platos);
$numPlatos = count($platos);
$precioMedio = precioMedio($platos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carta — Bar Baio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Bar Baio</h1>
    <p>Rúa do Porto · Cocina gallega de siempre</p>
</header>

<main>
<!-- si la base de datos ha fallado, solo el mensaje amable; si no, el formulario y la carta -->
<?php if ($errorBd !== ''): ?>
    <p class="aviso"><?= e($errorBd) ?></p>
<?php else: ?>

    <!-- formulario de filtros (GET y pegajoso): select de categorías desde la base de datos con "Todas", checkbox de vegetarianos y precio máximo -->
    <form method="get" class="filtros">
        <label>Categoría
            <select name="categoria">
                <option value="">Todas</option>
                <?php foreach ($categorias as $idCategoria => $nombreCategoria): ?>
                    <option value="<?= $idCategoria ?>"<?= $idCategoria === $categoria ? ' selected' : '' ?>><?= e($nombreCategoria) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><input type="checkbox" name="vegetariano" value="1"<?= $soloVegetarianos ? ' checked' : '' ?>> Solo vegetarianos</label>
        <label>Precio máximo (€)
            <input type="number" name="precio_max" min="0" step="0.01" value="<?= e($precioTexto) ?>">
        </label>
        <button>Filtrar</button>
        <a href="index.php">Quitar filtros</a>
    </form>

    <!-- errores de los filtros -->
    <?php foreach ($errores as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <!-- si ningún plato cumple los filtros, "No hay platos con esos filtros" -->
    <?php if (count($platos) === 0): ?>
        <p class="aviso">No hay platos con esos filtros.</p>
    <?php endif; ?>

    <!-- la carta agrupada: un título y una tabla por categoría (un foreach dentro de otro) -->
    <?php foreach ($carta as $nombreCategoria => $platosCategoria): ?>
        <section class="categoria">
            <h2><?= e($nombreCategoria) ?></h2>
            <table>
                <?php foreach ($platosCategoria as $plato): ?>
                    <tr>
                        <td>
                            <span class="plato"><?= e($plato['nombre']) ?></span>
                            <?php if ($plato['vegetariano']): ?><span class="veg">vegetariano</span><?php endif; ?>
                            <br><small><?= e($plato['descripcion']) ?></small>
                        </td>
                        <td class="precio"><?= euros($plato['precio']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    <?php endforeach; ?>

    <!-- resumen al pie: número de platos mostrados y precio medio -->
    <?php if ($numPlatos > 0): ?>
        <p class="resumen"><?= $numPlatos ?> plato<?= $numPlatos === 1 ? '' : 's' ?> · precio medio: <?= euros($precioMedio) ?></p>
    <?php endif; ?>

<?php endif; ?>
</main>

<footer>Bar Baio · Rúa do Porto · Precios con IVA incluido</footer>
</body>
</html>
