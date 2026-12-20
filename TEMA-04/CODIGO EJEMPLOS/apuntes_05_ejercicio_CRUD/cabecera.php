<?php
// cabecera.php — Principio común de todas las páginas. Antes de incluirlo hay que dar valor a $titulo.
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- css para usar Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title><?= e($titulo) ?></title>
</head>
<body style="background: #4dd0e1">
<h3 class="text-center mt-2 fw-bold"><?= e($titulo) ?></h3>
<div class="container mt-3">
