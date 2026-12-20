<?php
/*
 * ej14_3_ficheros_xml.php — SplFileObject y SimpleXMLIterator
 * ENLACE: https://www.php.net/manual/es/class.splfileobject.php
 * ENLACE: https://www.php.net/manual/es/class.simplexmliterator.php
 */
// #region file
$lineas = file(__DIR__ . '/datos/archivo.txt', FILE_IGNORE_NEW_LINES);   // con funciones: todo en un array
foreach ($lineas as $num => $lin) {
    echo "Línea $num -> $lin\n";
}
try {
    $fichero = new SplFileObject(__DIR__ . '/datos/archivo.txt');   // el fichero como objeto
    $fichero->setFlags(SplFileObject::DROP_NEW_LINE | SplFileObject::SKIP_EMPTY | SplFileObject::READ_AHEAD);
    foreach ($fichero as $num => $linea) {                           // se recorre como un iterador
        echo "$num: $linea\n";
    }
    echo $fichero->getFilename(), " ", $fichero->getSize(), " bytes\n";   // archivo.txt 57 bytes
} catch (RuntimeException $e) {           // si no se puede abrir, lanza una excepción
    echo $e->getMessage(), "\n";
}
// #endregion

// #region xml
$xmlString = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<document>
    <animal>
        <categoria id="2">
            <tipo>Koala</tipo>
            <nombre>Bruce</nombre>
        </categoria>
    </animal>
    <animal>
        <categoria id="4">
            <tipo>Gato</tipo>
            <nombre>Whiskas</nombre>
        </categoria>
    </animal>
</document>
XML;
// SimpleXMLIterator es recursivo: para recorrer todos los niveles se envuelve en RecursiveIteratorIterator
$iterador = simplexml_load_string($xmlString, 'SimpleXMLIterator');
foreach (new RecursiveIteratorIterator($iterador, RecursiveIteratorIterator::SELF_FIRST) as $nombre => $dato) {
    echo "$nombre -- ", trim((string) $dato), "\n";
}
// animal -- / categoria -- / tipo -- Koala / nombre -- Bruce / animal -- / categoria -- / tipo -- Gato / nombre -- Whiskas

// Con más control: dos foreach anidados
$sxi = new SimpleXMLIterator($xmlString);
foreach ($sxi as $animal) {
    foreach ($animal as $categoria) {
        echo $categoria->nombre, " (id ", $categoria['id'], ")\n";   // Bruce (id 2) / Whiskas (id 4)
    }
}
// Lo más directo: XPath, la "ruta" hasta los nodos que interesan
foreach ($sxi->xpath('animal/categoria/nombre') as $nombre) {
    echo $nombre, " ";                    // Bruce Whiskas
}
echo "\n";
// #endregion
