<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesLatestResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesLatestResponse extends AbstractStructBase
{
    /**
     * The ExchangeRatesLatestResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRates|null
     */
    protected ?\Clases\Divisas\StructType\ExchangeRates $ExchangeRatesLatestResult = null;
    /**
     * Constructor method for ExchangeRatesLatestResponse
     * @uses ExchangeRatesLatestResponse::setExchangeRatesLatestResult()
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestResult
     */
    public function __construct(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestResult = null)
    {
        $this
            ->setExchangeRatesLatestResult($exchangeRatesLatestResult);
    }
    /**
     * Get ExchangeRatesLatestResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRates|null
     */
    public function getExchangeRatesLatestResult(): ?\Clases\Divisas\StructType\ExchangeRates
    {
        return $this->ExchangeRatesLatestResult ?? null;
    }
    /**
     * Set ExchangeRatesLatestResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestResult
     * @return \Clases\Divisas\StructType\ExchangeRatesLatestResponse
     */
    public function setExchangeRatesLatestResult(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestResult = null): self
    {
        if (is_null($exchangeRatesLatestResult) || (is_array($exchangeRatesLatestResult) && empty($exchangeRatesLatestResult))) {
            unset($this->ExchangeRatesLatestResult);
        } else {
            $this->ExchangeRatesLatestResult = $exchangeRatesLatestResult;
        }
        
        return $this;
    }
}
