<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ISOCodes StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ISOCodes extends AbstractStructBase
{
    /**
     * The ISO
     * Meta information extracted from the WSDL
     * - base: xs:string
     * - maxLength: 3
     * @var string
     */
    protected string $ISO;
    /**
     * The DescriptionAM
     * Meta information extracted from the WSDL
     * - base: xs:string
     * - maxLength: 50
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $DescriptionAM = null;
    /**
     * The DescriptionEN
     * Meta information extracted from the WSDL
     * - base: xs:string
     * - maxLength: 50
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $DescriptionEN = null;
    /**
     * The Amount
     * Meta information extracted from the WSDL
     * - minOccurs: 0
     * @var int|null
     */
    protected ?int $Amount = null;
    /**
     * Constructor method for ISOCodes
     * @uses ISOCodes::setISO()
     * @uses ISOCodes::setDescriptionAM()
     * @uses ISOCodes::setDescriptionEN()
     * @uses ISOCodes::setAmount()
     * @param string $iSO
     * @param string $descriptionAM
     * @param string $descriptionEN
     * @param int $amount
     */
    public function __construct(string $iSO, ?string $descriptionAM = null, ?string $descriptionEN = null, ?int $amount = null)
    {
        $this
            ->setISO($iSO)
            ->setDescriptionAM($descriptionAM)
            ->setDescriptionEN($descriptionEN)
            ->setAmount($amount);
    }
    /**
     * Get ISO value
     * @return string
     */
    public function getISO(): string
    {
        return $this->ISO;
    }
    /**
     * Set ISO value
     * @param string $iSO
     * @return \Clases\Divisas\StructType\ISOCodes
     */
    public function setISO(string $iSO): self
    {
        // validation for constraint: string
        if (!is_null($iSO) && !is_string($iSO)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($iSO, true), gettype($iSO)), __LINE__);
        }
        // validation for constraint: maxLength(3)
        if (!is_null($iSO) && mb_strlen((string) $iSO) > 3) {
            throw new InvalidArgumentException(sprintf('Invalid length of %s, the number of characters/octets contained by the literal must be less than or equal to 3', mb_strlen((string) $iSO)), __LINE__);
        }
        $this->ISO = $iSO;
        
        return $this;
    }
    /**
     * Get DescriptionAM value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescriptionAM(): ?string
    {
        return $this->DescriptionAM ?? null;
    }
    /**
     * Set DescriptionAM value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descriptionAM
     * @return \Clases\Divisas\StructType\ISOCodes
     */
    public function setDescriptionAM(?string $descriptionAM = null): self
    {
        // validation for constraint: string
        if (!is_null($descriptionAM) && !is_string($descriptionAM)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descriptionAM, true), gettype($descriptionAM)), __LINE__);
        }
        // validation for constraint: maxLength(50)
        if (!is_null($descriptionAM) && mb_strlen((string) $descriptionAM) > 50) {
            throw new InvalidArgumentException(sprintf('Invalid length of %s, the number of characters/octets contained by the literal must be less than or equal to 50', mb_strlen((string) $descriptionAM)), __LINE__);
        }
        if (is_null($descriptionAM) || (is_array($descriptionAM) && empty($descriptionAM))) {
            unset($this->DescriptionAM);
        } else {
            $this->DescriptionAM = $descriptionAM;
        }
        
        return $this;
    }
    /**
     * Get DescriptionEN value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescriptionEN(): ?string
    {
        return $this->DescriptionEN ?? null;
    }
    /**
     * Set DescriptionEN value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descriptionEN
     * @return \Clases\Divisas\StructType\ISOCodes
     */
    public function setDescriptionEN(?string $descriptionEN = null): self
    {
        // validation for constraint: string
        if (!is_null($descriptionEN) && !is_string($descriptionEN)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descriptionEN, true), gettype($descriptionEN)), __LINE__);
        }
        // validation for constraint: maxLength(50)
        if (!is_null($descriptionEN) && mb_strlen((string) $descriptionEN) > 50) {
            throw new InvalidArgumentException(sprintf('Invalid length of %s, the number of characters/octets contained by the literal must be less than or equal to 50', mb_strlen((string) $descriptionEN)), __LINE__);
        }
        if (is_null($descriptionEN) || (is_array($descriptionEN) && empty($descriptionEN))) {
            unset($this->DescriptionEN);
        } else {
            $this->DescriptionEN = $descriptionEN;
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
     * @return \Clases\Divisas\StructType\ISOCodes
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
}
