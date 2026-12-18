# Ejemplos de código: programación orientada a objetos en PHP

Todos los ejemplos de los apuntes, listos para ejecutar en la terminal y para seguir paso a paso con el depurador.
Funcionan con **PHP 8.2** (el de XAMPP) y posteriores; están probados con PHP 8.2 y PHP 8.5.

```
php ej2_1_crear_clase.php
```

- Los comentarios de la derecha (`// ...`) muestran la salida real de cada línea.
- Cada ejemplo de los apuntes está entre `// #region nombre` y `// #endregion`: en VS Code se pueden plegar y
  desplegar uno a uno.
- Los errores que PHP detecta al **compilar** (redefinir un método `final`, heredar de una clase `final`, no
  implementar un método abstracto…) no se pueden capturar: están como líneas comentadas marcadas con `ERROR`, para
  quitarles el comentario y ver el mensaje.
- Para ver los objetos por dentro (también sus propiedades privadas), despliégalos en el panel VARIABLES del depurador.

| Carpeta | Fichero | Contenido | Apartado |
|---|---|---|---|
| `apuntes_01_orientacion` | `ej1_estilos.php` | Programación estructurada y orientada a objetos con la misma extensión | 1.1 |
| `apuntes_02_clases` | `Producto.php`, `ej2_1_crear_clase.php` | Declarar una clase en su fichero, `new`, `->`, `$this`, `new $clase`, `::class`, composición | 2 |
| | `ej2_2_visibilidad.php` | `public`, `protected`, `private`, getters y setters, `private` heredado | 2.1 |
| | `ej2_3_this_constantes_static.php` | `$this`, constantes de clase, propiedades y métodos estáticos | 2.2 |
| | `ej2_4_constructores.php` | Constructores, `func_get_args`, promoción de propiedades, fábricas, `new self`, destructores | 2.3 |
| | `ej2_5_readonly_tipadas.php` | Encapsulación, `readonly`, clases `readonly`, propiedades sin inicializar, propiedades dinámicas | 2.4 |
| `apuntes_03_objetos` | `ej3_1_funciones_utilidad.php` | `instanceof`, funciones de utilidad, tipos de los parámetros | 3.1 |
| | `ej3_2_memoria.php` | Asignación, referencias, paso a funciones, `clone`, `__clone`, copia profunda | 3.2 |
| | `ej3_3_comparar_tostring.php` | `==` y `===`, `__toString`, operador `?->` | 3.3 |
| `apuntes_04_estado` | `ej4_serializar.php` | `serialize`, `unserialize`, `__serialize`, `__sleep`, `allowed_classes`, `JsonSerializable` | 4 |
| `apuntes_05_herencia` | `ej5_1_herencia.php` | `extends`, redefinir, `parent::`, `get_parent_class`, `is_subclass_of` | 5 |
| | `ej5_2_final_abstract.php` | `final` y `abstract` | 5.1 |
| | `ej5_3_constructores.php` | Constructores y herencia: `parent::__construct` | 5.2 |
| | `ej5_4_polimorfismo.php` | Polimorfismo con una clase abstracta y `#[\Override]` | 5.3 |
| `apuntes_06_interfaces` | `ej6_1_interfaces.php` | Definir, implementar y heredar interfaces | 6 |
| | `ej6_2_interfaz_o_abstracta.php` | ¿Interfaz o clase abstracta? Usuarios y métodos de pago | 6.1 |
| | `ej6_3_predefinidas.php` | `Countable`, `Stringable`, `JsonSerializable` | 6.2 |
| `apuntes_07_traits` | `ej7_traits.php` | Traits, conflictos (`insteadof`, `as`), métodos abstractos y estáticos | 7 |
| `apuntes_08_static` | `ej8_late_static_binding.php` | `self::`, `parent::`, `static::`, `new static`, `get_called_class`, `forward_static_call` | 8 |
| `apuntes_09_magicos` | `ej9_magicos.php` | `__get`, `__set`, `__isset`, `__unset`, `__call`, `__callStatic`, `__invoke`, `__debugInfo` | 9 |
| `apuntes_10_tipos` | `ej10_tipos.php` | Declaraciones de tipos y `strict_types` | 10 |
| `apuntes_11_excepciones` | `ej11_excepciones.php` | `try`/`catch`/`finally`, excepciones propias, `previous`, `Error` | 11 |
| `apuntes_12_enumeraciones` | `ej12_enumeraciones.php` | Enumeraciones puras y con valor | 12 |
| `apuntes_13_namespaces` | `ej13_1_namespaces_autoload.php` (+ `src/`, `composer.json`) | Espacios de nombres y autoload PSR-4 | 13 |
| | `ej13_2_autoload_clasico.php` (+ `classes/`) | `spl_autoload_register` con varias funciones | 13.2 |
| `apuntes_14_spl` | `ej14_1_interfaces_spl.php` | `ArrayAccess`, `Iterator`, `IteratorAggregate` | 14.1 |
| | `ej14_2_iteradores_estructuras.php` | Iteradores de la SPL, `SplStack`, `SplQueue`, `SplObjectStorage` | 14.2 |
| | `ej14_3_ficheros_xml.php` (+ `datos/`) | `SplFileObject` y `SimpleXMLIterator` | 14.2 |
| | `ej14_4_generadores.php` (+ `datos/`) | Generadores: `yield`, claves, `send`, `yield from`, memoria | 14.3 |
| `apuntes_15_reflection` | `ej15_reflection.php` | Reflection API | 15 |
| `apuntes_16_atributos` | `ej16_atributos.php` | Atributos propios (validador, enrutador) y predefinidos | 16 |
| `apuntes_17_resuelto` | `ej17_biblioteca.php` | Ejercicio resuelto: préstamos de la biblioteca | 17 |

El ejemplo de *property hooks* y visibilidad asimétrica del apartado 2.4 necesita PHP 8.4 o superior, así que solo
está en los apuntes.
