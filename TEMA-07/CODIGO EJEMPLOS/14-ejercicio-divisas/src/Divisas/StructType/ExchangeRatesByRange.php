<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByRange StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByRange extends AbstractStructBase
{
    /**
     * The Rate
     * Meta information extracted from the WSDL
     * - minOccurs: 0
     * @var float|null
     */
    protected ?float $Rate = null;
    /**
     * The Amount
     * Meta information extracted from the WSDL
     * - minOccurs: 0
     * @var int|null
     */
    protected ?int $Amount = null;
    /**
     * The ISO
     * Meta information extracted from the WSDL
     * - base: xs:string
     * - maxLength: 3
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ISO = null;
    /**
     * The Diff
     * Meta information extracted from the WSDL
     * - ReadOnly: true
     * - minOccurs: 0
     * @var float|null
     */
    protected ?float $Diff = null;
    /**
     * The RateDate
     * Meta information extracted from the WSDL
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $RateDate = null;
    /**
     * Constructor method for ExchangeRatesByRange
     * @uses ExchangeRatesByRange::setRate()
     * @uses ExchangeRatesByRange::setAmount()
     * @uses ExchangeRatesByRange::setISO()
     * @uses ExchangeRatesByRange::setDiff()
     * @uses ExchangeRatesByRange::setRateDate()
     * @param float $rate
     * @param int $amount
     * @param string $iSO
     * @param float $diff
     * @param string $rateDate
     */
    public function __construct(?float $rate = null, ?int $amount = null, ?string $iSO = null, ?float $diff = null, ?string $rateDate = null)
    {
        $this
            ->setRate($rate)
            ->setAmount($amount)
            ->setISO($iSO)
            ->setDiff($diff)
            ->setRateDate($rateDate);
    }
    /**
     * Get Rate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return float|null
     */
    public function getRate(): ?float
    {
        return $this->Rate ?? null;
    }
    /**
     * Set Rate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param float $rate
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange
     */
    public function setRate(?float $rate = null): self
    {
        // validation for constraint: float
        if (!is_null($rate) && !(is_float($rate) || is_numeric($rate))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a float value, %s given', var_export($rate, true), gettype($rate)), __LINE__);
        }
        if (is_null($rate) || (is_array($rate) && empty($rate))) {
            unset($this->Rate);
        } else {
            $this->Rate = $rate;
        }
        
        return $this;
    }
    /**
     * Get Amount value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return int|null
     */
    public function getAmount(): ?int
    {
        return $this->Amount ?? null;
    }
    /**
     * Set Amount value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param int $amount
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange
     */
    public function setAmount(?int $amount = null): self
    {
        // validation for constraint: int
        if (!is_null($amount) && !(is_int($amount) || ctype_digit($amount))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide an integer value, %s given', var_export($amount, true), gettype($amount)), __LINE__);
        }
        if (is_null($amount) || (is_array($amount) && empty($amount))) {
            unset($this->Amount);
        } else {
            $this->Amount = $amount;
        }
        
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
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange
     */
    public function setISO(?string $iSO = null): self
    {
        // validation for constraint: string
        if (!is_null($iSO) && !is_string($iSO)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($iSO, true), gettype($iSO)), __LINE__);
        }
        // validation for constraint: maxLength(3)
        if (!is_null($iSO) && mb_strlen((string) $iSO) > 3) {
            throw new InvalidArgumentException(sprintf('Invalid length of %s, the number of characters/octets contained by the literal must be less than or equal to 3', mb_strlen((string) $iSO)), __LINE__);
        }
        if (is_null($iSO) || (is_array($iSO) && empty($iSO))) {
            unset($this->ISO);
        } else {
            $this->ISO = $iSO;
        }
        
        return $this;
    }
    /**
     * Get Diff value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return float|null
     */
    public function getDiff(): ?float
    {
        return $this->Diff ?? null;
    }
    /**
     * Set Diff value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param float $diff
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange
     */
    public function setDiff(?float $diff = null): self
    {
        // validation for constraint: float
        if (!is_null($diff) && !(is_float($diff) || is_numeric($diff))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a float value, %s given', var_export($diff, true), gettype($diff)), __LINE__);
        }
        if (is_null($diff) || (is_array($diff) && empty($diff))) {
            unset($this->Diff);
        } else {
            $this->Diff = $diff;
        }
        
        return $this;
    }
    /**
     * Get RateDate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getRateDate(): ?string
    {
        return $this->RateDate ?? null;
    }
    /**
     * Set RateDate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $rateDate
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange
     */
    public function setRateDate(?string $rateDate = null): self
    {
        // validation for constraint: string
        if (!is_null($rateDate) && !is_string($rateDate)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($rateDate, true), gettype($rateDate)), __LINE__);
        }
        if (is_null($rateDate) || (is_array($rateDate) && empty($rateDate))) {
            unset($this->RateDate);
        } else {
            $this->RateDate = $rateDate;
        }
        
        return $this;
    }
}
