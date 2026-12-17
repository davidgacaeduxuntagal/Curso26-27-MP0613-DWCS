<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRate StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRate extends AbstractStructBase
{
    /**
     * The ISO
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ISO = null;
    /**
     * The Amount
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $Amount = null;
    /**
     * The Rate
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $Rate = null;
    /**
     * The Difference
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $Difference = null;
    /**
     * Constructor method for ExchangeRate
     * @uses ExchangeRate::setISO()
     * @uses ExchangeRate::setAmount()
     * @uses ExchangeRate::setRate()
     * @uses ExchangeRate::setDifference()
     * @param string $iSO
     * @param string $amount
     * @param string $rate
     * @param string $difference
     */
    public function __construct(?string $iSO = null, ?string $amount = null, ?string $rate = null, ?string $difference = null)
    {
        $this
            ->setISO($iSO)
            ->setAmount($amount)
            ->setRate($rate)
            ->setDifference($difference);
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
     * @return \Clases\Divisas\StructType\ExchangeRate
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
    /**
     * Get Amount value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->Amount ?? null;
    }
    /**
     * Set Amount value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $amount
     * @return \Clases\Divisas\StructType\ExchangeRate
     */
    public function setAmount(?string $amount = null): self
    {
        // validation for constraint: string
        if (!is_null($amount) && !is_string($amount)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($amount, true), gettype($amount)), __LINE__);
        }
        if (is_null($amount) || (is_array($amount) && empty($amount))) {
            unset($this->Amount);
        } else {
            $this->Amount = $amount;
        }
        
        return $this;
    }
    /**
     * Get Rate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getRate(): ?string
    {
        return $this->Rate ?? null;
    }
    /**
     * Set Rate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $rate
     * @return \Clases\Divisas\StructType\ExchangeRate
     */
    public function setRate(?string $rate = null): self
    {
        // validation for constraint: string
        if (!is_null($rate) && !is_string($rate)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($rate, true), gettype($rate)), __LINE__);
        }
        if (is_null($rate) || (is_array($rate) && empty($rate))) {
            unset($this->Rate);
        } else {
            $this->Rate = $rate;
        }
        
        return $this;
    }
    /**
     * Get Difference value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDifference(): ?string
    {
        return $this->Difference ?? null;
    }
    /**
     * Set Difference value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $difference
     * @return \Clases\Divisas\StructType\ExchangeRate
     */
    public function setDifference(?string $difference = null): self
    {
        // validation for constraint: string
        if (!is_null($difference) && !is_string($difference)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($difference, true), gettype($difference)), __LINE__);
        }
        if (is_null($difference) || (is_array($difference) && empty($difference))) {
            unset($this->Difference);
        } else {
            $this->Difference = $difference;
        }
        
        return $this;
    }
}
