<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDate StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDate extends AbstractStructBase
{
    /**
     * The date
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * @var string
     */
    protected string $date;
    /**
     * Constructor method for ExchangeRatesByDate
     * @uses ExchangeRatesByDate::setDate()
     * @param string $date
     */
    public function __construct(string $date)
    {
        $this
            ->setDate($date);
    }
    /**
     * Get date value
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * Set date value
     * @param string $date
     * @return \Clases\Divisas\StructType\ExchangeRatesByDate
     */
    public function setDate(string $date): self
    {
        // validation for constraint: string
        if (!is_null($date) && !is_string($date)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($date, true), gettype($date)), __LINE__);
        }
        $this->date = $date;
        
        return $this;
    }
}
