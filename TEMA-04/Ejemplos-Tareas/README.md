# Ejemplos de tarea: bases de datos con PHP

Cinco tareas de ejemplo, de menos a más, para practicar el acceso a bases de datos MySQL/MariaDB desde PHP antes de
la tarea oficial. Cada una tiene:

- `ENUNCIADO.md`: el caso práctico, los requisitos numerados (R1, R2…), pistas, ampliaciones y la rúbrica;
- `Requisitos.md`: los requisitos funcionales y no funcionales con sus criterios de aceptación;
- un script `.sql` que crea la base de datos, sus tablas, unos datos de prueba y el usuario `gestor` / `secreto`
  (se puede ejecutar todas las veces que haga falta: borra la base de datos y la vuelve a crear);
- `SOLUCION-01/`: una propuesta de solución completa, con su `README.md`;
- `SOLUCION PASO A PASO/`: la misma solución construida en pasos. El `paso1` solo tiene la descomposición del
  problema en comentarios `TODO`; cada paso siguiente resuelve una parte; **el último paso es la solución completa**.

| Carpeta | Nivel | Contenidos principales |
|---|---|---|
| [`TAREA-04-BASICA-CartaBarBaio`](TAREA-04-BASICA-CartaBarBaio/ENUNCIADO.md) | Básico | PDO de solo lectura: conexión con opciones, `query` + `fetchAll`, `FETCH_KEY_PAIR`, filtros con una consulta preparada construida por partes, carta agrupada por categorías |
| [`TAREA-04-BASICA-BuzonSugerencias`](TAREA-04-BASICA-BuzonSugerencias/ENUNCIADO.md) | Básico | PDO: `INSERT` con `bindValue` y tipos (`PARAM_NULL`), `lastInsertId`, `UPDATE` con `rowCount`, `LIMIT` con `PARAM_INT`, `JOIN`, patrón PRG |
| [`TAREA-04-BASICA-NotasModulos`](TAREA-04-BASICA-NotasModulos/ENUNCIADO.md) | Básico | **MySQLi** orientado a objetos: `prepare`, `bind_param`, `get_result`, `bind_result` + `fetch`, funciones agregadas (`AVG` ignora `NULL`), `GROUP BY` |
| [`TAREA-04-MEDIA-MonederoCantina`](TAREA-04-MEDIA-MonederoCantina/ENUNCIADO.md) | Medio | Transacciones con PDO, `SELECT … FOR UPDATE`, excepciones propias, `rollBack`, varios `catch`, resumen con `GROUP BY` |
| [`TAREA-04-MEDIA-ColeccionComics`](TAREA-04-MEDIA-ColeccionComics/ENUNCIADO.md) | Medio | CRUD completo con PDO, clase y repositorio, `FETCH_CLASS`, paginación con `LIMIT`/`OFFSET`, lista blanca para `ORDER BY`, error 1062 |

## Cómo probarlas

1. Carga el `.sql` de la tarea como administrador: `mysql -u root -p < cantina.sql` (o en phpMyAdmin, pestaña
   **Importar**).
2. Si tu servidor MySQL/MariaDB no usa el puerto 3306 (en algunos XAMPP es el 3307), cámbialo en `config.php`.
3. Copia la carpeta de la solución (o de un paso) a `htdocs`, o ejecuta `php -S localhost:8000` dentro de ella, y abre
   `http://localhost:8000`.

## Cómo comparar dos pasos

Desde la carpeta de la tarea (las comillas son necesarias por los espacios):

    git diff --no-index "SOLUCION PASO A PASO/paso1" "SOLUCION PASO A PASO/paso2"
    git diff --no-index --stat "SOLUCION PASO A PASO/paso2" "SOLUCION PASO A PASO/paso3"

En Visual Studio Code: selecciona las dos carpetas o los dos ficheros, botón derecho y **Comparar seleccionados**.
