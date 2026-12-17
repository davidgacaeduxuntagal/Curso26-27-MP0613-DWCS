<?php

declare(strict_types=1);

namespace Clases\Divisas\ArrayType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructArrayBase;

/**
 * This class stands for ArrayOfExchangeRate ArrayType
 * @subpackage Arrays
 */
class ArrayOfExchangeRate extends AbstractStructArrayBase
{
    /**
     * The ExchangeRate
     * Meta information extracted from the WSDL
     * - maxOccurs: unbounded
     * - minOccurs: 0
     * - nillable: true
     * @var \Clases\Divisas\StructType\ExchangeRate[]|null
     */
    protected ?array $ExchangeRate = null;
    /**
     * Constructor method for ArrayOfExchangeRate
     * @uses ArrayOfExchangeRate::setExchangeRate()
     * @param \Clases\Divisas\StructType\ExchangeRate[] $exchangeRate
     */
    public function __construct(?array $exchangeRate = null)
    {
        $this
            ->setExchangeRate($exchangeRate);
    }
    /**
     * Get ExchangeRate value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ExchangeRate[]|null
     */
    public function getExchangeRate(): ?array
    {
        return $this->ExchangeRate ?? null;
    }
    /**
     * This method is responsible for validating the value(s) passed to the setExchangeRate method
     * This method is willingly generated in order to preserve the one-line inline validation within the setExchangeRate method
     * This has to validate that each item contained by the array match the itemType constraint
     * @param array $values
     * @return string A non-empty message if the values does not match the validation rules
     */
    public static function validateExchangeRateForArrayConstraintFromSetExchangeRate(?array $values = []): string
    {
        if (!is_array($values)) {
            return '';
        }
        $message = '';
        $invalidValues = [];
        foreach ($values as $arrayOfExchangeRateExchangeRateItem) {
            // validation for constraint: itemType
            if (!$arrayOfExchangeRateExchangeRateItem instanceof \Clases\Divisas\StructType\ExchangeRate) {
                $invalidValues[] = is_object($arrayOfExchangeRateExchangeRateItem) ? get_class($arrayOfExchangeRateExchangeRateItem) : sprintf('%s(%s)', gettype($arrayOfExchangeRateExchangeRateItem), var_export($arrayOfExchangeRateExchangeRateItem, true));
            }
        }
        if (!empty($invalidValues)) {
            $message = sprintf('The ExchangeRate property can only contain items of type \Clases\Divisas\StructType\ExchangeRate, %s given', is_object($invalidValues) ? get_class($invalidValues) : (is_array($invalidValues) ? implode(', ', $invalidValues) : gettype($invalidValues)));
        }
        unset($invalidValues);
        
        return $message;
    }
    /**
     * Set ExchangeRate value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRate[] $exchangeRate
     * @return \Clases\Divisas\ArrayType\ArrayOfExchangeRate
     */
    public function setExchangeRate(?array $exchangeRate = null): self
    {
        // validation for constraint: array
        if ('' !== ($exchangeRateArrayErrorMessage = self::validateExchangeRateForArrayConstraintFromSetExchangeRate($exchangeRate))) {
            throw new InvalidArgumentException($exchangeRateArrayErrorMessage, __LINE__);
        }
        if (is_null($exchangeRate) || (is_array($exchangeRate) && empty($exchangeRate))) {
            unset($this->ExchangeRate);
        } else {
            $this->ExchangeRate = $exchangeRate;
        }
        
        return $this;
    }
    /**
     * Returns the current element
     * @see AbstractStructArrayBase::current()
     * @return \Clases\Divisas\StructType\ExchangeRate|null
     */
    public function current(): ?\Clases\Divisas\StructType\ExchangeRate
    {
        return parent::current();
    }
    /**
     * Returns the indexed element
     * @see AbstractStructArrayBase::item()
     * @param int $index
     * @return \Clases\Divisas\StructType\ExchangeRate|null
     */
    public function item($index): ?\Clases\Divisas\StructType\ExchangeRate
    {
        return parent::item($index);
    }
    /**
     * Returns the first element
     * @see AbstractStructArrayBase::first()
     * @return \Clases\Divisas\StructType\ExchangeRate|null
     */
    public function first(): ?\Clases\Divisas\StructType\ExchangeRate
    {
        return parent::first();
    }
    /**
     * Returns the last element
     * @see AbstractStructArrayBase::last()
     * @return \Clases\Divisas\StructType\ExchangeRate|null
     */
    public function last(): ?\Clases\Divisas\StructType\ExchangeRate
    {
        return parent::last();
    }
    /**
     * Returns the element at the offset
     * @see AbstractStructArrayBase::offsetGet()
     * @param int $offset
     * @return \Clases\Divisas\StructType\ExchangeRate|null
     */
    public function offsetGet($offset): ?\Clases\Divisas\StructType\ExchangeRate
    {
        return parent::offsetGet($offset);
    }
    /**
     * Add element to array
     * @see AbstractStructArrayBase::add()
     * @throws InvalidArgumentException
     * @param \Clases\Divisas\StructType\ExchangeRate $item
     * @return \Clases\Divisas\ArrayType\ArrayOfExchangeRate
     */
    public function add($item): self
    {
        // validation for constraint: itemType
        if (!$item instanceof \Clases\Divisas\StructType\ExchangeRate) {
            throw new InvalidArgumentException(sprintf('The ExchangeRate property can only contain items of type \Clases\Divisas\StructType\ExchangeRate, %s given', is_object($item) ? get_class($item) : (is_array($item) ? implode(', ', $item) : gettype($item))), __LINE__);
        }
        return parent::add($item);
    }
    /**
     * Returns the attribute name
     * @see AbstractStructArrayBase::getAttributeName()
     * @return string ExchangeRate
     */
    public function getAttributeName(): string
    {
        return 'ExchangeRate';
    }
}
