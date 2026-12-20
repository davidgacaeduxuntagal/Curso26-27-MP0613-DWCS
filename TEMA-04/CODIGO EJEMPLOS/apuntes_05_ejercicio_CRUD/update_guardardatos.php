<?php
// update_guardardatos.php — Valida los datos del formulario de modificación y, si son correctos, los guarda

[$datos, $errores] = leerProducto($conProyecto);

if (!$errores) {                    // ¡solo se guarda si no hay errores!
    $update = 'UPDATE productos
               SET nombre = :n, nombre_corto = :nc, pvp = :p, descripcion = :d, familia = :f
               WHERE id = :i';
    try {
        $stmt2 = $conProyecto->prepare($update);
        $stmt2->execute([
            ':n'  => $datos['nombre'],
            ':nc' => $datos['nombre_corto'],
            ':p'  => $datos['pvp'],
            ':f'  => $datos['familia'],
            ':d'  => $datos['descripcion'],
            ':i'  => $id,
        ]);
        $conProyecto = null;
        irA('listado.php?msg=modificado');   // PRG
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? 0) === 1062) {
            $errores[] = 'Ya existe otro producto con ese nombre corto.';
        } else {
            error_log($ex->getMessage());
            $errores[] = 'No se ha podido modificar el producto.';
        }
    }
}
