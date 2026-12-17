<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesDS StructType
 * Meta information extracted from the WSDL
 * - IsDataSet: true
 * - UseCurrentLocale: true
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesDS extends AbstractStructBase
{
    /**
     * The ExchangeRates
     * Meta information extracted from the WSDL
     * - choice: ExchangeRates | ISOCodes | ExchangeRatesByRange
     * - choiceMaxOccurs: unbounded
     * - choiceMinOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRates[]
     */
    protected array $ExchangeRates;
    /**
     * The ISOCodes
     * Meta information extracted from the WSDL
     * - choice: ExchangeRates | ISOCodes | ExchangeRatesByRange
     * - choiceMaxOccurs: unbounded
     * - choiceMinOccurs: 0
     * @var \Clases\Divisas\StructType\ISOCodes[]
     */
    protected array $ISOCodes;
    /**
     * The ExchangeRatesByRange
     * Meta information extracted from the WSDL
     * - choice: ExchangeRates | ISOCodes | ExchangeRatesByRange
     * - choiceMaxOccurs: unbounded
     * - choiceMinOccurs: 0
     * @var \Clases\Divisas\StructType\ExchangeRatesByRange[]
     */
    protected array $ExchangeRatesByRange;
    /**
     * Constructor method for ExchangeRatesDS
     * @uses ExchangeRatesDS::setExchangeRates()
     * @uses ExchangeRatesDS::setISOCodes()
     * @uses ExchangeRatesDS::setExchangeRatesByRange()
     * @param \Clases\Divisas\StructType\ExchangeRates[] $exchangeRates
     * @param \Clases\Divisas\StructType\ISOCodes[] $iSOCodes
     * @param \Clases\Divisas\StructType\ExchangeRatesByRange[] $exchangeRatesByRange
     */
    public function __construct(?array $exchangeRates = null, ?array $iSOCodes = null, ?array $exchangeRatesByRange = null)
    {
        $this
            ->setExchangeRates($exchangeRates)
            ->setISOCodes($iSOCodes)
            ->setExchangeRatesByRange($exchangeRatesByRange);
    }
    /**
     * Get ExchangeRates value
     * @return \Clases\Divisas\StructType\ExchangeRates[]|null
     */
    public function getExchangeRates(): ?array
    {
        return $this->ExchangeRates ?? null;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setExchangeRates method
     * This method is willingly generated in order to preserve the one-line inline validation within the setExchangeRates method
     * This has to validate that each item contained by the array match the itemType constraint
     * @param array $values
     * @return string A non-empty message if the values does not match the validation rules
     */
    public static function validateExchangeRatesForArrayConstraintFromSetExchangeRates(?array $values = []): string
    {
        if (!is_array($values)) {
            return '';
        }
        $message = '';
        $invalidValues = [];
        foreach ($values as $exchangeRatesDSExchangeRatesItem) {
            // validation for constraint: itemType
            if (!$exchangeRatesDSExchangeRatesItem instanceof \Clases\Divisas\StructType\ExchangeRates) {
                $invalidValues[] = is_object($exchangeRatesDSExchangeRatesItem) ? get_class($exchangeRatesDSExchangeRatesItem) : sprintf('%s(%s)', gettype($exchangeRatesDSExchangeRatesItem), var_export($exchangeRatesDSExchangeRatesItem, true));
            }
        }
        if (!empty($invalidValues)) {
            $message = sprintf('The ExchangeRates property can only contain items of type \Clases\Divisas\StructType\ExchangeRates, %s given', is_object($invalidValues) ? get_class($invalidValues) : (is_array($invalidValues) ? implode(', ', $invalidValues) : gettype($invalidValues)));
        }
        unset($invalidValues);
        
        return $message;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setExchangeRates method
     * This method is willingly generated in order to preserve the one-line inline validation within the setExchangeRates method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateExchangeRatesForChoiceConstraintFromSetExchangeRates($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ISOCodes',
            'ExchangeRatesByRange',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ExchangeRates can\'t be set as the property %s is already set. Only one property must be set among these properties: ExchangeRates, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Set ExchangeRates value
     * This property belongs to a choice that allows only one property to exist. It is
     * therefore removable from the request, consequently if the value assigned to this
     * property is null, the property is removed from this object
     * @throws InvalidArgumentException
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRates[] $exchangeRates
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function setExchangeRates(?array $exchangeRates = null): self
    {
        // validation for constraint: array
        if ('' !== ($exchangeRatesArrayErrorMessage = self::validateExchangeRatesForArrayConstraintFromSetExchangeRates($exchangeRates))) {
            throw new InvalidArgumentException($exchangeRatesArrayErrorMessage, __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($exchangeRatesChoiceErrorMessage = self::validateExchangeRatesForChoiceConstraintFromSetExchangeRates($exchangeRates))) {
            throw new InvalidArgumentException($exchangeRatesChoiceErrorMessage, __LINE__);
        }
        if (is_null($exchangeRates) || (is_array($exchangeRates) && empty($exchangeRates))) {
            unset($this->ExchangeRates);
        } else {
            $this->ExchangeRates = $exchangeRates;
        }
        
        return $this;
    }
    /**
     * This method is responsible for validating the value(s) passed to the addToExchangeRates method
     * This method is willingly generated in order to preserve the one-line inline validation within the addToExchangeRates method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateItemForChoiceConstraintFromAddToExchangeRates($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ISOCodes',
            'ExchangeRatesByRange',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ExchangeRates can\'t be set as the property %s is already set. Only one property must be set among these properties: ExchangeRates, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Add item to ExchangeRates value
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRates $item
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function addToExchangeRates(\Clases\Divisas\StructType\ExchangeRates $item): self
    {
        // validation for constraint: itemType
        if (!$item instanceof \Clases\Divisas\StructType\ExchangeRates) {
            throw new InvalidArgumentException(sprintf('The ExchangeRates property can only contain items of type \Clases\Divisas\StructType\ExchangeRates, %s given', is_object($item) ? get_class($item) : (is_array($item) ? implode(', ', $item) : gettype($item))), __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($itemChoiceErrorMessage = self::validateItemForChoiceConstraintFromAddToExchangeRates($item))) {
            throw new InvalidArgumentException($itemChoiceErrorMessage, __LINE__);
        }
        $this->ExchangeRates[] = $item;
        
        return $this;
    }
    /**
     * Get ISOCodes value
     * @return \Clases\Divisas\StructType\ISOCodes[]|null
     */
    public function getISOCodes(): ?array
    {
        return $this->ISOCodes ?? null;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setISOCodes method
     * This method is willingly generated in order to preserve the one-line inline validation within the setISOCodes method
     * This has to validate that each item contained by the array match the itemType constraint
     * @param array $values
     * @return string A non-empty message if the values does not match the validation rules
     */
    public static function validateISOCodesForArrayConstraintFromSetISOCodes(?array $values = []): string
    {
        if (!is_array($values)) {
            return '';
        }
        $message = '';
        $invalidValues = [];
        foreach ($values as $exchangeRatesDSISOCodesItem) {
            // validation for constraint: itemType
            if (!$exchangeRatesDSISOCodesItem instanceof \Clases\Divisas\StructType\ISOCodes) {
                $invalidValues[] = is_object($exchangeRatesDSISOCodesItem) ? get_class($exchangeRatesDSISOCodesItem) : sprintf('%s(%s)', gettype($exchangeRatesDSISOCodesItem), var_export($exchangeRatesDSISOCodesItem, true));
            }
        }
        if (!empty($invalidValues)) {
            $message = sprintf('The ISOCodes property can only contain items of type \Clases\Divisas\StructType\ISOCodes, %s given', is_object($invalidValues) ? get_class($invalidValues) : (is_array($invalidValues) ? implode(', ', $invalidValues) : gettype($invalidValues)));
        }
        unset($invalidValues);
        
        return $message;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setISOCodes method
     * This method is willingly generated in order to preserve the one-line inline validation within the setISOCodes method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateISOCodesForChoiceConstraintFromSetISOCodes($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ExchangeRates',
            'ExchangeRatesByRange',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ISOCodes can\'t be set as the property %s is already set. Only one property must be set among these properties: ISOCodes, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Set ISOCodes value
     * This property belongs to a choice that allows only one property to exist. It is
     * therefore removable from the request, consequently if the value assigned to this
     * property is null, the property is removed from this object
     * @throws InvalidArgumentException
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ISOCodes[] $iSOCodes
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function setISOCodes(?array $iSOCodes = null): self
    {
        // validation for constraint: array
        if ('' !== ($iSOCodesArrayErrorMessage = self::validateISOCodesForArrayConstraintFromSetISOCodes($iSOCodes))) {
            throw new InvalidArgumentException($iSOCodesArrayErrorMessage, __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($iSOCodesChoiceErrorMessage = self::validateISOCodesForChoiceConstraintFromSetISOCodes($iSOCodes))) {
            throw new InvalidArgumentException($iSOCodesChoiceErrorMessage, __LINE__);
        }
        if (is_null($iSOCodes) || (is_array($iSOCodes) && empty($iSOCodes))) {
            unset($this->ISOCodes);
        } else {
            $this->ISOCodes = $iSOCodes;
        }
        
        return $this;
    }
    /**
     * This method is responsible for validating the value(s) passed to the addToISOCodes method
     * This method is willingly generated in order to preserve the one-line inline validation within the addToISOCodes method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateItemForChoiceConstraintFromAddToISOCodes($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ExchangeRates',
            'ExchangeRatesByRange',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ISOCodes can\'t be set as the property %s is already set. Only one property must be set among these properties: ISOCodes, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Add item to ISOCodes value
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ISOCodes $item
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function addToISOCodes(\Clases\Divisas\StructType\ISOCodes $item): self
    {
        // validation for constraint: itemType
        if (!$item instanceof \Clases\Divisas\StructType\ISOCodes) {
            throw new InvalidArgumentException(sprintf('The ISOCodes property can only contain items of type \Clases\Divisas\StructType\ISOCodes, %s given', is_object($item) ? get_class($item) : (is_array($item) ? implode(', ', $item) : gettype($item))), __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($itemChoiceErrorMessage = self::validateItemForChoiceConstraintFromAddToISOCodes($item))) {
            throw new InvalidArgumentException($itemChoiceErrorMessage, __LINE__);
        }
        $this->ISOCodes[] = $item;
        
        return $this;
    }
    /**
     * Get ExchangeRatesByRange value
     * @return \Clases\Divisas\StructType\ExchangeRatesByRange[]|null
     */
    public function getExchangeRatesByRange(): ?array
    {
        return $this->ExchangeRatesByRange ?? null;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setExchangeRatesByRange method
     * This method is willingly generated in order to preserve the one-line inline validation within the setExchangeRatesByRange method
     * This has to validate that each item contained by the array match the itemType constraint
     * @param array $values
     * @return string A non-empty message if the values does not match the validation rules
     */
    public static function validateExchangeRatesByRangeForArrayConstraintFromSetExchangeRatesByRange(?array $values = []): string
    {
        if (!is_array($values)) {
            return '';
        }
        $message = '';
        $invalidValues = [];
        foreach ($values as $exchangeRatesDSExchangeRatesByRangeItem) {
            // validation for constraint: itemType
            if (!$exchangeRatesDSExchangeRatesByRangeItem instanceof \Clases\Divisas\StructType\ExchangeRatesByRange) {
                $invalidValues[] = is_object($exchangeRatesDSExchangeRatesByRangeItem) ? get_class($exchangeRatesDSExchangeRatesByRangeItem) : sprintf('%s(%s)', gettype($exchangeRatesDSExchangeRatesByRangeItem), var_export($exchangeRatesDSExchangeRatesByRangeItem, true));
            }
        }
        if (!empty($invalidValues)) {
            $message = sprintf('The ExchangeRatesByRange property can only contain items of type \Clases\Divisas\StructType\ExchangeRatesByRange, %s given', is_object($invalidValues) ? get_class($invalidValues) : (is_array($invalidValues) ? implode(', ', $invalidValues) : gettype($invalidValues)));
        }
        unset($invalidValues);
        
        return $message;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setExchangeRatesByRange method
     * This method is willingly generated in order to preserve the one-line inline validation within the setExchangeRatesByRange method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateExchangeRatesByRangeForChoiceConstraintFromSetExchangeRatesByRange($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ExchangeRates',
            'ISOCodes',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ExchangeRatesByRange can\'t be set as the property %s is already set. Only one property must be set among these properties: ExchangeRatesByRange, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Set ExchangeRatesByRange value
     * This property belongs to a choice that allows only one property to exist. It is
     * therefore removable from the request, consequently if the value assigned to this
     * property is null, the property is removed from this object
     * @throws InvalidArgumentException
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRatesByRange[] $exchangeRatesByRange
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function setExchangeRatesByRange(?array $exchangeRatesByRange = null): self
    {
        // validation for constraint: array
        if ('' !== ($exchangeRatesByRangeArrayErrorMessage = self::validateExchangeRatesByRangeForArrayConstraintFromSetExchangeRatesByRange($exchangeRatesByRange))) {
            throw new InvalidArgumentException($exchangeRatesByRangeArrayErrorMessage, __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($exchangeRatesByRangeChoiceErrorMessage = self::validateExchangeRatesByRangeForChoiceConstraintFromSetExchangeRatesByRange($exchangeRatesByRange))) {
            throw new InvalidArgumentException($exchangeRatesByRangeChoiceErrorMessage, __LINE__);
        }
        if (is_null($exchangeRatesByRange) || (is_array($exchangeRatesByRange) && empty($exchangeRatesByRange))) {
            unset($this->ExchangeRatesByRange);
        } else {
            $this->ExchangeRatesByRange = $exchangeRatesByRange;
        }
        
        return $this;
    }
    /**
     * This method is responsible for validating the value(s) passed to the addToExchangeRatesByRange method
     * This method is willingly generated in order to preserve the one-line inline validation within the addToExchangeRatesByRange method
     * This has to validate that the property which is being set is the only one among the given choices
     * @param mixed $value
     * @return string A non-empty message if the values does not match the validation rules
     */
    public function validateItemForChoiceConstraintFromAddToExchangeRatesByRange($value): string
    {
        $message = '';
        if (is_null($value)) {
            return $message;
        }
        $properties = [
            'ExchangeRates',
            'ISOCodes',
        ];
        try {
            foreach ($properties as $property) {
                if (isset($this->{$property})) {
                    throw new InvalidArgumentException(sprintf('The property ExchangeRatesByRange can\'t be set as the property %s is already set. Only one property must be set among these properties: ExchangeRatesByRange, %s.', $property, implode(', ', $properties)), __LINE__);
                }
            }
        } catch (InvalidArgumentException $e) {
            $message = $e->getMessage();
        }
        
        return $message;
    }
    /**
     * Add item to ExchangeRatesByRange value
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRatesByRange $item
     * @return \Clases\Divisas\StructType\ExchangeRatesDS
     */
    public function addToExchangeRatesByRange(\Clases\Divisas\StructType\ExchangeRatesByRange $item): self
    {
        // validation for constraint: itemType
        if (!$item instanceof \Clases\Divisas\StructType\ExchangeRatesByRange) {
            throw new InvalidArgumentException(sprintf('The ExchangeRatesByRange property can only contain items of type \Clases\Divisas\StructType\ExchangeRatesByRange, %s given', is_object($item) ? get_class($item) : (is_array($item) ? implode(', ', $item) : gettype($item))), __LINE__);
        }
        // validation for constraint: choice(ExchangeRates, ISOCodes, ExchangeRatesByRange)
        if ('' !== ($itemChoiceErrorMessage = self::validateItemForChoiceConstraintFromAddToExchangeRatesByRange($item))) {
            throw new InvalidArgumentException($itemChoiceErrorMessage, __LINE__);
        }
        $this->ExchangeRatesByRange[] = $item;
        
        return $this;
    }
}
