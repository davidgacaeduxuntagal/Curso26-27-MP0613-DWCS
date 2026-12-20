<?php
/*
 * Baio\BaseDatos
 *  La base de datos de la carta del Bar Baio en SQLite (viene con PHP: no hace falta MariaDB). Los
 *  ejemplos la crean EN MEMORIA, así cada ejecución empieza con los mismos datos; las aplicaciones web la
 *  guardan en un fichero (datos/baio.sqlite de su carpeta) para que los cambios duren entre peticiones.
 *  Tablas: categorias, platos, opiniones y usuarios (para la autenticación de la API).
 */
declare(strict_types=1);

namespace Baio;

use PDO;

final class BaseDatos
{
    /** Alérgenos de declaración obligatoria en la UE (Reglamento 1169/2011), sin tildes para usarlos en URLs. */
    public const ALERGENOS = [
        'gluten', 'crustaceos', 'huevo', 'pescado', 'cacahuetes', 'soja', 'leche',
        'frutos_cascara', 'apio', 'mostaza', 'sesamo', 'sulfitos', 'altramuces', 'moluscos',
    ];

    /**
     * Abre (y si está vacía, crea y rellena) la base de datos. ':memory:' = en memoria.
     */
    public static function abrir(string $fichero = ':memory:'): PDO
    {
        $pdo = new PDO('sqlite:' . $fichero, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $existe = $pdo->query("SELECT count(*) FROM sqlite_master WHERE name = 'platos'")->fetchColumn();
        if (!$existe) {
            self::crear($pdo);
        }
        return $pdo;
    }

    private static function crear(PDO $pdo): void
    {
        $pdo->exec(<<<SQL
            CREATE TABLE categorias (
                id     INTEGER PRIMARY KEY,
                nombre TEXT NOT NULL UNIQUE
            );
            CREATE TABLE platos (
                id           INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre       TEXT NOT NULL UNIQUE,
                categoria_id INTEGER NOT NULL REFERENCES categorias(id),
                precio       REAL NOT NULL CHECK (precio > 0),
                vegetariano  INTEGER NOT NULL DEFAULT 0,
                alergenos    TEXT NOT NULL DEFAULT '',
                version      INTEGER NOT NULL DEFAULT 1,
                actualizado  TEXT NOT NULL
            );
            CREATE TABLE opiniones (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                plato_id   INTEGER NOT NULL REFERENCES platos(id) ON DELETE CASCADE,
                autor      TEXT NOT NULL,
                puntuacion INTEGER NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
                texto      TEXT NOT NULL,
                fecha      TEXT NOT NULL
            );
            CREATE TABLE usuarios (
                usuario TEXT PRIMARY KEY,
                clave   TEXT NOT NULL,
                rol     TEXT NOT NULL
            );
            SQL);

        $categorias = [1 => 'raciones', 2 => 'carnes', 3 => 'pescados', 4 => 'postres'];
        $insertar = $pdo->prepare('INSERT INTO categorias (id, nombre) VALUES (?, ?)');
        foreach ($categorias as $id => $nombre) {
            $insertar->execute([$id, $nombre]);
        }

        // nombre, categoría, precio, vegetariano, alérgenos
        $platos = [
            ['Pulpo á feira', 1, 14.5, 0, 'moluscos'],
            ['Pementos de Padrón', 1, 6.0, 1, ''],
            ['Croquetas de lacón', 1, 8.5, 0, 'gluten,leche,huevo'],
            ['Tortilla de Betanzos', 1, 9.0, 1, 'huevo'],
            ['Zamburiñas á prancha', 3, 13.0, 0, 'moluscos'],
            ['Raxo con patacas', 2, 11.0, 0, ''],
            ['Churrasco', 2, 12.5, 0, ''],
            ['Lacón con grelos', 2, 13.5, 0, ''],
            ['Merluza á galega', 3, 16.0, 0, 'pescado'],
            ['Empanada de bonito', 1, 7.5, 0, 'gluten,pescado,huevo'],
            ['Tarta de Santiago', 4, 5.5, 1, 'frutos_cascara,huevo'],
            ['Filloas', 4, 4.5, 1, 'gluten,leche,huevo'],
            ['Queixo con marmelo', 4, 5.0, 1, 'leche'],
        ];
        $insertar = $pdo->prepare('INSERT INTO platos (nombre, categoria_id, precio, vegetariano, alergenos, actualizado)
                                   VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($platos as $plato) {
            $insertar->execute([...$plato, '2026-10-01T12:00:00+02:00']);
        }

        $opiniones = [
            [1, 'Uxía', 5, 'O mellor polbo de Vigo', '2026-10-02'],
            [1, 'Brais', 4, 'Muy rico, algo caro', '2026-10-05'],
            [2, 'Ana', 5, 'Uns pican e outros non', '2026-10-03'],
            [7, 'Esteban', 3, 'Le faltaba un punto', '2026-10-04'],
            [11, 'Uxía', 5, 'Como la de mi abuela', '2026-10-06'],
        ];
        $insertar = $pdo->prepare('INSERT INTO opiniones (plato_id, autor, puntuacion, texto, fecha) VALUES (?, ?, ?, ?, ?)');
        foreach ($opiniones as $opinion) {
            $insertar->execute($opinion);
        }

        // Contraseñas de prueba (en un proyecto real, nunca en el código): maria/baio-admin, carlos/baio-sala
        $insertar = $pdo->prepare('INSERT INTO usuarios (usuario, clave, rol) VALUES (?, ?, ?)');
        $insertar->execute(['maria', password_hash('baio-admin', PASSWORD_DEFAULT), 'admin']);
        $insertar->execute(['carlos', password_hash('baio-sala', PASSWORD_DEFAULT), 'sala']);
    }
}
