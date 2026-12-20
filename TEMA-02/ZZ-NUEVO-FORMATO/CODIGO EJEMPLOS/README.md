# Ejemplos de código: características del lenguaje PHP

Todos los ejemplos de los apuntes, listos para ejecutar y para seguir paso a paso con el depurador. Funcionan con
**PHP 8.2** (el de XAMPP) y posteriores; están probados con PHP 8.2 y PHP 8.5.

## Cómo ejecutarlos

- **En la terminal** (los que no tienen formulario): desde la carpeta del ejemplo, `php ej1_2_cadenas.php`. Los
  comentarios `// ...` al final de cada línea indican la salida esperada.
- **En el navegador** (formularios, subida de ficheros, páginas con `$_SERVER`): copia la carpeta `CODIGO EJEMPLOS`
  dentro de `htdocs` (XAMPP) o de tu `public_html`, o arranca el servidor integrado de PHP desde esta carpeta:

  ```
  php -S localhost:8000
  ```

  y abre, por ejemplo, `http://localhost:8000/apuntes_05_formularios/ej5_formulario.html`.

Extensiones necesarias (todas vienen activadas en XAMPP): `mbstring` (funciones `mb_`), `intl` (`IntlDateFormatter`,
fechas en castellano) y `fileinfo` (tipo real de los ficheros subidos). En Linux:
`sudo apt install php-mbstring php-intl`.

## Carpetas y ficheros

Una carpeta por apartado de los apuntes:

| Carpeta | Fichero | Contenido | Apartado |
|---|---|---|---|
| `apuntes_01_elementos` | `ej1_bloques.php` | Varios bloques de código PHP en una página | 1 |
| | `uno.php` | Fichero solo con PHP, sin etiqueta de cierre | 1 |
| | `ej1_1_print.php` | `print`, `echo` y la etiqueta corta de salida | 1.1 |
| | `ej1_1_printf.php` | `printf`, `sprintf` y `number_format` con todos los especificadores | 1.1 |
| | `ej1_1_escapar.php` | `htmlspecialchars` frente a un ataque XSS | 1.1 |
| | `ej1_2_cadenas.php` | Comillas, secuencias de escape, heredoc y nowdoc | 1.2 |
| | `ej1_2_funciones_cadenas.php` | Funciones de cadenas (`strlen`/`mb_strlen`, `strpos`, `str_contains`, `explode`...) | 1.2.1 |
| | `ej1_3_tipos.php` | `gettype`, `get_debug_type`, `settype`, `var_dump`, `is_*` | 1.3 |
| | `ej1_3_isset_empty.php` | Tabla de `isset`, `empty` e `is_null` | 1.3 |
| | `ej1_3_constantes.php` | `define`, `const`, constantes predefinidas y mágicas | 1.3.1 |
| | `ej1_3_1_date.php` | `date`, `mktime`, `strtotime`, `checkdate`, `getdate` | 1.3.2 |
| | `ej1_3_2_datetime.php` | `DateTime`, `DateTimeImmutable`, `DateInterval`, `DatePeriod`, `DateTimeZone` | 1.3.3 |
| | `ej1_3_2_fecha_castellano.php` | Ejercicio resuelto: fecha y hora en castellano (con `IntlDateFormatter` y sin extensiones) | 1.3.3 |
| | `ej1_4_superglobales.php` | Claves de `$_SERVER` y `$_GET` (navegador) | 1.4 |
| | `ej1_5_conversion.php` | Conversión automática y explícita de tipos, cadenas numéricas | 1.5 |
| | `ej1_5_comparaciones.php` | `==`, `===`, `<=>`, `??`, `??=`, ternarios, operadores lógicos | 1.5 |
| `apuntes_02_control` | `ej2_goto.php` | `goto` (no recomendable) | 2 |
| | `ej2_1_condicionales.php` | `if`, `switch`, `match`, ternario | 2.1 |
| | `ej2_1_taller.php` | Ejercicio resuelto del taller (if, switch y match) | 2.1 |
| | `ej2_2_bucles.php` | `while`, `do-while`, `for`, `break`, `continue` | 2.2 |
| | `ej2_2_sintaxis_alternativa.php` | Sintaxis alternativa (`foreach: ... endforeach;`) | 2.2 |
| `apuntes_03_funciones` | `definiciones.php`, `programa.php` | Ejercicio resuelto de `include` | 3.1 |
| | `ej3_1_include_require.php`, `config.php`, `funciones.inc.php` | Diferencias entre `include`, `require` y `*_once`; fichero que devuelve un valor | 3.1 |
| | `ej3_2_condicional.php`, `ej3_2_no_condicional.php` | Funciones definidas condicionalmente o no | 3.2 |
| | `ej3_2_ambito.php` | Variables locales, `global` y `static` | 3.2 |
| | `ej3_3_argumentos.php` | Valores por defecto, paso por referencia, `return` | 3.3 |
| | `ej3_3_tipos.php` | Tipos, `strict_types`, argumentos con nombre, variádicas | 3.3.1 |
| | `ej3_3_primos.php` | Ejercicio resuelto: números primos (usa `funciones.inc.php`) | 3.3.1 |
| | `ej3_4_anonimas.php` | Funciones anónimas, flecha y callables | 3.4 |
| | `ej3_4_recursividad.php` | Factorial iterativo y recursivo, torres de Hanói | 3.4 |
| `apuntes_04_arrays` | `ej4_arrays.php` | Crear arrays numéricos, asociativos y multidimensionales; desestructuración | 4 |
| | `ej4_1_foreach.php` | `foreach` con valores, claves, referencias y desestructuración | 4.1 |
| | `ej4_1_server.php` | Ejercicio resuelto: `$_SERVER` en una tabla con `foreach` (navegador) | 4.1 |
| | `ej4_2_puntero.php` | Puntero interno: `reset`, `next`, `current`, `key`... | 4.2 |
| | `ej4_2_server.php` | Ejercicio resuelto: `$_SERVER` en una tabla con el puntero interno (navegador) | 4.2 |
| | `ej4_3_funciones.php` | Añadir, quitar, contar y buscar | 4.3 |
| | `ej4_4_ordenar.php` | Ordenar, combinar, extraer y transformar | 4.3.1 |
| `apuntes_05_formularios` | `ej5_formulario.html` → `ej5_1_procesa_post.php` / `ej5_1_procesa_get.php` | Formulario con casillas y su procesamiento por POST o GET | 5 y 5.1 |
| | `ej5_1_login.php` | Formulario que se procesa a sí mismo | 5.1 |
| | `ej5_2_matricula.html` → `ej5_2_procesa.php` | Ejercicio resuelto: validación en el servidor con `filter_var` | 5.2 |
| | `ej5_2_registro.php` | Ejercicio resuelto: errores junto a cada campo y valores recordados | 5.2 |
| | `ej5_2_fecha.php` | Ejercicio resuelto: fecha introducida en castellano (`checkdate`, `IntlDateFormatter`) | 5.2 |
| | `ej5_3_subir.php` (+ carpeta `documentos/`) | Ejercicio resuelto: subir un PDF comprobando errores, tamaño y tipo real | 5.3 |
| `apuntes_06_ficheros` | `ej6_1_abrir_leer_escribir.php` | `fopen`, modos, `fgets`, `fwrite`, `fclose`, puntero del fichero | 6.1 |
| | `ej6_2_leer_completo.php` | `file_get_contents`, `file`, `fread`, `readfile`, `parse_ini_file` | 6.2 |
| | `ej6_3_escribir_completo.php` | `file_put_contents` (`FILE_APPEND`, `LOCK_EX`) y `flock` | 6.2 |
| | `ej6_6_visitas.php` | Ejercicio resuelto: contador de visitas con bloqueo (navegador) | 6.2 |
| | `ej6_4_csv.php` | `fgetcsv`, `fputcsv` y `str_getcsv` | 6.3 |
| | `ej6_7_libro_visitas.php` | Ejercicio resuelto: libro de visitas en CSV con POST-redirección-GET (navegador) | 6.3 |
| | `ej6_5_directorios.php` | Información de ficheros, rutas y carpetas | 6.4 |
| `apuntes_07_json` | `ej7_1_codificar.php` | `json_encode` y sus opciones | 7.1 |
| | `ej7_2_decodificar.php` | `json_decode`, errores, `json_validate` | 7.2 |
| | `ej7_3_fichero_json.php` | Guardar y leer datos en un fichero JSON | 7.3 |
| | `ej7_4_api.php` | Una página que devuelve JSON (navegador: `ej7_4_api.php?ciclo=DAW`) | 7.3 |

Los ejemplos de ficheros escriben en las carpetas `datos/`: el servidor web necesita permiso de escritura en ellas
(en Linux, por ejemplo, `sudo chown www-data datos`). `ej6_6_visitas.php` crea `datos/contador.txt`,
`ej6_7_libro_visitas.php` crea `datos/libro.csv` y `ej7_3_fichero_json.php` crea `datos/tienda.json`; bórralos para
empezar de cero.
