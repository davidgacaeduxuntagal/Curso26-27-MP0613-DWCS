<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateResponse extends AbstractStructBase
{
    /**
     * The ExchangeRatesByDateResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRates|null
     */
    protected ?\Clases\Divisas\StructType\ExchangeRates $ExchangeRatesByDateResult = null;
    /**
     * Constructor method for ExchangeRatesByDateResponse
     * @uses ExchangeRatesByDateResponse::setExchangeRatesByDateResult()
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateResult
     */
    public function __construct(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateResult = null)
    {
        $this
            ->setExchangeRatesByDateResult($exchangeRatesByDateResult);
    }
    /**
     * Get ExchangeRatesByDateResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRates|null
     */
    public function getExchangeRatesByDateResult(): ?\Clases\Divisas\StructType\ExchangeRates
    {
        return $this->ExchangeRatesByDateResult ?? null;
    }
    /**
     * Set ExchangeRatesByDateResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateResult
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateResponse
     */
    public function setExchangeRatesByDateResult(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateResult = null): self
    {
        if (is_null($exchangeRatesByDateResult) || (is_array($exchangeRatesByDateResult) && empty($exchangeRatesByDateResult))) {
            unset($this->ExchangeRatesByDateResult);
        } else {
            $this->ExchangeRatesByDateResult = $exchangeRatesByDateResult;
        }
        
        return $this;
    }
}
