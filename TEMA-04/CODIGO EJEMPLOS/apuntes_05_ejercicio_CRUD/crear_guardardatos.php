<?php
// crear_guardardatos.php — Valida los datos del formulario de alta y, si son correctos, inserta el producto

[$datos, $errores] = leerProducto($conProyecto);

if (!$errores) {                    // ¡solo se inserta si no hay errores!
    $insert = 'INSERT INTO productos (nombre, nombre_corto, pvp, familia, descripcion)
               VALUES (:n, :nc, :p, :f, :d)';
    try {
        $stmt1 = $conProyecto->prepare($insert);
        $stmt1->execute([
            ':n'  => $datos['nombre'],
            ':nc' => $datos['nombre_corto'],
            ':p'  => $datos['pvp'],
            ':f'  => $datos['familia'],
            ':d'  => $datos['descripcion'],
        ]);
        $conProyecto = null;
        irA('listado.php?msg=creado');     // PRG: tras un POST correcto, redirigir (F5 no repite el alta)
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? 0) === 1062) {    // nombre_corto es UNIQUE
            $errores[] = 'Ya existe un producto con ese nombre corto.';
        } else {
            error_log($ex->getMessage());
            $errores[] = 'No se ha podido guardar el producto.';
        }
    }
}
