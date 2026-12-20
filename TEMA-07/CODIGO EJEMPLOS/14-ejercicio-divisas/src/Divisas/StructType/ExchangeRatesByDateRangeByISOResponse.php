<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateRangeByISOResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateRangeByISOResponse extends AbstractStructBase
{
    /**
     * The ExchangeRatesByDateRangeByISOResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult|null
     */
    protected ?\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult $ExchangeRatesByDateRangeByISOResult = null;
    /**
     * Constructor method for ExchangeRatesByDateRangeByISOResponse
     * @uses ExchangeRatesByDateRangeByISOResponse::setExchangeRatesByDateRangeByISOResult()
     * @param \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult $exchangeRatesByDateRangeByISOResult
     */
    public function __construct(?\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult $exchangeRatesByDateRangeByISOResult = null)
    {
        $this
            ->setExchangeRatesByDateRangeByISOResult($exchangeRatesByDateRangeByISOResult);
    }
    /**
     * Get ExchangeRatesByDateRangeByISOResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult|null
     */
    public function getExchangeRatesByDateRangeByISOResult(): ?\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult
    {
        return $this->ExchangeRatesByDateRangeByISOResult ?? null;
    }
    /**
     * Set ExchangeRatesByDateRangeByISOResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult $exchangeRatesByDateRangeByISOResult
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResponse
     */
    public function setExchangeRatesByDateRangeByISOResult(?\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult $exchangeRatesByDateRangeByISOResult = null): self
    {
        if (is_null($exchangeRatesByDateRangeByISOResult) || (is_array($exchangeRatesByDateRangeByISOResult) && empty($exchangeRatesByDateRangeByISOResult))) {
            unset($this->ExchangeRatesByDateRangeByISOResult);
        } else {
            $this->ExchangeRatesByDateRangeByISOResult = $exchangeRatesByDateRangeByISOResult;
        }
        
        return $this;
    }
}
