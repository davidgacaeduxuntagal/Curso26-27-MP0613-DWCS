<?php
// conexion.php — Conexión PDO y funciones comunes de la gestión de productos (se incluye con require_once)

$host = getenv('DB_HOST') ?: 'localhost';
$puerto = getenv('DB_PUERTO') ?: '3306';            // en algunos XAMPP el puerto es 3307
$db   = 'proyecto';
$user = 'gestor';
$pass = 'secreto';
$dsn  = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";

try {
    $conProyecto = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,   // fetch() devuelve objetos si no se indica otra cosa
    ]);
} catch (PDOException $ex) {
    error_log($ex->getMessage());                       // el detalle técnico, al registro de errores
    die('No se puede conectar con la base de datos. Inténtalo más tarde.');
}

// Escapa un valor para mostrarlo dentro del HTML (evita ataques XSS)
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Redirige a otra página y TERMINA el script (sin exit, el resto del código se seguiría ejecutando)
function irA(string $pagina): never
{
    header("Location: $pagina");
    exit;
}

// Lee y valida los datos del formulario de producto. Devuelve [datos, errores]
function leerProducto(PDO $con): array
{
    $datos = [
        'nombre'      => trim((string) ($_POST['nombre'] ?? '')),
        'nombre_corto' => mb_strtoupper(trim((string) ($_POST['nombrec'] ?? ''))),   // nombre corto en mayúsculas
        'pvp'         => str_replace(',', '.', trim((string) ($_POST['pvp'] ?? ''))),
        'familia'     => (string) ($_POST['familia'] ?? ''),
        'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
    ];
    // Primera letra de cada palabra en mayúscula (mb_convert_case respeta las tildes; ucwords no)
    $datos['nombre'] = mb_convert_case($datos['nombre'], MB_CASE_TITLE, 'UTF-8');

    $errores = [];
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 200) {
        $errores[] = 'El nombre es obligatorio (máximo 200 caracteres).';
    }
    if ($datos['nombre_corto'] === '' || mb_strlen($datos['nombre_corto']) > 50) {
        $errores[] = 'El nombre corto es obligatorio (máximo 50 caracteres).';
    }
    if (filter_var($datos['pvp'], FILTER_VALIDATE_FLOAT) === false || (float) $datos['pvp'] < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual que 0.';
    }
    // La familia tiene que existir en la base de datos: no nos fiamos del <select>
    $stmt = $con->prepare('SELECT COUNT(*) FROM familias WHERE cod = ?');
    $stmt->execute([$datos['familia']]);
    if ($stmt->fetchColumn() == 0) {
        $errores[] = 'La familia elegida no existe.';
    }
    return [$datos, $errores];
}

// Opciones del <select> de familias, con la elegida marcada
function opcionesFamilias(PDO $con, string $elegida = ''): string
{
    $html = '';
    foreach ($con->query('SELECT cod, nombre FROM familias ORDER BY nombre') as $f) {
        $sel = $f->cod === $elegida ? ' selected' : '';
        $html .= "<option value='" . e($f->cod) . "'$sel>" . e($f->nombre) . "</option>\n";
    }
    return $html;
}

// Lista de errores en HTML
function pintarErrores(array $errores): void
{
    echo "<div class='alert alert-danger'><ul class='mb-0'>";
    foreach ($errores as $error) {
        echo '<li>' . e($error) . '</li>';
    }
    echo '</ul></div>';
}
