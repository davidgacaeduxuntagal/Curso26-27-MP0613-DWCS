<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateByISOResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateByISOResponse extends AbstractStructBase
{
    /**
     * The ExchangeRatesByDateByISOResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRates|null
     */
    protected ?\Clases\Divisas\StructType\ExchangeRates $ExchangeRatesByDateByISOResult = null;
    /**
     * Constructor method for ExchangeRatesByDateByISOResponse
     * @uses ExchangeRatesByDateByISOResponse::setExchangeRatesByDateByISOResult()
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateByISOResult
     */
    public function __construct(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateByISOResult = null)
    {
        $this
            ->setExchangeRatesByDateByISOResult($exchangeRatesByDateByISOResult);
    }
    /**
     * Get ExchangeRatesByDateByISOResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRates|null
     */
    public function getExchangeRatesByDateByISOResult(): ?\Clases\Divisas\StructType\ExchangeRates
    {
        return $this->ExchangeRatesByDateByISOResult ?? null;
    }
    /**
     * Set ExchangeRatesByDateByISOResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateByISOResult
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateByISOResponse
     */
    public function setExchangeRatesByDateByISOResult(?\Clases\Divisas\StructType\ExchangeRates $exchangeRatesByDateByISOResult = null): self
    {
        if (is_null($exchangeRatesByDateByISOResult) || (is_array($exchangeRatesByDateByISOResult) && empty($exchangeRatesByDateByISOResult))) {
            unset($this->ExchangeRatesByDateByISOResult);
        } else {
            $this->ExchangeRatesByDateByISOResult = $exchangeRatesByDateByISOResult;
        }
        
        return $this;
    }
}
