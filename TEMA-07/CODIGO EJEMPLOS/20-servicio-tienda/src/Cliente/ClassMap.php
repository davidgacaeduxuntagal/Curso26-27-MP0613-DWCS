<?php

declare(strict_types=1);

namespace Clases\Cliente;

/**
 * Class which returns the class map definition
 */
class ClassMap
{
    /**
     * Returns the mapping between the WSDL Structs and generated Structs' classes
     * This array is sent to the \SoapClient when calling the WS
     * @return string[]
     */
    final public static function get(): array
    {
        return [
            'Clases.Producto' => '\\Clases\\Cliente\\StructType\\Clases_Producto',
        ];
    }
}
