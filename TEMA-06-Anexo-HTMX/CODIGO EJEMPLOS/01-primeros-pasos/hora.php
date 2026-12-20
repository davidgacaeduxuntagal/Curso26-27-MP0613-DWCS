<?php
/*
 * 01-primeros-pasos/hora.php
 * Responde a hx-get="hora.php" con un TROZO de HTML (no una página): solo el párrafo que htmx colocará en #saludo.
 * Ábrelo directamente (http://localhost:8000/01-primeros-pasos/hora.php) y verás ese trozo sin estilos.
 */
declare(strict_types=1);

$ahora = new DateTimeImmutable('now', new DateTimeZone('Europe/Madrid'));
?>
<p>En el servidor son las <strong><?= $ahora->format('H:i:s') ?></strong> del <?= $ahora->format('d/m/Y') ?>.</p>
