<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateByISO StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateByISO extends AbstractStructBase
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
     * The ISO
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ISO = null;
    /**
     * Constructor method for ExchangeRatesByDateByISO
     * @uses ExchangeRatesByDateByISO::setDate()
     * @uses ExchangeRatesByDateByISO::setISO()
     * @param string $date
     * @param string $iSO
     */
    public function __construct(string $date, ?string $iSO = null)
    {
        $this
            ->setDate($date)
            ->setISO($iSO);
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
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateByISO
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
    /**
     * Get ISO value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getISO(): ?string
    {
        return $this->ISO ?? null;
    }
    /**
     * Set ISO value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $iSO
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateByISO
     */
    public function setISO(?string $iSO = null): self
    {
        // validation for constraint: string
        if (!is_null($iSO) && !is_string($iSO)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($iSO, true), gettype($iSO)), __LINE__);
        }
        if (is_null($iSO) || (is_array($iSO) && empty($iSO))) {
            unset($this->ISO);
        } else {
            $this->ISO = $iSO;
        }
        
        return $this;
    }
}
