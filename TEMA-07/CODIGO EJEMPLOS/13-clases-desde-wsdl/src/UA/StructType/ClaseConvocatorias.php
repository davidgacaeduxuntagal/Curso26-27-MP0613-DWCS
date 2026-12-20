<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseConvocatorias StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseConvocatorias extends AbstractStructBase
{
    /**
     * The cod
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cod = null;
    /**
     * The descripcion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descripcion = null;
    /**
     * Constructor method for ClaseConvocatorias
     * @uses ClaseConvocatorias::setCod()
     * @uses ClaseConvocatorias::setDescripcion()
     * @param string $cod
     * @param string $descripcion
     */
    public function __construct(?string $cod = null, ?string $descripcion = null)
    {
        $this
            ->setCod($cod)
            ->setDescripcion($descripcion);
    }
    /**
     * Get cod value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCod(): ?string
    {
        return $this->cod ?? null;
    }
    /**
     * Set cod value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cod
     * @return \Clases\UA\StructType\ClaseConvocatorias
     */
    public function setCod(?string $cod = null): self
    {
        // validation for constraint: string
        if (!is_null($cod) && !is_string($cod)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cod, true), gettype($cod)), __LINE__);
        }
        if (is_null($cod) || (is_array($cod) && empty($cod))) {
            unset($this->cod);
        } else {
            $this->cod = $cod;
        }
        
        return $this;
    }
    /**
     * Get descripcion value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescripcion(): ?string
    {
        return $this->descripcion ?? null;
    }
    /**
     * Set descripcion value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descripcion
     * @return \Clases\UA\StructType\ClaseConvocatorias
     */
    public function setDescripcion(?string $descripcion = null): self
    {
        // validation for constraint: string
        if (!is_null($descripcion) && !is_string($descripcion)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descripcion, true), gettype($descripcion)), __LINE__);
        }
        if (is_null($descripcion) || (is_array($descripcion) && empty($descripcion))) {
            unset($this->descripcion);
        } else {
            $this->descripcion = $descripcion;
        }
        
        return $this;
    }
}
