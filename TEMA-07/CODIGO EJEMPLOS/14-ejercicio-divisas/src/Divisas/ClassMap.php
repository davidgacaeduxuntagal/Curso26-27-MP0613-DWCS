<?php

declare(strict_types=1);

namespace Clases\Divisas;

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
            'ExchangeRatesDS' => '\\Clases\\Divisas\\StructType\\ExchangeRatesDS',
            'ExchangeRates' => '\\Clases\\Divisas\\StructType\\ExchangeRates',
            'ISOCodes' => '\\Clases\\Divisas\\StructType\\ISOCodes',
            'ExchangeRatesByRange' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByRange',
            'ISOCodesDetailed' => '\\Clases\\Divisas\\StructType\\ISOCodesDetailed',
            'ISOCodesDetailedResponse' => '\\Clases\\Divisas\\StructType\\ISOCodesDetailedResponse',
            'ISOCodesDetailedResult' => '\\Clases\\Divisas\\StructType\\ISOCodesDetailedResult',
            'ISOCodesResponse' => '\\Clases\\Divisas\\StructType\\ISOCodesResponse',
            'ArrayOfString' => '\\Clases\\Divisas\\ArrayType\\ArrayOfString',
            'ExchangeRatesLatestByISO' => '\\Clases\\Divisas\\StructType\\ExchangeRatesLatestByISO',
            'ExchangeRatesLatestByISOResponse' => '\\Clases\\Divisas\\StructType\\ExchangeRatesLatestByISOResponse',
            'ArrayOfExchangeRate' => '\\Clases\\Divisas\\ArrayType\\ArrayOfExchangeRate',
            'ExchangeRate' => '\\Clases\\Divisas\\StructType\\ExchangeRate',
            'ExchangeRatesByDateByISO' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateByISO',
            'ExchangeRatesByDateByISOResponse' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateByISOResponse',
            'ExchangeRatesByDate' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDate',
            'ExchangeRatesByDateResponse' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateResponse',
            'ExchangeRatesLatest' => '\\Clases\\Divisas\\StructType\\ExchangeRatesLatest',
            'ExchangeRatesLatestResponse' => '\\Clases\\Divisas\\StructType\\ExchangeRatesLatestResponse',
            'ExchangeRatesByDateRangeByISO' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateRangeByISO',
            'ExchangeRatesByDateRangeByISOResponse' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateRangeByISOResponse',
            'ExchangeRatesByDateRangeByISOResult' => '\\Clases\\Divisas\\StructType\\ExchangeRatesByDateRangeByISOResult',
        ];
    }
}
