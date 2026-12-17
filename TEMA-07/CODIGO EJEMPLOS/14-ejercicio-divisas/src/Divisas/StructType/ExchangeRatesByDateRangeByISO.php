<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateRangeByISO StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateRangeByISO extends AbstractStructBase
{
    /**
     * The DateFrom
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * @var string
     */
    protected string $DateFrom;
    /**
     * The DateTo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * @var string
     */
    protected string $DateTo;
    /**
     * The ISOCodes
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ISOCodes = null;
    /**
     * Constructor method for ExchangeRatesByDateRangeByISO
     * @uses ExchangeRatesByDateRangeByISO::setDateFrom()
     * @uses ExchangeRatesByDateRangeByISO::setDateTo()
     * @uses ExchangeRatesByDateRangeByISO::setISOCodes()
     * @param string $dateFrom
     * @param string $dateTo
     * @param string $iSOCodes
     */
    public function __construct(string $dateFrom, string $dateTo, ?string $iSOCodes = null)
    {
        $this
            ->setDateFrom($dateFrom)
            ->setDateTo($dateTo)
            ->setISOCodes($iSOCodes);
    }
    /**
     * Get DateFrom value
     * @return string
     */
    public function getDateFrom(): string
    {
        return $this->DateFrom;
    }
    /**
     * Set DateFrom value
     * @param string $dateFrom
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISO
     */
    public function setDateFrom(string $dateFrom): self
    {
        // validation for constraint: string
        if (!is_null($dateFrom) && !is_string($dateFrom)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($dateFrom, true), gettype($dateFrom)), __LINE__);
        }
        $this->DateFrom = $dateFrom;
        
        return $this;
    }
    /**
     * Get DateTo value
     * @return string
     */
    public function getDateTo(): string
    {
        return $this->DateTo;
    }
    /**
     * Set DateTo value
     * @param string $dateTo
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISO
     */
    public function setDateTo(string $dateTo): self
    {
        // validation for constraint: string
        if (!is_null($dateTo) && !is_string($dateTo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($dateTo, true), gettype($dateTo)), __LINE__);
        }
        $this->DateTo = $dateTo;
        
        return $this;
    }
    /**
     * Get ISOCodes value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getISOCodes(): ?string
    {
        return $this->ISOCodes ?? null;
    }
    /**
     * Set ISOCodes value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $iSOCodes
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISO
     */
    public function setISOCodes(?string $iSOCodes = null): self
    {
        // validation for constraint: string
        if (!is_null($iSOCodes) && !is_string($iSOCodes)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($iSOCodes, true), gettype($iSOCodes)), __LINE__);
        }
        if (is_null($iSOCodes) || (is_array($iSOCodes) && empty($iSOCodes))) {
            unset($this->ISOCodes);
        } else {
            $this->ISOCodes = $iSOCodes;
        }
        
        return $this;
    }
}
