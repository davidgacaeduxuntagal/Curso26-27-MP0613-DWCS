<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRates StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRates extends AbstractStructBase
{
    /**
     * The CurrentDate
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * @var string
     */
    protected string $CurrentDate;
    /**
     * The NextAvailableDate
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * - nillable: true
     * @var string|null
     */
    protected ?string $NextAvailableDate = null;
    /**
     * The PreviousAvailableDate
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 1
     * - nillable: true
     * @var string|null
     */
    protected ?string $PreviousAvailableDate = null;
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
     * The Rates
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\ArrayType\ArrayOfExchangeRate|null
     */
    protected ?\Clases\Divisas\ArrayType\ArrayOfExchangeRate $Rates = null;
    /**
     * Constructor method for ExchangeRates
     * @uses ExchangeRates::setCurrentDate()
     * @uses ExchangeRates::setNextAvailableDate()
     * @uses ExchangeRates::setPreviousAvailableDate()
     * @uses ExchangeRates::setRate()
     * @uses ExchangeRates::setAmount()
     * @uses ExchangeRates::setISO()
     * @uses ExchangeRates::setDiff()
     * @uses ExchangeRates::setRates()
     * @param string $currentDate
     * @param string $nextAvailableDate
     * @param string $previousAvailableDate
     * @param float $rate
     * @param int $amount
     * @param string $iSO
     * @param float $diff
     * @param \Clases\Divisas\ArrayType\ArrayOfExchangeRate $rates
     */
    public function __construct(string $currentDate, ?string $nextAvailableDate = null, ?string $previousAvailableDate = null, ?float $rate = null, ?int $amount = null, ?string $iSO = null, ?float $diff = null, ?\Clases\Divisas\ArrayType\ArrayOfExchangeRate $rates = null)
    {
        $this
            ->setCurrentDate($currentDate)
            ->setNextAvailableDate($nextAvailableDate)
            ->setPreviousAvailableDate($previousAvailableDate)
            ->setRate($rate)
            ->setAmount($amount)
            ->setISO($iSO)
            ->setDiff($diff)
            ->setRates($rates);
    }
    /**
     * Get CurrentDate value
     * @return string
     */
    public function getCurrentDate(): string
    {
        return $this->CurrentDate;
    }
    /**
     * Set CurrentDate value
     * @param string $currentDate
     * @return \Clases\Divisas\StructType\ExchangeRates
     */
    public function setCurrentDate(string $currentDate): self
    {
        // validation for constraint: string
        if (!is_null($currentDate) && !is_string($currentDate)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($currentDate, true), gettype($currentDate)), __LINE__);
        }
        $this->CurrentDate = $currentDate;
        
        return $this;
    }
    /**
     * Get NextAvailableDate value
     * @return string|null
     */
    public function getNextAvailableDate(): ?string
    {
        return $this->NextAvailableDate;
    }
    /**
     * Set NextAvailableDate value
     * @param string $nextAvailableDate
     * @return \Clases\Divisas\StructType\ExchangeRates
     */
    public function setNextAvailableDate(?string $nextAvailableDate = null): self
    {
        // validation for constraint: string
        if (!is_null($nextAvailableDate) && !is_string($nextAvailableDate)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nextAvailableDate, true), gettype($nextAvailableDate)), __LINE__);
        }
        $this->NextAvailableDate = $nextAvailableDate;
        
        return $this;
    }
    /**
     * Get PreviousAvailableDate value
     * @return string|null
     */
    public function getPreviousAvailableDate(): ?string
    {
        return $this->PreviousAvailableDate;
    }
    /**
     * Set PreviousAvailableDate value
     * @param string $previousAvailableDate
     * @return \Clases\Divisas\StructType\ExchangeRates
     */
    public function setPreviousAvailableDate(?string $previousAvailableDate = null): self
    {
        // validation for constraint: string
        if (!is_null($previousAvailableDate) && !is_string($previousAvailableDate)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($previousAvailableDate, true), gettype($previousAvailableDate)), __LINE__);
        }
        $this->PreviousAvailableDate = $previousAvailableDate;
        
        return $this;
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
     * @return \Clases\Divisas\StructType\ExchangeRates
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
     * @return \Clases\Divisas\StructType\ExchangeRates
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
     * @return \Clases\Divisas\StructType\ExchangeRates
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
     * @return \Clases\Divisas\StructType\ExchangeRates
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
     * Get Rates value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\ArrayType\ArrayOfExchangeRate|null
     */
    public function getRates(): ?\Clases\Divisas\ArrayType\ArrayOfExchangeRate
    {
        return $this->Rates ?? null;
    }
    /**
     * Set Rates value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\ArrayType\ArrayOfExchangeRate $rates
     * @return \Clases\Divisas\StructType\ExchangeRates
     */
    public function setRates(?\Clases\Divisas\ArrayType\ArrayOfExchangeRate $rates = null): self
    {
        if (is_null($rates) || (is_array($rates) && empty($rates))) {
            unset($this->Rates);
        } else {
            $this->Rates = $rates;
        }
        
        return $this;
    }
}
