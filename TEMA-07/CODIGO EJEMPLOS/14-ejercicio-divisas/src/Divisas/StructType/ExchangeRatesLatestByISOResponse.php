<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesLatestByISOResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesLatestByISOResponse extends AbstractStructBase
{
    /**
     * The ExchangeRatesLatestByISOResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRates|null
     */
    protected ?\Clases\Divisas\StructType\ExchangeRates $ExchangeRatesLatestByISOResult = null;
    /**
     * Constructor method for ExchangeRatesLatestByISOResponse
     * @uses ExchangeRatesLatestByISOResponse::setExchangeRatesLatestByISOResult()
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestByISOResult
     */
    public function __construct(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestByISOResult = null)
    {
        $this
            ->setExchangeRatesLatestByISOResult($exchangeRatesLatestByISOResult);
    }
    /**
     * Get ExchangeRatesLatestByISOResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRates|null
     */
    public function getExchangeRatesLatestByISOResult(): ?\Clases\Divisas\StructType\ExchangeRates
    {
        return $this->ExchangeRatesLatestByISOResult ?? null;
    }
    /**
     * Set ExchangeRatesLatestByISOResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestByISOResult
     * @return \Clases\Divisas\StructType\ExchangeRatesLatestByISOResponse
     */
    public function setExchangeRatesLatestByISOResult(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesLatestByISOResult = null): self
    {
        if (is_null($exchangeRatesLatestByISOResult) || (is_array($exchangeRatesLatestByISOResult) && empty($exchangeRatesLatestByISOResult))) {
            unset($this->ExchangeRatesLatestByISOResult);
        } else {
            $this->ExchangeRatesLatestByISOResult = $exchangeRatesLatestByISOResult;
        }
        
        return $this;
    }
}
