<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseCalificaciones StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseCalificaciones extends AbstractStructBase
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
     * The descripcionasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descripcionasi = null;
    /**
     * The ranmin
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ranmin = null;
    /**
     * The ranmax
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ranmax = null;
    /**
     * Constructor method for ClaseCalificaciones
     * @uses ClaseCalificaciones::setCod()
     * @uses ClaseCalificaciones::setDescripcion()
     * @uses ClaseCalificaciones::setDescripcionasi()
     * @uses ClaseCalificaciones::setRanmin()
     * @uses ClaseCalificaciones::setRanmax()
     * @param string $cod
     * @param string $descripcion
     * @param string $descripcionasi
     * @param string $ranmin
     * @param string $ranmax
     */
    public function __construct(?string $cod = null, ?string $descripcion = null, ?string $descripcionasi = null, ?string $ranmin = null, ?string $ranmax = null)
    {
        $this
            ->setCod($cod)
            ->setDescripcion($descripcion)
            ->setDescripcionasi($descripcionasi)
            ->setRanmin($ranmin)
            ->setRanmax($ranmax);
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
     * @return \Clases\UA\StructType\ClaseCalificaciones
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
     * @return \Clases\UA\StructType\ClaseCalificaciones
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
    /**
     * Get descripcionasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescripcionasi(): ?string
    {
        return $this->descripcionasi ?? null;
    }
    /**
     * Set descripcionasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descripcionasi
     * @return \Clases\UA\StructType\ClaseCalificaciones
     */
    public function setDescripcionasi(?string $descripcionasi = null): self
    {
        // validation for constraint: string
        if (!is_null($descripcionasi) && !is_string($descripcionasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descripcionasi, true), gettype($descripcionasi)), __LINE__);
        }
        if (is_null($descripcionasi) || (is_array($descripcionasi) && empty($descripcionasi))) {
            unset($this->descripcionasi);
        } else {
            $this->descripcionasi = $descripcionasi;
        }
        
        return $this;
    }
    /**
     * Get ranmin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getRanmin(): ?string
    {
        return $this->ranmin ?? null;
    }
    /**
     * Set ranmin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ranmin
     * @return \Clases\UA\StructType\ClaseCalificaciones
     */
    public function setRanmin(?string $ranmin = null): self
    {
        // validation for constraint: string
        if (!is_null($ranmin) && !is_string($ranmin)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ranmin, true), gettype($ranmin)), __LINE__);
        }
        if (is_null($ranmin) || (is_array($ranmin) && empty($ranmin))) {
            unset($this->ranmin);
        } else {
            $this->ranmin = $ranmin;
        }
        
        return $this;
    }
    /**
     * Get ranmax value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getRanmax(): ?string
    {
        return $this->ranmax ?? null;
    }
    /**
     * Set ranmax value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ranmax
     * @return \Clases\UA\StructType\ClaseCalificaciones
     */
    public function setRanmax(?string $ranmax = null): self
    {
        // validation for constraint: string
        if (!is_null($ranmax) && !is_string($ranmax)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ranmax, true), gettype($ranmax)), __LINE__);
        }
        if (is_null($ranmax) || (is_array($ranmax) && empty($ranmax))) {
            unset($this->ranmax);
        } else {
            $this->ranmax = $ranmax;
        }
        
        return $this;
    }
}
